<x-app-layout>
    <div class="max-w-5xl mx-auto mt-10 bg-white p-6 rounded-lg shadow">

        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold">Supplier List</h2>

            <!-- FIXED ROUTE -->
            <a href="{{ route('suppliers.create') }}"
               class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-700">
                + Add Supplier
            </a>
        </div>

        <table class="w-full border">
            <thead>
                <tr class="bg-gray-200">
                    <th class="p-2 border">ID</th>
                    <th class="p-2 border">Name</th>
                    <th class="p-2 border">Contact</th>
                    <th class="p-2 border">Address</th>
                </tr>
            </thead>

            <tbody>
                @foreach($suppliers as $supplier)
                <tr>
                    <td class="p-2 border">{{ $supplier->id }}</td>
                    <td class="p-2 border">{{ $supplier->name }}</td>
                    <td class="p-2 border">{{ $supplier->contact }}</td>
                    <td class="p-2 border">{{ $supplier->address }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

    </div>
</x-app-layout>