<x-app-layout>
    <div class="max-w-5xl mx-auto mt-10 bg-white p-6 rounded-lg shadow">

        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold">Product List</h2>

            <a href="{{ route('products.create') }}"
               class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-700">
                + Add Product
            </a>
        </div>

        <table class="w-full border">
            <thead>
                <tr class="bg-gray-200">
                    <th class="p-2 border">ID</th>
                    <th class="p-2 border">Name</th>
                    <th class="p-2 border">Description</th>
                    <th class="p-2 border">Price</th>
                    <th class="p-2 border">Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach($products as $product)
                <tr>
                    <td class="p-2 border">{{ $product->id }}</td>
                    <td class="p-2 border">{{ $product->name }}</td>
                    <td class="p-2 border">{{ $product->description }}</td>
                    <td class="p-2 border">{{ $product->price }}</td>
                    <td class="p-2 border space-x-2">

                        <a href="{{ route('products.edit', $product->id) }}"
                           class="px-2 py-1 bg-yellow-500 text-white rounded">
                            Edit
                        </a>

                        <form action="{{ route('products.destroy', $product->id) }}"
                              method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button class="px-2 py-1 bg-red-500 text-white rounded">
                                Delete
                            </button>
                        </form>

                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

    </div>
</x-app-layout>