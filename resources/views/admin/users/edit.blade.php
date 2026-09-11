@extends('layouts.admin')

@section('title', 'Edit Pengguna')
@section('page-title', 'Edit Pengguna')
@section('page-subtitle', $user->name)

@section('content')

<div class="card" style="max-width:640px;">
    <div class="card-body">
        <form action="{{ route('admin.users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}">
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}">
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label>Nomor HP</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
                </div>
                <div class="form-group">
                    <label>Role</label>
                    <select name="role" class="form-control">
                        <option value="customer" {{ $user->role=='customer'?'selected':'' }}>Customer</option>
                        <option value="tukang" {{ $user->role=='tukang'?'selected':'' }}>Tukang</option>
                        <option value="admin" {{ $user->role=='admin'?'selected':'' }}>Admin</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Foto Profil <span class="opt">(kosongkan jika tidak diubah)</span></label>
                <input type="file" name="avatar" class="form-control" accept="image/*">
            </div>

            <div class="form-group">
                <label>Reset Password <span class="opt">(kosongkan jika tidak diubah)</span></label>
                <input type="password" name="password" class="form-control" minlength="8" placeholder="Minimal 8 karakter">
            </div>

            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-ghost">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

@endsection
