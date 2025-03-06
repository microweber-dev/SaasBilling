<?php


use Illuminate\Http\Request;
use Modules\SaasBilling\Models\Stripe\SubscriptionCustomer;



Route::post(
    'billing/stripe/webhook',
    '\Modules\SaasBilling\Http\Controllers\WebhookController@handleWebhook'
)->name('billing.webhook.stripe');

