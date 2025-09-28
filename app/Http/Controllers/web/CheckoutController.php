<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckoutRequest;
use App\Models\Cart;
use App\Models\Checkout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PaymobService;

class CheckoutController extends Controller
{
    public function index()
    {
        $userId = auth()->id();
        $cart = Cart::with('products')->where('user_id', $userId)->first();

        if (!$cart || $cart->products->isEmpty()) {
            return view('web.checkout', [
                'cart' => null,
                'total' => 0
            ]);
        }

        $total = $cart->products->sum(fn($p) => $p->pivot->subTotal);

        return view('web.checkout', compact('cart', 'total'));
    }

    public function store(CheckoutRequest $request)
    {
        $userId = auth()->id();

        // إنشاء Checkout
        $checkout = Checkout::create(array_merge($request->validated(), [
            'user_id' => $userId,
            'total' => 0,
        ]));

        $cart = Cart::with('products')->where('user_id', $userId)->first();
        if (!$cart || $cart->products->isEmpty()) {
            return response()->json(['message' => 'Cart is empty.'], 422);
        }

        $total = $cart->products->sum(fn($p) => $p->pivot->subTotal);

        DB::beginTransaction();
        try {
            $checkout->update(['total' => $total]);

            foreach ($cart->products as $product) {
                if ($product->quantity < $product->pivot->quantity) {
                    DB::rollBack();
                    return response()->json([
                        'message' => "Product {$product->name_en} out of stock."
                    ], 400);
                }

                $product->decrement('quantity', $product->pivot->quantity);

                if (method_exists($checkout, 'items')) {
                    $checkout->items()->create([
                        'product_id' => $product->id,
                        'quantity'   => $product->pivot->quantity,
                        'price'      => $product->price,
                        'subtotal'   => $product->pivot->subTotal,
                    ]);
                }
            }

            DB::commit();

            // 🟢 لو الدفع كاش
            if ($request->payment === 'cash') {
                $cart->products()->detach(); // فضي العربة هنا فقط
                return response()->json([
                    'type' => 'cash',
                    'message' => __('Order placed. Pay on delivery.')
                ]);
            }

            // 🟢 لو الدفع كريدت (Paymob)
            if ($request->payment === 'credit') {
                $authToken = PaymobService::authenticate();
                $orderId = PaymobService::createOrder($authToken, $total);
                $paymentToken = PaymobService::getPaymentToken($authToken, $orderId, $total, $checkout);
                $iframeUrl = PaymobService::getIframeUrl($paymentToken);

                return response()->json([
                    'type' => 'credit',
                    'iframe_url' => $iframeUrl
                ]);
            }

            return response()->json(['message' => 'Unknown payment method.'], 400);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    /**
     * ✅ صفحة نجاح الدفع (مثلاً بعد redirect من Paymob)
     */
    public function success(Request $request)
    {
        $userId = auth()->id();
        $cart = Cart::with('products')->where('user_id', $userId)->first();

        if ($cart) {
            $cart->products()->detach(); // فضي العربة بعد نجاح الكريديت
        }

        return view('web.success');
    }

    /**
     * ✅ Webhook Paymob (يستقبل إشعار من Paymob)
     */
    public function webhook(Request $request)
    {
        // تحقق من توقيع Paymob هنا (اختياري لكن مهم)
        // لو الدفع ناجح
        if ($request->input('success') == "true") {
            $userId = Checkout::find($request->input('merchant_order_id'))->user_id ?? null;
            if ($userId) {
                $cart = Cart::with('products')->where('user_id', $userId)->first();
                if ($cart) {
                    $cart->products()->detach(); // 🟢 فضي العربة بعد تأكيد الدفع
                }
            }
        }

        return response()->json(['status' => 'ok']);
    }
}
