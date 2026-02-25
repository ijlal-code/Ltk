@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-primary">
                <div class="card-header bg-primary text-white fw-bold">
                    <i class="bi bi-gear-fill"></i> Pengaturan Form LKT (Mode Admin)
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <form action="{{ route('admin.settings.update') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold">Tentukan Jumlah Kolom Penerbit Default</label>
                            <p class="text-muted small">Angka ini akan menentukan berapa banyak input penerbit yang muncul saat membuat atau mengedit form LKT.</p>
                            <input type="number" name="jumlah_penerbit" class="form-control" value="{{ $jumlahPenerbit }}" min="1" required>
                        </div>
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.ltk.index') }}" class="btn btn-secondary">Kembali ke Data LKT</a>
                            <button type="submit" class="btn btn-primary">Simpan Pengaturan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection