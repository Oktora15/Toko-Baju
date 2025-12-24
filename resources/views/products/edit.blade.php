<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Product') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <div class="mb-4">
                                    <label for="name" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Product Name</label>
                                    <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700 dark:text-white dark:border-gray-600" required>
                                    @error('name') <p class="text-red-500 text-xs italic">{{ $message }}</p> @enderror
                                </div>
                                <div class="mb-4">
                                    <label for="price" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Price (Rp)</label>
                                    <input type="number" name="price" id="price" value="{{ old('price', $product->price) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700 dark:text-white dark:border-gray-600" required>
                                    @error('price') <p class="text-red-500 text-xs italic">{{ $message }}</p> @enderror
                                </div>
                                <div class="mb-4">
                                    <label for="stock" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Stock</label>
                                    <input type="number" name="stock" id="stock" value="{{ old('stock', $product->stock) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700 dark:text-white dark:border-gray-600" required>
                                    @error('stock') <p class="text-red-500 text-xs italic">{{ $message }}</p> @enderror
                                </div>
                            </div>
                            <div>
                                <div class="mb-4">
                                    <label class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Categories</label>
                                    <div class="flex flex-wrap gap-2">
                                        @foreach($categories as $category)
                                            <label class="inline-flex items-center">
                                                <input type="checkbox" name="categories[]" value="{{ $category->id }}" class="form-checkbox h-5 w-5 text-blue-600" 
                                                {{ $product->categories->contains($category->id) ? 'checked' : '' }}>
                                                <span class="ml-2 text-gray-700 dark:text-gray-300">{{ $category->name }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                    @error('categories') <p class="text-red-500 text-xs italic">{{ $message }}</p> @enderror
                                </div>
                                <div class="mb-4">
                                    <label for="image" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Product Image (Leave blank to keep current)</label>
                                    @if($product->images->count() > 0)
                                        <div class="mb-2">
                                            <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" class="h-20 w-20 object-cover rounded">
                                        </div>
                                    @endif
                                    <input type="file" name="image" id="image" class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400">
                                    @error('image') <p class="text-red-500 text-xs italic">{{ $message }}</p> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label for="description" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Description</label>
                            <textarea name="description" id="description" rows="4" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700 dark:text-white dark:border-gray-600" required>{{ old('description', $product->description) }}</textarea>
                            @error('description') <p class="text-red-500 text-xs italic">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex items-center justify-between">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Update Product
                            </button>
                            <a href="{{ route('products.index') }}" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
