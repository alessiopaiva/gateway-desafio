<?php

namespace App\Services;

use App\Models\Transaction;
use Exception;

class PaymentService
{
    private $gatewayManager;

    public function __construct()
    {
        $this->gatewayManager = new GatewayManager();
    }

    /**
     * Processar pagamento
     */
    public function process(array $data)
    {
        $gateways = $this->gatewayManager->getActiveGateways();

        foreach ($gateways as $gateway) {

            try {

                $response = $gateway->charge($data);

                $transaction = Transaction::create([
                    'client' => $data['email'],
                    'gateway' => class_basename($gateway),
                    'external_id' => $response['id'] ?? null,
                    'status' => 'paid',
                    'amount' => $data['amount'],
                    'card_last_numbers' => substr($data['card'], -4)
                ]);

                return $transaction;

            } catch (Exception $e) {

                // tenta próximo gateway
                continue;

            }
        }

        throw new Exception('All gateways failed');
    }

    /**
     * Reembolso
     */
    public function refund(Transaction $transaction)
    {
        $gateways = $this->gatewayManager->getActiveGateways();

        foreach ($gateways as $gateway) {

            if (class_basename($gateway) == $transaction->gateway) {

                $success = $gateway->refund($transaction->external_id);

                if (!$success) {
                    throw new Exception("Refund failed");
                }

                return true;
            }
        }

        throw new Exception("Gateway not found for refund");
    }
}