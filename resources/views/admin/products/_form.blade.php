@if($errors->any())
    <div class="mb-4 p-4 bg-red-50 text-red-700 rounded text-sm">
        <ul class="list-disc list-inside space-y-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="space-y-4">
    <div>
        <label class="block text-sm font-medium text-gray-700">Name</label>
        <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}"
               class="mt-1 block w-full border rounded px-3 py-2 @error('name') border-red-500 @enderror">
        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Category</label>
        <select name="category_id"
                class="mt-1 block w-full border rounded px-3 py-2 @error('category_id') border-red-500 @enderror">
            <option value="">Select category</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ old('category_id', $product->category_id ?? '') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Description</label>
        <textarea name="description" rows="3"
                  class="mt-1 block w-full border rounded px-3 py-2">{{ old('description', $product->description ?? '') }}</textarea>
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700">Price ($)</label>
            <input type="number" name="price" step="0.01" min="0"
                   value="{{ old('price', $product->price ?? '') }}"
                   class="mt-1 block w-full border rounded px-3 py-2 @error('price') border-red-500 @enderror">
            @error('price') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Stock</label>
            <input type="number" name="stock" min="0"
                   value="{{ old('stock', $product->stock ?? 0) }}"
                   class="mt-1 block w-full border rounded px-3 py-2 @error('stock') border-red-500 @enderror">
            @error('stock') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="flex items-center gap-2">
        <input type="hidden" name="enabled" value="0">
        <input type="checkbox" name="enabled" value="1" id="enabled"
               {{ old('enabled', $product->enabled ?? true) ? 'checked' : '' }}>
        <label for="enabled" class="text-sm font-medium text-gray-700">Enabled</label>
    </div>
</div>
