
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MOTO / GEAR | Product Manager</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .sidebar {
            background: #111111;
        }

        .red-button {
            background: #dc2626;
            transition: 0.3s;
        }

        .red-button:hover {
            background: #b91c1c;
            transform: translateY(-1px);
        }

        .product-row:hover {
            background: #fafafa;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #dc2626;
            box-shadow: 0 0 0 2px rgba(220, 38, 38, 0.1);

        html {
    scroll-behavior: smooth;
}   
        }
    </style>
</head>

<body class="bg-gray-100 text-gray-900">

<div class="min-h-screen flex flex-col md:flex-row">

    <!-- SIDEBAR -->
    <aside class="sidebar text-white w-full md:w-64 md:min-h-screen p-6">

        <div class="mb-10">
            <h1 class="text-2xl font-black tracking-widest">
                MOTO/GEAR<span class="text-red-500">.</span>
            </h1>
            <p class="text-gray-400 text-xs mt-1">
                MOTORCYCLE ACCESSORIES
            </p>
        </div>

        <p class="text-gray-500 text-xs uppercase tracking-widest mb-4">
            Main Menu
        </p>

        <nav class="space-y-2">

            <a href="{{ route('products.index') }}"
               class="flex items-center gap-3 bg-red-600 text-white px-4 py-3 rounded-lg font-semibold">
                <span>▦</span>
                Dashboard
            </a>

            <a href="#product-inventory"
               class="flex items-center gap-3 text-gray-300 hover:bg-red-600 px-4 py-3 rounded-lg transition duration-300">
                <span>▣</span>
                Products
            </a>

            <a href="#add-product"
               class="flex items-center gap-3 text-gray-300 hover:bg-gray-800 px-4 py-3 rounded-lg">
                <span>＋</span>
                Add Product
            </a>

        </nav>

        <div class="mt-12 border-t border-gray-800 pt-5">
            <p class="text-gray-500 text-xs">
                APEX E-COMMERCE
            </p>
            <p class="text-gray-400 text-xs mt-2">
                Product Management System
            </p>
        </div>

    </aside>


    <!-- MAIN CONTENT -->
