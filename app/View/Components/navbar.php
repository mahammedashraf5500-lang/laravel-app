<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;

class navbar extends Component
{
    /**
     * Create a new component instance.
     */
    public $cart;
    public function __construct()
    {
        if (Auth::check()) {
            $user_id = Auth::user()->id;
            $this->cart = Cart::where('user_id', $user_id)->with('product.images', 'product.cat')->get();
        } else {
            $this->cart = collect();
        }
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.navbar');
    }
}
