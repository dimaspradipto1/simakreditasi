@extends('pages.dashboard.template')

@section('content')
    <div class="pagetitle">
        <h1>Tambah Pengguna</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('users.index') }}">Pengguna</a></li>
                <li class="breadcrumb-item active">Tambah</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Form Tambah Pengguna</h5>

                        <form action="{{ route('users.store') }}" method="POST" class="row g-3" id="userForm">
                            @csrf
                            <div class="col-md-6">
                                <label for="name" class="form-label">Nama Lengkap</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" id="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" id="email" value="{{ old('email') }}" placeholder="contoh@gmail.com" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="nup_nip" class="form-label">NUP/NIP</label>
                                <input type="text" name="nup_nip" class="form-control @error('nup_nip') is-invalid @enderror" id="nup_nip" value="{{ old('nup_nip') }}" placeholder="Masukkan NUP/NIP">
                                @error('nup_nip')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3">
                                <label for="role" class="form-label">Role Akses</label>
                                <select name="role" class="form-select @error('role') is-invalid @enderror" id="role" required>
                                    <option value="" selected disabled>Pilih Role...</option>
                                    <option value="superadmin" {{ old('role') == 'superadmin' ? 'selected' : '' }}>Superadmin</option>
                                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                                    <option value="ketua sistem informasi" {{ old('role') == 'ketua sistem informasi' ? 'selected' : '' }}>Ketua Sistem Informasi</option>
                                    <option value="ketua perkapalan" {{ old('role') == 'ketua perkapalan' ? 'selected' : '' }}>Ketua Perkapalan</option>
                                </select>
                                @error('role')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3">
                                <label for="is_aktive" class="form-label">Status</label>
                                <select name="is_aktive" class="form-select @error('is_aktive') is-invalid @enderror" id="is_aktive" required>
                                    <option value="1" {{ old('is_aktive', '1') == '1' ? 'selected' : '' }}>Aktif</option>
                                    <option value="0" {{ old('is_aktive') == '0' ? 'selected' : '' }}>Tidak Aktif</option>
                                </select>
                                @error('is_aktive')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" name="password" class="form-control password-input @error('password') is-invalid @enderror" id="password" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                                <input type="password" name="password_confirmation" class="form-control password-input" id="password_confirmation" required>
                            </div>

                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="showPassword">
                                    <label class="form-check-label" for="showPassword">
                                        Tampilkan Password
                                    </label>
                                </div>
                            </div>

                            <div class="text-end mt-4">
                                <a href="{{ route('users.index') }}" class="btn btn-secondary px-4">Batal</a>
                                <button type="submit" class="btn btn-primary px-4" id="btnSubmit">Simpan Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#showPassword').on('change', function() {
                const type = $(this).is(':checked') ? 'text' : 'password';
                $('.password-input').attr('type', type);
            });

            $('#userForm').on('submit', function() {
                $('#btnSubmit').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyimpan...');
            });
        });
    </script>
@endpush
