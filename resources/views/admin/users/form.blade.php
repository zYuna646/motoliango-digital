<div class="space-y-4">
    <x-form-input 
        type="text"
        name="name"
        label="Nama"
        value="{{ old('name', $user->name ?? '') }}"
        required="true"
    />

    <x-form-input 
        type="email"
        name="email"
        label="Email"
        value="{{ old('email', $user->email ?? '') }}"
        required="true"
    />

    <x-form-input 
        type="password"
        name="password"
        label="{{ isset($user) ? 'Password (Kosongkan jika tidak ingin mengubah)' : 'Password' }}"
        required="{{ isset($user) ? 'false' : 'true' }}"
    />

    <x-form-input 
        type="password"
        name="password_confirmation"
        label="Konfirmasi Password"
        required="{{ isset($user) ? 'false' : 'true' }}"
    />

    <div class="mb-4">
        <label for="role" class="block text-sm font-medium text-gray-700 mb-1">
            Role
        </label>
        <select name="role" id="role" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-tickle-me-pink-400 focus:border-tickle-me-pink-400" required>
            <option value="user" {{ old('role', isset($user) && $user->getRoleNames()->count() > 0 ? $user->getRoleNames()->first() : '') == 'user' ? 'selected' : '' }}>User</option>
            <option value="admin" {{ old('role', isset($user) && $user->getRoleNames()->count() > 0 ? $user->getRoleNames()->first() : '') == 'admin' ? 'selected' : '' }}>Admin</option>
        </select>
        @error('role')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="mb-4">
        <label for="bio" class="block text-sm font-medium text-gray-700 mb-1">
            Bio
        </label>
        <textarea 
            id="bio" 
            name="bio" 
            rows="3" 
            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-tickle-me-pink-400 focus:border-tickle-me-pink-400"
        >{{ old('bio', $user->bio ?? '') }}</textarea>
        @error('bio')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="mb-4">
        <div class="flex items-center">
            <input type="checkbox" name="is_anonymous" id="is_anonymous" value="1" {{ old('is_anonymous', $user->is_anonymous ?? '') ? 'checked' : '' }} class="rounded border-gray-300 text-tickle-me-pink shadow-sm focus:border-tickle-me-pink focus:ring focus:ring-tickle-me-pink focus:ring-opacity-50">
            <label for="is_anonymous" class="ml-2 block text-sm text-gray-700">Mode Anonim</label>
        </div>
        <p class="mt-1 text-xs text-gray-500">Jika diaktifkan, pengguna akan tampil sebagai anonim di forum dan diskusi.</p>
        @error('is_anonymous')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>