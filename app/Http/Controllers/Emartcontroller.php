<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Massage;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Cart;
class Emartcontroller extends Controller
{
    public function index(){
        
        $products = Product::with(['cat', 'images'])->paginate(4);
        return view('e-commerce.pages.index', compact('products')); 
    }


    public function index2(){
        return view('e-commerce.pages.index2');
    }

    public function contact(){
        return view('e-commerce.pages.contact');
    }

    public function massage_store(Request $request){
        Massage::create($request->except('_token'));
        return "<div class='alert alert-success'>Massage Send Successfully</div>";
    }

    public function details($id){
        $product = Product::with(['cat', 'images'])->findOrFail($id);
        return view('e-commerce.pages.details', compact('product') );
    }

    public function login_form(){
        return view('e-commerce.pages.login');
    }

    public function login_check(Request $request)
    {
        $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $fieldType = filter_var($request->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'name';

        if (Auth::attempt([$fieldType => $request->login, 'password' => $request->password])) {
            $request->session()->regenerate();
            return redirect()->route('index')->with('success', 'Logged in successfully!');
        }

        return back()->withErrors([
            'login' => 'The provided credentials do not match our records.',
        ])->onlyInput('login');
    }

    public function register_form()
    {
        return view('e-commerce.pages.register');
    }

    public function register_store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:users'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        return redirect()->route('index')->with('success', 'Account registered and logged in successfully!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('index')->with('success', 'Logged out successfully!');
    }


    public function add_to_cart(Request $request)
    {
        if (!Auth::check()) {
            return "<div class='alert alert-danger'>You must be logged in to add products to the cart.</div>";
        }

        $product_id = $request->product_id;
        $user_id = Auth::id();

        $cart = Cart::where('product_id', $product_id)
            ->where('user_id', $user_id)->first();

        if ($cart) {
            $cart->increment('count');
        } else {
            Cart::create([
                'product_id' => $product_id,
                'user_id' => $user_id,
                'count' => 1,
            ]);
        }

        return "<div class='alert alert-success'>Product added to cart successfully!</div>";
    }
}