<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $product->name }} - {{ config('app.name', 'UMKM Store') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-gray-100">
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

            <!-- Breadcrumb -->
            <div class="bg-white dark:bg-gray-800 shadow-sm">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                    <div class="flex text-sm text-gray-500">
                        <a href="{{ route('home') }}" class="hover:text-blue-600">Home</a>
                        <span class="mx-2">/</span>
                        <span class="text-gray-900 dark:text-gray-100">{{ $product->name }}</span>
                    </div>
                </div>
            </div>

            <!-- Product Detail -->
            <div class="py-12 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg overflow-hidden">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 p-8">
                        <!-- Image Gallery -->
                        <div class="space-y-4">
                            <div class="aspect-square bg-gray-100 dark:bg-gray-700 rounded-lg overflow-hidden flex items-center justify-center border border-gray-200 dark:border-gray-600">
                                @if($product->images->count() > 0)
                                    <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" alt="{{ $product->name }}" class="max-w-full max-h-full object-contain">
                                @else
                                    <span class="text-gray-400 text-lg">No Image Available</span>
                                @endif
                            </div>
                            <!-- Thumbnails (future implementation) -->
                        </div>

                        <!-- Product Info -->
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100 mb-2">{{ $product->name }}</h1>
                            <div class="flex items-center mb-4">
                                <span class="text-gray-500 text-sm mr-2">Sold by:</span>
                                <span class="font-bold text-gray-700 dark:text-gray-300">{{ $product->umkm?->name }}</span>
                            </div>

                            <p class="text-4xl font-bold text-blue-600 mb-6">Rp {{ number_format($product->price, 0, ',', '.') }}</p>

                            <div class="mb-6">
                                <h3 class="text-sm font-bold text-gray-500 uppercase tracking-wide mb-2">Description</h3>
                                <div class="prose dark:prose-invert max-w-none text-gray-700 dark:text-gray-300 leading-relaxed">
                                    {!! nl2br(e($product->description)) !!}
                                </div>
                            </div>

                            <div class="mb-6 grid grid-cols-2 gap-4">
                                <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                                    <span class="block text-sm text-gray-500 dark:text-gray-400">Stock</span>
                                    <span class="text-xl font-bold text-gray-900 dark:text-gray-100">{{ $product->stock }} items</span>
                                </div>
                                <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                                    <span class="block text-sm text-gray-500 dark:text-gray-400">Category</span>
                                    <div class="flex flex-wrap gap-1 mt-1">
                                        @foreach($product->categories as $category)
                                            <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded dark:bg-blue-900 dark:text-blue-200">{{ $category->name }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            @if($product->umkm->bank_name && $product->umkm->bank_number)
                                <div class="bg-blue-50 dark:bg-blue-900 border-l-4 border-blue-500 p-4 mb-6">
                                    <div class="flex">
                                        <div class="ml-3">
                                            <p class="text-sm text-blue-700 dark:text-blue-200">
                                                <span class="font-bold block">Payment via Transfer:</span>
                                                {{ $product->umkm->bank_name }}: <span class="font-mono text-lg">{{ $product->umkm->bank_number }}</span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <div class="mt-8 pt-8 border-t border-gray-200 dark:border-gray-700 flex flex-col gap-4">
                                <form action="{{ route('cart.store', $product) }}" method="POST">
                                    @csrf
                                    <div class="flex items-center mb-4">
                                        <label for="quantity" class="text-gray-700 dark:text-gray-300 mr-3 font-bold">Quantity:</label>
                                        <input type="number" name="quantity" id="quantity" value="1" min="1" max="{{ $product->stock }}" class="w-20 rounded border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-center focus:ring-blue-500 focus:border-blue-500">
                                    </div>
                                    <button type="submit" class="w-full block text-center bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 px-6 rounded-lg transition-colors">
                                        Add to Cart
                                    </button>
                                </form>

                                @php
                                    $phone = $product->umkm->contact;
                                    if (str_starts_with($phone, '0')) {
                                        $phone = '62' . substr($phone, 1);
                                    }
                                @endphp
                                <a href="https://wa.me/{{ $phone }}?text=I am interested in {{ $product->name }} - {{ route('product.show', $product) }}" target="_blank" class="w-full block text-center bg-green-500 hover:bg-green-600 text-white font-bold py-4 px-6 rounded-lg transition-colors">
                                    Contact Seller via WhatsApp
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
