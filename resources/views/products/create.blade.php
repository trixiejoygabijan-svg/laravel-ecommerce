
<!DOCTYPE html>
<html>
<head>
    <title>Add New Product</title>
</head>
<body>

    <h1>Add New Product</h1>

    <a href="{{ route('products.index') }}">Back to Products</a>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('products.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <label>Product Name:</label>
        <input type="text" name="name" value="{{ old('name') }}" required>

        <br><br>

        <label>Category:</label>
        <select name="category_id" required>
            <option value="">Select Category</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}">
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <br><br>

        <label>Description:</label>
        <textarea name="description" required>{{ old('description') }}</textarea>

        <br><br>

        <label>Price:</label>
        <input type="number" name="price" step="0.01" min="0" required>

        <br><br>

        <label>Stock:</label>
        <input type="number" name="stock" min="0" required>

        <br><br>

        <label>Product Image:</label>
        <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" required>

        <br><br>

        <button type="submit">Save Product</button>

    </form>

</body>
</html>
