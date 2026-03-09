<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Prescription;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Midtrans\Config as MidtransConfig;
use Midtrans\Snap;

class OrderController extends Controller
{

    /**
     * Menampilkan halaman checkout
     */
    public function checkout(Request $request)
    {
        $cartIds = $request->cart_ids;

        if (!$cartIds) {
            return redirect()->route('keranjang');
        }

        $cartItems = Cart::with('product.category')
            ->whereIn('id', $cartIds)
            ->where('user_id', Auth::id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('keranjang');
        }

        $shippingCost = 15000;

        $subtotal = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        $total = $subtotal + $shippingCost;

        $needsPrescription = $cartItems->contains(function ($item) {
            return $item->product->requires_prescription;
        });

        $prescriptions = Prescription::where('user_id', Auth::id())
            ->where('status', 'approved')
            ->where('expired_at', '>', now())
            ->get();

        return view('user.product-checkout', compact(
            'cartItems',
            'subtotal',
            'shippingCost',
            'total',
            'needsPrescription',
            'prescriptions'
        ));
    }

    /**
     * Menyimpan order
     */
    public function placeOrder(Request $request)
    {
        $request->validate([
            'payment_method'  => 'required|in:cod,e_wallet',
            'cart_ids'        => 'required|array',
            'recipient_name'  => 'required|string|max:255',
            'recipient_phone' => 'required|string|max:20',
            'postal_code'     => 'required|string|max:10',
            'full_address'    => 'required|string',
            'prescription_id' => 'nullable|exists:prescriptions,id',
        ]);

        DB::beginTransaction();

        try {
            $cartItems = Cart::with('product')
                ->whereIn('id', $request->cart_ids)
                ->where('user_id', Auth::id())
                ->get();

            if ($cartItems->isEmpty()) {
                return redirect()->route('keranjang');
            }

            $shippingCost = 15000;

            $subtotal = $cartItems->sum(function ($item) {
                return $item->product->price * $item->quantity;
            });

            $total = $subtotal + $shippingCost;

            $needsPrescription = $cartItems->contains(function ($item) {
                return $item->product->requires_prescription;
            });

            if ($needsPrescription) {
                $status = 'waiting_prescription_validation';
            } else {
                if ($request->payment_method === 'e_wallet') {
                    $status = 'pending_payment';
                } else {
                    $status = 'processing';
                }
            }

            $order = Order::create([
                'user_id'          => Auth::id(),
                'prescription_id'  => $request->prescription_id,
                'order_number'     => 'ORD-' . strtoupper(uniqid()),
                'recipient_name'   => $request->recipient_name,
                'recipient_phone'  => $request->recipient_phone,
                'postal_code'      => $request->postal_code,
                'full_address'     => $request->full_address,
                'subtotal'         => $subtotal,
                'shipping_cost'    => $shippingCost,
                'total'            => $total,
                'payment_method'   => $request->payment_method,
                'status'           => $status,
            ]);

            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $item->product_id,
                    'quantity'   => $item->quantity,
                    'price'      => $item->product->price,
                    'subtotal'   => $item->product->price * $item->quantity,
                ]);

