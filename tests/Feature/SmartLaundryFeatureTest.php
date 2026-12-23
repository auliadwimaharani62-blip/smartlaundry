<?php

namespace Tests\Feature;

use App\Models\Package;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SmartLaundryFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    /**
     * Skenario 1: Test login berhasil (password terenkripsi bcrypt) dan gagal jika password salah.
     */
    public function test_login_succeeds_with_encrypted_password_and_fails_with_wrong_password(): void
    {
        $customer = User::where('email', 'pelanggan@smartlaundry.com')->firstOrFail();

        // Pastikan password di database terenkripsi bcrypt, bukan plain-text
        $this->assertNotEquals('password', $customer->password);
        $this->assertTrue(Hash::check('password', $customer->password));

        // Gagal login jika password salah
        $failedResponse = $this->from('/login')->post('/login', [
            'email' => 'pelanggan@smartlaundry.com',
            'password' => 'salah-banget',
        ]);

        $failedResponse->assertRedirect('/login');
        $failedResponse->assertSessionHasErrors('email');
        $this->assertGuest();

        // Berhasil login jika password benar
        $successResponse = $this->post('/login', [
            'email' => 'pelanggan@smartlaundry.com',
            'password' => 'password',
        ]);

        $successResponse->assertRedirect('/pelanggan/dashboard');
        $this->assertAuthenticatedAs($customer);
    }

    /**
     * Skenario 2: Test RBAC / Protected Route (pelanggan ditolak 403/redirect saat akses /kasir/dashboard).
     */
    public function test_rbac_protected_route_denies_customer_access_to_kasir_dashboard(): void
    {
        // Tamu (belum login) diarahkan ke halaman login
        $this->get('/kasir/dashboard')
            ->assertRedirect('/login');

        // Pelanggan yang sudah login ditolak 403 saat mengakses /kasir/dashboard
        $customer = User::where('role', User::ROLE_CUSTOMER)->firstOrFail();

        $this->actingAs($customer)
            ->get('/kasir/dashboard')
            ->assertForbidden();
    }

    /**
     * Skenario 3: Test alur pemesanan laundry oleh pelanggan tersimpan dengan status awal yang benar.
     */
    public function test_customer_laundry_order_flow_saves_to_database_with_correct_initial_status(): void
    {
        $customer = User::where('email', 'pelanggan@smartlaundry.com')->firstOrFail();
        $package = Package::firstOrFail();

        // Validasi gagal menampilkan pesan error Bahasa Indonesia jika antar-jemput tanpa alamat
        $this->actingAs($customer)
            ->from('/pelanggan/dashboard')
            ->post('/pelanggan/orders', [
                'package_id' => $package->id,
                'is_pickup' => '1',
                'pickup_address' => '',
            ])
            ->assertRedirect('/pelanggan/dashboard')
            ->assertSessionHasErrors('pickup_address');

        // Pemesanan valid tersimpan ke database dengan status awal yang benar
        $response = $this->actingAs($customer)
            ->post('/pelanggan/orders', [
                'package_id' => $package->id,
                'is_pickup' => '1',
                'pickup_address' => 'Jl. Cempaka Putih No. 12, Bandung',
                'notes' => 'Tolong pisahkan pakaian berwarna',
            ]);

        $response->assertRedirect('/pelanggan/dashboard');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('transactions', [
            'customer_id' => $customer->id,
            'package_id' => $package->id,
            'is_pickup' => true,
            'pickup_address' => 'Jl. Cempaka Putih No. 12, Bandung',
            'notes' => 'Tolong pisahkan pakaian berwarna',
            'status' => Transaction::STATUS_MENUNGGU,
            'payment_status' => Transaction::PAYMENT_BELUM,
            'total_price' => 0,
        ]);
    }

    /**
     * Skenario 4: Test API GET /api/packages mengembalikan status 200 dan struktur JSON yang sesuai.
     */
    public function test_api_get_packages_returns_200_and_expected_json_structure(): void
    {
        $response = $this->getJson('/api/packages');

        $response->assertOk()
            ->assertJson([
                'status' => 'success',
            ])
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    '*' => [
                        'id',
                        'name',
                        'unit',
                        'price',
                        'estimated_days',
                        'created_at',
                        'updated_at',
                    ],
                ],
            ]);

        $this->assertCount(Package::count(), $response->json('data'));
    }

    /**
     * Pengujian tambahan API: Login (token Sanctum tanpa password) dan Logout (hapus token).
     */
    public function test_api_login_and_logout_with_sanctum_token(): void
    {
        // Password salah ditolak 401
        $this->postJson('/api/login', [
            'email' => 'pelanggan@smartlaundry.com',
            'password' => 'wrong-password',
        ])->assertStatus(401)
            ->assertJson([
                'status' => 'error',
            ]);

        // Login berhasil mengembalikan token dan data user tanpa password
        $loginResponse = $this->postJson('/api/login', [
            'email' => 'pelanggan@smartlaundry.com',
            'password' => 'password',
        ]);

        $loginResponse->assertOk()
            ->assertJson([
                'status' => 'success',
            ])
            ->assertJsonStructure([
                'status',
                'message',
                'data' => [
                    'token',
                    'token_type',
                    'user' => ['id', 'name', 'email', 'role', 'phone', 'address'],
                ],
            ])
            ->assertJsonMissingPath('data.user.password');

        $token = $loginResponse->json('data.token');
        $this->assertDatabaseCount('personal_access_tokens', 1);

        // Logout menghapus token aktif
        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/logout')
            ->assertOk()
            ->assertJson([
                'status' => 'success',
            ]);

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    /**
     * Pengujian tambahan API: GET & POST /api/transactions sesuai role (Kasir vs Pelanggan).
     */
    public function test_api_transactions_respects_role_and_allows_customer_to_create_order(): void
    {
        $customer1 = User::where('email', 'pelanggan@smartlaundry.com')->firstOrFail();
        $kasir = User::where('role', User::ROLE_KASIR)->firstOrFail();
        $package = Package::firstOrFail();

        // Tanpa token ditolak 401
        $this->getJson('/api/transactions')->assertStatus(401);

        // Pelanggan hanya melihat transaksinya sendiri
        Sanctum::actingAs($customer1);
        $customerTrxResponse = $this->getJson('/api/transactions');
        $customerTrxResponse->assertOk()->assertJson(['status' => 'success']);
        $customerIds = collect($customerTrxResponse->json('data'))->pluck('customer_id')->unique()->all();
        $this->assertEquals([$customer1->id], $customerIds);

        // Pelanggan dapat membuat pesanan baru melalui API
        $createResponse = $this->postJson('/api/transactions', [
            'package_id' => $package->id,
            'is_pickup' => false,
            'notes' => 'Order via REST API',
        ]);

        $createResponse->assertStatus(201)
            ->assertJson([
                'status' => 'success',
                'data' => [
                    'customer_id' => $customer1->id,
                    'package_id' => $package->id,
                    'status' => Transaction::STATUS_MENUNGGU,
                    'payment_status' => Transaction::PAYMENT_BELUM,
                ],
            ]);

        // Kasir melihat semua transaksi di database
        Sanctum::actingAs($kasir);
        $kasirTrxResponse = $this->getJson('/api/transactions');
        $kasirTrxResponse->assertOk()->assertJson(['status' => 'success']);
        $this->assertCount(Transaction::count(), $kasirTrxResponse->json('data'));

        // Kasir ditolak membuat order lewat endpoint pelanggan
        $this->postJson('/api/transactions', [
            'package_id' => $package->id,
            'is_pickup' => false,
        ])->assertStatus(403);
    }
}
