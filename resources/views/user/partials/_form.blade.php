@csrf

<div class="mb-3">
    <x-form-input label="Nama Lengkap" name="name" :value="$user->name ?? null" />
</div>

<div class="mb-3">
    <x-form-input label="Email" name="email" :value="$user->email ?? null" type="email" />
</div>

<div class="mb-3">
    <x-form-input label="Password" name="password" type="password" />
    @if(isset($user->id))
        <small class="text-muted">Kosongkan jika tidak ingin mengubah password</small>
    @endif
</div>

<div class="mb-3">
    <x-form-input label="Konfirmasi Password" name="password_confirmation" type="password" />
</div>

<div class="mb-4">
    <label for="role" class="form-label fw-semibold">Role <span class="text-danger">*</span></label>
    <select class="form-select @error('role') is-invalid @enderror" id="role" name="role" required>
        <option value="">Pilih Role</option>
        <option value="admin" {{ old('role', $user->roles->first()->name ?? null) == 'admin' ? 'selected' : '' }}>Admin</option>
        <option value="petugas" {{ old('role', $user->roles->first()->name ?? null) == 'petugas' ? 'selected' : '' }}>Petugas</option>
    </select>
    @error('role')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="d-flex gap-2 justify-content-end mt-4">
    <a href="{{ route('user.index') }}" class="btn btn-secondary">
        <i class="bi bi-x-circle me-1"></i>Kembali
    </a>
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-save me-1"></i>{{ isset($user->id) ? 'Update' : 'Simpan' }}
    </button>
</div>