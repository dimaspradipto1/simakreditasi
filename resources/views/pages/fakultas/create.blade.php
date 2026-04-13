@extends('pages.dashboard.template')

@section('content')
    <div class="pagetitle">
        <h1>Tambah Fakultas</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item">Master Data</li>
                <li class="breadcrumb-item"><a href="{{ route('fakultas.index') }}">Fakultas</a></li>
                <li class="breadcrumb-item active">Tambah</li>
            </ol>
        </nav>
    </div>

    <form action="{{ route('fakultas.store') }}" method="POST">
        @csrf
        <div class="card border-top border-success border-4">
            <div class="card-header bg-white d-flex justify-content-end gap-2 py-3">
                <a href="{{ route('fakultas.index') }}" class="btn btn-info btn-sm text-white py-2 px-3">
                    <i class="fa-solid fa-arrow-rotate-left me-2"></i> Kembali ke Daftar
                </a>
                <button type="submit" class="btn btn-success btn-sm text-white py-2 px-3">
                    <i class="fa-regular fa-floppy-disk me-2"></i> Simpan
                </button>
            </div>
            <div class="card-body pt-4">
                <div class="row">
                    {{-- Kolom Kiri --}}
                    <div class="col-lg-6 px-4">
                        <div class="row mb-3 align-items-center border-thin pb-2">
                            <label class="col-sm-4 col-form-label text-secondary">Jenis</label>
                            <div class="col-sm-8">
                                <div class="d-flex gap-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="jenis_fakultas" id="jenis1"
                                            value="Fakultas"
                                            {{ old('jenis_fakultas', 'Fakultas') == 'Fakultas' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="jenis1">Fakultas</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="jenis_fakultas" id="jenis2"
                                            value="Jurusan" {{ old('jenis_fakultas') == 'Jurusan' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="jenis2">Jurusan</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3 align-items-center border-thin pb-2">
                            <label for="parent" class="col-sm-4 col-form-label text-secondary">Parent Fakultas<span
                                    class="text-danger">*</span></label>
                            <div class="col-sm-8">
                                <select class="form-select" id="parent" disabled>
                                    <option selected>Universitas Ibnu Sina</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3 align-items-center border-thin pb-2">
                            <label for="kode_fakultas" class="col-sm-4 col-form-label text-secondary">Kode
                                Fakultas<span class="text-danger">*</span></label>
                            <div class="col-sm-8">
                                <input type="text" name="kode_fakultas"
                                    class="form-control @error('kode_fakultas') is-invalid @enderror" id="kode_fakultas"
                                    value="{{ old('kode_fakultas') }}">
                                @error('kode_fakultas')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3 align-items-center border-thin pb-2">
                            <label for="nama_fakultas" class="col-sm-4 col-form-label text-secondary">Nama
                                Fakultas<span class="text-danger">*</span></label>
                            <div class="col-sm-8">
                                <input type="text" name="nama_fakultas"
                                    class="form-control @error('nama_fakultas') is-invalid @enderror" id="nama_fakultas"
                                    value="{{ old('nama_fakultas') }}">
                                @error('nama_fakultas')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3 align-items-center border-thin pb-2">
                            <label for="nama_singkat" class="col-sm-4 col-form-label text-secondary">Nama
                                Singkat</label>
                            <div class="col-sm-8">
                                <input type="text" name="nama_singkat"
                                    class="form-control @error('nama_singkat') is-invalid @enderror" id="nama_singkat"
                                    value="{{ old('nama_singkat') }}">
                                @error('nama_singkat')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3 align-items-start border-thin pb-2">
                            <label for="alamat" class="col-sm-4 col-form-label text-secondary pt-1">Alamat</label>
                            <div class="col-sm-8">
                                <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror" id="alamat" rows="3">{{ old('alamat') }}</textarea>
                                @error('alamat')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Kolom Kanan --}}
                    <div class="col-lg-6 px-4">
                        <div class="row mb-3 align-items-center border-thin pb-2">
                            <label for="kodepos" class="col-sm-4 col-form-label text-secondary">Kode Pos</label>
                            <div class="col-sm-8">
                                <input type="text" name="kodepos"
                                    class="form-control @error('kodepos') is-invalid @enderror" id="kodepos"
                                    value="{{ old('kodepos') }}">
                                @error('kodepos')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3 align-items-center border-thin pb-2">
                            <label for="telpon" class="col-sm-4 col-form-label text-secondary">Telepon</label>
                            <div class="col-sm-8">
                                <input type="text" name="telpon"
                                    class="form-control @error('telpon') is-invalid @enderror" id="telpon"
                                    value="{{ old('telpon') }}">
                                @error('telpon')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3 align-items-center border-thin pb-2">
                            <label for="fax" class="col-sm-4 col-form-label text-secondary">Fax</label>
                            <div class="col-sm-8">
                                <input type="text" name="fax"
                                    class="form-control @error('fax') is-invalid @enderror" id="fax"
                                    value="{{ old('fax') }}">
                                @error('fax')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3 align-items-center border-thin pb-2">
                            <label for="email" class="col-sm-4 col-form-label text-secondary">Email</label>
                            <div class="col-sm-8">
                                <input type="email" name="email"
                                    class="form-control @error('email') is-invalid @enderror" id="email"
                                    value="{{ old('email') }}">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3 align-items-center border-thin pb-2">
                            <label for="website" class="col-sm-4 col-form-label text-secondary">Website</label>
                            <div class="col-sm-8">
                                <input type="text" name="website"
                                    class="form-control @error('website') is-invalid @enderror" id="website"
                                    value="{{ old('website') }}">
                                @error('website')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3 align-items-center border-thin pb-2">
                            <label class="col-sm-4 col-form-label text-secondary">Status</label>
                            <div class="col-sm-8">
                                <div class="d-flex gap-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="is_active" id="status1"
                                            value="1" {{ old('is_active', '1') == '1' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="status1">Aktif</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="is_active" id="status2"
                                            value="0" {{ old('is_active') == '0' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="status2">Tidak Aktif</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
