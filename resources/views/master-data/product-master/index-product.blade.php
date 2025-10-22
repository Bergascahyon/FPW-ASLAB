<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="container p-4 mx-auto">
        <div class="overflow-x-auto">

            {{-- ✅ ALERT SUCCESS / ERROR --}}
            @if (session('success'))
                <div class="mb-4 rounded-lg bg-green-50 p-4 text-green-600 shadow">
                    {{ session('success') }}
                </div>
                <script>alert("{{ session('success') }}");</script>
            @endif

            @if (session('error'))
                <div class="mb-4 rounded-lg bg-red-50 p-4 text-red-600 shadow">
                    {{ session('error') }}
                </div>
                <script>alert("{{ session('error') }}");</script>
            @endif

            {{-- ✅ FORM CARI PRODUK --}}
            <form method="GET" action="{{ route('product-index') }}" class="mb-4 flex items-center">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk..."
                    class="w-1/4 rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                <button type="submit"
                    class="ml-2 rounded-lg bg-green-500 px-4 py-2 text-white shadow-lg hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500">
                    Cari
                </button>
            </form>

            {{-- ✅ TOMBOL TAMBAH PRODUK --}}
            <a href="{{ route('product-create') }}">
                <button
                    class="px-6 py-3 text-white bg-green-500 border border-green-500 rounded-lg shadow-lg hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500">
                    Add Product Data
                </button>
            </a>

            {{-- ✅ TABEL DATA PRODUK --}}
            <table class="min-w-full mt-4 border border-collapse border-gray-200">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="px-4 py-2 text-left text-gray-600 border border-gray-200">ID</th>

                        {{-- 🔽 Tambahkan link sorting dengan panah dinamis --}}
                        @php
                            $currentSort = request('sort');
                            $currentOrder = request('order', 'asc');
                            function sortArrow($field, $currentSort, $currentOrder) {
                                if ($field === $currentSort) {
                                    return $currentOrder === 'asc' ? '↑' : '↓';
                                }
                                return '';
                            }
                        @endphp

                        <th class="px-4 py-2 text-left text-gray-600 border border-gray-200">
                            <a href="{{ route('product-index', ['sort' => 'product_name', 'order' => ($currentSort === 'product_name' && $currentOrder === 'asc') ? 'desc' : 'asc']) }}">
                                Product Name {!! sortArrow('product_name', $currentSort, $currentOrder) !!}
                            </a>
                        </th>

                        <th class="px-4 py-2 text-left text-gray-600 border border-gray-200">
                            <a href="{{ route('product-index', ['sort' => 'unit', 'order' => ($currentSort === 'unit' && $currentOrder === 'asc') ? 'desc' : 'asc']) }}">
                                Unit {!! sortArrow('unit', $currentSort, $currentOrder) !!}
                            </a>
                        </th>

                        <th class="px-4 py-2 text-left text-gray-600 border border-gray-200">
                            <a href="{{ route('product-index', ['sort' => 'type', 'order' => ($currentSort === 'type' && $currentOrder === 'asc') ? 'desc' : 'asc']) }}">
                                Type {!! sortArrow('type', $currentSort, $currentOrder) !!}
                            </a>
                        </th>

                        <th class="px-4 py-2 text-left text-gray-600 border border-gray-200">
                            <a href="{{ route('product-index', ['sort' => 'information', 'order' => ($currentSort === 'information' && $currentOrder === 'asc') ? 'desc' : 'asc']) }}">
                                Information {!! sortArrow('information', $currentSort, $currentOrder) !!}
                            </a>
                        </th>

                        <th class="px-4 py-2 text-left text-gray-600 border border-gray-200">
                            <a href="{{ route('product-index', ['sort' => 'qty', 'order' => ($currentSort === 'qty' && $currentOrder === 'asc') ? 'desc' : 'asc']) }}">
                                Qty {!! sortArrow('qty', $currentSort, $currentOrder) !!}
                            </a>
                        </th>

                        <th class="px-4 py-2 text-left text-gray-600 border border-gray-200">
                            <a href="{{ route('product-index', ['sort' => 'producer', 'order' => ($currentSort === 'producer' && $currentOrder === 'asc') ? 'desc' : 'asc']) }}">
                                Producer {!! sortArrow('producer', $currentSort, $currentOrder) !!}
                            </a>
                        </th>

                        <th class="px-4 py-2 text-left text-gray-600 border border-gray-200">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($data as $item)
                        <tr class="bg-white">
                            <td class="px-4 py-2 border border-gray-200">{{ $item->id }}</td>
                            <td class="px-4 py-2 border border-gray-200 hover:text-blue-500 hover:underline">
                                <a href="{{ route('product-detail', $item->id) }}">
                                    {{ $item->product_name }}
                                </a>
                            </td>
                            <td class="px-4 py-2 border border-gray-200">{{ $item->unit }}</td>
                            <td class="px-4 py-2 border border-gray-200">{{ $item->type }}</td>
                            <td class="px-4 py-2 border border-gray-200">{{ $item->information }}</td>
                            <td class="px-4 py-2 border border-gray-200">{{ $item->qty }}</td>
                            <td class="px-4 py-2 border border-gray-200">{{ $item->producer }}</td>
                            <td class="px-4 py-2 border border-gray-200">
                                <a href="{{ route('product-edit', $item->id) }}"
                                   class="px-2 text-blue-600 hover:text-blue-800">Edit</a>
                                <button class="px-2 text-red-600 hover:text-red-800"
                                        onclick="confirmDelete('{{ route('product-delete', $item->id) }}')">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-4 text-center text-red-600 font-bold">
                                Products not found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- ✅ Pagination --}}
            <div class="mt-4">
                {{ $data->appends(['search' => request('search'), 'sort' => request('sort'), 'order' => request('order')])->links() }}
            </div>
        </div>
    </div>

    {{-- ✅ KONFIRMASI HAPUS --}}
    <script>
        function confirmDelete(deleteUrl) {
            if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                let form = document.createElement('form');
                form.method = 'POST';
                form.action = deleteUrl;

                // CSRF Token
                let csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = '{{ csrf_token() }}';
                form.appendChild(csrfInput);

                // DELETE Method
                let methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                methodInput.value = 'DELETE';
                form.appendChild(methodInput);

                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</x-app-layout>
