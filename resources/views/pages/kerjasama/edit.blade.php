@extends('pages.dashboard.template')

@section('content')
    <div class="pagetitle">
        <h1>Ubah Kerja Sama</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Beranda</a></li>
                <li class="breadcrumb-item">Master Data</li>
                <li class="breadcrumb-item"><a href="{{ route('programstudi.index') }}">Program Studi</a></li>
                <li class="breadcrumb-item"><a
                        href="{{ route('kerjasama.index', ['program_studi_id' => $programstudi->id]) }}">Kerja Sama</a></li>
                <li class="breadcrumb-item active">Ubah</li>
            </ol>
        </nav>
    </div>

    <div class="row">
        {{-- Sidebar Kiri --}}
        <div class="col-lg-3">
            <div class="card mb-4 border-top border-success border-4">
                <div class="card-body pt-4 text-center">
                    <div class="position-relative d-inline-block mb-3">
                        <img src="{{ $programstudi->logo ? asset('storage/' . $programstudi->logo) : asset('assets/img/placeholder-image.png') }}"
                            alt="Logo Prodi" class="img-fluid rounded border shadow-sm"
                            style="width: 200px; height: 200px; object-fit: cover;">
                    </div>
                </div>
                <div class="list-group list-group-flush border-top">
                    <a href="{{ route('programstudi.show', $programstudi->id) }}"
                        class="list-group-item list-group-item-action py-3 px-4 text-secondary">
                        <i class="bi bi-person-lines-fill me-2"></i> Detail Profil
                    </a>
                    <a href="{{ route('visimisi.index', ['program_studi_id' => $programstudi->id]) }}"
                        class="list-group-item list-group-item-action py-3 px-4 text-secondary">
                        <i class="bi bi-eye me-2"></i> Visi dan Misi
                    </a>
                    <a href="{{ route('kerjasama.index', ['program_studi_id' => $programstudi->id]) }}"
                        class="list-group-item list-group-item-action active bg-info border-info py-3 px-4">
                        <i class="bi bi-people me-2"></i> Kerja Sama
                    </a>
                </div>
            </div>
        </div>

        {{-- Main Content Kanan --}}
        <div class="col-lg-9">
            <div class="card border-top border-success border-4">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3 border-0">
                    <h5 class="card-title m-0">Ubah Data Kerja Sama</h5>
                    <div class="d-flex gap-2">
                        <a href="{{ route('kerjasama.index', ['program_studi_id' => $programstudi->id]) }}"
                            class="btn btn-info btn-sm text-white py-2 px-3">
                            <i class="bi bi-chevron-left me-1"></i> Kembali ke Daftar
                        </a>
                        <button type="button" onclick="document.getElementById('formKerjasama').submit();"
                            class="btn btn-warning btn-sm text-white py-2 px-3">
                            <i class="bi bi-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </div>
                <div class="card-body pt-0">
                    {{-- Header Info Section --}}
                    <div class="px-4 py-3 rounded-4 shadow-sm border-0 position-relative overflow-hidden mb-4 mt-2" 
                         style="background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); border: 1px solid rgba(34, 197, 94, 0.2) !important;">
                        <div class="position-absolute" style="top: -20px; right: -20px; opacity: 0.1;">
                            <i class="bi bi-mortarboard-fill" style="font-size: 100px;"></i>
                        </div>
                        <div class="row align-items-center position-relative">
                            <div class="col-md-8 border-end-md">
                                <div class="d-flex align-items-center">
                                    <div class="bg-success bg-opacity-10 p-2 rounded-3 me-3 text-success">
                                        <i class="bi bi-mortarboard-fill fs-4"></i>
                                    </div>
                                    <div>
                                        <h6 class="text-success fw-bold p-0 m-0" style="letter-spacing: 0.5px; font-size: 0.65rem; text-transform: uppercase;">Unit Pengelola</h6>
                                        <h5 class="text-dark fw-bold m-0">{{ $programstudi->tingkat_pendidikan }} - {{ $programstudi->nama_prodi }}</h5>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 text-md-end mt-3 mt-md-0 ps-md-4">
                                <div class="text-success small fw-bold mb-0" style="font-size: 0.65rem; letter-spacing: 1px;">KODE UNIT</div>
                                <div class="badge bg-success px-3 py-2 mt-1 shadow-sm">{{ $programstudi->kode_prodi }}</div>
                            </div>
                        </div>
                    </div>

                    <form id="formKerjasama" action="{{ route('kerjasama.update', $kerjasama->id) }}" method="POST"
                        enctype="multipart/form-data" class="px-2">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="program_studi_id" value="{{ $programstudi->id }}">

                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label fw-bold">Lembaga Mitra <span
                                    class="text-danger">*</span></label>
                            <div class="col-sm-9">
                                <textarea name="lembaga_mitra" class="form-control @error('lembaga_mitra') is-invalid @enderror" required>{{ old('lembaga_mitra', $kerjasama->lembaga_mitra) }}</textarea>
                                @error('lembaga_mitra')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label fw-bold">Nama Kerja Sama <span
                                    class="text-danger">*</span></label>
                            <div class="col-sm-9">
                                <textarea name="nama_kerjasama" class="form-control @error('nama_kerjasama') is-invalid @enderror" required>{{ old('nama_kerjasama', $kerjasama->nama_kerjasama) }}</textarea>
                                @error('nama_kerjasama')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label fw-bold">Bidang Kerja Sama <span
                                    class="text-danger">*</span></label>
                            <div class="col-sm-9">
                                <select name="bidang" class="form-select @error('bidang') is-invalid @enderror" required>
                                    <option value="">-- Pilih Bidang Kerja Sama --</option>
                                    <option value="Pendidikan"
                                        {{ old('bidang', $kerjasama->bidang) == 'Pendidikan' ? 'selected' : '' }}>
                                        Pendidikan</option>
                                    <option value="Penelitian"
                                        {{ old('bidang', $kerjasama->bidang) == 'Penelitian' ? 'selected' : '' }}>
                                        Penelitian</option>
                                    <option value="Pengabdian kepada Masyarakat"
                                        {{ old('bidang', $kerjasama->bidang) == 'Pengabdian kepada Masyarakat' ? 'selected' : '' }}>
                                        Pengabdian kepada Masyarakat</option>
                                </select>
                                @error('bidang')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label fw-bold">Tingkat Kerja Sama <span
                                    class="text-danger">*</span></label>
                            <div class="col-sm-9">
                                <select name="tingkat" class="form-select @error('tingkat') is-invalid @enderror" required>
                                    <option value="">-- Pilih Tingkat Kerja Sama --</option>
                                    <option value="Internasional"
                                        {{ old('tingkat', $kerjasama->tingkat) == 'Internasional' ? 'selected' : '' }}>
                                        Internasional</option>
                                    <option value="Nasional"
                                        {{ old('tingkat', $kerjasama->tingkat) == 'Nasional' ? 'selected' : '' }}>Nasional
                                    </option>
                                    <option value="Lokal/Wilayah"
                                        {{ old('tingkat', $kerjasama->tingkat) == 'Lokal/Wilayah' ? 'selected' : '' }}>
                                        Lokal/Wilayah</option>
                                </select>
                                @error('tingkat')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label fw-bold">Manfaat Kerja Sama</label>
                            <div class="col-sm-9">
                                <textarea name="manfaat" class="form-control" rows="4">{{ old('manfaat', $kerjasama->manfaat) }}</textarea>
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label fw-bold">Tanggal Mulai <span
                                    class="text-danger">*</span></label>
                            <div class="col-sm-4">
                                <input type="date" name="tgl_mulai"
                                    class="form-control @error('tgl_mulai') is-invalid @enderror"
                                    value="{{ old('tgl_mulai', $kerjasama->tgl_mulai ? $kerjasama->tgl_mulai->format('Y-m-d') : '') }}"
                                    required>
                                @error('tgl_mulai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label fw-bold">Tanggal Berakhir <span
                                    class="text-danger">*</span></label>
                            <div class="col-sm-4">
                                <input type="date" name="tgl_berakhir"
                                    class="form-control @error('tgl_berakhir') is-invalid @enderror"
                                    value="{{ old('tgl_berakhir', $kerjasama->tgl_berakhir ? $kerjasama->tgl_berakhir->format('Y-m-d') : '') }}"
                                    required>
                                @error('tgl_berakhir')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label fw-bold">Bukti MoU</label>
                            <div class="col-sm-9">
                                <textarea name="bukti_mou" class="form-control" rows="3">{{ old('bukti_mou', $kerjasama->bukti_mou) }}</textarea>
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label fw-bold">URL File MoU</label>
                            <div class="col-sm-9">
                                <input type="url" name="url_mou" class="form-control"
                                    value="{{ old('url_mou', $kerjasama->url_mou) }}"
                                    placeholder="https://example.com/file.pdf">
                            </div>
                        </div>

                        <div class="mb-3 row">
                            <label class="col-sm-3 col-form-label fw-bold">File MoU</label>
                            <div class="col-sm-9">
                                @if ($kerjasama->file_mou)
                                    <div class="mb-2">
                                        <a href="{{ asset('storage/' . $kerjasama->file_mou) }}" target="_blank"
                                            class="btn btn-xs btn-primary py-0">
                                            <i class="bi bi-file-earmark-pdf"></i> Lihat File Saat Ini
                                        </a>
                                    </div>
                                @endif
                                <input type="file" name="file_mou"
                                    class="form-control @error('file_mou') is-invalid @enderror">
                                <small class="text-secondary mt-1 d-block">Biarkan kosong jika tidak ingin mengubah file.
                                    (maxsize: 5MB)</small>
                                @error('file_mou')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
