<x-app-layout>
    <div class="max-w-xl mx-auto mt-10 bg-white p-6 rounded-lg shadow">

        <h2 class="text-xl font-bold mb-4">Add Supplier</h2>

        <form action="{{ route('suppliers.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block font-medium">Supplier Name:</label>
                <input type="text" name="name"
                    class="w-full border rounded px-3 py-2 mt-1" required>
            </div>

            <div class="mb-4">
                <label class="block font-medium">Contact Number:</label>
                <input type="text" name="contact"
                    class="w-full border rounded px-3 py-2 mt-1" required>
            </div>

            <div class="mb-4">
                <label class="block font-medium">Address:</label>
                <input type="text" name="address"
                    class="w-full border rounded px-3 py-2 mt-1" required>
            </div>

            <div class="flex justify-between">
                <a href="{{ route('suppliers.index') }}"
                   class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-700">
                    Back
                </a>

                <button type="submit"
                    class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-700">
                    Save Supplier
                </button>
            </div>

        </form>
    </div>
</x-app-layout>