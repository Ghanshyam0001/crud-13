
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Order</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-6">

<div class="max-w-2xl mx-auto bg-white p-8 rounded-xl shadow">

    <h2 class="text-2xl font-bold mb-6">Edit Order</h2>

    <form action="{{ route('orders.update', $order->id) }}"
          method="POST" enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <!-- Product -->
        <div class="mb-4">
            <label class="block mb-2 font-medium">Product</label>

            <select name="product_id" class="w-full border p-3 rounded">
                <option value="">Select Product</option>

                @foreach($products as $product)
                    <option value="{{ $product->id }}"
                        {{ old('product_id', $order->product_id) == $product->id ? 'selected' : '' }}>
                        {{ $product->name }} - ₹{{ $product->price }}
                    </option>
                @endforeach
            </select>

            @error('product_id')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <!-- Quantity -->
        <div class="mb-4">
            <label class="block mb-2 font-medium">Quantity</label>

            <input type="number" name="quantity"
                value="{{ old('quantity', $order->quantity) }}"
                min="1" class="w-full border p-3 rounded">

            @error('quantity')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <!-- City -->
        <div class="mb-4">
            <label class="block mb-2 font-medium">City</label>

            <select name="city" class="w-full border p-3 rounded">
                <option value="">Select City</option>

                @foreach(['Ahmedabad', 'Gandhinagar', 'Modasa', 'Himmatnagar', 'Mehsana', 'Surat', 'Vadodara'] as $city)
                    <option value="{{ $city }}"
                        {{ old('city', $order->city) == $city ? 'selected' : '' }}>
                        {{ $city }}
                    </option>
                @endforeach
            </select>

            @error('city')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <!-- Gender -->
        <div class="mb-4">
            <label class="block mb-2 font-medium">Gender</label>

            @foreach(['Male', 'Female', 'Other'] as $gender)
                <label class="mr-5">
                    <input type="radio" name="gender"
                        value="{{ $gender }}"
                        {{ old('gender', $order->gender) == $gender ? 'checked' : '' }}>
                    {{ $gender }}
                </label>
            @endforeach

            @error('gender')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <!-- Hobbies -->
        <div class="mb-4">
            <label class="block mb-2 font-medium">Hobbies</label>

            @foreach(['Reading', 'Music', 'Sports', 'Traveling'] as $hobby)
                <label class="mr-4">
                    <input type="checkbox" name="hobbies[]"
                        value="{{ $hobby }}"
                        {{ in_array($hobby, old('hobbies', $order->hobbies ?? [])) ? 'checked' : '' }}>
                    {{ $hobby }}
                </label>
            @endforeach

            @error('hobbies')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <!-- Image -->
        <div class="mb-4">
            <label class="block mb-2 font-medium">Current Image</label>

            @if($order->image)
                <img src="{{ asset('storage/'.$order->image) }}"
                    class="w-24 h-24 object-cover rounded mb-3">
            @endif

            <input type="file" name="image"
                accept="image/*" class="w-full border p-3 rounded">

            <p class="text-gray-500 text-sm mt-1">
                Leave empty to keep the current image.
            </p>

            @error('image')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit"
            class="bg-blue-600 text-white px-6 py-3 rounded-lg">
            Update Order
        </button>

        <a href="{{ route('orders.index') }}"
            class="bg-gray-500 text-white px-6 py-3 rounded-lg">
            Back
        </a>

    </form>

</div>

</body>
</html>
