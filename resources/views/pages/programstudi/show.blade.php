@extends('pages.dashboard.template')

@section('content')
    <div class="pagetitle">
        <h1>Detail Program Studi</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Beranda</a></li>
                <li class="breadcrumb-item">Master Data</li>
                <li class="breadcrumb-item"><a href="{{ route('programstudi.index') }}">Program Studi</a></li>
                <li class="breadcrumb-item active">Detail</li>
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

                        <form id="logoForm" action="{{ route('programstudi.updateLogo', $programstudi->id) }}"
                            method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="file" name="logo" id="logoInput" class="d-none" accept="image/*"
                                onchange="document.getElementById('logoForm').submit();">
                            <button type="button" onclick="document.getElementById('logoInput').click();"
                                class="btn btn-light btn-xs position-absolute top-0 end-0 m-1 border shadow-sm py-0 px-1"
                                style="font-size: 10px;">
                                Ganti Logo
                            </button>
                        </form>
                    </div>
                    <h6 class="fw-bold mb-0">Logo <span class="text-danger">**</span></h6>
                </div>
                <div class="list-group list-group-flush border-top">
                    <a href="#" class="list-group-item list-group-item-action active bg-info border-info py-3 px-4">
                        <i class="bi bi-person-lines-fill me-2"></i> Detail Profil
                    </a>
                    <a href="{{ route('visimisi.index', ['program_studi_id' => $programstudi->id]) }}"
                        class="list-group-item list-group-item-action py-3 px-4">
                        <i class="bi bi-eye me-2 text-secondary"></i> <span class="text-secondary">Visi dan Misi</span>
                    </a>
                    <a href="{{ route('kerjasama.index', ['program_studi_id' => $programstudi->id]) }}"
                        class="list-group-item list-group-item-action py-3 px-4">
                        <i class="bi bi-people me-2 text-secondary"></i> <span class="text-secondary">Kerja Sama</span>
                    </a>
                    <div class="dropdown">
                        <a href="#"
                            class="list-group-item list-group-item-action py-3 px-4 d-flex justify-content-between align-items-center"
                            data-bs-toggle="collapse" data-bs-target="#riwayatAcc">
                            <span class="text-secondary"><i class="bi bi-journal-text me-2 text-secondary"></i> Riwayat
                                Akreditasi</span>
                            <i class="bi bi-chevron-down text-secondary"></i>
                        </a>
                        <div class="collapse" id="riwayatAcc">
                            <a href="#"
                                class="list-group-item list-group-item-action py-2 px-5 small text-secondary">List
                                Riwayat</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Main Content Kanan --}}
        <div class="col-lg-9">
            <div class="card border-top border-success border-4">
                <div class="card-header bg-white d-flex justify-content-end gap-2 py-3 border-0">
                    <a href="{{ route('programstudi.index') }}" class="btn btn-info btn-sm text-white py-2 px-3">
                        <i class="bi bi-chevron-left me-1"></i> Kembali ke Daftar
                    </a>
                    <a href="{{ route('programstudi.create') }}" class="btn btn-success btn-sm text-white py-2 px-3">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Baru
                    </a>
                    <a href="{{ route('programstudi.edit', $programstudi->id) }}"
                        class="btn btn-warning btn-sm text-white py-2 px-3">
                        <i class="bi bi-pencil-square me-1"></i> Ubah
                    </a>
                    <form action="{{ route('programstudi.destroy', $programstudi->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm text-white py-2 px-3 delete-btn">
                            <i class="bi bi-trash me-1"></i> Hapus
                        </button>
                    </form>
                </div>
                <div class="card-body pt-0">
                    {{-- SECTION 1: Data Program Studi --}}
                    <h5 class="card-title p-0 mb-3 border-bottom border-success border-2 pb-2 text-success">Data Program
                        Studi</h5>
                    <div class="row px-2">
                        <div class="col-lg-6">
                            <div class="row mb-2 border-thin pb-2">
                                <span class="col-sm-5 text-secondary">Fakultas / Jurusan</span>
                                <span
                                    class="col-sm-7 fw-bold text-dark">{{ $programstudi->fakultas->nama_fakultas ?? '-' }}</span>
                            </div>
                            <div class="row mb-2 border-thin pb-2">
                                <span class="col-sm-5 text-secondary">Prodi Feeder</span>
                                <span class="col-sm-7 text-dark">{{ $programstudi->prodi_feeder ?? '-' }}</span>
                            </div>
                            <div class="row mb-2 border-thin pb-2">
                                <span class="col-sm-5 text-secondary">Kode Prodi</span>
                                <span class="col-sm-7 text-dark">{{ $programstudi->kode_prodi }}</span>
                            </div>
                            <div class="row mb-2 border-thin pb-2">
                                <span class="col-sm-5 text-secondary">Nama Prodi</span>
                                <span class="col-sm-7 fw-bold text-dark">{{ $programstudi->nama_prodi }}</span>
                            </div>
                            <div class="row mb-2 border-thin pb-2">
                                <span class="col-sm-5 text-secondary">Nama Singkat</span>
                                <span class="col-sm-7 text-dark">{{ $programstudi->nama_singkat ?? '-' }}</span>
                            </div>
                            <div class="row mb-2 border-thin pb-2">
                                <span class="col-sm-5 text-secondary">Program Pendidikan</span>
                                <span class="col-sm-7 text-dark">{{ $programstudi->tingkat_pendidikan }}</span>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="row mb-2 border-thin pb-2">
                                <span class="col-sm-5 text-secondary">Kelompok Prodi</span>
                                <span class="col-sm-7 text-dark">{{ $programstudi->kelompok_prodi }}</span>
                            </div>
                            <div class="row mb-2 border-thin pb-2">
                                <span class="col-sm-5 text-secondary">Kebutuhan Lulusan</span>
                                <span class="col-sm-7 text-dark">{{ $programstudi->kebutuhan_lulusan }}</span>
                            </div>
                            <div class="row mb-2 border-thin pb-2">
                                <span class="col-sm-5 text-secondary">Bulan Pertama Menerima Mahasiswa</span>
                                <span class="col-sm-7 text-dark">{{ $programstudi->bulan_terima_mhs ?? '-' }}</span>
                            </div>
                            <div class="row mb-2 border-thin pb-2">
                                <span class="col-sm-5 text-secondary">Tahun Pertama Menerima Mahasiswa</span>
                                <span class="col-sm-7 text-dark">{{ $programstudi->tahun_terima_mhs ?? '-' }}</span>
                            </div>
                            <div class="row mb-2 border-thin pb-2">
                                <span class="col-sm-5 text-secondary">Status</span>
                                <span class="col-sm-7 fw-bold text-dark">{!! $programstudi->status
                                    ? '<span class="text-success">Aktif</span>'
                                    : '<span class="text-danger">Tidak Aktif</span>' !!}</span>
                            </div>
                        </div>
                    </div>

                    {{-- SECTION 2: SK Akreditasi --}}
                    <br>
                    <h5 class="card-title p-0 mb-3 border-bottom border-success border-2 pb-2 text-success">SK Akreditasi
                    </h5>
                    <div class="row px-2">
                        <div class="col-lg-6">
                            <div class="row mb-2 border-thin pb-2">
                                <span class="col-sm-5 text-secondary">Badan Akreditasi</span>
                                <span class="col-sm-7 text-dark">{{ $programstudi->akreditasi_badan ?? '-' }}</span>
                            </div>
                            <div class="row mb-2 border-thin pb-2">
                                <span class="col-sm-5 text-secondary">No. SK Akreditasi</span>
                                <span class="col-sm-7 text-dark">{{ $programstudi->akreditasi_no_sk ?? '-' }}</span>
                            </div>
                            <div class="row mb-2 border-thin pb-2">
                                <span class="col-sm-5 text-secondary">Tanggal SK Akreditasi</span>
                                <span
                                    class="col-sm-7 text-dark">{{ $programstudi->akreditasi_tgl_sk ? $programstudi->akreditasi_tgl_sk->translatedFormat('d F Y') : '-' }}</span>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="row mb-2 border-thin pb-2">
                                <span class="col-sm-5 text-secondary">Peringkat Akreditasi</span>
                                <span class="col-sm-7 text-dark">{{ $programstudi->akreditasi_peringkat ?? '-' }}</span>
                            </div>
                            <div class="row mb-2 border-thin pb-2">
                                <span class="col-sm-5 text-secondary">Masa Berlaku</span>
                                <span
                                    class="col-sm-7 text-dark">{{ $programstudi->akreditasi_masa_berlaku ?? '-' }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- SECTION 3: SK Pendirian --}}
                    <br>
                    <h5 class="card-title p-0 mb-3 border-bottom border-success border-2 pb-2 text-success">SK Pendirian
                    </h5>
                    <div class="row px-2">
                        <div class="col-lg-6">
                            <div class="row mb-2 border-thin pb-2">
                                <span class="col-sm-5 text-secondary">No. SK Pendirian</span>
                                <span class="col-sm-7 text-dark">{{ $programstudi->pendirian_no_sk ?? '-' }}</span>
                            </div>
                            <div class="row mb-2 border-thin pb-2">
                                <span class="col-sm-5 text-secondary">Tanggal SK Pendirian</span>
                                <span
                                    class="col-sm-7 text-dark">{{ $programstudi->pendirian_tgl_sk ? $programstudi->pendirian_tgl_sk->translatedFormat('d F Y') : '-' }}</span>
                            </div>
                            <div class="row mb-2 border-thin pb-2">
                                <span class="col-sm-5 text-secondary">Penandatangan SK</span>
                                <span
                                    class="col-sm-7 text-dark">{{ $programstudi->pendirian_penandatangan ?? '-' }}</span>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="row mb-2 border-thin pb-2">
                                <span class="col-sm-5 text-secondary">Tanggal Pendirian</span>
                                <span
                                    class="col-sm-7 text-dark">{{ $programstudi->pendirian_tgl ? $programstudi->pendirian_tgl->translatedFormat('d F Y') : '-' }}</span>
                            </div>
                            <div class="row mb-2 border-thin pb-2">
                                <span class="col-sm-5 text-secondary">URL File SK Pendirian</span>
                                <span class="col-sm-7 text-dark">{{ $programstudi->pendirian_url_sk ?? '-' }}</span>
                            </div>
                            <div class="row mb-2 border-thin pb-2">
                                <span class="col-sm-5 text-secondary">File SK Pendirian</span>
                                <span class="col-sm-7 text-dark">
                                    @if ($programstudi->pendirian_file_sk)
                                        <a href="{{ asset('storage/' . $programstudi->pendirian_file_sk) }}"
                                            target="_blank" class="text-primary fw-bold">
                                            <i class="bi bi-file-earmark-pdf me-1"></i> Download File
                                        </a>
                                    @else
                                        -
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- SECTION 4: Alamat --}}
                    <br>
                    <h5 class="card-title p-0 mb-3 border-bottom border-success border-2 pb-2 text-success">Alamat</h5>
                    <div class="row px-2">
                        <div class="col-lg-6">
                            <div class="row mb-2 border-thin pb-2">
                                <span class="col-sm-5 text-secondary">Alamat</span>
                                <span class="col-sm-7 text-dark">{{ $programstudi->alamat ?? '-' }}</span>
                            </div>
                            <div class="row mb-2 border-thin pb-2">
                                <span class="col-sm-5 text-secondary">Kode Pos</span>
                                <span class="col-sm-7 text-dark">{{ $programstudi->kodepos ?? '-' }}</span>
                            </div>
                            <div class="row mb-2 border-thin pb-2">
                                <span class="col-sm-5 text-secondary">Telepon</span>
                                <span class="col-sm-7 text-dark">{{ $programstudi->telepon ?? '-' }}</span>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="row mb-2 border-thin pb-2">
                                <span class="col-sm-5 text-secondary">Fax</span>
                                <span class="col-sm-7 text-dark">{{ $programstudi->fax ?? '-' }}</span>
                            </div>
                            <div class="row mb-2 border-thin pb-2">
                                <span class="col-sm-5 text-secondary">Email</span>
                                <span class="col-sm-7 text-dark">{{ $programstudi->email ?? '-' }}</span>
                            </div>
                            <div class="row mb-2 border-thin pb-2">
                                <span class="col-sm-5 text-secondary">Website</span>
                                <span class="col-sm-7 text-dark">{{ $programstudi->website ?? '-' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
