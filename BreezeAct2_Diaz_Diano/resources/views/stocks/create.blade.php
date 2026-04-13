<x-app-layout>
    <div class="max-w-5xl mx-auto mt-10 bg-white p-6 rounded-lg shadow">

        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold">Stock List</h2>

            <a href="{{ route('stocks.create') }}"
               class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-700">
                + Add Stock
            </a>
        </div>

        <table class="w-full border">
            <thead>
                <tr class="bg-gray-200">
                    <th class="p-2 border">ID</th>
                    <th class="p-2 border">Product</th>
                    <th class="p-2 border">Supplier</th>
                    <th class="p-2 border">Quantity</th>
                </tr>
            </thead>

            <tbody>
                @foreach($stocks as $stock)
                <tr>
                    <td class="p-2 border">{{ $stock->id }}</td>

                    <!-- SAFE RELATION CHECK -->
                    <td class="p-2 border">
                        {{ $stock->product->name ?? 'No Product' }}
                    </td>

                    <td class="p-2 border">
                        {{ $stock->supplier->name ?? 'No Supplier' }}
                    </td>

                    <td class="p-2 border">
                        {{ $stock->quantity }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

    </div>
</x-app-layout>