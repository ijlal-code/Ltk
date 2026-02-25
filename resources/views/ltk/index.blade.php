@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm">
        <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">
                Daftar Laporan Temuan Ketidaksesuaian (LTK)
                @if(isset($isAdmin) && $isAdmin)
                    <span class="badge bg-warning text-dark ms-2 fs-6">Mode Admin</span>
                @endif
            </h5>
            <div>
                @if(isset($isAdmin) && $isAdmin)
                    <a href="{{ route('admin.settings') }}" class="btn btn-warning btn-sm fw-bold me-2">
                        <i class="bi bi-gear-fill"></i> Pengaturan Form
                    </a>
                    <a href="{{ route('admin.ltk.create') }}" class="btn btn-light btn-sm fw-bold">
                        <i class="bi bi-plus-lg"></i> Buat LTK Baru
                    </a>
                @else
                    <a href="{{ route('ltk.create') }}" class="btn btn-light btn-sm fw-bold">
                        <i class="bi bi-plus-lg"></i> Buat LTK Baru
                    </a>
                @endif
            </div>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" width="5%">No</th>
                            <th>No LTK</th>
                            <th>Tanggal Audit</th>
                            <th>Kepada (Unit Kerja)</th>
                            <th class="text-center">Status</th>
                            <th class="text-center" width="20%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($ltks as $key => $d)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td class="fw-bold">{{ $d->nomor_lkt }}</td> 
                            <td>{{ $d->tanggal->format('d M Y') }}</td> 
                            <td>
                                <div class="fw-bold">{{ $d->kepada }}</div>
                                <small class="text-muted">{{ $d->unit_kerja }}</small>
                            </td>
                            <td class="text-center">
                                @if($d->status == 'Selesai')
                                    <span class="badge bg-success">Selesai (Closed)</span>
                                @else
                                    <span class="badge bg-warning text-dark">Lanjut (Open)</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    @php
                                        $pdfRoute = (isset($isAdmin) && $isAdmin) ? route('admin.ltk.pdf', $d->id) : route('ltk.pdf', $d->id);
                                        $editRoute = (isset($isAdmin) && $isAdmin) ? route('admin.ltk.edit', $d->id) : route('ltk.edit', $d->id);
                                        $destroyRoute = (isset($isAdmin) && $isAdmin) ? route('admin.ltk.destroy', $d->id) : route('ltk.destroy', $d->id);
                                    @endphp

                                    <a href="{{ $pdfRoute }}" class="btn btn-primary btn-sm" target="_blank" title="Download PDF">
                                        PDF
                                    </a>

                                    <a href="{{ $editRoute }}" class="btn btn-warning btn-sm" title="Edit Data">
                                        Edit
                                    </a>

                                    <form action="{{ $destroyRoute }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus Data LTK No: {{ $d->nomor_lkt }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Hapus Data">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                Belum ada data LKT. Silakan buat baru.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection