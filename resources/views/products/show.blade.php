
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Details | MOTO/GEAR</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: Arial, sans-serif; }
        .red-button { background: #dc2626; transition: .3s; }
        .red-button:hover { background: #b91c1c; }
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
                Product Information
            </p>

            <h2 class="text-3xl font-black mt-2">
                Product Details
            </h2>

            <p class="text-gray-500 text-sm mt-2">
                View complete information about this product.
            </p>
        </div>

        <div class="max-w-5xl bg-white rounded-xl border shadow-sm overflow-hidden">

            <div class="grid grid-cols-1 md:grid-cols-2">

                <!-- PRODUCT IMAGE -->
                <div class="bg-gray-50 p-6 flex items-center justify-center">

                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}"
                             alt="{{ $product->name }}"
                             class="w-full max-w-md h-80 object-contain rounded-xl">
                    @else
                        <div class="h-80 flex items-center justify-center text-gray-400">
                            No Product Image
                        </div>
                    @endif

                </div>

                <!-- PRODUCT INFORMATION -->
                <div class="p-7 md:p-9">

                    <span class="bg-red-50 text-red-600 px-3 py-1
                                 rounded-full text-xs font-bold uppercase">
                        {{ $product->category->name ?? 'Uncategorized' }}
                    </span>

                    <h1 class="text-3xl font-black mt-5">
                        {{ $product->name }}
                    </h1>

                    <p class="text-red-600 text-2xl font-black mt-4">
                        ₱{{ number_format($product->price, 2) }}
                    </p>

                    <div class="border-y my-6 py-5 space-y-4">

                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Product ID</span>
                            <span class="font-bold">#{{ $product->id }}</span>
                        </div>

                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Category</span>
                            <span class="font-bold">
                                {{ $product->category->name ?? 'Uncategorized' }}
                            </span>
                        </div>

                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Available Stock</span>
                            <span class="font-bold">
                                {{ $product->stock }} units
                            </span>
                        </div>

                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500">Availability</span>

                            @if($product->stock > 0)
                                <span class="text-green-600 font-bold">
                                    In Stock
                                </span>
                            @else
                                <span class="text-red-600 font-bold">
                                    Out of Stock
                                </span>
                            @endif
                        </div>

                    </div>

                    <h3 class="font-bold text-sm mb-2">
                        Product Description
                    </h3>

                    <p class="text-gray-500 text-sm leading-7">
                        {{ $product->description }}
                    </p>

                    <div class="flex flex-wrap gap-3 mt-8">

                        <a href="{{ route('products.edit', $product) }}"
                           class="red-button text-white px-6 py-3 rounded-lg
                                  text-sm font-bold">
                            Edit Product
                        </a>

                        <a href="{{ route('products.index') }}"
                           class="border px-6 py-3 rounded-lg text-sm
                                  font-bold hover:bg-gray-100">
                            Back to Products
                        </a>

                    </div>

                </div>

            </div>

        </div>

        <footer class="text-center text-gray-400 text-xs mt-10">
            © {{ date('Y') }} MOTO/GEAR Motorcycle Accessories.
        </footer>

    </main>

</div>

</body>
</html>
