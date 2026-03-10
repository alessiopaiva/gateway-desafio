<?php

namespace App\Gateways;

interface PaymentGatewayInterface
{
    /**
     * Realizar cobrança
     */
    public function charge(array $data): array;

    /**
     * Realizar reembolso
     */
    public function refund(string $transactionId): bool;
}