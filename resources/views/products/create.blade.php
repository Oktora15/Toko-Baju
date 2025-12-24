<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Add New Products') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100" x-data="productForm()">
                    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <template x-for="(product, index) in products" :key="index">
                            <div class="mb-8 border-b border-gray-200 dark:border-gray-700 pb-8">
                                <div class="flex justify-between items-center mb-4">
                                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100" x-text="`Product #` + (index + 1)"></h3>
                                    <button type="button" @click="removeProduct(index)" x-show="products.length > 1" class="text-red-500 hover:text-red-700 text-sm">
                                        Remove
                                    </button>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <div class="mb-4">
                                            <label :for="`name_${index}`" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Product Name</label>
                                            <input type="text" :name="`products[${index}][name]`" :id="`name_${index}`" x-model="product.name" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700 dark:text-white dark:border-gray-600" required>
                                        </div>
                                        <div class="mb-4">
                                            <label :for="`price_${index}`" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Price (Rp)</label>
                                            <input type="number" :name="`products[${index}][price]`" :id="`price_${index}`" x-model="product.price" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700 dark:text-white dark:border-gray-600" required>
                                        </div>
                                        <div class="mb-4">
                                            <label :for="`stock_${index}`" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Stock</label>
                                            <input type="number" :name="`products[${index}][stock]`" :id="`stock_${index}`" x-model="product.stock" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700 dark:text-white dark:border-gray-600" required>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="mb-4">
                                            <label class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Categories</label>
                                            <div class="flex flex-wrap gap-2">
                                                @foreach($categories as $category)
                                                    <label class="inline-flex items-center">
                                                        <input type="checkbox" :name="`products[${index}][categories][]`" value="{{ $category->id }}" class="form-checkbox h-5 w-5 text-blue-600">
                                                        <span class="ml-2 text-gray-700 dark:text-gray-300">{{ $category->name }}</span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        </div>
                                        <div class="mb-4">
                                            <label :for="`image_${index}`" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Product Image</label>
                                            <input type="file" :name="`products[${index}][image]`" :id="`image_${index}`" class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <label :for="`description_${index}`" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Description</label>
                                    <textarea :name="`products[${index}][description]`" :id="`description_${index}`" x-model="product.description" rows="3" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline dark:bg-gray-700 dark:text-white dark:border-gray-600" required></textarea>
                                </div>
                            </div>
                        </template>

                        <div class="flex items-center justify-between mt-6">
                            <button type="button" @click="addProduct()" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline mr-4">
                                + Add Another Product
                            </button>
                            
                            <div class="flex gap-4">
                                <a href="{{ route('products.index') }}" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 py-2 px-4">Cancel</a>
                                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                    Save All Products
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function productForm() {
            return {
                products: [{
                    name: '',
                    price: '',
                    stock: '',
                    description: ''
                }],
                addProduct() {
                    this.products.push({
                        name: '',
                        price: '',
                        stock: '',
                        description: ''
                    });
                },
                removeProduct(index) {
                    this.products.splice(index, 1);
                }
            }
        }
    </script>
</x-app-layout>
