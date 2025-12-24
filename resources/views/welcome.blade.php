<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'UMKM Store') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-gray-100" x-data="{ selectedProduct: null }">
        <div class="min-h-screen">
            <!-- Navigation -->
            <nav class="bg-white dark:bg-gray-800 border-b border-gray-100 dark:border-gray-700">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between h-16">
                        <div class="flex">
                            <div class="shrink-0 flex items-center">
                                <a href="{{ route('home') }}" class="font-bold text-2xl text-blue-600">
                                    UMKM Store
                                </a>
                            </div>
                        </div>
                        <div class="flex items-center">
                            @if (Route::has('login'))
                                <div class="space-x-4">
                                    @auth
                                        <a href="{{ route('cart.index') }}" class="text-sm text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-gray-100 mr-4">
                                            Cart ({{ auth()->user()->carts()->count() }})
                                        </a>
                                        <a href="{{ url('/dashboard') }}" class="text-sm text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-gray-100">Dashboard</a>
                                    @else
                                        <a href="{{ route('login') }}" class="text-sm text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-gray-100">Log in</a>
                                        @if (Route::has('register'))
                                            <a href="{{ route('register') }}" class="text-sm text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-gray-100">Register</a>
                                        @endif
                                    @endauth
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Hero / Search -->
            <div class="py-12 bg-blue-600 text-white text-center">
                <h1 class="text-4xl font-bold mb-4">Discover Local Products</h1>
                <p class="mb-8 text-xl">Support local UMKMs and find unique items.</p>
                
                <form action="{{ route('home') }}" method="GET" class="max-w-2xl mx-auto px-4">
                    <div class="flex gap-2">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search products, UMKMs, or categories..." class="w-full rounded-md border-0 py-3 px-4 text-gray-900 focus:ring-2 focus:ring-blue-500">
                        <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-3 px-6 rounded-md">Search</button>
                    </div>
                </form>
            </div>

            <!-- Categories -->
            <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-2xl font-bold mb-4">Categories</h2>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('home') }}" class="bg-gray-200 dark:bg-gray-700 px-4 py-2 rounded-full hover:bg-gray-300 dark:hover:bg-gray-600 {{ !request('category') ? 'bg-blue-100 text-blue-800' : '' }}">All</a>
                    @foreach($categories as $category)
                        <a href="{{ route('home', ['category' => $category->slug]) }}" class="bg-gray-200 dark:bg-gray-700 px-4 py-2 rounded-full hover:bg-gray-300 dark:hover:bg-gray-600 {{ request('category') == $category->slug ? 'bg-blue-100 text-blue-800' : '' }}">
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Products Grid -->
            <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 class="text-2xl font-bold mb-6">Latest Products</h2>
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                    @forelse($products as $product)
                        <a href="{{ route('product.show', $product) }}" class="block bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                            <div class="aspect-[4/3] bg-gray-200 dark:bg-gray-700 relative overflow-hidden flex items-center justify-center">
                                @if($product->images->count() > 0)
                                    <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" alt="{{ $product->name }}" class="max-w-full max-h-full object-contain">
                                @else
                                    <div class="flex items-center justify-center h-full text-gray-400">No Image</div>
                                @endif
                                <span class="absolute top-2 right-2 bg-white dark:bg-gray-900 px-2 py-1 text-xs font-bold rounded shadow">
                                    {{ $product->umkm?->name }}
                                </span>
                            </div>
                            <div class="p-4">
                                <h3 class="text-lg font-semibold mb-1 truncate">{{ $product->name }}</h3>
                                <p class="text-blue-600 font-bold mb-2">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                <div class="flex justify-between items-center text-sm text-gray-500">
                                    <span>Stock: {{ $product->stock }}</span>
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="col-span-full text-center py-12 text-gray-500">
                            No products found.
                        </div>
                    @endforelse
                </div>
                <div class="mt-8">
                    {{ $products->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </body>
</html>