<main id="dashboard" class="flex-1 p-5 md:p-8 lg:p-10">
        <!-- HEADER -->
        <header class="flex flex-col sm:flex-row sm:items-center
                      justify-between gap-4 mb-8">

            <div>
                <p class="text-red-600 text-xs font-bold tracking-widest uppercase">
                    Admin Dashboard
                </p>

                <h2 class="text-3xl font-black mt-1">
                    Product Management
                </h2>

                <p class="text-gray-500 text-sm mt-2">
                    Manage your motorcycle products and inventory.
                </p>
            </div>

            <a href="#add-product"
               class="red-button text-white px-5 py-3 rounded-lg
                      text-sm font-bold text-center shadow-md">
                + Add New Product
            </a>

        </header>


        <!-- SUCCESS MESSAGE -->
        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700
                        p-4 rounded-lg mb-6 text-sm font-semibold">
                ✓ {{ session('success') }}
            </div>
        @endif


        <!-- VALIDATION ERRORS -->
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700
                        p-4 rounded-lg mb-6 text-sm">
                <p class="font-bold mb-2">Please check the following:</p>
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        <!-- STATISTICS -->
        <section class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-8">

            <div class="bg-white border rounded-xl p-6 shadow-sm">
                <p class="text-gray-500 text-sm font-medium">
                    Total Products (Current Page)
                </p>

                <h3 class="text-3xl font-black mt-2">
                    {{ $products->total() }}
                </h3>

                <p class="text-xs text-gray-400 mt-2">
                    Products in your catalog
                </p>
            </div>

            <div class="bg-white border rounded-xl p-6 shadow-sm">
                <p class="text-gray-500 text-sm font-medium">
                    Categories
                </p>

                <h3 class="text-3xl font-black mt-2">
                    {{ $categories->count() }}
                </h3>

                <p class="text-xs text-gray-400 mt-2">
                    Available product categories
                </p>
            </div>

        </section>


        <!-- ADD PRODUCT FORM -->
        <section id="add-product"
                 class="bg-white border rounded-xl shadow-sm mb-8 overflow-hidden">

            <div class="border-b p-6">
                <h3 class="text-xl font-bold">
                    Add New Product
                </h3>

                <p class="text-sm text-gray-500 mt-1">
                    Enter the product information and upload an image.
                </p>
            </div>

            <form method="POST"
                  action="{{ route('products.store') }}"
                  enctype="multipart/form-data"
                  class="p-6">

                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <!-- PRODUCT NAME -->
                    <div>
                        <label class="block text-sm font-bold mb-2">
                            Product Name
                        </label>

                        <input type="text"
                               name="name"
                               value="{{ old('name') }}"
                               placeholder="Enter product name"
                               required
                               class="w-full border rounded-lg px-4 py-3 text-sm">
                    </div>


                    <!-- CATEGORY -->
                    <div>
                        <label class="block text-sm font-bold mb-2">
                            Category
                        </label>

                        <select name="category_id"
                                required
                                class="w-full border rounded-lg px-4 py-3 text-sm bg-white">

                            <option value="">Select Category</option>

                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach

                        </select>
                    </div>


                    <!-- PRICE -->
                    <div>
                        <label class="block text-sm font-bold mb-2">
                            Price (₱)
                        </label>

                        <input type="number"
                               name="price"
                               step="0.01"
                               min="0"
                               value="{{ old('price') }}"
                               placeholder="0.00"
                               required
                               class="w-full border rounded-lg px-4 py-3 text-sm">
                    </div>


                    <!-- STOCK -->
                    <div>
                        <label class="block text-sm font-bold mb-2">
                            Stock Quantity
                        </label>

                        <input type="number"
                               name="stock"
                               min="0"
                               value="{{ old('stock') }}"
                               placeholder="Enter stock"
                               required
                               class="w-full border rounded-lg px-4 py-3 text-sm">
                    </div>


                    <!-- DESCRIPTION -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold mb-2">
                            Product Description
                        </label>

                        <textarea name="description"
                                  rows="4"
                                  placeholder="Describe your product..."
                                  required
                                  class="w-full border rounded-lg px-4 py-3 text-sm">{{ old('description') }}</textarea>
                    </div>


                    <!-- IMAGE -->
                    <div class="md:col-span-2">

                        <label class="block text-sm font-bold mb-2">
                            Product Image
                        </label>

                        <input type="file"
                               name="image"
                               accept="image/jpeg,image/png,image/webp"
                               required
                               class="w-full border rounded-lg p-3 text-sm bg-gray-50">

                        <p class="text-xs text-gray-400 mt-2">
                            Supported formats: JPG, JPEG, PNG, WEBP. Maximum 2MB.
                        </p>

                    </div>

                </div>


                <!-- SUBMIT BUTTON -->
                <div class="flex justify-end mt-6">

                    <button type="submit"
                            class="red-button text-white px-7 py-3
                                   rounded-lg font-bold text-sm shadow-md">

                        + Upload Product

                    </button>

                </div>

            </form>

        </section>


        <!-- PRODUCT TABLE -->
        <section id="product-inventory"
         class="bg-white border rounded-xl shadow-sm overflow-hidden scroll-mt-8">

            <div class="p-6 border-b flex flex-col sm:flex-row
                        sm:items-center justify-between gap-3">

                <div>
                    <h3 class="text-xl font-bold">
                        Product Inventory
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        Manage and monitor your uploaded products.
                    </p>
                </div>

                <span class="bg-red-50 text-red-600 px-4 py-2
                             rounded-lg text-sm font-bold">
                    {{ $products->total() }} Products
                </span>

            </div>


            <!-- SEARCH -->
            <form method="GET"
                  action="{{ route('products.index') }}"
                  class="p-5 border-b flex flex-col sm:flex-row gap-3">

                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Search product name..."
                       class="flex-1 border rounded-lg px-4 py-2 text-sm">

                <select name="category"
                        class="border rounded-lg px-4 py-2 text-sm bg-white">

                    <option value="">All Categories</option>

                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach

                </select>

                <button type="submit"
                        class="bg-black hover:bg-gray-800 text-white
                               px-5 py-2 rounded-lg text-sm font-bold">
                    Search
                </button>

                <a href="{{ route('products.index') }}"
                   class="border px-5 py-2 rounded-lg text-sm text-center">
                    Reset
                </a>

            </form>


            <!-- TABLE -->
            <div class="overflow-x-auto">

                <table class="w-full text-left">

                    <thead class="bg-gray-50 text-gray-500
                                  uppercase text-xs tracking-wider">

                        <tr>
                            <th class="px-6 py-4">Product</th>
                            <th class="px-6 py-4">Category</th>
                            <th class="px-6 py-4">Price</th>
                            <th class="px-6 py-4">Stock</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>

                    </thead>


                    <tbody class="divide-y divide-gray-100">

                        @forelse($products as $product)

                            <tr class="product-row">

                                <!-- IMAGE AND NAME -->
                                <td class="px-6 py-4">

                                    <div class="flex items-center gap-3">

                                        @if($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}"
                                                 alt="{{ $product->name }}"
                                                 class="w-14 h-14 rounded-lg object-cover border"
                                                 loading="lazy">
                                        @else
                                            <div class="w-14 h-14 bg-gray-100 rounded-lg
                                                        flex items-center justify-center text-gray-400">
                                                No Image
                                            </div>
                                        @endif

                                        <div>
                                            <p class="font-bold text-sm">
                                                {{ $product->name }}
                                            </p>

                                            <p class="text-xs text-gray-400 mt-1">
                                                Product #{{ $product->id }}
                                            </p>
                                        </div>

                                    </div>

                                </td>


                                <!-- CATEGORY -->
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $product->category->name ?? 'Uncategorized' }}
                                </td>


                                <!-- PRICE -->
                                <td class="px-6 py-4 font-bold text-sm">
                                    ₱{{ number_format($product->price, 2) }}
                                </td>


                                <!-- STOCK -->
                                <td class="px-6 py-4">

                                    @if($product->stock > 0)
                                        <span class="bg-green-50 text-green-700
                                                     px-3 py-1 rounded-full text-xs font-bold">
                                            {{ $product->stock }} In Stock
                                        </span>
                                    @else
                                        <span class="bg-red-50 text-red-600
                                                     px-3 py-1 rounded-full text-xs font-bold">
                                            Out of Stock
                                        </span>
                                    @endif

                                </td>


                                <!-- ACTIONS -->
                                <td class="px-6 py-4 text-right whitespace-nowrap">

                                    <a href="{{ route('products.show', $product) }}"
                                       class="text-gray-600 hover:text-black
                                              text-sm font-bold mr-3">
                                        View
                                    </a>

                                    <a href="{{ route('products.edit', $product) }}"
                                       class="text-indigo-600 hover:text-indigo-800
                                              text-sm font-bold mr-3">
                                        Edit
                                    </a>

                                    <form method="POST"
                                          action="{{ route('products.destroy', $product) }}"
                                          class="inline"
                                          onsubmit="return confirm('Are you sure you want to delete this product?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="text-red-600 hover:text-red-800
                                                       text-sm font-bold">
                                            Delete
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5"
                                    class="p-12 text-center text-gray-400">

                                    <p class="text-lg font-bold">
                                        No Products Found
                                    </p>

                                    <p class="text-sm mt-2">
                                        Start by uploading your first product.
                                    </p>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            <!-- PAGINATION -->
            <div class="p-5 border-t">
                {{ $products->links() }}
            </div>

        </section>


        <!-- FOOTER -->
        <footer class="text-center text-gray-400 text-xs mt-10">
            © {{ date('Y') }} MOTO/GEAR Motorcycle Accessories. All Rights Reserved.
        </footer>

    </main>

</div>

</body>
</html>
