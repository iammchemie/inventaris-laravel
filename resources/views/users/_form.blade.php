@php($user = $user ?? null)
@php($isEdit = isset($user))

<div class="row g-3">
    <div class="col-md-6">
        <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
            value="{{ old('name', $user->name ?? '') }}" placeholder="Nama pengguna" required>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6">
        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email"
            value="{{ old('email', $user->email ?? '') }}" placeholder="nama@email.com" required>
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-4">
        <label for="role" class="form-label">Role <span class="text-danger">*</span></label>
        <select class="form-select @error('role') is-invalid @enderror" id="role" name="role" required>
            <option value="staff" @selected(old('role', $user->role ?? 'staff') === 'staff')>Staff</option>
            <option value="admin" @selected(old('role', $user->role ?? '') === 'admin')>Administrator</option>
        </select>
        <div class="form-text">Administrator dapat mengelola data pengguna.</div>
        @error('role')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-4">
        <label for="password" class="form-label">
            Password @if ($isEdit)<span class="text-muted fw-normal">(opsional)</span>@else <span class="text-danger">*</span>@endif
        </label>
        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password"
            placeholder="Minimal 8 karakter" @required(! $isEdit)>
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-4">
        <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation"
            placeholder="Ulangi password" @required(! $isEdit)>
    </div>
</div>

<div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-save me-1"></i>Simpan
    </button>
    <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Batal</a>
</div>
