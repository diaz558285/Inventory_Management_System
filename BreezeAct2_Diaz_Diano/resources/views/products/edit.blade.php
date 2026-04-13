<x-app-layout>
    <div class="max-w-xl mx-auto mt-10 bg-white p-6 rounded-lg shadow">

        <h2 class="text-xl font-bold mb-4">Edit Product</h2>

        <form action="{{ route('products.update', $product->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block font-medium">Product Name</label>
                <input type="text" name="name"
                    value="{{ $product->name }}"
                    class="w-full border rounded px-3 py-2 mt-1"
                    required>
            </div>

            <div class="mb-4">
                <label class="block font-medium">Description</label>
                <textarea name="description"
                    class="w-full border rounded px-3 py-2 mt-1">{{ $product->description }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block font-medium">Price</label>
                <input type="number" step="0.01" name="price"
                    value="{{ $product->price }}"
                    class="w-full border rounded px-3 py-2 mt-1"
                    required>
            </div>

            <div class="flex justify-between">

                <a href="{{ route('products.index') }}"
                   class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-700">
                    Back
                </a>

                <button type="submit"
                    class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-700">
                    Update Product
                </button>

            </div>

        </form>
    </div>
</x-app-layout>