
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Order</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-6">

<div class="max-w-2xl mx-auto bg-white p-8 rounded-xl shadow">

    <h2 class="text-2xl font-bold mb-6">Create New Order</h2>

    <form action="{{ route('orders.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <!-- Product -->
        <div class="mb-4">
            <label class="block font-medium mb-2">Select Product</label>

            <select name="product_id"
                class="w-full border p-3 rounded-lg">

                <option value="">Select Product</option>

                @foreach($products as $product)
                    <option value="{{ $product->id }}"
                        {{ old('product_id') == $product->id ? 'selected' : '' }}>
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
            <label class="block font-medium mb-2">Quantity</label>

            <input type="number" name="quantity"
                value="{{ old('quantity') }}"
                min="1"
                placeholder="Enter quantity"
                class="w-full border p-3 rounded-lg">

            @error('quantity')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <!-- City -->
        <div class="mb-4">
            <label class="block font-medium mb-2">City</label>

            <select name="city" class="w-full border p-3 rounded-lg">
                <option value="">Select City</option>

                @foreach(['Ahmedabad', 'Gandhinagar', 'Modasa', 'Himmatnagar', 'Mehsana', 'Surat', 'Vadodara'] as $city)
                    <option value="{{ $city }}"
                        {{ old('city') == $city ? 'selected' : '' }}>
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
            <label class="block font-medium mb-2">Gender</label>

            <div class="flex gap-6">

                @foreach(['Male', 'Female', 'Other'] as $gender)
                    <label class="flex items-center gap-2">
                        <input type="radio" name="gender"
                            value="{{ $gender }}"
                            {{ old('gender') == $gender ? 'checked' : '' }}>
                        {{ $gender }}
                    </label>
                @endforeach

            </div>

            @error('gender')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <!-- Hobbies -->
        <div class="mb-4">
            <label class="block font-medium mb-2">Hobbies</label>

            <div class="flex flex-wrap gap-5">

                @foreach(['Reading', 'Music', 'Sports', 'Traveling'] as $hobby)
                    <label class="flex items-center gap-2">
                        <input type="checkbox"
                            name="hobbies[]"
                            value="{{ $hobby }}"
                            {{ in_array($hobby, old('hobbies', [])) ? 'checked' : '' }}>
                        {{ $hobby }}
                    </label>
                @endforeach

            </div>

            @error('hobbies')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror

        </div>

        <!-- Image -->
        <div class="mb-6">
            <label class="block font-medium mb-2">Upload Image</label>

            <input type="file" name="image"
                accept="image/*"
                class="w-full border p-3 rounded-lg">

            @error('image')
                <p class="text-red-500 text-sm">{{ $message }}</p>
            @enderror
        </div>

        <!-- Buttons -->
        <div class="flex gap-3">

            <button type="submit"
                class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700">
                Save Order
            </button>

            <a href="{{ route('orders.index') }}"
                class="bg-gray-500 text-white px-6 py-3 rounded-lg">
                Cancel
            </a>

        </div>

    </form>

</div>

</body>
</html>
