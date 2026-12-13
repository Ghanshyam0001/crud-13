
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Details</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-6">

<div class="max-w-xl mx-auto bg-white p-8 rounded-xl shadow">

    <h2 class="text-2xl font-bold mb-6">Order Details</h2>

    @if($order->image)
        <img src="{{ asset('storage/'.$order->image) }}"
            class="w-40 h-40 object-cover rounded-lg mb-5">
    @endif

    <div class="space-y-4">

        <p><strong>Order ID:</strong> {{ $order->id }}</p>

        <p><strong>User:</strong> {{ $order->user->name }}</p>

        <p><strong>Email:</strong> {{ $order->user->email }}</p>

        <p><strong>Product:</strong> {{ $order->product->name }}</p>

        <p><strong>Price:</strong> ₹{{ $order->product->price }}</p>

        <p><strong>Quantity:</strong> {{ $order->quantity }}</p>

        <p><strong>Total:</strong>
            ₹{{ $order->product->price * $order->quantity }}
        </p>

        <p><strong>City:</strong> {{ $order->city }}</p>

        <p><strong>Gender:</strong> {{ $order->gender }}</p>

        <p><strong>Hobbies:</strong>
            {{ implode(', ', $order->hobbies ?? []) }}
        </p>

    </div>

    <a href="{{ route('orders.index') }}"
        class="inline-block bg-blue-600 text-white px-5 py-3 rounded-lg mt-6">
        Back to Dashboard
    </a>

</div>

</body>
</html>
