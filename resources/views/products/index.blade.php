
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PETORA | Pet Supplies Store</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#f8f9f4] text-gray-800 p-6 max-w-7xl mx-auto space-y-8">

    <!-- HEADER -->
    <header class="flex flex-col sm:flex-row justify-between items-center gap-4 border-b pb-5">
        <div>
            <h1 class="text-3xl font-extrabold text-[#456b50]">
                PETORA
            </h1>
            <p class="text-sm text-gray-500">
                Everything Your Pets Need, All in One Place.
            </p>
        </div>

        <span class="bg-[#e5efdf] text-[#456b50] px-4 py-2 rounded-full text-sm font-bold">
            Pet Supplies Management
        </span>
    </header>

    <!-- SUCCESS MESSAGE -->
    @if(session('success'))
        <div class="p-3 rounded-lg bg-green-100 text-green-800 text-sm font-bold">
            {{ session('success') }}
        </div>
    @endif

    <!-- PRODUCT CATEGORIES -->
    <section class="space-y-4">

        <h2 class="text-xl font-bold text-[#456b50]">
            Product Categories
        </h2>

        <div class="grid grid-cols-2 md:grid-cols-5 gap-3">

            <div class="bg-white p-4 rounded-xl border text-center shadow-sm hover:shadow-md transition">
                <div class="text-3xl mb-2">🐶</div>
                <h3 class="font-bold text-sm">Pet Food</h3>
            </div>

            <div class="bg-white p-4 rounded-xl border text-center shadow-sm hover:shadow-md transition">
                <div class="text-3xl mb-2">🧸</div>
                <h3 class="font-bold text-sm">Pet Toys</h3>
            </div>

            <div class="bg-white p-4 rounded-xl border text-center shadow-sm hover:shadow-md transition">
                <div class="text-3xl mb-2">👕</div>
                <h3 class="font-bold text-sm">Pet Clothing</h3>
            </div>

            <div class="bg-white p-4 rounded-xl border text-center shadow-sm hover:shadow-md transition">
                <div class="text-3xl mb-2">🧴</div>
                <h3 class="font-bold text-sm">Grooming Supplies</h3>
            </div>

            <div class="bg-white p-4 rounded-xl border text-center shadow-sm hover:shadow-md transition">
                <div class="text-3xl mb-2">🐾</div>
                <h3 class="font-bold text-sm">Pet Accessories</h3>
            </div>

        </div>
    </section>

    <!-- CREATE PRODUCT -->
    <section class="space-y-4">

        <div>
            <h2 class="text-xl font-bold text-[#456b50]">
                Add New Product
            </h2>

            <p class="text-sm text-gray-500">
                Upload and manage your pet supplies.
            </p>
        </div>

        <form method="POST"
              action="{{ route('products.store') }}"
              enctype="multipart/form-data"
              class="bg-white p-6 rounded-xl border shadow-sm grid sm:grid-cols-2 gap-4">

            @csrf

            <!-- PRODUCT NAME -->
            <input type="text"
                   name="name"
                   placeholder="Product Name"
                   required
                   class="border rounded-lg px-3 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-green-300">

            <!-- CATEGORY -->
            <select name="category_id"
                    required
                    class="border rounded-lg px-3 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-green-300">

                <option value="">Select Category</option>

                @foreach($categories as $category)
                    <option value="{{ $category->id }}">
                        {{ $category->name }}
                    </option>
                @endforeach

            </select>

            <!-- PRICE -->
            <input type="number"
                   step="0.01"
                   name="price"
                   placeholder="Price (₱)"
                   required
                   class="border rounded-lg px-3 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-green-300">

            <!-- STOCK -->
            <input type="number"
                   name="stock"
                   placeholder="Stock Quantity"
                   required
                   class="border rounded-lg px-3 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-green-300">

            <!-- IMAGE -->
            <input type="file"
                   name="image"
                   accept="image/*"
                   required
                   class="border rounded-lg px-3 py-3 text-sm sm:col-span-2">

            <!-- DESCRIPTION -->
            <textarea name="description"
                      placeholder="Product Description"
                      required
                      rows="3"
                      class="border rounded-lg px-3 py-3 text-sm sm:col-span-2 focus:outline-none focus:ring-2 focus:ring-green-300"></textarea>

            <!-- ADD BUTTON -->
            <button type="submit"
                    class="bg-[#527b5d] hover:bg-[#3e6549] text-white py-3 rounded-lg font-bold text-sm sm:col-span-2 transition duration-200">

                + Add Product

            </button>

        </form>
    </section>

    <!-- PRODUCT INVENTORY -->
    <section class="space-y-4">

        <div>
            <h2 class="text-xl font-bold text-[#456b50]">
                Product Inventory
            </h2>

            <p class="text-sm text-gray-500">
                View, edit, and delete your products.
            </p>
        </div>

        <div class="bg-white rounded-xl border shadow-sm overflow-x-auto">

            <table class="w-full text-left text-sm">

                <!-- TABLE HEADER -->
                <thead class="bg-[#eaf0e5] text-[#456b50] uppercase text-xs font-bold">

                    <tr>
                        <th class="p-4">Image</th>
                        <th class="p-4">Product Name</th>
                        <th class="p-4">Category</th>
                        <th class="p-4">Price</th>
                        <th class="p-4">Stock</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>

                </thead>

                <!-- TABLE BODY -->
                <tbody class="divide-y">

                    @forelse($products as $product)

                        <tr class="hover:bg-[#f8f9f4] transition">

                            <!-- PRODUCT IMAGE -->
                            <td class="p-4">
                                <img src="{{ asset('storage/' . $product->image) }}"
                                     alt="{{ $product->name }}"
                                     class="w-14 h-14 object-cover rounded-lg border">
                            </td>

                            <!-- PRODUCT NAME -->
                            <td class="p-4 font-bold">
                                {{ $product->name }}
                            </td>

                            <!-- CATEGORY -->
                            <td class="p-4">
                                {{ $product->category->name }}
                            </td>

                            <!-- PRICE -->
                            <td class="p-4 font-semibold text-[#527b5d]">
                                ₱{{ number_format($product->price, 2) }}
                            </td>

                            <!-- STOCK -->
                            <td class="p-4">
                                {{ $product->stock }}
                            </td>

                            <!-- EDIT AND DELETE BUTTONS -->
                            <td class="p-4 text-right whitespace-nowrap">

                                <div class="flex justify-end items-center gap-2">

                                    <!-- EDIT BUTTON -->
                                    <a href="{{ route('products.edit', $product) }}"
                                       class="inline-flex items-center gap-1.5 bg-[#e5efdf] text-[#456b50] px-4 py-2 rounded-lg text-xs font-bold hover:bg-[#527b5d] hover:text-white transition duration-200">

                                        ✏️ Edit

                                    </a>

                                    <!-- DELETE BUTTON -->
                                    <form method="POST"
                                          action="{{ route('products.destroy', $product) }}"
                                          onsubmit="return confirm('Are you sure you want to delete this product?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="inline-flex items-center gap-1.5 bg-red-50 text-red-600 px-4 py-2 rounded-lg text-xs font-bold hover:bg-red-600 hover:text-white transition duration-200">

                                            🗑️ Delete

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <!-- EMPTY MESSAGE -->
                        <tr>
                            <td colspan="6"
                                class="p-8 text-center text-gray-400">

                                No products uploaded yet.

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- PAGINATION -->
        <div>
            {{ $products->links() }}
        </div>

    </section>

    <!-- FOOTER -->
    <footer class="text-center border-t pt-5 text-sm text-gray-400">

        © {{ date('Y') }} PETORA. All Rights Reserved.

        <p class="mt-1">
            Made with love for your furry friends. 🐾
        </p>

    </footer>

</body>
</html>
