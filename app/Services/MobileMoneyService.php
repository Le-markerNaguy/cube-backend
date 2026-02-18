<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class MobileMoneyService
{
    protected $baseUrl;
    protected $clientId;
    protected $secret;

    public function __construct()
    {
        $this->baseUrl = config('services.mobile_money.base_url');
        $this->clientId = config('services.mobile_money.client_id');
        $this->secret = config('services.mobile_money.secret');
    }

    public function initiatePayment($phone, $amount, $reference)
    {
        $response = Http::withBasicAuth($this->clientId, $this->secret)
            ->post($this->baseUrl . '/payments', [
                'phone' => $phone,
                'amount' => $amount,
                'reference' => $reference,
                'callback_url' => route('mobilemoney.callback')
            ]);

        return $response->json();
    }
}

