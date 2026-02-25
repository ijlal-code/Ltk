@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card shadow-sm">
        <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Edit LKT: {{ $ltk->nomor_lkt }}</h5>
            @if(isset($isAdmin) && $isAdmin)
                <span class="badge bg-danger">Mode Admin</span>
            @endif
        </div>
        <div class="card-body">
            <form action="{{ (isset($isAdmin) && $isAdmin) ? route('admin.ltk.update', $ltk->id) : route('ltk.update', $ltk->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT') 
                
                <h6 class="text-primary border-bottom pb-2 mb-3">I. Identitas & Sumber</h6>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Nomor LKT</label>
                        <input type="text" name="nomor_lkt" class="form-control" value="{{ old('nomor_lkt', $ltk->nomor_lkt) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Tanggal Laporan</label>
                        <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', optional($ltk->tanggal)->format('Y-m-d')) }}" required>
                    </div>
                </div>

                <div class="row mb-3">
                    @for($i = 1; $i <= $jumlahPenerbit; $i++)
                        <div class="col-md-4 mb-2">
                            <label class="form-label text-{{ $i > 3 ? 'primary' : 'dark' }}">Penerbit {{ $i }}</label>
                            
                            @if($i <= 3)
                                @php $fieldName = 'penerbit_'.$i; @endphp
                                <input type="text" name="{{ $fieldName }}" class="form-control" value="{{ old($fieldName, $ltk->$fieldName) }}">
                            @else
                                @php 
                                    $tambahanIndex = $i - 4; // Mengambil indeks array, krn dimulai dr penerbit ke-4 (index 0)
                                    $val = is_array($ltk->penerbit_tambahan) && isset($ltk->penerbit_tambahan[$tambahanIndex]) 
                                            ? $ltk->penerbit_tambahan[$tambahanIndex] 
                                            : '';
                                @endphp
                                <input type="text" name="penerbit_tambahan[]" class="form-control" value="{{ old('penerbit_tambahan.'.$tambahanIndex, $val) }}">
                            @endif
                        </div>
                    @endfor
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
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Inisial Auditor</label>
                        <input type="text" name="inisial_auditor" class="form-control" style="width: 150px;" value="{{ old('inisial_auditor', $ltk->inisial_auditor) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Paraf Auditor</label>
                        
                        @if($ltk->paraf_auditor)
                            <div class="mb-2 p-2 border rounded bg-white text-center" style="width: max-content;">
                                <small class="text-success d-block mb-1">Paraf Saat Ini:</small>
                                <img src="{{ asset('storage/' . $ltk->paraf_auditor) }}" alt="Paraf Auditor" style="max-height: 80px;">
                            </div>
                        @endif

                        <small class="text-muted d-block mb-2">Update Paraf (Opsional)</small>
                        <ul class="nav nav-pills mb-2" id="pills-tab-auditor" role="tablist">
                            <li class="nav-item"><button class="nav-link active py-1 px-2 me-1" style="font-size: 0.85rem;" data-bs-toggle="pill" data-bs-target="#draw-auditor" type="button">Gambar</button></li>
                            <li class="nav-item"><button class="nav-link py-1 px-2" style="font-size: 0.85rem;" data-bs-toggle="pill" data-bs-target="#upload-auditor" type="button">Upload</button></li>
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
                    <div class="col-md-3 position-relative">
                        <label class="form-label small">ISO 9001:2015</label>
                        <input type="text" name="iso_9001_klausul" class="form-control form-control-sm clause-input" data-standard="ISO 9001:2015" autocomplete="off" value="{{ old('iso_9001_klausul', $ltk->iso_9001_klausul) }}">
                        <ul class="dropdown-menu w-100 shadow-sm clause-dropdown" style="max-height: 200px; overflow-y: auto; display: none; position: absolute; z-index: 1050; margin-top: 2px;"></ul>
                    </div>
                    <div class="col-md-3 position-relative">
                        <label class="form-label small">ISO 14001:2015</label>
                        <input type="text" name="iso_14001_klausul" class="form-control form-control-sm clause-input" data-standard="ISO 14001:2015" autocomplete="off" value="{{ old('iso_14001_klausul', $ltk->iso_14001_klausul) }}">
                        <ul class="dropdown-menu w-100 shadow-sm clause-dropdown" style="max-height: 200px; overflow-y: auto; display: none; position: absolute; z-index: 1050; margin-top: 2px;"></ul>
                    </div>
                    <div class="col-md-3 position-relative">
                        <label class="form-label small">SMK3 Elemen</label>
                        <input type="text" name="smk3_elemen" class="form-control form-control-sm clause-input" data-standard="SMK3" autocomplete="off" value="{{ old('smk3_elemen', $ltk->smk3_elemen) }}">
                        <ul class="dropdown-menu w-100 shadow-sm clause-dropdown" style="max-height: 200px; overflow-y: auto; display: none; position: absolute; z-index: 1050; margin-top: 2px;"></ul>
                    </div>
                    <div class="col-md-3 position-relative">
                        <label class="form-label small">ISO 45001:2018</label>
                        <input type="text" name="iso_45001_klausul" class="form-control form-control-sm clause-input" data-standard="ISO 45001:2018" autocomplete="off" value="{{ old('iso_45001_klausul', $ltk->iso_45001_klausul) }}">
                        <ul class="dropdown-menu w-100 shadow-sm clause-dropdown" style="max-height: 200px; overflow-y: auto; display: none; position: absolute; z-index: 1050; margin-top: 2px;"></ul>
                    </div>
                    <div class="col-md-3 position-relative">
                        <label class="form-label small">LAB 17025:2017</label>
                        <input type="text" name="lab_17025_klausul" class="form-control form-control-sm clause-input" data-standard="LAB 17025:2017" autocomplete="off" value="{{ old('lab_17025_klausul', $ltk->lab_17025_klausul) }}">
                        <ul class="dropdown-menu w-100 shadow-sm clause-dropdown" style="max-height: 200px; overflow-y: auto; display: none; position: absolute; z-index: 1050; margin-top: 2px;"></ul>
                    </div>
                    <div class="col-md-3 position-relative">
                        <label class="form-label small">ISO 50001:2018</label>
                        <input type="text" name="iso_50001_klausul" class="form-control form-control-sm clause-input" data-standard="ISO 50001:2018" autocomplete="off" value="{{ old('iso_50001_klausul', $ltk->iso_50001_klausul) }}">
                        <ul class="dropdown-menu w-100 shadow-sm clause-dropdown" style="max-height: 200px; overflow-y: auto; display: none; position: absolute; z-index: 1050; margin-top: 2px;"></ul>
                    </div>
                    <div class="col-md-3 position-relative">
                        <label class="form-label small">SMKP Minerba</label>
                        <input type="text" name="smkp_minerba_elemen" class="form-control form-control-sm clause-input" data-standard="SMKP Minerba" autocomplete="off" value="{{ old('smkp_minerba_elemen', $ltk->smkp_minerba_elemen) }}">
                        <ul class="dropdown-menu w-100 shadow-sm clause-dropdown" style="max-height: 200px; overflow-y: auto; display: none; position: absolute; z-index: 1050; margin-top: 2px;"></ul>
                    </div>
                    <div class="col-md-3 position-relative">
                        <label class="form-label small">ISO 37001:2016</label>
                        <input type="text" name="iso_37001_elemen" class="form-control form-control-sm clause-input" data-standard="ISO 37001:2016" autocomplete="off" value="{{ old('iso_37001_elemen', $ltk->iso_37001_elemen) }}">
                        <ul class="dropdown-menu w-100 shadow-sm clause-dropdown" style="max-height: 200px; overflow-y: auto; display: none; position: absolute; z-index: 1050; margin-top: 2px;"></ul>
                    </div>
                </div>

                <div class="card border-warning mb-4 shadow-sm mt-4">
                    <div class="card-header bg-warning text-dark fw-bold d-flex justify-content-between align-items-center">
                        <span>IV. Analisa & Tindakan</span>
                        <span class="badge bg-danger fs-6"><i class="bi bi-pencil-square"></i> Diisi/Diedit oleh Auditee</span>
                    </div>
                    <div class="card-body bg-light">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Akar Masalah (Root Cause)</label>
                            <textarea name="akar_penyebab" class="form-control" rows="2">{{ old('akar_penyebab', $ltk->akar_penyebab) }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Rencana Tindakan Perbaikan</label>
                            <textarea name="tindakan_perbaikan" class="form-control" rows="2">{{ old('tindakan_perbaikan', $ltk->tindakan_perbaikan) }}</textarea>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama Auditee / Penanggung Jawab</label>
                                <input type="text" name="auditee_nama" class="form-control" value="{{ old('auditee_nama', $ltk->auditee_nama) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Target Penyelesaian</label>
                                <input type="date" name="target_penyelesaian" class="form-control" value="{{ old('target_penyelesaian', optional($ltk->target_penyelesaian)->format('Y-m-d')) }}">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Paraf Auditee</label>

                                @if($ltk->paraf_auditee)
                                    <div class="mb-2 p-2 border rounded bg-white text-center" style="width: max-content;">
                                        <small class="text-success d-block mb-1">Paraf Saat Ini:</small>
                                        <img src="{{ asset('storage/' . $ltk->paraf_auditee) }}" alt="Paraf Auditee" style="max-height: 80px;">
                                    </div>
                                @endif

                                <small class="text-muted d-block mb-2">Update Paraf (Opsional)</small>
                                
                                <ul class="nav nav-pills mb-2" id="pills-tab-auditee" role="tablist">
                                    <li class="nav-item"><button class="nav-link active py-1 px-2 me-1" style="font-size: 0.85rem;" data-bs-toggle="pill" data-bs-target="#draw-auditee" type="button">Gambar</button></li>
                                    <li class="nav-item"><button class="nav-link py-1 px-2 me-1" style="font-size: 0.85rem;" data-bs-toggle="pill" data-bs-target="#upload-auditee" type="button">Upload</button></li>
                                    <li class="nav-item"><button class="nav-link py-1 px-2 bg-success text-white" style="font-size: 0.85rem;" data-bs-toggle="pill" data-bs-target="#auto-auditee" type="button">Approve Otomatis</button></li>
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
                                    <div class="tab-pane fade text-center py-4" id="auto-auditee" role="tabpanel">
                                        <button type="button" class="btn btn-outline-success fw-bold px-4" onclick="generateApproveSignature('auditee')">
                                            <i class="bi bi-check2-circle"></i> Beri Tulisan "APPROVED"
                                        </button>
                                        <p class="text-muted small mt-2">Klik tombol di atas untuk mengisi tanda tangan otomatis dengan tulisan rapi.</p>
                                        
                                        <img id="preview-approve-auditee" src="" class="mt-3" style="max-height: 50px; display: none; margin: 0 auto; padding: 5px;">
                                    </div>
                                </div>
                            </div>
                        </div>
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
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Penerbit (Verifikator)</label>
                        <input type="text" name="verifikator_nama" class="form-control" value="{{ old('verifikator_nama', $ltk->verifikator_nama) }}">
                        
                        <label class="form-label small mt-2">Inisial Verifikator</label>
                        <input type="text" name="verifikator_inisial" class="form-control form-control-sm" value="{{ old('verifikator_inisial', $ltk->verifikator_inisial) }}">
                    </div>
                    <div class="col-md-4">
                         <label class="form-label fw-bold">Paraf Penerbit</label>

                        @if($ltk->paraf_penerbit)
                            <div class="mb-2 p-2 border rounded bg-white text-center" style="width: max-content;">
                                <small class="text-success d-block mb-1">Paraf Saat Ini:</small>
                                <img src="{{ asset('storage/' . $ltk->paraf_penerbit) }}" alt="Paraf Penerbit" style="max-height: 80px;">
                            </div>
                        @endif

                        <small class="text-muted d-block mb-2">Update Paraf (Opsional)</small>
                        <ul class="nav nav-pills mb-2" id="pills-tab-penerbit" role="tablist">
                            <li class="nav-item"><button class="nav-link active py-1 px-2 me-1" style="font-size: 0.85rem;" data-bs-toggle="pill" data-bs-target="#draw-penerbit" type="button">Gambar</button></li>
                            <li class="nav-item"><button class="nav-link py-1 px-2" style="font-size: 0.85rem;" data-bs-toggle="pill" data-bs-target="#upload-penerbit" type="button">Upload</button></li>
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
                    <input type="text" name="dilanjutkan_ke_ltk_no" class="form-control" value="{{ old('dilanjutkan_ke_ltk_no', $ltk->dilanjutkan_ke_ltk_no) }}">
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ (isset($isAdmin) && $isAdmin) ? route('admin.ltk.index') : route('ltk.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">Update Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function() {

    // =========================================
    // SIGNATURE PAD WITH PREVIEW EXISTING IMAGE
    // =========================================

    const roles = ['auditor', 'auditee', 'penerbit']; 
    const pads = {};

    const existingSignatures = {
        auditor: "{!! $ltk->paraf_auditor ? asset('storage/' . $ltk->paraf_auditor) : '' !!}",
        auditee: "{!! $ltk->paraf_auditee ? asset('storage/' . $ltk->paraf_auditee) : '' !!}",
        penerbit: "{!! $ltk->paraf_penerbit ? asset('storage/' . $ltk->paraf_penerbit) : '' !!}"
    };

    roles.forEach(role => {

        const canvas = document.getElementById('canvas-' + role);
        const hiddenInput = document.getElementById('base64-' + role);

        if(canvas) {
            const ratio = Math.max(window.devicePixelRatio || 1, 1);
            canvas.width = canvas.offsetWidth * ratio;
            canvas.height = canvas.offsetHeight * ratio;
            canvas.getContext("2d").scale(ratio, ratio);

            pads[role] = new SignaturePad(canvas);

            if (existingSignatures[role]) {
                pads[role].fromDataURL(existingSignatures[role]);
            }

            pads[role].addEventListener("endStroke", () => {
                hiddenInput.value = pads[role].toDataURL();
            });
        }
    });

    window.clearPad = function(role) {
        if(pads[role]) {
            pads[role].clear();
            document.getElementById('base64-' + role).value = "";
        }
    }

    // =========================================
    // AUTO GENERATE "APPROVED" STAMP (TANPA BORDER)
    // =========================================
    window.generateApproveSignature = function(role) {
        // Buat canvas sementara untuk menggambar stempel
        const tempCanvas = document.createElement('canvas');
        tempCanvas.width = 300;
        tempCanvas.height = 100;
        const ctx = tempCanvas.getContext('2d');
        
        // Atur gaya tulisan agar rapi, tebal, dan warna hijau (Tanpa Italic)
        ctx.fillStyle = "#28a745"; 
        ctx.font = "bold 48px 'Segoe UI', Tahoma, Arial, sans-serif"; 
        ctx.textAlign = "center";
        ctx.textBaseline = "middle";
        
        // Garis pinggir/kotak (strokeRect) telah dihapus sehingga tampil bersih.
        
        // Tulis teks (posisi Y disesuaikan sedikit ke bawah agar persis di tengah vertikal)
        ctx.fillText("APPROVED", tempCanvas.width / 2, tempCanvas.height / 2 + 4);
        
        // Ekstrak jadi base64 image
        const base64 = tempCanvas.toDataURL("image/png");
        
        // Masukkan nilainya ke input hidden form
        document.getElementById('base64-' + role).value = base64;
        
        // Tampilkan hasil gambarnya di layar user
        const previewImg = document.getElementById('preview-approve-' + role);
        if(previewImg) {
            previewImg.src = base64;
            previewImg.style.display = 'block';
        }

        // Hapus coretan di tab gambar jika sebelumnya user sempat mencoret
        if(pads[role]) {
            pads[role].clear(); 
        }
    }

    // =========================================
    // AUTOCOMPLETE ISO FULL TEXT (EDIT PAGE)
    // =========================================

    document.querySelectorAll('.clause-input').forEach(input => {
        let timeout = null;
        const dropdown = input.nextElementSibling;
        let currentFocus = -1;

        input.addEventListener('input', function() {
            clearTimeout(timeout);
            const query = this.value;
            const standard = this.getAttribute('data-standard');
            currentFocus = -1;

            if (query.length < 1) {
                dropdown.style.display = 'none';
                return;
            }

            timeout = setTimeout(() => {
                const fetchUrl = `{{ route('clauses.search') }}?standard=${encodeURIComponent(standard)}&query=${encodeURIComponent(query)}`;

                fetch(fetchUrl)
                    .then(res => res.json())
                    .then(data => {
                        dropdown.innerHTML = '';
                        if (data.length > 0) {
                            data.forEach(item => {
                                const li = document.createElement('li');
                                const a = document.createElement('a');

                                a.className = 'dropdown-item text-wrap clause-item';
                                a.href = 'javascript:void(0)';

                                a.innerHTML = `<strong>${item.clause_number}</strong> - ${item.title}`;
                                a.dataset.clause = item.clause_number;
                                a.dataset.title = item.title;

                                a.addEventListener('mousedown', function(e) {
                                    e.preventDefault();
                                    input.value = this.dataset.clause + ' - ' + this.dataset.title;
                                    dropdown.style.display = 'none';
                                });

                                li.appendChild(a);
                                dropdown.appendChild(li);
                            });
                            dropdown.style.display = 'block';
                        } else {
                            dropdown.style.display = 'none';
                        }
                    }).catch(() => {
                        dropdown.style.display = 'none';
                    });
            }, 300);
        });

        input.addEventListener('keydown', function(e) {
            let items = dropdown.querySelectorAll('.clause-item');

            if (dropdown.style.display === 'block' && items.length > 0) {
                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    currentFocus++;
                    addActive(items);
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    currentFocus--;
                    addActive(items);
                } else if (e.key === 'Enter') {
                    e.preventDefault();
                    if (currentFocus > -1) {
                        input.value = items[currentFocus].dataset.clause + ' - ' + items[currentFocus].dataset.title;
                    } else {
                        input.value = items[0].dataset.clause + ' - ' + items[0].dataset.title;
                    }
                    dropdown.style.display = 'none';
                }
            }
        });

        function addActive(items) {
            removeActive(items);
            if (currentFocus >= items.length) currentFocus = 0;
            if (currentFocus < 0) currentFocus = items.length - 1;
            items[currentFocus].classList.add('bg-primary','text-white');
            items[currentFocus].scrollIntoView({ block: 'nearest' });
        }

        function removeActive(items) {
            items.forEach(item => {
                item.classList.remove('bg-primary','text-white');
            });
        }
    });

    document.addEventListener('click', function(e) {
        if (!e.target.classList.contains('clause-input') && !e.target.closest('.clause-dropdown')) {
            document.querySelectorAll('.clause-dropdown').forEach(dd => {
                dd.style.display = 'none';
            });
        }
    });

});
</script>
@endsection