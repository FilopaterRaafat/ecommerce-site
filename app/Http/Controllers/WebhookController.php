<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Stripe\Webhook;

class WebhookController extends Controller
{
    public function webhook(Request $request)
    {
        $payload = $request->getContent();
        $signature = $request->header('Stripe-signature');
        $webhookSecret = config('services.stripe.webhook_secret');

        try {
            $event = Webhook::constructEvent($payload, $signature, $webhookSecret);
            Log::info('Webhook recevied:', [
                'payload' => $payload,
                'signature' => $signature,
                'we$webhookSecret' => $webhookSecret,
                'event' => $event,
                'tybe' => $event->type,
                'data' => $event->data,
            ]);
        } catch (Exception $e) {
            return  response()->json([
                'error' => "webhook signature failed " . $e->getMessage()
            ], 400);
        }
        if ($event->type == 'checkout.session.completed') {
            $session = $event->data->object;

            $orderId = $session->metadata->order_id ?? null;

            if ($orderId) {
                $order = Order::find($orderId);
                if ($order) {
                    $order->update([
                        'payment_status' => 'paid',
                        'payment_payment_id' => $session->payment_intent
                    ]);
                    $order->user?->cartItems()->delete();
                }
            }
            Log::info('Webhook recevied:', [
                'payload' => $payload,
                'signature' => $signature,
                'we$webhookSecret' => $webhookSecret,
                'event' => $event,
                'tybe' => $event->type,
                'data' => $event->data,
            ]);
        }
        return  response()->json([
            'success' => "webhook success "
        ], 200);
    }
}
