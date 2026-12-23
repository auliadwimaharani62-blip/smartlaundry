<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class SmartLaundryApiController extends Controller
{
    /**
     * Format respon JSON standar SmartLaundry API.
     */
    private function jsonResponse(bool $success, string $message, mixed $data = null, int $statusCode = 200): JsonResponse
    {
        return response()->json([
            'status' => $success ? 'success' : 'error',
            'message' => $message,
            'data' => $data,
        ], $statusCode);
    }

    /**
     * POST /api/login
     * Autentikasi pengguna menggunakan email & password (bcrypt) dan mengembalikan token Sanctum.
     */
    public function login(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        if ($validator->fails()) {
            return $this->jsonResponse(
                false,
                'Data login tidak valid.',
                ['errors' => $validator->errors()],
                422
            );
        }

        $user = User::where('email', $request->input('email'))->first();

        if (! $user || ! Hash::check($request->input('password'), $user->password)) {
            return $this->jsonResponse(
                false,
                'Email atau kata sandi yang Anda masukkan salah.',
                null,
                401
            );
        }

        $token = $user->createToken('smartlaundry-api-token')->plainTextToken;

        return $this->jsonResponse(
            true,
            'Login berhasil.',
            [
                'token' => $token,
                'token_type' => 'Bearer',
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'phone' => $user->phone,
                    'address' => $user->address,
                ],
            ],
            200
        );
    }

    /**
     * POST /api/logout
     * Menghapus token Sanctum yang sedang aktif.
     */
    public function logout(Request $request): JsonResponse
    {
        $token = $request->user()?->currentAccessToken();
        if ($token && method_exists($token, 'delete')) {
            $token->delete();
        }

        return $this->jsonResponse(
            true,
            'Logout berhasil. Token akses telah dihapus.',
            null,
            200
        );
    }

    /**
     * GET /api/packages
     * Menampilkan daftar paket laundry yang tersedia.
     */
    public function packages(): JsonResponse
    {
        $packages = Package::orderBy('price')->get();

        return $this->jsonResponse(
            true,
            'Daftar paket laundry berhasil diambil.',
            $packages,
            200
        );
    }

    /**
     * GET /api/transactions
     * Menampilkan daftar pesanan sesuai role:
     * - Kasir melihat semua transaksi
     * - Pelanggan hanya melihat transaksi miliknya
     */
    public function transactions(Request $request): JsonResponse
    {
        $user = $request->user();

        $query = Transaction::with(['customer:id,name,email,phone', 'package'])
            ->latest();

        if (! $user->isKasir()) {
            $query->where('customer_id', $user->id);
        }

        $transactions = $query->get();

        return $this->jsonResponse(
            true,
            'Daftar transaksi berhasil diambil.',
            $transactions,
            200
        );
    }

    /**
     * POST /api/transactions
     * Membuat pesanan laundry baru oleh pelanggan yang terautentikasi.
     */
    public function storeTransaction(Request $request): JsonResponse
    {
        $user = $request->user();

        if (! $user->isCustomer()) {
            return $this->jsonResponse(
                false,
                'Hanya akun pelanggan yang dapat membuat pesanan laundry baru.',
                null,
                403
            );
        }

        $isPickup = $request->boolean('is_pickup');

        $validator = Validator::make($request->all(), [
            'package_id' => ['required', 'exists:packages,id'],
            'is_pickup' => ['nullable', 'boolean'],
            'pickup_address' => $isPickup
                ? ['required', 'string', 'max:500']
                : ['nullable', 'string', 'max:500'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'package_id.required' => 'Silakan pilih paket laundry terlebih dahulu.',
            'package_id.exists' => 'Paket laundry yang dipilih tidak ditemukan.',
            'is_pickup.boolean' => 'Nilai layanan antar-jemput tidak valid.',
            'pickup_address.required' => 'Alamat penjemputan wajib diisi jika memilih layanan antar-jemput.',
            'pickup_address.max' => 'Alamat penjemputan maksimal 500 karakter.',
            'notes.max' => 'Catatan tambahan maksimal 500 karakter.',
        ]);

        if ($validator->fails()) {
            return $this->jsonResponse(
                false,
                'Data pesanan tidak valid.',
                ['errors' => $validator->errors()],
                422
            );
        }

        $validated = $validator->validated();

        $transaction = Transaction::create([
            'invoice_code' => Transaction::generateInvoiceCode(),
            'customer_id' => $user->id,
            'package_id' => $validated['package_id'],
            'weight_or_qty' => null,
            'total_price' => 0,
            'is_pickup' => $isPickup,
            'pickup_address' => $isPickup ? $validated['pickup_address'] : null,
            'notes' => $validated['notes'] ?? null,
            'status' => Transaction::STATUS_MENUNGGU,
            'payment_status' => Transaction::PAYMENT_BELUM,
        ]);

        $transaction->load(['customer:id,name,email,phone', 'package']);

        return $this->jsonResponse(
            true,
            "Pesanan laundry berhasil dibuat dengan kode nota {$transaction->invoice_code}.",
            $transaction,
            201
        );
    }
}
