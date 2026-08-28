@extends('pages.dashboard.template')

@section('content')
    <div class="pagetitle">
        <h1>Edit Pengguna</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('users.index') }}">Pengguna</a></li>
                <li class="breadcrumb-item active">Edit</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Form Edit Pengguna: {{ $user->name }}</h5>

                        <form action="{{ route('users.update', $user->id) }}" method="POST" class="row g-3" id="userForm">
                            @csrf
                            @method('PUT')
                            
                            <div class="col-md-6">
                                <label for="name" class="form-label">Nama Lengkap</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" id="name" value="{{ old('name', $user->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" id="email" value="{{ old('email', $user->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="nup_nip" class="form-label">NUP/NIP</label>
                                <input type="text" name="nup_nip" class="form-control @error('nup_nip') is-invalid @enderror" id="nup_nip" value="{{ old('nup_nip', $user->nup_nip) }}">
                                @error('nup_nip')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3">
                                <label for="role" class="form-label">Role Akses</label>
                                <select name="role" class="form-select @error('role') is-invalid @enderror" id="role" required>
                                    <option value="superadmin" {{ old('role', $user->role) == 'superadmin' ? 'selected' : '' }}>Superadmin</option>
                                    <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                                    <option value="ketua sistem informasi" {{ old('role', $user->role) == 'ketua sistem informasi' ? 'selected' : '' }}>Ketua Sistem Informasi</option>
                                    <option value="ketua perkapalan" {{ old('role', $user->role) == 'ketua perkapalan' ? 'selected' : '' }}>Ketua Perkapalan</option>
                                </select>
                                @error('role')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3">
                                <label for="is_aktive" class="form-label">Status</label>
                                <select name="is_aktive" class="form-select @error('is_aktive') is-invalid @enderror" id="is_aktive" required>
                                    <option value="1" {{ old('is_aktive', $user->is_aktive) == '1' ? 'selected' : '' }}>Aktif</option>
                                    <option value="0" {{ old('is_aktive', $user->is_aktive) == '0' ? 'selected' : '' }}>Tidak Aktif</option>
                                </select>
                                @error('is_aktive')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 mt-4">
                                <div class="alert alert-info bg-info border-0 text-white" role="alert">
                                    <i class="bi bi-info-circle me-1"></i> Ganti Password (Opsional) - Kosongkan jika tidak ingin mengganti password.
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="password" class="form-label">Password Baru</label>
                                <input type="password" name="password" class="form-control password-edit @error('password') is-invalid @enderror" id="password">
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                                <input type="password" name="password_confirmation" class="form-control password-edit" id="password_confirmation">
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
                                <button type="submit" class="btn btn-warning px-4" id="btnSubmit">Perbarui Data</button>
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
                $('.password-edit').attr('type', type);
            });

            $('#userForm').on('submit', function() {
                $('#btnSubmit').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Menyimpan...');
            });
        });
    </script>
@endpush
