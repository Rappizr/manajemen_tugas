@extends('layouts.app')
@section('content')

<!-- Page Heading -->
<h1 class="h3 mb-4 text-gray-800">
    <i class="fas fa-edit mr-2"></i>
    {{ $title }}
</h1>

<div class="card">
    <div class="card-header bg-warning">
        <a href="{{ route('user') }}" class="btn btn-sm btn-success">
            <i class="fas fa-arrow-left mr-2"></i> Kembali
        </a>
    </div>

    <div class="card-body">
        <form action="{{ route('userUpdate', $user->id) }}" method="post">
            @csrf
            <div class="row mt-2">
                <!-- Nama -->
                <div class="col-xl-6 mt-1">
                    <label class="form-label">
                        <span class="text-danger">*</span> Nama :
                    </label>
                    <input type="text" 
                           name="nama" 
                           value="{{ old('nama', $user->nama) }}" 
                           class="form-control @error('nama') is-invalid @enderror">
                    @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Email -->
                <div class="col-xl-6 mt-1">
                    <label class="form-label">
                        <span class="text-danger">*</span> Email :
                    </label>
                    <input type="email" 
                           name="email" 
                           value="{{ old ('email', $user->email) }}" 
                           class="form-control @error('email') is-invalid @enderror">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Jabatan -->
                <div class="col-xl-12 mt-2">
                    <label class="form-label">
                        <span class="text-danger">*</span> Jabatan :
                    </label>
                    <select name="jabatan" class="form-control @error('jabatan') is-invalid @enderror">
                        <option value="" disabled {{ old('jabatan', $user->jabatan) == '' ? 'selected' : '' }}>-- Pilih Jabatan --</option>
    <option value="admin" {{ old('jabatan', $user->jabatan) == 'admin' ? 'selected' : '' }}>Admin</option>
    <option value="user" {{ old('jabatan', $user->jabatan) == 'user' ? 'selected' : '' }}>User</option>
</select>
                    @error('jabatan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <!-- Password -->
                <div class="col-xl-6 mt-2">
                    <label class="form-label">
                    <span class="text-danger">*</span> Password : &nbsp;&nbsp;(contoh : @Rappizr7)
                </label>

                    <input type="password" 
                           name="password" 
                           class="form-control @error('password') is-invalid @enderror"  placeholder="Masukkan password">
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Konfirmasi Password -->
                <div class="col-xl-6 mt-2">
                    <label class="form-label">
                        <span class="text-danger">*</span> Konfirmasi Password :
                    </label>
                    <input type="password" 
                           name="password_confirmation" 
                           class="form-control">
                </div>
            </div>

            <!-- Tombol Simpan -->
            <div>
                <button type="submit" class="btn btn-sm btn-warning mt-2">
                    <i class="fas fa-edit mr-2"></i> Edit
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
