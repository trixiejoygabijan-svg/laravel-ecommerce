
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Product | MOTO/GEAR</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: Arial, sans-serif; }
        .delete-button { background: #dc2626; transition: .3s; }
        .delete-button:hover { background: #b91c1c; }
    </style>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center p-5">

    <div class="w-full max-w-lg bg-white rounded-2xl border shadow-lg overflow-hidden">

        <!-- HEADER -->
        <div class="bg-[#111111] p-6 text-center">
            <h1 class="text-2xl font-black text-white tracking-widest">
                MOTO/GEAR<span class="text-red-500">.</span>
            </h1>
            <p class="text-gray-400 text-xs mt-1">
                MOTORCYCLE ACCESSORIES
            </p>
        </div>

        <!-- CONTENT -->
        <div class="p-8 text-center">

            <div class="w-16 h-16 rounded-full bg-red-50
                        flex items-center justify-center mx-auto mb-5">
                <span class="text-red-600 text-3xl">!</span>
            </div>

            <h2 class="text-2xl font-black">
                Delete Product?
            </h2>

            <p class="text-gray-500 text-sm mt-3 leading-6">
                Are you sure you want to delete this product?
                This action cannot be undone.
            </p>

            <!-- PRODUCT INFORMATION -->
            <div class="bg-gray-50 border rounded-xl p-4 mt-6 flex items-center gap-4 text-left">

                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}"
                         alt="{{ $product->name }}"
                         class="w-20 h-20 object-cover rounded-lg border">
                @else
                    <div class="w-20 h-20 bg-gray-200 rounded-lg
                                flex items-center justify-center text-xs text-gray-400">
                        No Image
                    </div>
                @endif

                <div>
                    <h3 class="font-bold text-sm">
                        {{ $product->name }}
                    </h3>

                    <p class="text-gray-500 text-xs mt-1">
                        {{ $product->category->name ?? 'Uncategorized' }}
                    </p>

                    <p class="text-red-600 font-bold text-sm mt-2">
                        ₱{{ number_format($product->price, 2) }}
                    </p>
                </div>

            </div>

            <!-- DELETE FORM -->
            <form action="{{ route('products.destroy', $product) }}"
                  method="POST"
                  class="flex flex-col sm:flex-row gap-3 mt-8">

                @csrf
                @method('DELETE')

                <a href="{{ route('products.index') }}"
                   class="flex-1 border rounded-lg py-3 text-sm
                          font-bold hover:bg-gray-100">
                    Cancel
                </a>

                <button type="submit"
                        class="delete-button flex-1 text-white
                               rounded-lg py-3 text-sm font-bold">
                    Yes, Delete Product
                </button>

            </form>

        </div>

        <div class="border-t p-4 text-center text-gray-400 text-xs">
            © {{ date('Y') }} MOTO/GEAR Motorcycle Accessories.
        </div>

    </div>

</body>
</html>
