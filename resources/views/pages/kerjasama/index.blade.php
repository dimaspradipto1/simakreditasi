@extends('pages.dashboard.template')

@section('content')
    <div class="pagetitle">
        <h1>Kerja Sama</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Beranda</a></li>
                <li class="breadcrumb-item">Master Data</li>
                <li class="breadcrumb-item"><a href="{{ route('programstudi.index') }}">Program Studi</a></li>
                <li class="breadcrumb-item active">Kerja Sama</li>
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
                        class="list-group-item list-group-item-action py-3 px-4">
                        <i class="bi bi-person-lines-fill me-2 text-secondary"></i> <span class="text-secondary">Detail
                            Profil</span>
                    </a>
                    <a href="{{ route('visimisi.index', ['program_studi_id' => $programstudi->id]) }}"
                        class="list-group-item list-group-item-action py-3 px-4">
                        <i class="bi bi-eye me-2 text-secondary"></i> <span class="text-secondary">Visi dan Misi</span>
                    </a>
                    <a href="#" class="list-group-item list-group-item-action active bg-info border-info py-3 px-4">
                        <i class="bi bi-people me-2"></i> Kerja Sama
                    </a>
                    <div class="dropdown">
                        <a href="#"
                            class="list-group-item list-group-item-action py-3 px-4 text-secondary d-flex justify-content-between align-items-center"
                            data-bs-toggle="collapse" data-bs-target="#riwayatAcc">
                            <span><i class="bi bi-journal-text me-2"></i> Riwayat Akreditasi</span>
                            <i class="bi bi-chevron-down"></i>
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
                <div class="card-body pt-3">
                    {{-- Header Info --}}
                    {{-- Header Info Section --}}
                    <div class="row g-3 mb-4">
                        <div class="col-md-12">
                            <div class="p-4 rounded-4 shadow-sm border-0 position-relative overflow-hidden" 
                                 style="background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); border: 1px solid rgba(34, 197, 94, 0.2) !important;">
                                {{-- Background Decoration --}}
                                <div class="position-absolute" style="top: -20px; right: -20px; opacity: 0.05;">
                                    <i class="bi bi-mortarboard" style="font-size: 150px;"></i>
                                </div>

                                <div class="row align-items-center position-relative">
                                    <div class="col-lg-7 border-end-lg">
                                        <div class="d-flex align-items-center mb-3">
                                            <div class="bg-success bg-opacity-10 p-2 rounded-3 me-3">
                                                <i class="bi bi-mortarboard-fill text-success fs-4"></i>
                                            </div>
                                            <div>
                                                <h6 class="text-success fw-bold p-0 m-0" style="letter-spacing: 0.5px; font-size: 0.75rem; text-transform: uppercase;">Informasi Program Studi</h6>
                                                <h4 class="text-dark fw-bold m-0">{{ $programstudi->tingkat_pendidikan }} - {{ $programstudi->nama_prodi }}</h4>
                                            </div>
                                        </div>
                                        
                                        <div class="row g-3">
                                            <div class="col-sm-6">
                                                <div class="d-flex align-items-center text-muted small">
                                                    <i class="bi bi-hash me-2 text-success"></i>
                                                    <span class="me-2">Kode Unit:</span>
                                                    <span class="text-dark fw-bold">{{ $programstudi->kode_prodi }}</span>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="d-flex align-items-center text-muted small">
                                                    <i class="bi bi-calendar3 me-2 text-success"></i>
                                                    <span class="me-2">Berdiri:</span>
                                                    <span class="text-dark fw-bold">{{ $programstudi->pendirian_tgl ? $programstudi->pendirian_tgl->translatedFormat('d F Y') : '-' }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-lg-5 ps-lg-4 mt-3 mt-lg-0">
                                        <div class="d-flex align-items-center mb-3">
                                            <div class="bg-warning bg-opacity-10 p-2 rounded-3 me-3">
                                                <i class="bi bi-award-fill text-warning fs-4"></i>
                                            </div>
                                            <div>
                                                <h6 class="text-warning fw-bold p-0 m-0" style="letter-spacing: 0.5px; font-size: 0.75rem; text-transform: uppercase;">Status Akreditasi</h6>
                                                <div class="d-flex align-items-center">
                                                    <span class="badge bg-success px-3 py-2 rounded-pill shadow-sm me-2">
                                                        <i class="bi bi-patch-check-fill me-1"></i> {{ $programstudi->akreditasi_peringkat ?? '-' }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="row g-2">
                                            <div class="col-12">
                                                <div class="d-flex align-items-center text-muted small mb-1">
                                                    <i class="bi bi-file-earmark-text me-2 text-warning"></i>
                                                    <span class="me-2">No SK:</span>
                                                    <span class="text-dark fw-medium truncate-text" style="max-width: 200px;">{{ $programstudi->akreditasi_no_sk ?? '-' }}</span>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="d-flex align-items-center text-muted small">
                                                    <i class="bi bi-clock-history me-2 text-warning"></i>
                                                    <span class="me-2">Hingga:</span>
                                                    <span class="text-dark fw-bold">{{ $programstudi->akreditasi_masa_berlaku ?? '-' }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Actions & Filters --}}
                    <div class="row mb-3 align-items-end">
                        <div class="col-md-3">
                            <label class="small fw-bold text-secondary mb-1">Bidang</label>
                            <select id="filter-bidang" class="form-select form-select-sm">
                                <option value="">-- Semua Bidang --</option>
                                <option value="Pendidikan">Pendidikan</option>
                                <option value="Penelitian">Penelitian</option>
                                <option value="Pengabdian kepada Masyarakat">Pengabdian kepada Masyarakat</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="small fw-bold text-secondary mb-1">Tingkat</label>
                            <select id="filter-tingkat" class="form-select form-select-sm">
                                <option value="">-- Semua Tingkat --</option>
                                <option value="Internasional">Internasional</option>
                                <option value="Nasional">Nasional</option>
                                <option value="Lokal/Wilayah">Lokal/Wilayah</option>
                            </select>
                        </div>
                        <div class="col-md-6 d-flex justify-content-end gap-2">
                            <a href="{{ route('programstudi.index') }}" class="btn btn-info btn-sm text-white py-2 px-3">
                                <i class="bi bi-chevron-left me-1"></i> Kembali ke Daftar
                            </a>
                            <a href="{{ route('kerjasama.create', ['program_studi_id' => $programstudi->id]) }}"
                                class="btn btn-success btn-sm text-white py-2 px-3">
                                <i class="bi bi-plus-lg me-1"></i> Tambah
                            </a>
                        </div>
                    </div>

                    {{-- Data Table --}}
                    <div class="table-responsive">
                        {!! $dataTable->table(['class' => 'table table-hover table-bordered w-100', 'id' => 'kerjasama-table']) !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {!! $dataTable->scripts() !!}
    <script>
        $(document).ready(function() {
            $('#filter-bidang, #filter-tingkat').on('change', function() {
                window.LaravelDataTables["kerjasama-table"].draw();
            });

            // Pass filters to DataTable
            $('#kerjasama-table').on('preXhr.dt', function(e, settings, data) {
                data.bidang = $('#filter-bidang').val();
                data.tingkat = $('#filter-tingkat').val();
            });
        });
    </script>
@endpush
