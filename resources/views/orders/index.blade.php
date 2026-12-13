
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

    <!-- Navbar -->
    <nav class="bg-blue-700 text-white p-5 flex justify-between">
        <h1 class="text-xl font-bold">Order Dashboard</h1>

        <div class="flex items-center gap-4">
            <span>{{ Auth::user()->name }}</span>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="bg-red-500 px-4 py-2 rounded">
                    Logout
                </button>
            </form>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto p-6">

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-5">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold">All Orders</h2>

            <a href="{{ route('orders.create') }}"
                class="bg-blue-600 text-white px-5 py-3 rounded-lg">
                + Add Order
            </a>
        </div>

        <div class="bg-white rounded-xl shadow overflow-x-auto">

            <table class="w-full text-left">

                <thead class="bg-gray-200">
                    <tr>
                        <th class="p-4">ID</th>
                        <th class="p-4">User</th>
                        <th class="p-4">Product</th>
                        <th class="p-4">Quantity</th>
                        <th class="p-4">City</th>
                        <th class="p-4">Gender</th>
                        <th class="p-4">Hobbies</th>
                        <th class="p-4">Image</th>
                        <th class="p-4">Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($orders as $order)
                        <tr class="border-b">

                            <td class="p-4">{{ $order->id }}</td>

                            <td class="p-4">
                                {{ $order->user->name }}
                            </td>

                            <td class="p-4">
                                {{ $order->product->name }}
                            </td>

                            <td class="p-4">
                                {{ $order->quantity }}
                            </td>

                            <td class="p-4">
                                {{ $order->city }}
                            </td>

                            <td class="p-4">
                                {{ $order->gender }}
                            </td>

                            <td class="p-4">
                                {{ implode(', ', $order->hobbies ?? []) }}
                            </td>

                            <td class="p-4">
                                @if($order->image)
                                    <img src="{{ asset('storage/'.$order->image) }}"
                                        class="w-12 h-12 object-cover rounded">
                                @endif
                            </td>

                            <td class="p-4">
                                <div class="flex gap-2">

                                    <a href="{{ route('orders.show', $order->id) }}"
                                        class="bg-green-500 text-white px-3 py-2 rounded">
                                        View
                                    </a>

                                    <a href="{{ route('orders.edit', $order->id) }}"
                                        class="bg-yellow-500 text-white px-3 py-2 rounded">
                                        Edit
                                    </a>

                                    <form action="{{ route('orders.destroy', $order->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="bg-red-500 text-white px-3 py-2 rounded">
                                            Delete
                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="text-center p-6 text-gray-500">
                                No orders found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</body>
</html>
