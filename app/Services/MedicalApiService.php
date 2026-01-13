<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class MedicalApiService
{
    private string $baseUrl;
    private string $email;
    private string $password;

    public function __construct()
    {
        $this->baseUrl = env('API_RS_BASE_URL');
        $this->email = env('API_RS_EMAIL');
        $this->password = env('API_RS_PASSWORD');
    }

    public function getToken(): ?string
    {
        if (Cache::has('api_rs_token')) {
            return Cache::get('api_rs_token');
        }

        $response = Http::post("{$this->baseUrl}/auth", [
            'email' => $this->email,
            'password' => $this->password,
        ]);

        if ($response->successful()) {
            $data = $response->json();
            $token = $data['access_token'];
            $expiresIn = $data['expires_in'] ?? 3600;

            Cache::put('api_rs_token', $token, $expiresIn - 60);

            return $token;
        }

        return null;
    }

    public function getMedicines(): array
    {
        $token = $this->getToken();

        if (!$token) {
            return [];
        }

        $response = Http::withToken($token)->get("{$this->baseUrl}/medicines");

        if ($response->successful()) {
            return $response->json()['medicines'] ?? [];
        }

        return [];
    }

    public function getMedicinePrices(string $medicineId): array
    {
        $token = $this->getToken();

        if (!$token) {
            \Log::error('Gagal dapat token auth'); // Cek log
            return [];
        }

        $response = Http::withToken($token)->get("{$this->baseUrl}/medicines/{$medicineId}/prices");

        if ($response->successful()) {
            return $response->json()['prices'] ?? [];
        }

        // TAMBAHKAN INI UNTUK DEBUGGING
        \Log::error('Gagal ambil harga. Status: ' . $response->status());
        \Log::error('Body: ' . $response->body());

        return [];
    }
}
