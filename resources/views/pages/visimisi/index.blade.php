@extends('pages.dashboard.template')

@section('content')
    <div class="pagetitle">
        <h1>Visi dan Misi</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Beranda</a></li>
                <li class="breadcrumb-item">Master</li>
                <li class="breadcrumb-item">Program Studi</li>
                <li class="breadcrumb-item">Profil Program Studi</li>
                <li class="breadcrumb-item active">Visi dan Misi</li>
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
                             alt="Logo Prodi" 
                             class="img-fluid rounded border shadow-sm" 
                             style="width: 200px; height: 200px; object-fit: cover;">
                    </div>
                    <h6 class="fw-bold mb-0">Logo <span class="text-danger">**</span></h6>
                </div>
                <div class="list-group list-group-flush border-top">
                    <a href="{{ route('programstudi.show', $programstudi->id) }}" class="list-group-item list-group-item-action py-3 px-4 text-secondary">
                        <i class="bi bi-person-lines-fill me-2"></i> Detail Profil
                    </a>
                    <a href="#" class="list-group-item list-group-item-action active bg-info border-info py-3 px-4">
                        <i class="bi bi-eye me-2"></i> Visi dan Misi
                    </a>
                    <a href="#" class="list-group-item list-group-item-action py-3 px-4 text-secondary">
                        <i class="bi bi-people me-2"></i> Kerja Sama
                    </a>
                    <div class="dropdown">
                        <a href="#" class="list-group-item list-group-item-action py-3 px-4 text-secondary d-flex justify-content-between align-items-center" data-bs-toggle="collapse" data-bs-target="#riwayatAcc">
                            <span><i class="bi bi-journal-text me-2"></i> Riwayat Akreditasi</span>
                            <i class="bi bi-chevron-down"></i>
                        </a>
                        <div class="collapse" id="riwayatAcc">
                            <a href="#" class="list-group-item list-group-item-action py-2 px-5 small text-secondary">List Riwayat</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Main Content Kanan --}}
        <div class="col-lg-9">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3 border-0">
                    <h5 class="card-title m-0 p-0 text-muted small">Detail Visi dan Misi</h5>
                    <a href="{{ route('programstudi.index') }}" class="btn btn-info btn-sm text-white py-2 px-3">
                        <i class="bi bi-chevron-left me-1"></i> Kembali ke Daftar
                    </a>
                </div>
                <div class="card-body pt-0">
                    {{-- Header Info Box --}}
                    <div class="bg-light p-3 rounded mb-4 border-start border-4 border-info">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-borderless table-sm mb-0">
                                    <tr>
                                        <td width="35%" class="text-secondary">Kode Unit</td>
                                        <td width="5%">:</td>
                                        <td class="fw-bold">{{ $programstudi->kode_prodi }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Nama Unit</td>
                                        <td>:</td>
                                        <td class="fw-bold">{{ $programstudi->tingkat_pendidikan }} - {{ $programstudi->nama_prodi }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Tanggal Berdiri</td>
                                        <td>:</td>
                                        <td>{{ $programstudi->pendirian_tgl ? $programstudi->pendirian_tgl->translatedFormat('d F Y') : '-' }}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-borderless table-sm mb-0">
                                    <tr>
                                        <td width="35%" class="text-secondary">SK Akreditasi</td>
                                        <td width="5%">:</td>
                                        <td>{{ $programstudi->akreditasi_no_sk ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Akreditasi</td>
                                        <td>:</td>
                                        <td>{{ $programstudi->akreditasi_peringkat ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Masa Berlaku</td>
                                        <td>:</td>
                                        <td>{{ $programstudi->akreditasi_masa_berlaku ?? '-' }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{-- Visi dan Misi Table --}}
                    <div class="table-responsive border rounded">
                        <table class="table table-bordered mb-0">
                            <thead class="bg-dark text-white">
                                <tr>
                                    <th class="py-2 px-3 text-center" style="background-color: #3e5569; color: white;">Visi dan Misi</th>
                                    <th width="10%" class="py-2 px-3 text-center" style="background-color: #3e5569; color: white;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="p-4">
                                        <div class="mb-4">
                                            <h6 class="fw-bold text-primary mb-2"><i class="bi bi-bullseye me-2"></i> Visi</h6>
                                            <div class="ps-4">
                                                {!! $visimisi->visi !!}
                                            </div>
                                        </div>
                                        <hr class="text-muted opacity-25">
                                        <div class="mb-4">
                                            <h6 class="fw-bold text-success mb-2"><i class="bi bi-journal-check me-2"></i> Misi</h6>
                                            <div class="ps-4">
                                                {!! $visimisi->misi !!}
                                            </div>
                                        </div>
                                        <hr class="text-muted opacity-25">
                                        <div class="mb-4">
                                            <h6 class="fw-bold text-info mb-2"><i class="bi bi-flag me-2"></i> Tujuan</h6>
                                            <div class="ps-4">
                                                {!! $visimisi->tujuan !!}
                                            </div>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold text-warning mb-2"><i class="bi bi-star me-2"></i> Sasaran</h6>
                                            <div class="ps-4">
                                                {!! $visimisi->sasaran !!}
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center align-middle">
                                        <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editVisiMisi">
                                            <i class="bi bi-pencil-fill text-white"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Edit --}}
    <div class="modal fade" id="editVisiMisi" tabindex="-1" aria-labelledby="editVisiMisiLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form action="{{ route('visimisi.update', $visimisi->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editVisiMisiLabel">Ubah Visi dan Misi</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="visi" class="form-label fw-bold">Visi</label>
                            <textarea name="visi" id="editor_visi" class="form-control" rows="3" required>{{ $visimisi->visi }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label for="misi" class="form-label fw-bold">Misi</label>
                            <textarea name="misi" id="editor_misi" class="form-control" rows="5" required>{{ $visimisi->misi }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label for="tujuan" class="form-label fw-bold">Tujuan</label>
                            <textarea name="tujuan" id="editor_tujuan" class="form-control" rows="3">{{ $visimisi->tujuan }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label for="sasaran" class="form-label fw-bold">Sasaran</label>
                            <textarea name="sasaran" id="editor_sasaran" class="form-control" rows="3">{{ $visimisi->sasaran }}</textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            // Function to initialize CKEditor
            function initCKEditor(id, height) {
                if (document.getElementById(id)) {
                    CKEDITOR.replace(id, {
                        versionCheck: false,
                        height: height
                    });
                }
            }

            // Initialize editors
            initCKEditor('editor_visi', 150);
            initCKEditor('editor_misi', 300);
            initCKEditor('editor_tujuan', 150);
            initCKEditor('editor_sasaran', 150);

            // Sync CKEditor data before form submission
            $('#editVisiMisi form').on('submit', function() {
                for (instance in CKEDITOR.instances) {
                    CKEDITOR.instances[instance].updateElement();
                }
            });

            // Fix modal focus issue for CKEditor
            $('#editVisiMisi').on('shown.bs.modal', function() {
                $(this).removeAttr('tabindex'); // Allow focus on CKEditor dialogs/popups
            });
        });
    </script>
@endpush
