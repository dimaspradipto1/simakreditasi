@extends('pages.dashboard.template')

@section('content')
    <div class="pagetitle">
        <h1>Edit Program Studi</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item">Master Data</li>
                <li class="breadcrumb-item"><a href="{{ route('programstudi.index') }}">Program Studi</a></li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </nav>
    </div>

    <form action="{{ route('programstudi.update', $programstudi->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="card border-top border-success border-4">
            <div class="card-header bg-white d-flex justify-content-end gap-2 py-3">
                <a href="{{ route('programstudi.index') }}" class="btn btn-info btn-sm text-white py-2 px-3">
                    <i class="fa-solid fa-arrow-left-long me-2"></i> Kembali ke Daftar
                </a>
                <button type="submit" class="btn btn-success btn-sm text-white py-2 px-3">
                    <i class="fa-regular fa-floppy-disk me-2"></i> Simpan Perubahan
                </button>
            </div>
            <div class="card-body pt-4">
                {{-- SECTION 1: Data Program Studi --}}
                <h5 class="card-title p-0 mb-3 border-bottom border-success border-2 pb-2 text-success">Data Program Studi</h5>
                <div class="row">
                    <div class="col-lg-6 px-4 border-end">
                        <div class="row mb-3 align-items-center border-thin pb-2">
                            <label for="fakultas_id" class="col-sm-4 col-form-label text-secondary">Fakultas / Jurusan<span class="text-danger">*</span></label>
                            <div class="col-sm-8">
                                <select name="fakultas_id" class="form-select @error('fakultas_id') is-invalid @enderror" id="fakultas_id">
                                    <option value="">-- Pilih Fakultas / Jurusan --</option>
                                    @foreach($fakultas as $f)
                                        <option value="{{ $f->id }}" {{ old('fakultas_id', $programstudi->fakultas_id) == $f->id ? 'selected' : '' }}>{{ $f->nama_fakultas }}</option>
                                    @endforeach
                                </select>
                                @error('fakultas_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="row mb-3 align-items-center border-thin pb-2">
                            <label for="prodi_feeder" class="col-sm-4 col-form-label text-secondary">Prodi Feeder<span class="text-danger">*</span></label>
                            <div class="col-sm-8">
                                <input type="text" name="prodi_feeder" class="form-control @error('prodi_feeder') is-invalid @enderror" id="prodi_feeder" placeholder="Cari Nama Prodi dari Feeder PDDIKTI" value="{{ old('prodi_feeder', $programstudi->prodi_feeder) }}">
                                @error('prodi_feeder') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="row mb-3 align-items-center border-thin pb-2">
                            <label for="kode_prodi" class="col-sm-4 col-form-label text-secondary">Kode Prodi<span class="text-danger">*</span> <i class="bi bi-info-circle text-info"></i></label>
                            <div class="col-sm-8">
                                <input type="text" name="kode_prodi" class="form-control @error('kode_prodi') is-invalid @enderror" id="kode_prodi" value="{{ old('kode_prodi', $programstudi->kode_prodi) }}">
                                @error('kode_prodi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="row mb-3 align-items-center border-thin pb-2">
                            <label for="nama_prodi" class="col-sm-4 col-form-label text-secondary">Nama Prodi<span class="text-danger">*</span> <i class="bi bi-info-circle text-info"></i></label>
                            <div class="col-sm-8">
                                <input type="text" name="nama_prodi" class="form-control @error('nama_prodi') is-invalid @enderror" id="nama_prodi" value="{{ old('nama_prodi', $programstudi->nama_prodi) }}">
                                @error('nama_prodi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="row mb-3 align-items-center border-thin pb-2">
                            <label for="nama_singkat" class="col-sm-4 col-form-label text-secondary">Nama Singkat</label>
                            <div class="col-sm-8">
                                <input type="text" name="nama_singkat" class="form-control @error('nama_singkat') is-invalid @enderror" id="nama_singkat" value="{{ old('nama_singkat', $programstudi->nama_singkat) }}">
                                @error('nama_singkat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="row mb-3 align-items-center border-thin pb-2">
                            <label for="tingkat_pendidikan" class="col-sm-4 col-form-label text-secondary">Program Pendidikan<span class="text-danger">*</span></label>
                            <div class="col-sm-8">
                                <select name="tingkat_pendidikan" class="form-select @error('tingkat_pendidikan') is-invalid @enderror" id="tingkat_pendidikan">
                                    <option value="">-- Pilih Program Pendidikan --</option>
                                    @foreach(['D3' => 'D3 - Diploma', 'S1' => 'S1 - Sarjana', 'S2' => 'S2 - Magister', 'S3' => 'S3 - Doktor', 'Profesi' => 'Profesi'] as $val => $label)
                                        <option value="{{ $val }}" {{ old('tingkat_pendidikan', $programstudi->tingkat_pendidikan) == $val ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('tingkat_pendidikan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 px-4">
                        <div class="row mb-3 align-items-center border-thin pb-2">
                            <label class="col-sm-4 col-form-label text-secondary">Kelompok Prodi<span class="text-danger">*</span></label>
                            <div class="col-sm-8">
                                <div class="d-flex gap-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="kelompok_prodi" id="kelompok1" value="Sosial Humaniora" {{ old('kelompok_prodi', $programstudi->kelompok_prodi) == 'Sosial Humaniora' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="kelompok1">Sosial Humaniora</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="kelompok_prodi" id="kelompok2" value="Sains Teknologi" {{ old('kelompok_prodi', $programstudi->kelompok_prodi) == 'Sains Teknologi' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="kelompok2">Sains Teknologi</label>
                                    </div>
                                </div>
                                @error('kelompok_prodi') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="row mb-3 align-items-center border-thin pb-2">
                            <label class="col-sm-4 col-form-label text-secondary">Kebutuhan Lulusan<span class="text-danger">*</span></label>
                            <div class="col-sm-8">
                                <div class="d-flex gap-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="kebutuhan_lulusan" id="kebutuhan1" value="Tinggi" {{ old('kebutuhan_lulusan', $programstudi->kebutuhan_lulusan) == 'Tinggi' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="kebutuhan1">Tinggi</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="kebutuhan_lulusan" id="kebutuhan2" value="Rendah" {{ old('kebutuhan_lulusan', $programstudi->kebutuhan_lulusan) == 'Rendah' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="kebutuhan2">Rendah</label>
                                    </div>
                                </div>
                                @error('kebutuhan_lulusan') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="row mb-3 align-items-center border-thin pb-2">
                            <label for="bulan_terima_mhs" class="col-sm-4 col-form-label text-secondary">Bulan Pertama Terima Mahasiswa</label>
                            <div class="col-sm-8">
                                <select name="bulan_terima_mhs" class="form-select @error('bulan_terima_mhs') is-invalid @enderror" id="bulan_terima_mhs">
                                    <option value="">-- Pilih Bulan --</option>
                                    @foreach(['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'] as $bulan)
                                        <option value="{{ $bulan }}" {{ old('bulan_terima_mhs', $programstudi->bulan_terima_mhs) == $bulan ? 'selected' : '' }}>{{ $bulan }}</option>
                                    @endforeach
                                </select>
                                @error('bulan_terima_mhs') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="row mb-3 align-items-center border-thin pb-2">
                            <label for="tahun_terima_mhs" class="col-sm-4 col-form-label text-secondary">Tahun Pertama Terima Mahasiswa</label>
                            <div class="col-sm-8">
                                <input type="number" name="tahun_terima_mhs" class="form-control @error('tahun_terima_mhs') is-invalid @enderror" id="tahun_terima_mhs" value="{{ old('tahun_terima_mhs', $programstudi->tahun_terima_mhs) }}">
                                @error('tahun_terima_mhs') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="row mb-3 align-items-center border-thin pb-2">
                            <label class="col-sm-4 col-form-label text-secondary">Status</label>
                            <div class="col-sm-8">
                                <div class="d-flex gap-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="status" id="status1" value="1" {{ old('status', $programstudi->status) == '1' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="status1">Aktif</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="status" id="status2" value="0" {{ old('status', $programstudi->status) == '0' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="status2">Tidak Aktif</label>
                                    </div>
                                </div>
                                @error('status') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SECTION 2: SK Akreditasi --}}
                <br>
                <h5 class="card-title p-0 mb-3 border-bottom border-success border-2 pb-2 text-success">SK Akreditasi</h5>
                <div class="row">
                    <div class="col-lg-6 px-4">
                        <div class="row mb-3 align-items-center border-thin pb-2">
                            <label for="akreditasi_badan" class="col-sm-4 col-form-label text-secondary">Badan Akreditasi</label>
                            <div class="col-sm-8">
                                <input type="text" name="akreditasi_badan" class="form-control @error('akreditasi_badan') is-invalid @enderror" id="akreditasi_badan" value="{{ old('akreditasi_badan', $programstudi->akreditasi_badan) }}">
                                @error('akreditasi_badan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="row mb-3 align-items-center border-thin pb-2">
                            <label for="akreditasi_peringkat" class="col-sm-4 col-form-label text-secondary">Peringkat Akreditasi</label>
                            <div class="col-sm-8">
                                <input type="text" name="akreditasi_peringkat" class="form-control @error('akreditasi_peringkat') is-invalid @enderror" id="akreditasi_peringkat" value="{{ old('akreditasi_peringkat', $programstudi->akreditasi_peringkat) }}">
                                @error('akreditasi_peringkat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="row mb-3 align-items-center border-thin pb-2">
                            <label for="akreditasi_no_sk" class="col-sm-4 col-form-label text-secondary">No. SK Akreditasi</label>
                            <div class="col-sm-8">
                                <input type="text" name="akreditasi_no_sk" class="form-control @error('akreditasi_no_sk') is-invalid @enderror" id="akreditasi_no_sk" value="{{ old('akreditasi_no_sk', $programstudi->akreditasi_no_sk) }}">
                                @error('akreditasi_no_sk') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 px-4">
                        <div class="row mb-3 align-items-center border-thin pb-2">
                            <label for="akreditasi_masa_berlaku" class="col-sm-4 col-form-label text-secondary">Masa Berlaku</label>
                            <div class="col-sm-8">
                                <input type="text" name="akreditasi_masa_berlaku" class="form-control @error('akreditasi_masa_berlaku') is-invalid @enderror" id="akreditasi_masa_berlaku" value="{{ old('akreditasi_masa_berlaku', $programstudi->akreditasi_masa_berlaku) }}">
                                @error('akreditasi_masa_berlaku') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="row mb-3 align-items-center border-thin pb-2">
                            <label for="akreditasi_tgl_sk" class="col-sm-4 col-form-label text-secondary">Tanggal SK Akreditasi</label>
                            <div class="col-sm-8">
                                <input type="date" name="akreditasi_tgl_sk" class="form-control @error('akreditasi_tgl_sk') is-invalid @enderror" id="akreditasi_tgl_sk" value="{{ old('akreditasi_tgl_sk', $programstudi->akreditasi_tgl_sk) }}">
                                @error('akreditasi_tgl_sk') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SECTION 3: SK Pendirian --}}
                <br>
                <h5 class="card-title p-0 mb-3 border-bottom border-success border-2 pb-2 text-success">SK Pendirian</h5>
                <div class="row">
                    <div class="col-lg-6 px-4">
                        <div class="row mb-3 align-items-center border-thin pb-2">
                            <label for="pendirian_no_sk" class="col-sm-4 col-form-label text-secondary">No. SK Pendirian</label>
                            <div class="col-sm-8">
                                <input type="text" name="pendirian_no_sk" class="form-control @error('pendirian_no_sk') is-invalid @enderror" id="pendirian_no_sk" value="{{ old('pendirian_no_sk', $programstudi->pendirian_no_sk) }}">
                                @error('pendirian_no_sk') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="row mb-3 align-items-center border-thin pb-2">
                            <label for="pendirian_tgl_sk" class="col-sm-4 col-form-label text-secondary">Tanggal SK Pendirian</label>
                            <div class="col-sm-8">
                                <input type="date" name="pendirian_tgl_sk" class="form-control @error('pendirian_tgl_sk') is-invalid @enderror" id="pendirian_tgl_sk" value="{{ old('pendirian_tgl_sk', $programstudi->pendirian_tgl_sk) }}">
                                @error('pendirian_tgl_sk') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="row mb-3 align-items-center border-thin pb-2">
                            <label for="pendirian_penandatangan" class="col-sm-4 col-form-label text-secondary">Penandatangan SK</label>
                            <div class="col-sm-8">
                                <input type="text" name="pendirian_penandatangan" class="form-control @error('pendirian_penandatangan') is-invalid @enderror" id="pendirian_penandatangan" value="{{ old('pendirian_penandatangan', $programstudi->pendirian_penandatangan) }}">
                                @error('pendirian_penandatangan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 px-4">
                        <div class="row mb-3 align-items-center border-thin pb-2">
                            <label for="pendirian_tgl" class="col-sm-4 col-form-label text-secondary">Tanggal Pendirian</label>
                            <div class="col-sm-8">
                                <input type="date" name="pendirian_tgl" class="form-control @error('pendirian_tgl') is-invalid @enderror" id="pendirian_tgl" value="{{ old('pendirian_tgl', $programstudi->pendirian_tgl) }}">
                                @error('pendirian_tgl') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="row mb-3 align-items-center border-thin pb-2">
                            <label for="pendirian_url_sk" class="col-sm-4 col-form-label text-secondary">URL File SK Pendirian</label>
                            <div class="col-sm-8">
                                <input type="url" name="pendirian_url_sk" class="form-control @error('pendirian_url_sk') is-invalid @enderror" id="pendirian_url_sk" value="{{ old('pendirian_url_sk', $programstudi->pendirian_url_sk) }}">
                                @error('pendirian_url_sk') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="row mb-3 align-items-center border-thin pb-2">
                            <label for="pendirian_file_sk" class="col-sm-4 col-form-label text-secondary">File SK Pendirian</label>
                            <div class="col-sm-8">
                                @if($programstudi->pendirian_file_sk)
                                    <div class="mb-2">
                                        <a href="{{ asset('storage/' . $programstudi->pendirian_file_sk) }}" target="_blank" class="btn btn-xs btn-outline-primary py-1 px-2">
                                            <i class="bi bi-file-earmark-check me-1"></i> Lihat File Saat Ini
                                        </a>
                                    </div>
                                @endif
                                <input type="file" name="pendirian_file_sk" class="form-control @error('pendirian_file_sk') is-invalid @enderror" id="pendirian_file_sk">
                                <small class="text-primary mt-1 d-block">pdf, doc, docx, xls, xlsx, ppt, pptx, jpg, jpeg, png (max size: 5MB)</small>
                                @error('pendirian_file_sk') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SECTION 4: Alamat --}}
                <br>
                <h5 class="card-title p-0 mb-3 border-bottom border-success border-2 pb-2 text-success">Alamat</h5>
                <div class="row">
                    <div class="col-lg-6 px-4">
                        <div class="row mb-3 align-items-start border-thin pb-2">
                            <label for="alamat" class="col-sm-4 col-form-label text-secondary pt-1">Alamat</label>
                            <div class="col-sm-8">
                                <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror" id="alamat" rows="4">{{ old('alamat', $programstudi->alamat) }}</textarea>
                                @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="row mb-3 align-items-center border-thin pb-2">
                            <label for="kodepos" class="col-sm-4 col-form-label text-secondary">Kode Pos</label>
                            <div class="col-sm-8">
                                <input type="text" name="kodepos" class="form-control @error('kodepos') is-invalid @enderror" id="kodepos" value="{{ old('kodepos', $programstudi->kodepos) }}">
                                @error('kodepos') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="row mb-3 align-items-center border-thin pb-2">
                            <label for="telepon" class="col-sm-4 col-form-label text-secondary">Telepon</label>
                            <div class="col-sm-8">
                                <input type="text" name="telepon" class="form-control @error('telepon') is-invalid @enderror" id="telepon" value="{{ old('telepon', $programstudi->telepon) }}">
                                @error('telepon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 px-4">
                        <div class="row mb-3 align-items-center border-thin pb-2">
                            <label for="fax" class="col-sm-4 col-form-label text-secondary">Fax</label>
                            <div class="col-sm-8">
                                <input type="text" name="fax" class="form-control @error('fax') is-invalid @enderror" id="fax" value="{{ old('fax', $programstudi->fax) }}">
                                @error('fax') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="row mb-3 align-items-center border-thin pb-2">
                            <label for="email" class="col-sm-4 col-form-label text-secondary">Email</label>
                            <div class="col-sm-8">
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" id="email" value="{{ old('email', $programstudi->email) }}">
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="row mb-3 align-items-center border-thin pb-2">
                            <label for="website" class="col-sm-4 col-form-label text-secondary">Website</label>
                            <div class="col-sm-8">
                                <input type="text" name="website" class="form-control @error('website') is-invalid @enderror" id="website" value="{{ old('website', $programstudi->website) }}">
                                @error('website') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection
