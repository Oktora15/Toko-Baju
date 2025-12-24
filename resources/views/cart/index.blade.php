<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Shopping Cart') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @if($carts->isEmpty())
                        <div class="text-center py-8">
                            <p class="text-gray-500 mb-4">Your cart is empty.</p>
                            <a href="{{ route('home') }}" class="inline-block bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">
                                Browse Products
                            </a>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="border-b dark:border-gray-700">
                                        <th class="py-4 px-6">Product</th>
                                        <th class="py-4 px-6">Price</th>
                                        <th class="py-4 px-6">Quantity</th>
                                        <th class="py-4 px-6">Total</th>
                                        <th class="py-4 px-6">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $grandTotal = 0; @endphp
                                    @foreach($carts as $cart)
                                        @php 
                                            $subtotal = $cart->product->price * $cart->quantity; 
                                            $grandTotal += $subtotal;
                                        @endphp
                                        <tr class="border-b dark:border-gray-700">
                                            <td class="py-4 px-6 flex items-center">
                                                @if($cart->product->images->count() > 0)
                                                    <img src="{{ asset('storage/' . $cart->product->images->first()->image_path) }}" class="w-16 h-16 object-cover rounded mr-4">
                                                @else
                                                    <div class="w-16 h-16 bg-gray-200 rounded mr-4 flex items-center justify-center text-xs text-gray-400">No Img</div>
                                                @endif
                                                <div>
                                                    <a href="{{ route('product.show', $cart->product) }}" class="font-bold hover:text-blue-500">{{ $cart->product->name }}</a>
                                                    <p class="text-xs text-gray-500">{{ $cart->product->umkm->name }}</p>
                                                </div>
                                            </td>
                                            <td class="py-4 px-6">Rp {{ number_format($cart->product->price, 0, ',', '.') }}</td>
                                            <td class="py-4 px-6">
                                                <form action="{{ route('cart.update', $cart) }}" method="POST" class="flex items-center">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="number" name="quantity" value="{{ $cart->quantity }}" min="1" class="w-16 rounded border-gray-300 dark:border-gray-700 dark:bg-gray-900 text-center text-sm p-1">
                                                    <button type="submit" class="ml-2 text-blue-500 hover:text-blue-700 text-xs">Update</button>
                                                </form>
                                            </td>
                                            <td class="py-4 px-6 font-bold">Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                                            <td class="py-4 px-6">
                                                <form action="{{ route('cart.destroy', $cart) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-500 hover:text-red-700">Remove</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="3" class="py-6 px-6 text-right font-bold text-xl">Grand Total:</td>
                                        <td class="py-6 px-6 font-bold text-xl text-blue-600">Rp {{ number_format($grandTotal, 0, ',', '.') }}</td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <div class="mt-8 flex justify-end">
                            <!-- Placeholder Checkouts -->
                            <button class="bg-gray-500 text-white font-bold py-3 px-8 rounded opacity-50 cursor-not-allowed">
                                Checkout (Coming Soon)
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
