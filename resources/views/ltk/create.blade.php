@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Form Input LKT</h5>
            @if(isset($isAdmin) && $isAdmin)
                <span class="badge bg-danger">Mode Admin</span>
            @endif
        </div>
        <div class="card-body">
            <form action="{{ (isset($isAdmin) && $isAdmin) ? route('admin.ltk.store') : route('ltk.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <h6 class="text-primary border-bottom pb-2 mb-3">I. Identitas & Sumber</h6>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Nomor LKT</label>
                        <input type="text" name="nomor_lkt" class="form-control" placeholder="Contoh: LKT-2026-001" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Tanggal Laporan</label>
                        <input type="date" name="tanggal" class="form-control" required>
                    </div>
                </div>

                <div class="row mb-3" id="penerbit-container">
                    <div class="col-md-4 mb-2">
                        <label class="form-label">Penerbit 1</label>
                        <input type="text" name="penerbit_1" class="form-control">
                    </div>
                    <div class="col-md-4 mb-2">
                        <label class="form-label">Penerbit 2</label>
                        <input type="text" name="penerbit_2" class="form-control">
                    </div>
                    <div class="col-md-4 mb-2">
                        <label class="form-label">Penerbit 3</label>
                        <input type="text" name="penerbit_3" class="form-control">
                    </div>
                </div>
                
                @if(isset($isAdmin) && $isAdmin)
                    <button type="button" class="btn btn-sm btn-outline-primary mb-4" onclick="tambahPenerbit()">+ Tambah Penerbit Lainnya</button>
                @endif

                <div class="mb-3">
                    <label class="form-label fw-bold">Sumber Temuan</label>
                    <div class="row g-2">
                        <div class="col-md-4">
                            <select name="sumber" class="form-select">
                                <option value="Audit Internal">Audit Internal (SKAI)</option>
                                <option value="SMST">SMST</option>
                                <option value="Komplain Pelanggan">Komplain Pelanggan</option>
                                <option value="Proses Perbaikan">Proses Perbaikan</option>
                                <option value="Tinjauan Manajemen">Tinjauan Manajemen</option>
                                <option value="Lainnya">Lainnya (Isi teks dibawah)</option>
                            </select>
                        </div>
                        <div class="col-md-8">
                            <input type="text" name="sumber_lainnya_text" class="form-control" placeholder="Keterangan jika sumber 'Lainnya'">
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Kepada (Nama)</label>
                        <input type="text" name="kepada" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Unit Kerja / Dept / Proses</label>
                        <input type="text" name="unit_kerja" class="form-control" required>
                    </div>
                </div>

                <h6 class="text-primary border-bottom pb-2 mb-3 mt-4">II. Uraian Ketidaksesuaian</h6>
                <div class="mb-3">
                    <label class="form-label fw-bold">Uraian Ketidaksesuaian (PLOR)</label>
                    <textarea name="ketidaksesuaian" class="form-control" rows="3" required></textarea>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Lokasi Temuan</label>
                        <input type="text" name="lokasi" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Bukti Objektif</label>
                        <input type="text" name="bukti_objektif" class="form-control">
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Inisial Auditor</label>
                        <input type="text" name="inisial_auditor" class="form-control" style="width: 150px;">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Paraf Auditor</label>
                        <ul class="nav nav-pills mb-2" id="pills-tab-auditor" role="tablist">
                            <li class="nav-item" role="presentation"><button class="nav-link active py-1 px-2 me-1" style="font-size: 0.85rem;" data-bs-toggle="pill" data-bs-target="#draw-auditor" type="button">Gambar</button></li>
                            <li class="nav-item" role="presentation"><button class="nav-link py-1 px-2" style="font-size: 0.85rem;" data-bs-toggle="pill" data-bs-target="#upload-auditor" type="button">Upload</button></li>
                        </ul>
                        <div class="tab-content border rounded p-2 bg-light">
                            <div class="tab-pane fade show active" id="draw-auditor" role="tabpanel">
                                <canvas id="canvas-auditor" class="border rounded bg-white w-100" style="height:150px;"></canvas>
                                <button type="button" class="btn btn-sm btn-danger mt-2" onclick="clearPad('auditor')">Hapus Coretan</button>
                                <input type="hidden" name="paraf_auditor_base64" id="base64-auditor">
                            </div>
                            <div class="tab-pane fade" id="upload-auditor" role="tabpanel">
                                <input type="file" name="paraf_auditor_file" class="form-control" accept="image/*">
                            </div>
                        </div>
                    </div>
                </div>

                <h6 class="text-primary border-bottom pb-2 mb-3 mt-4">III. Referensi (Klausul/Elemen)</h6>
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label small">ISO 9001:2015</label>
                        <input type="text" name="iso_9001_klausul" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">ISO 14001:2015</label>
                        <input type="text" name="iso_14001_klausul" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">SMK3 Elemen</label>
                        <input type="text" name="smk3_elemen" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">ISO 45001:2018</label>
                        <input type="text" name="iso_45001_klausul" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">LAB 17025:2017</label>
                        <input type="text" name="lab_17025_klausul" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">ISO 50001:2018</label>
                        <input type="text" name="iso_50001_klausul" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">SMKP Minerba</label>
                        <input type="text" name="smkp_minerba_elemen" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small">ISO 37001:2016</label>
                        <input type="text" name="iso_37001_elemen" class="form-control form-control-sm">
                    </div>
                </div>

                <div class="card border-warning mb-4 shadow-sm mt-4">
                    <div class="card-header bg-warning text-dark fw-bold d-flex justify-content-between align-items-center">
                        <span>IV. Analisa & Tindakan</span>
                        <span class="badge bg-danger fs-6"><i class="bi bi-exclamation-circle"></i> Diisi oleh Auditee</span>
                    </div>
                    <div class="card-body bg-light">
                        <p class="text-muted small mb-3"><em>Bagian ini dapat dikosongkan oleh Auditor saat pertama kali membuat LKT, dan akan diisi oleh pihak Auditee nanti.</em></p>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Akar Masalah (Root Cause)</label>
                            <textarea name="akar_penyebab" class="form-control" rows="2" placeholder="Kosongkan jika akan diisi nanti oleh Auditee"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Rencana Tindakan Perbaikan</label>
                            <textarea name="tindakan_perbaikan" class="form-control" rows="2" placeholder="Kosongkan jika akan diisi nanti oleh Auditee"></textarea>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama Auditee / Penanggung Jawab</label>
                                <input type="text" name="auditee_nama" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Target Penyelesaian</label>
                                <input type="date" name="target_penyelesaian" class="form-control">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Paraf Auditee</label>
                                <ul class="nav nav-pills mb-2" id="pills-tab-auditee" role="tablist">
                                    <li class="nav-item" role="presentation"><button class="nav-link active py-1 px-2 me-1" style="font-size: 0.85rem;" data-bs-toggle="pill" data-bs-target="#draw-auditee" type="button">Gambar</button></li>
                                    <li class="nav-item" role="presentation"><button class="nav-link py-1 px-2" style="font-size: 0.85rem;" data-bs-toggle="pill" data-bs-target="#upload-auditee" type="button">Upload</button></li>
                                </ul>
                                <div class="tab-content border rounded p-2 bg-white">
                                    <div class="tab-pane fade show active" id="draw-auditee" role="tabpanel">
                                        <canvas id="canvas-auditee" class="border rounded bg-light w-100" style="height:150px;"></canvas>
                                        <button type="button" class="btn btn-sm btn-danger mt-2" onclick="clearPad('auditee')">Hapus Coretan</button>
                                        <input type="hidden" name="paraf_auditee_base64" id="base64-auditee">
                                    </div>
                                    <div class="tab-pane fade" id="upload-auditee" role="tabpanel">
                                        <input type="file" name="paraf_auditee_file" class="form-control" accept="image/*">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <h6 class="text-primary border-bottom pb-2 mb-3 mt-4">V. Verifikasi (Opsional Saat Awal)</h6>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Status Temuan</label>
                        <select name="status" class="form-select">
                            <option value="Lanjut">Lanjut (Open)</option>
                            <option value="Selesai">Selesai (Closed)</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Kategori Temuan</label>
                        <select name="kategori_temuan" class="form-select">
                            <option value="Major">Major</option>
                            <option value="Minor">Minor</option>
                            <option value="Observasi">Observasi</option>
                            <option value="Fatality">Fatality</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Komentar Verifikasi</label>
                    <textarea name="verifikasi_tindakan" class="form-control" rows="2"></textarea>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Tanggal Verifikasi</label>
                        <input type="date" name="tanggal_verifikasi" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Penerbit (Verifikator)</label>
                        <input type="text" name="verifikator_nama" class="form-control" placeholder="Nama Verifikator">
                        
                        <label class="form-label small mt-2">Inisial Verifikator</label>
                        <input type="text" name="verifikator_inisial" class="form-control form-control-sm" placeholder="Contoh: ADT">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Paraf Penerbit (Verifikator)</label>
                        <ul class="nav nav-pills mb-2" id="pills-tab-penerbit" role="tablist">
                            <li class="nav-item" role="presentation"><button class="nav-link active py-1 px-2 me-1" style="font-size: 0.85rem;" data-bs-toggle="pill" data-bs-target="#draw-penerbit" type="button">Gambar</button></li>
                            <li class="nav-item" role="presentation"><button class="nav-link py-1 px-2" style="font-size: 0.85rem;" data-bs-toggle="pill" data-bs-target="#upload-penerbit" type="button">Upload</button></li>
                        </ul>
                        <div class="tab-content border rounded p-2 bg-light">
                            <div class="tab-pane fade show active" id="draw-penerbit" role="tabpanel">
                                <canvas id="canvas-penerbit" class="border rounded bg-white w-100" style="height:150px;"></canvas>
                                <button type="button" class="btn btn-sm btn-danger mt-2" onclick="clearPad('penerbit')">Hapus Coretan</button>
                                <input type="hidden" name="paraf_penerbit_base64" id="base64-penerbit">
                            </div>
                            <div class="tab-pane fade" id="upload-penerbit" role="tabpanel">
                                <input type="file" name="paraf_penerbit_file" class="form-control" accept="image/*">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Dilanjutkan ke LTK No (Jika ada)</label>
                    <input type="text" name="dilanjutkan_ke_ltk_no" class="form-control">
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ (isset($isAdmin) && $isAdmin) ? route('admin.ltk.index') : route('ltk.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-primary px-4">Simpan LKT</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
<script>
    // JS Untuk Signature Pad
    document.addEventListener("DOMContentLoaded", function() {
        const roles = ['auditor', 'auditee', 'penerbit']; 
        const pads = {};

        roles.forEach(role => {
            const canvas = document.getElementById('canvas-' + role);
            if(canvas) {
                const ratio =  Math.max(window.devicePixelRatio || 1, 1);
                canvas.width = canvas.offsetWidth * ratio;
                canvas.height = canvas.offsetHeight * ratio;
                canvas.getContext("2d").scale(ratio, ratio);

                pads[role] = new SignaturePad(canvas);
                
                pads[role].addEventListener("endStroke", () => {
                    document.getElementById('base64-' + role).value = pads[role].toDataURL();
                });
            }
        });

        window.clearPad = function(role) {
            if(pads[role]) {
                pads[role].clear();
                document.getElementById('base64-' + role).value = "";
            }
        }
    });

    // JS Untuk Fitur Tambah Penerbit Dinamis (Admin)
    let penerbitCount = 3;
    function tambahPenerbit() {
        penerbitCount++;
        const container = document.getElementById('penerbit-container');
        const div = document.createElement('div');
        div.className = 'col-md-4 mb-2';
        div.innerHTML = `
            <label class="form-label text-primary">Penerbit ${penerbitCount}</label>
            <input type="text" name="penerbit_tambahan[]" class="form-control" placeholder="Penerbit tambahan">
        `;
        container.appendChild(div);
    }
</script>
@endsection