                $product = $item->product;
                $product->stock -= $item->quantity;
                $product->save();
            }

            Cart::whereIn('id', $request->cart_ids)->delete();

            DB::commit();

            return redirect()->route('pesanan.index')
                ->with('success', 'Pesanan berhasil dibuat');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat membuat pesanan');
        }
    }

    /**
     * Generate Midtrans Snap Token untuk e-wallet payment
     */
    public function markAsPaid(Request $request, $id)
    {
        $order = Order::with('items.product')
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        if ($order->status !== 'pending_payment' || $order->payment_method !== 'e_wallet') {
            return back()->with('error', 'Pesanan tidak memerlukan pembayaran.');
        }

        // Reuse snap token jika masih ada (hindari error "order_id sudah digunakan" dari Midtrans)
        if ($order->snap_token) {
            return redirect()->route('pesanan.pay.page', $order->id);
        }

        // Setup Midtrans
        MidtransConfig::$serverKey    = config('midtrans.server_key');
        MidtransConfig::$isProduction = config('midtrans.is_production');
        MidtransConfig::$isSanitized  = config('midtrans.is_sanitized');
        MidtransConfig::$is3ds        = config('midtrans.is_3ds');

        $user = Auth::user();

        $itemDetails = $order->items->map(function ($item) {
            return [
                'id'       => $item->product_id,
                'price'    => (int) $item->price,
                'quantity' => $item->quantity,
                'name'     => substr($item->product->name, 0, 50),
            ];
        })->toArray();

        // Tambahkan ongkir sebagai item
        $itemDetails[] = [
            'id'       => 'SHIPPING',
            'price'    => (int) $order->shipping_cost,
            'quantity' => 1,
            'name'     => 'Biaya Pengiriman',
        ];

        $params = [
            'transaction_details' => [
                'order_id'     => $order->order_number,
                'gross_amount' => (int) $order->total,
            ],
            'customer_details' => [
                'first_name' => $user->name,
                'email'      => $user->email,
                'phone'      => $order->recipient_phone,
            ],
            'item_details' => $itemDetails,
        ];

        try {
            $snapToken = Snap::getSnapToken($params);

            $order->snap_token = $snapToken;
            $order->save();

            return redirect()->route('pesanan.pay.page', $order->id);

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghubungi Midtrans: ' . $e->getMessage());
        }
    }

    /**
     * Halaman pembayaran Midtrans Snap
     */
    public function payPage($id)
    {
        $order = Order::where('user_id', Auth::id())->findOrFail($id);

        if (!$order->snap_token) {
            return redirect()->route('pesanan.index')->with('error', 'Token pembayaran tidak ditemukan.');
        }

        return view('user.payment', compact('order'));
    }

    /**
     * Callback / notification dari Midtrans (webhook)
     * Endpoint ini harus exclude dari CSRF (sudah di bootstrap/app.php)
     */
    public function midtransCallback(Request $request)
    {
        $serverKey = config('midtrans.server_key');

        MidtransConfig::$serverKey    = $serverKey;
        MidtransConfig::$isProduction = config('midtrans.is_production');

        // Ambil payload dari request body (lebih reliable daripada php://input di Laravel)
        $payload = $request->all();

        Log::info('Midtrans raw callback', $payload);

        // Verifikasi signature key
        if (!empty($payload['signature_key'])) {
            $orderId     = $payload['order_id'] ?? '';
            $statusCode  = $payload['status_code'] ?? '';
            $grossAmount = $payload['gross_amount'] ?? '';
            $expectedSig = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

            if ($payload['signature_key'] !== $expectedSig) {
                Log::warning('Midtrans invalid signature', ['order_id' => $orderId]);
                return response()->json(['message' => 'Invalid signature'], 403);
            }
        }

        $transactionStatus = $payload['transaction_status'] ?? null;
        $orderNumber       = $payload['order_id'] ?? null;
        $fraudStatus       = $payload['fraud_status'] ?? null;

        Log::info('Midtrans callback parsed', [
            'order_id' => $orderNumber,
            'status'   => $transactionStatus,
            'fraud'    => $fraudStatus,
        ]);

        if (!$orderNumber || !$transactionStatus) {
            return response()->json(['message' => 'Missing required fields'], 400);
        }

        $order = Order::where('order_number', $orderNumber)->first();

        if (!$order) {
            Log::warning('Midtrans: order not found', ['order_id' => $orderNumber]);
            return response()->json(['message' => 'Order not found'], 404);
        }

        if (in_array($order->status, ['completed', 'cancelled', 'rejected'])) {
            return response()->json(['message' => 'Order already terminal']);
        }

        if ($transactionStatus === 'capture') {
            $order->status = ($fraudStatus === 'challenge') ? 'pending_payment' : 'paid';
        } elseif ($transactionStatus === 'settlement') {
            $order->status = 'paid';
        } elseif ($transactionStatus === 'pending') {
            $order->status = 'pending_payment';
        } elseif (in_array($transactionStatus, ['cancel', 'expire'])) {
            $order->status     = 'pending_payment';
            $order->snap_token = null;
        } elseif ($transactionStatus === 'deny') {
            $order->status = 'pending_payment';
        }

        $order->save();

        Log::info('Midtrans: order updated', [
            'order_id'   => $orderNumber,
            'new_status' => $order->status,
        ]);

        return response()->json(['message' => 'OK']);
    }

    /**
     * Menampilkan semua pesanan user
     */
    public function myOrders()
    {
        $orders = Order::with('items.product')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('user.pesanan', compact('orders'));
    }

    /**
     * Detail pesanan
     */
    public function show($id)
    {
        $order = Order::with('items.product')
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        return view('user.order-detail', compact('order'));
    }

    /**
     * Cancel order oleh user
     */
    public function cancel($id)
    {
        $order = Order::with('items.product')
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        if (in_array($order->status, ['shipped', 'completed'])) {
            return back()->with('error', 'Pesanan tidak bisa dibatalkan');
        }

        foreach ($order->items as $item) {
            $product = $item->product;
            $product->stock += $item->quantity;
            $product->save();
        }

        $order->status = 'cancelled';
        $order->save();

        return back()->with('success', 'Pesanan berhasil dibatalkan');
    }

    /**
     * Konfirmasi barang diterima
     */
    public function confirmReceived($id)
    {
        $order = Order::where('user_id', Auth::id())->findOrFail($id);

        if ($order->status === 'shipped') {
            $order->status = 'completed';
            $order->save();
        }

        return back()->with('success', 'Pesanan telah selesai');
    }
}

?> 