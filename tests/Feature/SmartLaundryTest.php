<?php

namespace Tests\Feature;

use App\Models\Package;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SmartLaundryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_landing_and_login_pages_render_in_indonesian(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('SmartLaundry')
            ->assertSee('Cuci Komplit Kiloan');

        $this->get('/login')
            ->assertOk()
            ->assertSee('Masuk ke SmartLaundry')
            ->assertSee('Daftar Akun Pelanggan Baru');

        $this->get('/register')
            ->assertOk()
            ->assertSee('Daftar Akun Pelanggan');
    }

    public function test_kasir_login_redirects_to_kasir_dashboard(): void
    {
        $response = $this->post('/login', [
            'email' => 'kasir@smartlaundry.com',
            'password' => 'password',
        ]);

        $response->assertRedirect('/kasir/dashboard');
        $this->assertAuthenticated();
        $this->assertTrue(auth()->user()->isKasir());
    }

    public function test_customer_registration_assigns_customer_role_and_redirects_to_pelanggan_dashboard(): void
    {
        $response = $this->post('/register', [
            'name' => 'Andi Wijaya',
            'email' => 'andi@example.com',
            'phone' => '081355566677',
            'address' => 'Jl. Sudirman No. 45, Jakarta',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertRedirect('/pelanggan/dashboard');
        $this->assertDatabaseHas('users', [
            'email' => 'andi@example.com',
            'role' => 'customer',
        ]);
    }

    public function test_rbac_prevents_cross_role_access(): void
    {
        $customer = User::where('role', 'customer')->firstOrFail();
        $kasir = User::where('role', 'kasir')->firstOrFail();

        $this->actingAs($customer)
            ->get('/kasir/dashboard')
            ->assertForbidden();

        $this->actingAs($customer)
            ->get('/kasir/packages')
            ->assertForbidden();

        $this->actingAs($kasir)
            ->get('/pelanggan/dashboard')
            ->assertForbidden();
    }

    public function test_customer_can_create_pickup_order_and_only_sees_own_orders(): void
    {
        $customer1 = User::where('email', 'pelanggan@smartlaundry.com')->firstOrFail();
        $customer2 = User::where('email', 'siti@smartlaundry.com')->firstOrFail();
        $package = Package::firstOrFail();

        $this->actingAs($customer1)
            ->post('/pelanggan/orders', [
                'package_id' => $package->id,
                'is_pickup' => '1',
                'pickup_address' => 'Jl. Kamboja No. 99',
                'notes' => 'Jemput pagi',
            ])
            ->assertRedirect('/pelanggan/dashboard');

        $this->assertDatabaseHas('transactions', [
            'customer_id' => $customer1->id,
            'package_id' => $package->id,
            'is_pickup' => true,
            'pickup_address' => 'Jl. Kamboja No. 99',
            'status' => Transaction::STATUS_MENUNGGU,
            'payment_status' => Transaction::PAYMENT_BELUM,
            'total_price' => 0,
        ]);

        // Pastikan customer2 tidak melihat transaksi milik customer1 (INV-20260001)
        $this->actingAs($customer2)
            ->get('/pelanggan/dashboard')
            ->assertOk()
            ->assertSee('INV-20260003')
            ->assertDontSee('INV-20260001');
    }

    public function test_kasir_can_crud_packages_and_cannot_delete_package_with_transactions(): void
    {
        $kasir = User::where('role', 'kasir')->firstOrFail();

        // Create
        $this->actingAs($kasir)
            ->post('/kasir/packages', [
                'name' => 'Cuci Kilat 3 Jam',
                'unit' => 'kg',
                'price' => 15000,
                'estimated_days' => 1,
            ])
            ->assertRedirect('/kasir/packages');

        $created = Package::where('name', 'Cuci Kilat 3 Jam')->firstOrFail();

        // Update
        $this->actingAs($kasir)
            ->put("/kasir/packages/{$created->id}", [
                'name' => 'Cuci Express Kilat',
                'unit' => 'kg',
                'price' => 16000,
                'estimated_days' => 1,
            ])
            ->assertRedirect('/kasir/packages');

        $this->assertDatabaseHas('packages', [
            'id' => $created->id,
            'name' => 'Cuci Express Kilat',
            'price' => 16000,
        ]);

        // Delete unused package succeeds
        $this->actingAs($kasir)
            ->delete("/kasir/packages/{$created->id}")
            ->assertRedirect('/kasir/packages');

        $this->assertDatabaseMissing('packages', ['id' => $created->id]);

        // Delete package with transactions is blocked gracefully
        $usedPackage = Transaction::firstOrFail()->package;
        $this->actingAs($kasir)
            ->delete("/kasir/packages/{$usedPackage->id}")
            ->assertRedirect('/kasir/packages')
            ->assertSessionHas('error');

        $this->assertDatabaseHas('packages', ['id' => $usedPackage->id]);
    }

    public function test_kasir_can_weigh_order_auto_calculate_total_and_update_statuses(): void
    {
        $kasir = User::where('role', 'kasir')->firstOrFail();
        $trx = Transaction::where('invoice_code', 'INV-20260003')->firstOrFail();
        $expectedTotal = (int) round(3.5 * $trx->package->price);

        // Tidak boleh Lunas jika belum ditimbang
        $this->actingAs($kasir)
            ->put("/kasir/transactions/{$trx->id}", [
                'weight_or_qty' => null,
                'status' => Transaction::STATUS_PROSES,
                'payment_status' => Transaction::PAYMENT_LUNAS,
            ])
            ->assertSessionHasErrors('weight_or_qty');

        // Input berat aktual 3.5 kg -> hitung total otomatis + update status
        $this->actingAs($kasir)
            ->put("/kasir/transactions/{$trx->id}", [
                'weight_or_qty' => '3.5',
                'status' => Transaction::STATUS_SIAP,
                'payment_status' => Transaction::PAYMENT_LUNAS,
                'notes' => 'Sudah selesai dicuci dan disetrika',
            ])
            ->assertRedirect('/kasir/transactions');

        $this->assertDatabaseHas('transactions', [
            'id' => $trx->id,
            'total_price' => $expectedTotal,
            'status' => Transaction::STATUS_SIAP,
            'payment_status' => Transaction::PAYMENT_LUNAS,
        ]);
    }
}
