@extends('layouts.app')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-semibold text-gray-800">Edit Profil</h2>
                    <a href="{{ route('profile.index') }}" class="flex items-center text-sm text-gray-600 hover:text-tickle-me-pink-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                        </svg>
                        Kembali
                    </a>
                </div>

                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <div class="mb-4">
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                                    Nama Lengkap
                                </label>
                                <input 
                                    type="text" 
                                    name="name" 
                                    id="name" 
                                    value="{{ old('name', Auth::user()->name) }}" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-tickle-me-pink-400 focus:border-tickle-me-pink-400"
                                    required
                                >
                                @error('name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                                    Email
                                </label>
                                <input 
                                    type="email" 
                                    name="email" 
                                    id="email" 
                                    value="{{ old('email', Auth::user()->email) }}" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-tickle-me-pink-400 focus:border-tickle-me-pink-400"
                                    required
                                >
                                @error('email')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <div class="flex items-center">
                                    <input 
                                        type="checkbox" 
                                        name="is_anonymous" 
                                        id="is_anonymous" 
                                        value="1" 
                                        {{ old('is_anonymous', Auth::user()->is_anonymous) ? 'checked' : '' }} 
                                        class="h-4 w-4 text-tickle-me-pink-600 border-gray-300 rounded focus:ring-tickle-me-pink-500"
                                    >
                                    <label for="is_anonymous" class="ml-2 block text-sm text-gray-700">Mode Anonim</label>
                                </div>
                                <p class="mt-1 text-xs text-gray-500">Aktifkan mode anonim untuk menyembunyikan identitas Anda dari pengguna lain</p>
                                @error('is_anonymous')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div class="mb-4">
                                @php
                                    $options = ['Disfungsi ereksi', 'Vagina kering', 'Libido rendah', 'Ejakulasi dini', 'Nyeri saat berhubungan'];
                                    $currentJenis = old('jenis_dm', Auth::user()->jenis_dm);
                                    $isOther = $currentJenis && !in_array($currentJenis, $options);
                                    $selectValue = old('jenis_dm', $isOther ? 'lainnya' : $currentJenis);
                                @endphp
                                <label for="jenis_dm" class="block text-sm font-medium text-gray-700 mb-1">
                                    Pilih Jenis DM (Disfungsi ereksi, vagina kering, dll)
                                </label>
                                <select 
                                    name="jenis_dm" 
                                    id="jenis_dm" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-tickle-me-pink-400 focus:border-tickle-me-pink-400"
                                >
                                    <option value="">Pilih Jenis DM</option>
                                    <option value="Disfungsi ereksi" {{ $selectValue == 'Disfungsi ereksi' ? 'selected' : '' }}>Disfungsi ereksi</option>
                                    <option value="Vagina kering" {{ $selectValue == 'Vagina kering' ? 'selected' : '' }}>Vagina kering</option>
                                    <option value="Libido rendah" {{ $selectValue == 'Libido rendah' ? 'selected' : '' }}>Libido rendah</option>
                                    <option value="Ejakulasi dini" {{ $selectValue == 'Ejakulasi dini' ? 'selected' : '' }}>Ejakulasi dini</option>
                                    <option value="Nyeri saat berhubungan" {{ $selectValue == 'Nyeri saat berhubungan' ? 'selected' : '' }}>Nyeri saat berhubungan</option>
                                    <option value="lainnya" {{ $selectValue == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                                </select>
                                @error('jenis_dm')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                <div id="jenis_dm_lainnya_group" class="mt-3 {{ $isOther ? '' : 'hidden' }}">
                                    <label for="jenis_dm_lainnya" class="block text-sm font-medium text-gray-700 mb-1">
                                        Sebutkan Jenis DM
                                    </label>
                                    <input 
                                        type="text" 
                                        name="jenis_dm_lainnya" 
                                        id="jenis_dm_lainnya" 
                                        value="{{ old('jenis_dm_lainnya', $isOther ? $currentJenis : '') }}" 
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-tickle-me-pink-400 focus:border-tickle-me-pink-400" 
                                        placeholder="Contoh: Prostatitis, Endometriosis, dll"
                                    >
                                    @error('jenis_dm_lainnya')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <p class="mt-1 text-xs text-gray-500">Pilih kondisi yang paling sesuai atau isi sendiri pada opsi "Lainnya".</p>
                            </div>
                            
                            <div class="mb-4">
                                <label for="status_hubungan" class="block text-sm font-medium text-gray-700 mb-1">
                                    Status Hubungan
                                </label>
                                <select 
                                    name="status_hubungan" 
                                    id="status_hubungan" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-tickle-me-pink-400 focus:border-tickle-me-pink-400"
                                >
                                    <option value="">Pilih Status Hubungan</option>
                                    <option value="Lajang" {{ old('status_hubungan', Auth::user()->status_hubungan) == 'Lajang' ? 'selected' : '' }}>Lajang</option>
                                    <option value="Berpacaran" {{ old('status_hubungan', Auth::user()->status_hubungan) == 'Berpacaran' ? 'selected' : '' }}>Berpacaran</option>
                                    <option value="Bertunangan" {{ old('status_hubungan', Auth::user()->status_hubungan) == 'Bertunangan' ? 'selected' : '' }}>Bertunangan</option>
                                    <option value="Menikah" {{ old('status_hubungan', Auth::user()->status_hubungan) == 'Menikah' ? 'selected' : '' }}>Menikah</option>
                                    <option value="Rumit" {{ old('status_hubungan', Auth::user()->status_hubungan) == 'Rumit' ? 'selected' : '' }}>Rumit</option>
                                </select>
                                @error('status_hubungan')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Foto Profil
                                </label>
                                <div class="flex items-center">
                                    <div class="h-20 w-20 rounded-full bg-tickle-me-pink-100 flex items-center justify-center text-tickle-me-pink-500 mr-4">
                                        <span class="text-2xl font-bold">{{ substr(Auth::user()->name, 0, 1) }}</span>
                                    </div>
                                    <div>
                                        {{-- <p class="text-sm text-gray-700">Foto profil tidak dapat diubah</p> --}}
                                    </div>
                                </div>
                                @error('avatar')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="bio" class="block text-sm font-medium text-gray-700 mb-1">
                                    Bio
                                </label>
                                <textarea 
                                    name="bio" 
                                    id="bio" 
                                    rows="4" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-tickle-me-pink-400 focus:border-tickle-me-pink-400"
                                >{{ old('bio', Auth::user()->bio ?? '') }}</textarea>
                                @error('bio')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end">
                        <a href="{{ route('profile.index') }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md mr-2 hover:bg-gray-400 transition-colors duration-200">
                            Batal
                        </a>
                        <button type="submit" class="px-4 py-2 bg-tickle-me-pink text-white rounded-md hover:bg-opacity-90 transition-colors duration-200">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection