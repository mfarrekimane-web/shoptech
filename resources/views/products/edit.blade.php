<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Modifier le produit
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow p-6">

                <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Nom du produit</label>
                        <input type="text" name="name" 
                               class="w-full border rounded py-2 px-3" 
                               value="{{ old('name', $product->name) }}">
                        @error('name') <p class="text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Description</label>
                        <textarea name="description" rows="4"
                                  class="w-full border rounded py-2 px-3">{{ old('description', $product->description) }}</textarea>
                        @error('description') <p class="text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Prix (MAD)</label>
                        <input type="number" name="price" step="0.01"
                               class="w-full border rounded py-2 px-3"
                               value="{{ old('price', $product->price) }}">
                        @error('price') <p class="text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Stock</label>
                        <input type="number" name="stock"
                               class="w-full border rounded py-2 px-3"
                               value="{{ old('stock', $product->stock) }}">
                        @error('stock') <p class="text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Image du produit</label>
                        @if($product->image)
                        <img src="{{ Storage::url($product->image) }}" 
                             class="w-32 h-32 object-cover rounded mb-2">
                        <p class="text-gray-500 text-sm mb-2">Image actuelle</p>
                        @endif
                        <input type="file" name="image" accept="image/*"
                               class="w-full border rounded py-2 px-3">
                        @error('image') <p class="text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex gap-4">
                        <button type="submit" class="bg-blue-500 text-white py-2 px-6 rounded">
                            Sauvegarder
                        </button>
                        <a href="{{ route('products.index') }}" class="bg-gray-500 text-white py-2 px-6 rounded">
                            Annuler
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>