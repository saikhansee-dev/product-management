<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800">Products</h2>
            <div class="flex gap-2">
                <a href="{{ route('admin.products.export') }}"
                   class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 text-sm">
                    Export Excel
                </a>
                <a href="{{ route('admin.products.create') }}"
                   class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 text-sm">
                    Add Product
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto px-4">

        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">
                {{ session('success') }}
            </div>
        @endif

        {{-- Filter --}}
        <form method="GET" class="mb-4 flex gap-2 items-center">
            <select name="status" class="border rounded px-3 py-2 text-sm">
                <option value="">All Status</option>
                <option value="active" @selected(request('status') === 'active')>Active</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
            </select>
            <button type="submit" class="px-4 py-2 bg-gray-700 text-white rounded text-sm">Filter</button>
            <a href="{{ route('admin.products.index') }}" class="px-4 py-2 text-sm text-gray-600 underline">Clear</a>
        </form>

        {{-- Bulk delete form --}}
        <form id="bulk-form" method="POST" action="{{ route('admin.products.bulk-delete') }}">
            @csrf
            @method('DELETE')

            <div class="mb-2 flex gap-2">
                <button type="submit" onclick="return confirm('Delete selected products?')"
                        class="px-3 py-1 bg-red-600 text-white rounded text-sm hover:bg-red-700">
                    Delete Selected
                </button>
            </div>

            <div class="bg-white shadow rounded overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left"><input type="checkbox" id="select-all"></th>
                            <th class="px-4 py-3 text-left">Name</th>
                            <th class="px-4 py-3 text-left">Category</th>
                            <th class="px-4 py-3 text-left">Price</th>
                            <th class="px-4 py-3 text-left">Stock</th>
                            <th class="px-4 py-3 text-left">Status</th>
                            <th class="px-4 py-3 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($products as $product)
                            <tr>
                                <td class="px-4 py-3">
                                    <input type="checkbox" name="ids[]" value="{{ $product->id }}">
                                </td>
                                <td class="px-4 py-3 font-medium">{{ $product->name }}</td>
                                <td class="px-4 py-3 text-gray-500">{{ $product->category->name ?? '-' }}</td>
                                <td class="px-4 py-3">${{ number_format($product->price, 2) }}</td>
                                <td class="px-4 py-3">{{ $product->stock }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 rounded text-xs font-medium
                                        {{ $product->enabled ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $product->enabled ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 flex gap-2">
                                    <a href="{{ route('admin.products.edit', $product) }}"
                                       class="text-indigo-600 hover:underline">Edit</a>
                                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                                          onsubmit="return confirm('Delete this product?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-8 text-center text-gray-400">No products found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </form>

        <div class="mt-4">
            {{ $products->links() }}
        </div>
    </div>

    <script>
        document.getElementById('select-all').addEventListener('change', function () {
            document.querySelectorAll('input[name="ids[]"]').forEach(cb => cb.checked = this.checked);
        });
    </script>
</x-app-layout>
