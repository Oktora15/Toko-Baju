<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="mb-6">
                        <h3 class="text-lg font-bold mb-4">My Products</h3>
                        <a href="{{ route('products.create') }}" class="mb-4 inline-block bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Add New Product
                        </a>
                        
                        @if($products->isEmpty())
                            <p class="text-gray-500">You haven't added any products yet.</p>
                        @else
                            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                                @foreach($products as $product)
                                    <a href="{{ route('product.show', $product) }}" class="block bg-white dark:bg-gray-700 rounded-lg shadow overflow-hidden hover:shadow-lg transition-shadow">
                                        <div class="aspect-[4/3] bg-gray-200 dark:bg-gray-600 relative overflow-hidden flex items-center justify-center">
                                            @if($product->images->count() > 0)
                                                <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" class="max-w-full max-h-full object-contain">
                                            @else
                                                <div class="flex items-center justify-center h-full text-gray-400">No Image</div>
                                            @endif
                                        </div>
                                        <div class="p-4">
                                            <h4 class="font-bold text-lg mb-1">{{ $product->name }}</h4>
                                            <p class="text-blue-600">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
