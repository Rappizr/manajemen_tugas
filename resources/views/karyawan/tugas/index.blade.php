@extends('layouts.app')
@section('content')

<h1 class="h3 mb-4 text-gray-800">
    <i class="fas fa-tasks mr-2"></i>
    {{ $title }}
</h1>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Informasi Tugas Saya</h6>
        <div>
            @if (auth()->user()->is_tugas == true && $tugas)
                <a href="{{ route('tugasPdf') }}" class="btn btn-sm btn-danger">
                    <i class="fas fa-file-pdf mr-2"></i> Cetak PDF
                </a>
            @endif
        </div>
    </div>

    <div class="card-body">
        @if (auth()->user()->is_tugas == true && $tugas)
            <div class="row mb-3 align-items-center">
                <div class="col-5">Nama Karyawan</div>
                <div class="col-1 text-center">:</div>
                <div class="col-6"><strong>{{ $tugas->user->nama }}</strong></div>
            </div>

            <div class="row mb-3 align-items-center">
                <div class="col-5">Email</div>
                <div class="col-1 text-center">:</div>
                <div class="col-6">
                    <span class="badge badge-primary">{{ $tugas->user->email }}</span>
                </div>
            </div>

            <div class="row mb-3 align-items-center">
                <div class="col-5">Deskripsi Tugas</div>
                <div class="col-1 text-center">:</div>
                <div class="col-6">{{ $tugas->tugas }}</div>
            </div>

            <div class="row mb-3 align-items-center">
                <div class="col-5">Durasi Tugas</div>
                <div class="col-1 text-center">:</div>
                <div class="col-6">
                    <span class="badge badge-info">{{ $tugas->tanggal_mulai }}</span> 
                    s/d 
                    <span class="badge badge-info">{{ $tugas->tanggal_selesai }}</span>
                </div>
            </div>

            <div class="row mb-3 align-items-center">
                <div class="col-5">Status Saat Ini</div>
                <div class="col-1 text-center">:</div>
                <div class="col-6">
                    @if($tugas->status == 'Selesai')
                        <span class="badge badge-success"><i class="fas fa-check-double"></i> Selesai</span>
                    @else
                        <span class="badge badge-warning"><i class="fas fa-spinner fa-spin"></i> Dalam Proses</span>
                    @endif
                </div>
            </div>

            <hr>

            @if($tugas->status != 'Selesai')
                <div class="bg-light p-3 rounded">
                    <h6 class="font-weight-bold text-dark"><i class="fas fa-upload mr-2"></i>Konfirmasi Penyelesaian</h6>
                    <p class="small text-muted">Silakan unggah foto/tangkapan layar sebagai bukti tugas telah selesai.</p>
                    
                    <form action="{{ route('tugas.upload', $tugas->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')
                        <div class="form-group">
                            <input type="file" name="bukti_tugas" class="form-control-file @error('bukti_tugas') is-invalid @enderror" required>
                            @error('bukti_tugas')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane mr-2"></i>Kirim Bukti & Selesaikan
                        </button>
                    </form>
                </div>
            @else
                <div class="text-center py-3">
                    <p class="text-success font-weight-bold">Tugas ini sudah Anda selesaikan.</p>
                    @if($tugas->bukti_tugas)
                        <a href="{{ asset('storage/bukti_tugas/' . $tugas->bukti_tugas) }}" target="_blank" class="btn btn-sm btn-outline-info">
                            <i class="fas fa-image mr-1"></i> Lihat Bukti yang Dikirim
                        </a>
                    @endif
                </div>
            @endif

        @else
            <div class="text-center py-5">
                <i class="fas fa-clipboard-list fa-3x text-gray-300 mb-3"></i>
                <h5 class="text-gray-800">Status: Belum Ada Tugas</h5>
                <p class="text-muted">Anda saat ini tidak memiliki tugas aktif yang perlu dikerjakan.</p>
                <span class="badge badge-danger p-2">Harap tunggu instruksi Admin</span>
            </div>
        @endif
    </div>
</div>
@endsection