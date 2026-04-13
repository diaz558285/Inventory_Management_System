<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                
                   <h1 class="text-2xl font-bold mb-4">Inventory Dashboard</h1>

                  <a href="{{ route('products.index') }}"
                   class="px-6 py-3 bg-blue-500 text-white rounded-lg shadow hover:bg-blue-700 transition">
                   Products
                  </a>

                  <a href="{{ route('suppliers.index') }}"
                    class="px-6 py-3 bg-green-500 text-white rounded-lg shadow hover:bg-green-700 transition">
                    Suppliers
                  </a>

                  <a href="{{ route('stocks.index') }}"
                   class="px-6 py-3 bg-purple-500 text-white rounded-lg shadow hover:bg-purple-700 transition">
                   Stocks
                  </a>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
