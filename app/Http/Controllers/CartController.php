<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    //
    public function addToCart($productId){
    //add to cart logic here

    $product = Product::findOrFail($productId);
   
    if ($product->stock <= 0) {
        return redirect()->back()->with('error', 'Product is out of stock.');
    }

    $cart = Cart::where('product_id', $productId)->where('session_id', session()->getId() )->first();

        // If the product is already in the cart, update the quantity
        if ($cart) {    
            $cart->quantity += 1;
            $cart->save();
              return redirect()->back()->with('success', 'Product quantity updated.');
        }else{
            Cart::create([
                'session_id' => session()->getId(),
                'product_id' => $productId,
                'quantity' => 1,
                'price' => $product->price,
            ]);
              return redirect()->back()->with('success', 'Product added to cart successfully.');
        }
    }

}
