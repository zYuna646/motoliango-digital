<div class="space-y-4">
    <x-form-input 
        type="text"
        name="name"
        label="Nama Infografis"
        value="{{ old('name', $infografis->name ?? '') }}"
        required="true"
    />

    <div class="mb-4">
        <label for="content" class="block text-sm font-medium text-gray-700 mb-1">
            Deskripsi
        </label>
        <textarea 
            id="content" 
            name="content" 
            rows="6" 
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-tickle-me-pink-400 focus:border-tickle-me-pink-400"
        >{{ old('content', $infografis->content ?? '') }}</textarea>
        @error('content')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="file" class="block text-sm font-medium text-gray-700 mb-1">
            File Infografis
        </label>
        <input 
            type="file" 
            id="file" 
            name="file" 
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-tickle-me-pink-400 focus:border-tickle-me-pink-400"
            {{ isset($infografis) && $infografis->file ? '' : 'required' }}
        >
        <p class="mt-1 text-xs text-gray-500">Format yang didukung: JPG, PNG, PDF (Maks. 10MB)</p>
        @error('file')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
        @if(isset($infografis) && $infografis->file)
            <div class="mt-2">
                <p class="text-sm text-gray-600">Infografis saat ini: <a href="{{ asset($infografis->file) }}" target="_blank" class="text-tickle-me-pink hover:underline">Lihat Infografis</a></p>
            </div>
        @endif
    </div>
</div>
