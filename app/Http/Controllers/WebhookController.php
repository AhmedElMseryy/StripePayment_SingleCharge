<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Laravel\Cashier\Http\Controllers\WebhookController as CashiersWebhookController;

class WebhookController extends CashiersWebhookController
{
    public function handleChargeSucceeded(array $payload)
    {
        Log::info('hello from my webhook controller');
    }
}
