<div class="space-y-4">
    <x-form-input 
        type="text"
        name="name"
        label="Nama Edukasi"
        value="{{ old('name', $edukasi->name ?? '') }}"
        required="true"
    />
    
    <div class="mb-4">
        <label for="education_category_id" class="block text-sm font-medium text-gray-700 mb-1">
            Kategori
        </label>
        <select 
            id="education_category_id" 
            name="education_category_id" 
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-tickle-me-pink-400 focus:border-tickle-me-pink-400"
            required
        >
            <option value="">Pilih Kategori</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ old('education_category_id', $edukasi->education_category_id ?? '') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('education_category_id')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="mb-4">
        <label for="content" class="block text-sm font-medium text-gray-700 mb-1">
            Konten
        </label>
        <textarea 
            id="content" 
            name="content" 
            rows="6" 
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-tickle-me-pink-400 focus:border-tickle-me-pink-400"
            required
        >{{ old('content', $edukasi->content ?? '') }}</textarea>
        @error('content')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
    
    <div class="mb-4">
        <label for="excerpt" class="block text-sm font-medium text-gray-700 mb-1">
            Ringkasan (Opsional)
        </label>
        <textarea 
            id="excerpt" 
            name="excerpt" 
            rows="3" 
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-tickle-me-pink-400 focus:border-tickle-me-pink-400"
        >{{ old('excerpt', $edukasi->excerpt ?? '') }}</textarea>
        <p class="text-xs text-gray-500 mt-1">Jika dikosongkan, ringkasan akan dibuat otomatis dari konten.</p>
        @error('excerpt')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label for="cover" class="block text-sm font-medium text-gray-700 mb-1">
                Cover
            </label>
            <input 
                type="file" 
                id="cover" 
                name="cover" 
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-tickle-me-pink-400 focus:border-tickle-me-pink-400"
            >
            @error('cover')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
            @if(isset($edukasi) && $edukasi->cover)
                <div class="mt-2">
                    <img src="{{ asset($edukasi->cover) }}" alt="Cover" class="max-h-40 rounded-md">
                </div>
            @endif
        </div>

        <div>
            <label for="images" class="block text-sm font-medium text-gray-700 mb-1">
                Gambar (Multiple)
            </label>
            <input 
                type="file" 
                id="images" 
                name="images[]" 
                multiple
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-tickle-me-pink-400 focus:border-tickle-me-pink-400"
            >
            @error('images')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
            @if(isset($edukasi) && $edukasi->images)
                <div class="mt-2 flex flex-wrap">
                    @foreach($edukasi->images as $image)
                        <div class="mr-2 mb-2">
                            <img src="{{ asset($image) }}" alt="Image" class="h-24 w-auto rounded-md">
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>