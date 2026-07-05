<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * CartController
 *
 * Session-based cart for Hudson Bros aggregate products.
 * Cart stores: [ product_slug => ['name', 'unit', 'category', 'qty'] ]
 *
 * Security:
 * - CSRF on all POST/DELETE (Laravel default)
 * - All inputs validated/cast to safe types
 * - Cart data is server-side (session), not trusted from client body
 * - Qty capped at reasonable max to prevent overflow
 */
class CartController extends Controller
{
    private const SESSION_KEY = 'hb_cart';
    private const MAX_QTY     = 9999;

    /** GET /cart */
    public function index(): View
    {
        return view('pages.cart', [
            'page' => 'cart',
            'cart' => $this->getCart(),
        ]);
    }

    /** POST /cart/add */
    public function add(Request $request): JsonResponse
    {
        $data = $request->validate([
            'slug'     => ['required', 'string', 'max:120', 'regex:/^[a-z0-9\-]+$/'],
            'name'     => ['required', 'string', 'max:200'],
            'unit'     => ['required', 'string', 'max:50'],
            'category' => ['required', 'string', 'max:60'],
            'qty'      => ['sometimes', 'integer', 'min:1', 'max:' . self::MAX_QTY],
        ]);

        $cart = $this->getCart();
        $slug = $data['slug'];
        $qty  = (int) ($data['qty'] ?? 1);

        if (isset($cart[$slug])) {
            $cart[$slug]['qty'] = min($cart[$slug]['qty'] + $qty, self::MAX_QTY);
        } else {
            $cart[$slug] = [
                'name'     => strip_tags($data['name']),
                'unit'     => strip_tags($data['unit']),
                'category' => strip_tags($data['category']),
                'qty'      => $qty,
            ];
        }

        $this->saveCart($cart);

        return response()->json([
            'success'   => true,
            'cartCount' => $this->cartCount($cart),
            'message'   => 'Added to cart',
        ]);
    }

    /** POST /cart/update */
    public function update(Request $request): JsonResponse
    {
        $data = $request->validate([
            'slug' => ['required', 'string', 'max:120', 'regex:/^[a-z0-9\-]+$/'],
            'qty'  => ['required', 'integer', 'min:0', 'max:' . self::MAX_QTY],
        ]);

        $cart = $this->getCart();
        $slug = $data['slug'];

        if ((int) $data['qty'] === 0) {
            unset($cart[$slug]);
        } elseif (isset($cart[$slug])) {
            $cart[$slug]['qty'] = (int) $data['qty'];
        }

        $this->saveCart($cart);

        return response()->json([
            'success'   => true,
            'cartCount' => $this->cartCount($cart),
        ]);
    }

    /** DELETE /cart/remove */
    public function remove(Request $request): JsonResponse
    {
        $data = $request->validate([
            'slug' => ['required', 'string', 'max:120', 'regex:/^[a-z0-9\-]+$/'],
        ]);

        $cart = $this->getCart();
        unset($cart[$data['slug']]);
        $this->saveCart($cart);

        return response()->json([
            'success'   => true,
            'cartCount' => $this->cartCount($cart),
        ]);
    }

    /** POST /cart/clear */
    public function clear(): JsonResponse
    {
        session()->forget(self::SESSION_KEY);
        return response()->json(['success' => true, 'cartCount' => 0]);
    }

    /** GET /cart/count  — for JS to poll on page load */
    public function count(): JsonResponse
    {
        return response()->json(['count' => $this->cartCount($this->getCart())]);
    }

    /** POST /cart/enquire — convert cart to contact enquiry */
    public function enquire(Request $request): RedirectResponse
    {
        $cart = $this->getCart();

        if (empty($cart)) {
            return redirect()->route('cart')->withErrors(['cart' => 'Your cart is empty.']);
        }

        $data = $request->validate([
            'name'    => ['required', 'string', 'min:2', 'max:120'],
            'email'   => ['required', 'email:rfc', 'max:254'],
            'phone'   => ['nullable', 'string', 'regex:/^[\d\s\+\(\)\-\.]{6,30}$/'],
            'company' => ['nullable', 'string', 'max:200'],
            'notes'   => ['nullable', 'string', 'max:2000'],
        ]);

        // Build message from cart
        $lines = ["Cart Enquiry — " . count($cart) . " product(s):\n"];
        foreach ($cart as $slug => $item) {
            $lines[] = "• {$item['name']} × {$item['qty']} ({$item['unit']})";
        }
        if (!empty($data['notes'])) {
            $lines[] = "\nAdditional notes:\n" . $data['notes'];
        }

        // Save to contact_inquiries
        try {
            \App\Models\ContactInquiry::create([
                'name'       => strip_tags($data['name']),
                'email'      => $data['email'],
                'phone'      => $data['phone'] ?? null,
                'company'    => strip_tags($data['company'] ?? ''),
                'subject'    => 'Bulk Aggregate Order',
                'message'    => implode("\n", $lines),
                'ip_address' => $request->ip(),
                'user_agent' => substr($request->userAgent() ?? '', 0, 500),
            ]);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Cart enquiry DB error: ' . $e->getMessage());
        }

        // Clear cart after successful enquiry
        session()->forget(self::SESSION_KEY);

        return redirect()->route('cart')
            ->with('success', 'Your enquiry has been submitted! We\'ll be in touch within 1–2 business days.');
    }

    /* ── Private helpers ─────────────────────────────────── */

    private function getCart(): array
    {
        return session(self::SESSION_KEY, []);
    }

    private function saveCart(array $cart): void
    {
        session([self::SESSION_KEY => $cart]);
    }

    private function cartCount(array $cart): int
    {
        return (int) array_sum(array_column($cart, 'qty'));
    }
}
