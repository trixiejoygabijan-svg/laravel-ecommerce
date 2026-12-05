
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product | MOTO/GEAR</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: Arial, sans-serif; }
        .red-button { background: #dc2626; transition: .3s; }
        .red-button:hover { background: #b91c1c; }
        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #dc2626;
            box-shadow: 0 0 0 2px rgba(220,38,38,.1);
        }
    </style>
</head>
<body class="bg-gray-100 text-gray-900">

<div class="min-h-screen flex flex-col md:flex-row">

    <!-- SIDEBAR -->
    <aside class="bg-[#111111] text-white w-full md:w-64 md:min-h-screen p-6">
        <h1 class="text-2xl font-black tracking-widest">
            MOTO/GEAR<span class="text-red-500">.</span>
        </h1>
        <p class="text-gray-400 text-xs mt-1">MOTORCYCLE ACCESSORIES</p>

        <p class="text-gray-500 text-xs uppercase tracking-widest mt-10 mb-4">
            Main Menu
        </p>

        <nav class="space-y-2">
            <a href="{{ route('products.index') }}"
               class="block px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-800">
                ▦ Dashboard
            </a>

            <a href="{{ route('products.index') }}"
               class="block px-4 py-3 rounded-lg bg-red-600 font-bold">
                ▣ Products
            </a>
        </nav>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 p-5 md:p-10">

        <div class="mb-8">
            <p class="text-red-600 text-xs font-bold uppercase tracking-widest">
                Product Management
            </p>
            <h2 class="text-3xl font-black mt-2">Edit Product</h2>
            <p class="text-gray-500 text-sm mt-2">
                Update your product information and image.
            </p>
        </div>

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 p-4 rounded-lg mb-5">
                <ul class="list-disc pl-5 text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="max-w-4xl bg-white rounded-xl border shadow-sm overflow-hidden">

            <div class="p-6 border-b">
                <h3 class="font-bold text-lg">Product Information</h3>
                <p class="text-gray-500 text-sm mt-1">
                    Product ID: #{{ $product->id }}
                </p>
            </div>

            <form action="{{ route('products.update', $product) }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="p-6">

                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <label class="block text-sm font-bold mb-2">
                            Product Name
                        </label>
                        <input type="text" name="name"
                               value="{{ old('name', $product->name) }}"
                               required
                               class="w-full border rounded-lg px-4 py-3 text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-bold mb-2">
                            Category
                        </label>
                        <select name="category_id" required
                                class="w-full border rounded-lg px-4 py-3 text-sm bg-white">
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-bold mb-2">
                            Price (₱)
                        </label>
                        <input type="number" name="price"
                               value="{{ old('price', $product->price) }}"
                               step="0.01" min="0" required
                               class="w-full border rounded-lg px-4 py-3 text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-bold mb-2">
                            Stock Quantity
                        </label>
                        <input type="number" name="stock"
                               value="{{ old('stock', $product->stock) }}"
                               min="0" required
                               class="w-full border rounded-lg px-4 py-3 text-sm">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold mb-2">
                            Description
                        </label>
                        <textarea name="description" rows="4" required
                                  class="w-full border rounded-lg px-4 py-3 text-sm">{{ old('description', $product->description) }}</textarea>
                    </div>

                    <!-- CURRENT IMAGE -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold mb-3">
                            Current Product Image
                        </label>

                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}"
                                 alt="{{ $product->name }}"
                                 class="w-40 h-40 object-cover rounded-xl border">
                        @else
                            <p class="text-gray-400 text-sm">No image uploaded.</p>
                        @endif
                    </div>

                    <!-- NEW IMAGE -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold mb-2">
                            Replace Product Image
                        </label>

                        <input type="file" name="image"
                               accept="image/jpeg,image/png,image/webp"
                               class="w-full border rounded-lg p-3 text-sm bg-gray-50">

                        <p class="text-xs text-gray-400 mt-2">
                            Leave this empty to keep the current image.
                            JPG, PNG, WEBP. Maximum 2MB.
                        </p>
                    </div>

                </div>

                <div class="flex flex-wrap justify-end gap-3 mt-8 border-t pt-6">

                    <a href="{{ route('products.index') }}"
                       class="px-6 py-3 rounded-lg border text-sm font-bold hover:bg-gray-100">
                        Cancel
                    </a>

                    <button type="submit"
                            class="red-button text-white px-7 py-3 rounded-lg text-sm font-bold">
                        Save Changes
                    </button>

                </div>

            </form>
        </div>

        <footer class="text-center text-gray-400 text-xs mt-10">
            © {{ date('Y') }} MOTO/GEAR Motorcycle Accessories.
        </footer>

    </main>
</div>

</body>
</html>
