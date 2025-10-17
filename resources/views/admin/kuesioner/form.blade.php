<div class="space-y-4">
    <x-form-input 
        type="text"
        name="name"
        label="Nama Kuesioner"
        value="{{ old('name', $kuesioner->name ?? '') }}"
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
        >{{ old('description', $kuesioner->description ?? '') }}</textarea>
        @error('description')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <hr class="my-4">
    <h5 class="font-medium text-gray-700 mb-3">Pertanyaan</h5>
    <div id="pertanyaanContainer">
        @if(isset($kuesioner) && $kuesioner->pertanyaans->count() > 0)
            @foreach($kuesioner->pertanyaans as $index => $pertanyaan)
                <div class="bg-gray-50 p-4 rounded-md mb-4 pertanyaan-card">
                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Pertanyaan <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="text" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-tickle-me-pink-400 focus:border-tickle-me-pink-400" 
                            name="pertanyaans[{{ $index }}][pertanyaan]" 
                            value="{{ $pertanyaan->pertanyaan }}" 
                            required
                        >
                        <input type="hidden" name="pertanyaans[{{ $index }}][id]" value="{{ $pertanyaan->id }}">
                        <input type="hidden" name="pertanyaans[{{ $index }}][urutan]" value="{{ $pertanyaan->urutan }}">
                    </div>
                    <div class="pilihan-container">
                        @foreach($pertanyaan->pilihanJawabans as $pIndex => $pilihan)
                            <div class="grid grid-cols-12 gap-2 mb-2">
                                <div class="col-span-8">
                                    <input 
                                        type="text" 
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-tickle-me-pink-400 focus:border-tickle-me-pink-400" 
                                        name="pertanyaans[{{ $index }}][pilihan][{{ $pIndex }}][jawaban]" 
                                        placeholder="Pilihan Jawaban" 
                                        value="{{ $pilihan->jawaban }}" 
                                        required
                                    >
                                    <input type="hidden" name="pertanyaans[{{ $index }}][pilihan][{{ $pIndex }}][id]" value="{{ $pilihan->id }}">
                                </div>
                                <div class="col-span-4">
                                    <input 
                                        type="number" 
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-tickle-me-pink-400 focus:border-tickle-me-pink-400" 
                                        name="pertanyaans[{{ $index }}][pilihan][{{ $pIndex }}][skor]" 
                                        placeholder="Skor" 
                                        value="{{ $pilihan->skor }}" 
                                        required 
                                        min="0"
                                    >
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <button type="button" class="mt-2 px-3 py-1 bg-blue-500 text-white text-sm rounded hover:bg-blue-600 tambah-pilihan">
                        <i class="fas fa-plus mr-1"></i> Tambah Pilihan
                    </button>
                </div>
            @endforeach
        @else
            <div class="bg-gray-50 p-4 rounded-md mb-4 pertanyaan-card">
                <div class="mb-3">
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Pertanyaan <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-tickle-me-pink-400 focus:border-tickle-me-pink-400" 
                        name="pertanyaans[0][pertanyaan]" 
                        required
                    >
                    <input type="hidden" name="pertanyaans[0][urutan]" value="1">
                </div>
                <div class="pilihan-container">
                    <div class="grid grid-cols-12 gap-2 mb-2">
                        <div class="col-span-8">
                            <input 
                                type="text" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-tickle-me-pink-400 focus:border-tickle-me-pink-400" 
                                name="pertanyaans[0][pilihan][0][jawaban]" 
                                placeholder="Pilihan Jawaban" 
                                required
                            >
                        </div>
                        <div class="col-span-4">
                            <input 
                                type="number" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-tickle-me-pink-400 focus:border-tickle-me-pink-400" 
                                name="pertanyaans[0][pilihan][0][skor]" 
                                placeholder="Skor" 
                                required 
                                min="0"
                            >
                        </div>
                    </div>
                    <div class="grid grid-cols-12 gap-2 mb-2">
                        <div class="col-span-8">
                            <input 
                                type="text" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-tickle-me-pink-400 focus:border-tickle-me-pink-400" 
                                name="pertanyaans[0][pilihan][1][jawaban]" 
                                placeholder="Pilihan Jawaban" 
                                required
                            >
                        </div>
                        <div class="col-span-4">
                            <input 
                                type="number" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-tickle-me-pink-400 focus:border-tickle-me-pink-400" 
                                name="pertanyaans[0][pilihan][1][skor]" 
                                placeholder="Skor" 
                                required 
                                min="0"
                            >
                        </div>
                    </div>
                </div>
                <button type="button" class="mt-2 px-3 py-1 bg-blue-500 text-white text-sm rounded hover:bg-blue-600 tambah-pilihan">
                    <i class="fas fa-plus mr-1"></i> Tambah Pilihan
                </button>
            </div>
        @endif
    </div>
    <button type="button" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 transition-colors duration-200 mb-4" id="tambahPertanyaan">
        <i class="fas fa-plus mr-1"></i> Tambah Pertanyaan
    </button>

    <hr class="my-4">
    <h5 class="font-medium text-gray-700 mb-3">Interpretasi Hasil</h5>
    <div id="interpretasiContainer">
        @if(isset($kuesioner) && $kuesioner->interpretasiHasils->count() > 0)
            @foreach($kuesioner->interpretasiHasils as $index => $interpretasi)
                <div class="bg-gray-50 p-4 rounded-md mb-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Skor Minimal <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="number" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-tickle-me-pink-400 focus:border-tickle-me-pink-400" 
                                name="interpretasi[{{ $index }}][skor_min]" 
                                value="{{ $interpretasi->skor_min }}" 
                                required 
                                min="0"
                            >
                            <input type="hidden" name="interpretasi[{{ $index }}][id]" value="{{ $interpretasi->id }}">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Skor Maksimal <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="number" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-tickle-me-pink-400 focus:border-tickle-me-pink-400" 
                                name="interpretasi[{{ $index }}][skor_max]" 
                                value="{{ $interpretasi->skor_max }}" 
                                required 
                                min="0"
                            >
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Label <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-tickle-me-pink-400 focus:border-tickle-me-pink-400" 
                                name="interpretasi[{{ $index }}][label]" 
                                value="{{ $interpretasi->label }}" 
                                required
                            >
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Deskripsi
                        </label>
                        <textarea 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-tickle-me-pink-400 focus:border-tickle-me-pink-400" 
                            name="interpretasi[{{ $index }}][deskripsi]" 
                            rows="2"
                        >{{ $interpretasi->deskripsi }}</textarea>
                    </div>
                </div>
            @endforeach
        @else
            <div class="bg-gray-50 p-4 rounded-md mb-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Skor Minimal <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="number" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-tickle-me-pink-400 focus:border-tickle-me-pink-400" 
                            name="interpretasi[0][skor_min]" 
                            required 
                            min="0"
                        >
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Skor Maksimal <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="number" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-tickle-me-pink-400 focus:border-tickle-me-pink-400" 
                            name="interpretasi[0][skor_max]" 
                            required 
                            min="0"
                        >
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Label <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="text" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-tickle-me-pink-400 focus:border-tickle-me-pink-400" 
                            name="interpretasi[0][label]" 
                            required
                        >
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Deskripsi
                    </label>
                    <textarea 
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-tickle-me-pink-400 focus:border-tickle-me-pink-400" 
                        name="interpretasi[0][deskripsi]" 
                        rows="2"
                    ></textarea>
                </div>
            </div>
        @endif
    </div>
    <button type="button" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 transition-colors duration-200 mb-4" id="tambahInterpretasi">
        <i class="fas fa-plus mr-1"></i> Tambah Interpretasi
    </button>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Tambah pertanyaan
        document.getElementById('tambahPertanyaan').addEventListener('click', function() {
            const pertanyaanCount = document.querySelectorAll('.pertanyaan-card').length;
            const newIndex = pertanyaanCount;
            
            const newPertanyaan = `
                <div class="bg-gray-50 p-4 rounded-md mb-4 pertanyaan-card">
                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Pertanyaan <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="text" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-tickle-me-pink-400 focus:border-tickle-me-pink-400" 
                            name="pertanyaans[${newIndex}][pertanyaan]" 
                            required
                        >
                        <input type="hidden" name="pertanyaans[${newIndex}][urutan]" value="${newIndex + 1}">
                    </div>
                    <div class="pilihan-container">
                        <div class="grid grid-cols-12 gap-2 mb-2">
                            <div class="col-span-8">
                                <input 
                                    type="text" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-tickle-me-pink-400 focus:border-tickle-me-pink-400" 
                                    name="pertanyaans[${newIndex}][pilihan][0][jawaban]" 
                                    placeholder="Pilihan Jawaban" 
                                    required
                                >
                            </div>
                            <div class="col-span-4">
                                <input 
                                    type="number" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-tickle-me-pink-400 focus:border-tickle-me-pink-400" 
                                    name="pertanyaans[${newIndex}][pilihan][0][skor]" 
                                    placeholder="Skor" 
                                    required 
                                    min="0"
                                >
                            </div>
                        </div>
                        <div class="grid grid-cols-12 gap-2 mb-2">
                            <div class="col-span-8">
                                <input 
                                    type="text" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-tickle-me-pink-400 focus:border-tickle-me-pink-400" 
                                    name="pertanyaans[${newIndex}][pilihan][1][jawaban]" 
                                    placeholder="Pilihan Jawaban" 
                                    required
                                >
                            </div>
                            <div class="col-span-4">
                                <input 
                                    type="number" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-tickle-me-pink-400 focus:border-tickle-me-pink-400" 
                                    name="pertanyaans[${newIndex}][pilihan][1][skor]" 
                                    placeholder="Skor" 
                                    required 
                                    min="0"
                                >
                            </div>
                        </div>
                    </div>
                    <button type="button" class="mt-2 px-3 py-1 bg-blue-500 text-white text-sm rounded hover:bg-blue-600 tambah-pilihan">
                        <i class="fas fa-plus mr-1"></i> Tambah Pilihan
                    </button>
                </div>
            `;
            
            document.getElementById('pertanyaanContainer').insertAdjacentHTML('beforeend', newPertanyaan);
            
            // Tambahkan event listener untuk tombol tambah pilihan yang baru ditambahkan
            const newButtons = document.querySelectorAll('.tambah-pilihan');
            const lastButton = newButtons[newButtons.length - 1];
            if (lastButton) {
                lastButton.addEventListener('click', tambahPilihanHandler);
            }
        });
        
        // Tambah pilihan jawaban - handler function
        function tambahPilihanHandler(event) {
            const button = event.currentTarget;
            const pertanyaanCard = button.closest('.pertanyaan-card');
            const pilihanContainer = pertanyaanCard.querySelector('.pilihan-container');
            const pertanyaanCards = Array.from(document.querySelectorAll('.pertanyaan-card'));
            const pertanyaanIndex = pertanyaanCards.indexOf(pertanyaanCard);
            const pilihanCount = pilihanContainer.querySelectorAll('.grid').length;
            
            const newPilihan = `
                <div class="grid grid-cols-12 gap-2 mb-2">
                    <div class="col-span-8">
                        <input 
                            type="text" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-tickle-me-pink-400 focus:border-tickle-me-pink-400" 
                            name="pertanyaans[${pertanyaanIndex}][pilihan][${pilihanCount}][jawaban]" 
                            placeholder="Pilihan Jawaban" 
                            required
                        >
                    </div>
                    <div class="col-span-4">
                        <input 
                            type="number" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-tickle-me-pink-400 focus:border-tickle-me-pink-400" 
                            name="pertanyaans[${pertanyaanIndex}][pilihan][${pilihanCount}][skor]" 
                            placeholder="Skor" 
                            required 
                            min="0"
                        >
                    </div>
                </div>
            `;
            
            pilihanContainer.insertAdjacentHTML('beforeend', newPilihan);
        }
        
        // Tambahkan event listener untuk tombol tambah pilihan yang sudah ada
        document.querySelectorAll('.tambah-pilihan').forEach(button => {
            button.addEventListener('click', tambahPilihanHandler);
        });
        
        // Tambah interpretasi
        document.getElementById('tambahInterpretasi').addEventListener('click', function() {
            const interpretasiCount = document.querySelectorAll('#interpretasiContainer .bg-gray-50').length;
            
            const newInterpretasi = `
                <div class="bg-gray-50 p-4 rounded-md mb-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Skor Minimal <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="number" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-tickle-me-pink-400 focus:border-tickle-me-pink-400" 
                                name="interpretasi[${interpretasiCount}][skor_min]" 
                                required 
                                min="0"
                            >
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Skor Maksimal <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="number" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-tickle-me-pink-400 focus:border-tickle-me-pink-400" 
                                name="interpretasi[${interpretasiCount}][skor_max]" 
                                required 
                                min="0"
                            >
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Label <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-tickle-me-pink-400 focus:border-tickle-me-pink-400" 
                                name="interpretasi[${interpretasiCount}][label]" 
                                required
                            >
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Deskripsi
                        </label>
                        <textarea 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-tickle-me-pink-400 focus:border-tickle-me-pink-400" 
                            name="interpretasi[${interpretasiCount}][deskripsi]" 
                            rows="2"
                        ></textarea>
                    </div>
                </div>
            `;
            
            document.getElementById('interpretasiContainer').insertAdjacentHTML('beforeend', newInterpretasi);
        });
    });
</script>