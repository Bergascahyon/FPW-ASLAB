<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Product') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="max-w-xl">

                    <!-- ✅ Pesan sukses -->
                    <x-auth-session-status class="mb-4" :status="session('success')" />

                    <!-- ✅ Pesan error validasi -->
                    @if ($errors->any())
                        <div class="mb-5 text-sm text-red-600">
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <!-- ✅ Form Edit Produk -->
                    <form action="{{ route('product-update', $product->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="block font-semibold text-gray-700 dark:text-gray-300">Product Name</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}"
                                class="w-full border-gray-300 rounded-md shadow-sm mt-1">
                        </div>

                        <div class="mb-3">
                            <label for="unit" class="block font-semibold text-gray-700 dark:text-gray-300">Unit</label>
                            <input type="text" name="unit" id="unit" value="{{ old('unit', $product->unit) }}"
                                class="w-full border-gray-300 rounded-md shadow-sm mt-1">
                        </div>

                        <div class="mb-3">
                            <label for="type" class="block font-semibold text-gray-700 dark:text-gray-300">Type</label>
                            <input type="text" name="type" id="type" value="{{ old('type', $product->type) }}"
                                class="w-full border-gray-300 rounded-md shadow-sm mt-1">
                        </div>

                        <div class="mb-3">
                            <label for="information" class="block font-semibold text-gray-700 dark:text-gray-300">Information</label>
                            <textarea name="information" id="information" rows="3"
                                class="w-full border-gray-300 rounded-md shadow-sm mt-1">{{ old('information', $product->information) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="qty" class="block font-semibold text-gray-700 dark:text-gray-300">Quantity</label>
                            <input type="number" name="qty" id="qty" value="{{ old('qty', $product->qty) }}"
                                class="w-full border-gray-300 rounded-md shadow-sm mt-1">
                        </div>

                        <div class="mb-3">
                            <label for="producer" class="block font-semibold text-gray-700 dark:text-gray-300">Producer</label>
                            <input type="text" name="producer" id="producer" value="{{ old('producer', $product->producer) }}"
                                class="w-full border-gray-300 rounded-md shadow-sm mt-1">
                        </div>

                        <div class="mt-5">
                            <button type="submit"
                                class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition">
                                Update Product
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
