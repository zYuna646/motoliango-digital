<div class="space-y-4">
    <x-form-input 
        type="text"
        name="name"
        label="Nama Kategori"
        value="{{ old('name', $educationCategory->name ?? '') }}"
        required="true"
    />

    <div class="mb-4">
        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">
            Deskripsi
        </label>
        <textarea 
            id="description" 
            name="description" 
            rows="4" 
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-tickle-me-pink-400 focus:border-tickle-me-pink-400"
        >{{ old('description', $educationCategory->description ?? '') }}</textarea>
        @error('description')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>