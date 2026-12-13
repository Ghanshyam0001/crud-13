
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

    <!-- Navbar -->
    <nav class="bg-blue-600 text-white px-8 py-4 flex justify-between items-center">

        <h1 class="text-xl font-bold">Laravel Order Management</h1>

        <div class="flex items-center gap-4">

            <span>{{ Auth::user()->name }}</span>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit"
                    class="bg-red-500 hover:bg-red-600 px-5 py-2 rounded-lg">
                    Logout
                </button>
            </form>

        </div>

    </nav>

    <div class="max-w-7xl mx-auto mt-10 p-6">

        <!-- Success Message -->
        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-5">
                {{ session('success') }}
            </div>
        @endif

        <!-- Welcome Section -->
        <div class="bg-white shadow-lg rounded-xl p-8 mb-8">

            <h2 class="text-3xl font-bold text-gray-800 mb-4">
                Welcome, {{ Auth::user()->name }}!
            </h2>

            <p class="text-gray-600">
                Manage your orders from your dashboard.
            </p>

            <div class="mt-6 border-t pt-5">

                <p class="mb-3">
                    <strong>Name:</strong> {{ Auth::user()->name }}
                </p>

                <p>
                    <strong>Email:</strong> {{ Auth::user()->email }}
                </p>

            </div>

        </div>

        <!-- Order Management -->
        <h2 class="text-2xl font-bold text-gray-800 mb-5">
            Order Management
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- Add Order -->
            <div class="bg-white shadow-lg rounded-xl p-8">

                <div class="text-3xl mb-4">➕</div>

                <h3 class="text-xl font-bold mb-3">
                    Add New Order
                </h3>

                <p class="text-gray-500 mb-6">
                    Create a new order by selecting a product and entering customer details.
                </p>

                <a href="{{ route('orders.create') }}"
                    class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg">
                    Add Order
                </a>

            </div>

            <!-- View Orders -->
            <div class="bg-white shadow-lg rounded-xl p-8">

                <div class="text-3xl mb-4">📋</div>

                <h3 class="text-xl font-bold mb-3">
                    View All Orders
                </h3>

                <p class="text-gray-500 mb-6">
                    View, edit, delete and manage all your existing orders.
                </p>

                <a href="{{ route('orders.index') }}"
                    class="inline-block bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg">
                    View Orders
                </a>

            </div>

        </div>

    </div>

</body>
</html>
