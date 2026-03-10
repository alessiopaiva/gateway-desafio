<?php

namespace App\Gateways;

use Illuminate\Support\Facades\Http;
use Exception;

class GatewayOne implements PaymentGatewayInterface
{
    private $baseUrl = 'http://localhost:3001';

    private function authenticate()
    {
        $response = Http::post($this->baseUrl . '/login', [
            "email" => "dev@betalent.tech",
            "token" => "FEC9BB078BF338F464F96B48089EB498"
        ]);

        if (!$response->successful()) {
            throw new Exception('Gateway1 authentication failed');
        }

        return $response->json()['token'];
    }

    public function charge(array $data): array
    {
        $token = $this->authenticate();

        $response = Http::withToken($token)
            ->post($this->baseUrl . '/transactions', [
                "amount" => $data['amount'],
                "name" => $data['name'],
                "email" => $data['email'],
                "cardNumber" => $data['card'],
                "cvv" => $data['cvv']
            ]);

        if (!$response->successful()) {
            throw new Exception('Gateway1 charge failed');
        }

        return $response->json();
    }

    public function refund(string $transactionId): bool
    {
        $token = $this->authenticate();

        $response = Http::withToken($token)
            ->post($this->baseUrl . "/transactions/{$transactionId}/charge_back");

        return $response->successful();
    }
}