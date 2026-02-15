@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0">Edit LKT: {{ $ltk->nomor_lkt }}</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('ltk.update', $ltk->id) }}" method="POST">
                @csrf
                @method('PUT') <h6 class="text-primary border-bottom pb-2 mb-3">I. Identitas & Sumber</h6>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Nomor LKT</label>
                        <input type="text" name="nomor_lkt" class="form-control" value="{{ old('nomor_lkt', $ltk->nomor_lkt) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Tanggal Laporan</label>
                        <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', $ltk->tanggal->format('Y-m-d')) }}" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Penerbit 1</label>
                        <input type="text" name="penerbit_1" class="form-control" value="{{ old('penerbit_1', $ltk->penerbit_1) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Penerbit 2</label>
                        <input type="text" name="penerbit_2" class="form-control" value="{{ old('penerbit_2', $ltk->penerbit_2) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Penerbit 3</label>
                        <input type="text" name="penerbit_3" class="form-control" value="{{ old('penerbit_3', $ltk->penerbit_3) }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Sumber Temuan</label>
                    <div class="row g-2">
                        <div class="col-md-4">
                            <select name="sumber" class="form-select">
                                <option value="Audit Internal" {{ $ltk->sumber == 'Audit Internal' ? 'selected' : '' }}>Audit Internal (SKAI)</option>
                                <option value="SMST" {{ $ltk->sumber == 'SMST' ? 'selected' : '' }}>SMST</option>
                                <option value="Komplain Pelanggan" {{ $ltk->sumber == 'Komplain Pelanggan' ? 'selected' : '' }}>Komplain Pelanggan</option>
                                <option value="Proses Perbaikan" {{ $ltk->sumber == 'Proses Perbaikan' ? 'selected' : '' }}>Proses Perbaikan</option>
                                <option value="Tinjauan Manajemen" {{ $ltk->sumber == 'Tinjauan Manajemen' ? 'selected' : '' }}>Tinjauan Manajemen</option>
                                <option value="Lainnya" {{ $ltk->sumber == 'Lainnya' ? 'selected' : '' }}>Lainnya (Isi teks dibawah)</option>
                            </select>
                        </div>
                        <div class="col-md-8">
                            <input type="text" name="sumber_lainnya_text" class="form-control" value="{{ old('sumber_lainnya_text', $ltk->sumber_lainnya_text) }}" placeholder="Keterangan jika sumber 'Lainnya'">
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Kepada (Nama)</label>
                        <input type="text" name="kepada" class="form-control" value="{{ old('kepada', $ltk->kepada) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Unit Kerja / Dept / Proses</label>
                        <input type="text" name="unit_kerja" class="form-control" value="{{ old('unit_kerja', $ltk->unit_kerja) }}" required>
                    </div>
                </div>

                <h6 class="text-primary border-bottom pb-2 mb-3 mt-4">II. Uraian Ketidaksesuaian</h6>
                <div class="mb-3">
                    <label class="form-label fw-bold">Uraian Ketidaksesuaian (PLOR)</label>
                    <textarea name="ketidaksesuaian" class="form-control" rows="3" required>{{ old('ketidaksesuaian', $ltk->ketidaksesuaian) }}</textarea>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Lokasi Temuan</label>
                        <input type="text" name="lokasi" class="form-control" value="{{ old('lokasi', $ltk->lokasi) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Bukti Objektif</label>
                        <input type="text" name="bukti_objektif" class="form-control" value="{{ old('bukti_objektif', $ltk->bukti_objektif) }}">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Inisial Auditor</label>
                    <input type="text" name="inisial_auditor" class="form-control" style="width: 150px;" value="{{ old('inisial_auditor', $ltk->inisial_auditor) }}">
                </div>

                <h6 class="text-primary border-bottom pb-2 mb-3 mt-4">III. Referensi (Klausul/Elemen)</h6>
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label small">ISO 9001:2015</label>
                        <input type="text" name="iso_9001_klausul" class="form-control form-control-sm" value="{{ old('iso_9001_klausul', $ltk->iso_9001_klausul) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">ISO 14001:2015</label>
                        <input type="text" name="iso_14001_klausul" class="form-control form-control-sm" value="{{ old('iso_14001_klausul', $ltk->iso_14001_klausul) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">SMK3 Elemen</label>
                        <input type="text" name="smk3_elemen" class="form-control form-control-sm" value="{{ old('smk3_elemen', $ltk->smk3_elemen) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">ISO 45001:2018</label>
                        <input type="text" name="iso_45001_klausul" class="form-control form-control-sm" value="{{ old('iso_45001_klausul', $ltk->iso_45001_klausul) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">LAB 17025:2017</label>
                        <input type="text" name="lab_17025_klausul" class="form-control form-control-sm" value="{{ old('lab_17025_klausul', $ltk->lab_17025_klausul) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">ISO 50001:2018</label>
                        <input type="text" name="iso_50001_klausul" class="form-control form-control-sm" value="{{ old('iso_50001_klausul', $ltk->iso_50001_klausul) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">SMKP Minerba</label>
                        <input type="text" name="smkp_minerba_elemen" class="form-control form-control-sm" value="{{ old('smkp_minerba_elemen', $ltk->smkp_minerba_elemen) }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">ISO 37001:2016</label>
                        <input type="text" name="iso_37001_elemen" class="form-control form-control-sm" value="{{ old('iso_37001_elemen', $ltk->iso_37001_elemen) }}">
                    </div>
                </div>

                <h6 class="text-primary border-bottom pb-2 mb-3 mt-4">IV. Analisa & Tindakan</h6>
                <div class="mb-3">
                    <label class="form-label fw-bold">Akar Masalah (Root Cause)</label>
                    <textarea name="akar_penyebab" class="form-control" rows="2" required>{{ old('akar_penyebab', $ltk->akar_penyebab) }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Rencana Tindakan Perbaikan</label>
                    <textarea name="tindakan_perbaikan" class="form-control" rows="2" required>{{ old('tindakan_perbaikan', $ltk->tindakan_perbaikan) }}</textarea>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama Auditee / Penanggung Jawab</label>
                        <input type="text" name="auditee_nama" class="form-control" value="{{ old('auditee_nama', $ltk->auditee_nama) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Target Penyelesaian</label>
                        <input type="date" name="target_penyelesaian" class="form-control" value="{{ old('target_penyelesaian', $ltk->target_penyelesaian->format('Y-m-d')) }}" required>
                    </div>
                </div>

                <h6 class="text-primary border-bottom pb-2 mb-3 mt-4">V. Verifikasi</h6>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Status Temuan</label>
                        <select name="status" class="form-select">
                            <option value="Lanjut" {{ $ltk->status == 'Lanjut' ? 'selected' : '' }}>Lanjut (Open)</option>
                            <option value="Selesai" {{ $ltk->status == 'Selesai' ? 'selected' : '' }}>Selesai (Closed)</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Kategori Temuan</label>
                        <select name="kategori_temuan" class="form-select">
                            <option value="Major" {{ $ltk->kategori_temuan == 'Major' ? 'selected' : '' }}>Major</option>
                            <option value="Minor" {{ $ltk->kategori_temuan == 'Minor' ? 'selected' : '' }}>Minor</option>
                            <option value="Observasi" {{ $ltk->kategori_temuan == 'Observasi' ? 'selected' : '' }}>Observasi</option>
                            <option value="Fatality" {{ $ltk->kategori_temuan == 'Fatality' ? 'selected' : '' }}>Fatality</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Komentar Verifikasi</label>
                    <textarea name="verifikasi_tindakan" class="form-control" rows="2">{{ old('verifikasi_tindakan', $ltk->verifikasi_tindakan) }}</textarea>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Tanggal Verifikasi</label>
                        <input type="date" name="tanggal_verifikasi" class="form-control" value="{{ old('tanggal_verifikasi', optional($ltk->tanggal_verifikasi)->format('Y-m-d')) }}">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label fw-bold">Penerbit (Verifikator)</label>
                        <input type="text" name="verifikator_nama" class="form-control" value="{{ old('verifikator_nama', $ltk->verifikator_nama) }}">
                    </div>
                    <div class="col-md-3">
                         <div class="border p-2 text-center bg-light rounded mb-1">
                            <small class="text-muted d-block mb-1">Paraf</small>
                            <span class="text-secondary fw-bold" style="font-size: 0.8rem;">(Manual)</span>
                        </div>
                        <label class="form-label small mt-1">Inisial</label>
                        <input type="text" name="verifikator_inisial" class="form-control form-control-sm" value="{{ old('verifikator_inisial', $ltk->verifikator_inisial) }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Dilanjutkan ke LTK No (Jika ada)</label>
                    <input type="text" name="dilanjutkan_ke_ltk_no" class="form-control" value="{{ old('dilanjutkan_ke_ltk_no', $ltk->dilanjutkan_ke_ltk_no) }}">
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('ltk.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">Update Data</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection