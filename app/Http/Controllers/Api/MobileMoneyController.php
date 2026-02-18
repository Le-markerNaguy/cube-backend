<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Events\OrderStatusChanged;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MobileMoneyController extends Controller
{
    public function callback(Request $request)
    {
        // 🔐 1. Signature verification
        $signature = $request->header('X-Signature');

        if ($signature !== config('services.mobile_money.webhook_secret')) {
            abort(403, 'Invalid signature');
        }

        // ✅ Validation
        $request->validate([
            'reference' => 'required|string',
            'status' => 'required|string',
        ]);

        DB::beginTransaction();

        try {
            $paymentReference = $request->reference;
            $paymentStatus = strtolower($request->status);

            // 🔎 2. Find payment by reference
            $payment = Payment::where('reference', $paymentReference)
                ->with('order')
                ->first();

            if (!$payment) {
                return response()->json([
                    'success' => false,
                    'message' => 'Payment not found'
                ], 404);
            }

            $order = $payment->order;
            $oldStatus = $order->status;

            // ✅ 3. Update based on Mobile Money status
            if ($paymentStatus === 'success') {
                $payment->update([
                    'status' => 'successful',
                    'payment_date' => now(),
                ]);

                $order->update([
                    'status' => 'preparing',
                ]);

                // 🔔 Event notification
                event(new OrderStatusChanged($order, $oldStatus, 'preparing'));

                Log::info("Payment successful - Order {$order->id}");

            } elseif (in_array($paymentStatus, ['failed', 'cancelled'])) {
                $payment->update([
                    'status' => 'failed',
                ]);

                Log::warning("Payment failed - Order {$order->id}");
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Callback processed'
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error("MobileMoney callback error: " . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Internal server error'
            ], 500);
        }
    }
}
