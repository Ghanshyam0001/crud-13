<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Str;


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


        $product = Product::findOrFail($request->product_id);

        if ($product->quantity < $request->quantity) {
            return redirect()->back()->with('error', 'Insufficient product stock available!');
        }

        $image = $request->file('image');

        $imageName = Str::uuid() . '.' . $image->getClientOriginalExtension();

        $imagePath = $image->storeAs('orders', $imageName, 'public');

        Order::create([
            'user_id' => Auth::id(),
            'product_id' => $request->product_id,
            'quantity' => $request->quantity,
            'city' => $request->city,
            'gender' => $request->gender,
            'hobbies' => $request->hobbies,
            'image' => $imagePath,
        ]);
          $product->decrement('quantity', $request->quantity);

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

    // Find old and new product
    $oldProduct = Product::findOrFail($order->product_id);
    $newProduct = Product::findOrFail($request->product_id);

    // Check available stock
    $availableStock = $newProduct->quantity;

    if ($oldProduct->id == $newProduct->id) {
        $availableStock += $order->quantity;
    }

    if ($availableStock < $request->quantity) {
        return redirect()->back()->with('error', 'Insufficient product stock!');
    }

    // Product stock update
    if ($oldProduct->id == $newProduct->id) {

        $difference = $request->quantity - $order->quantity;

        if ($difference > 0) {
            $newProduct->decrement('quantity', $difference);
        } elseif ($difference < 0) {
            $newProduct->increment('quantity', abs($difference));
        }

    } else {

        $oldProduct->increment('quantity', $order->quantity);

        $newProduct->decrement('quantity', $request->quantity);
    }

    // Image update with unique name
    $image = $order->image;

    if ($request->hasFile('image')) {

        if ($image) {
            Storage::disk('public')->delete($image);
        }

        $file = $request->file('image');

        $imageName = Str::uuid() . '.' . $file->getClientOriginalExtension();

        $image = $file->storeAs('orders', $imageName, 'public');
    }

    // Update order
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
    // Find product
    $product = Product::find($order->product_id);

    // Return order quantity to product stock
    if ($product) {
        $product->increment('quantity', $order->quantity);
    }

    // Delete image
    if ($order->image) {
        Storage::disk('public')->delete($order->image);
    }

    // Delete order
    $order->delete();

    return redirect()->route('orders.index')
        ->with('success', 'Order deleted successfully!');
}
}
