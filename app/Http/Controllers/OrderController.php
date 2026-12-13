<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Order;
use App\Models\Product;



class OrderController extends Controller
{   public function index()
    {
        $orders = Order::with(['user', 'product'])
            ->latest()
            ->get();

        return view('orders.index', compact('orders'));
    }

    // Show create form
    public function create()
    {
        $products = Product::all();

        return view('orders.create', compact('products'));
    }

    // Store order
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'city' => 'required',
            'gender' => 'required|in:Male,Female,Other',
            'hobbies' => 'required|array|min:1',
            'hobbies.*' => 'in:Reading,Music,Sports,Traveling',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $image = $request->file('image')->store('orders', 'public');

        Order::create([
            'user_id' => Auth::id(),
            'product_id' => $request->product_id,
            'quantity' => $request->quantity,
            'city' => $request->city,
            'gender' => $request->gender,
            'hobbies' => $request->hobbies,
            'image' => $image,
        ]);

        return redirect()->route('orders.index')
            ->with('success', 'Order created successfully!');
    }

    // Show single order
    public function show(Order $order)
    {
        $order->load(['user', 'product']);

        return view('orders.show', compact('order'));
    }

    // Show edit form
    public function edit(Order $order)
    {
        $products = Product::all();

        return view('orders.edit', compact('order', 'products'));
    }

    // Update order
    public function update(Request $request, Order $order)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'city' => 'required',
            'gender' => 'required|in:Male,Female,Other',
            'hobbies' => 'required|array|min:1',
            'hobbies.*' => 'in:Reading,Music,Sports,Traveling',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $image = $order->image;

        if ($request->hasFile('image')) {

            if ($image) {
                Storage::disk('public')->delete($image);
            }

            $image = $request->file('image')->store('orders', 'public');
        }

        $order->update([
            'product_id' => $request->product_id,
            'quantity' => $request->quantity,
            'city' => $request->city,
            'gender' => $request->gender,
            'hobbies' => $request->hobbies,
            'image' => $image,
        ]);

        return redirect()->route('orders.index')
            ->with('success', 'Order updated successfully!');
    }

    // Delete order
    public function destroy(Order $order)
    {
        if ($order->image) {
            Storage::disk('public')->delete($order->image);
        }

        $order->delete();

        return redirect()->route('orders.index')
            ->with('success', 'Order deleted successfully!');
    }
}
