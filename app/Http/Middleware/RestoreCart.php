<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Surfsidemedia\Shoppingcart\Facades\Cart;

class RestoreCart
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Jika user login, restore cart & wishlist dari database
        if (Auth::check() && !session()->has('cart_restored')) {

            // Restore CART
            Cart::instance('cart')->restore(Auth::id());

            // Restore WISHLIST
            Cart::instance('wishlist')->restore(Auth::id());

            // Flag supaya tidak restore berulang
            session()->put('cart_restored', true);
        }

        return $next($request);
    }
}
