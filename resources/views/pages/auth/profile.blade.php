@extends('pages.dashboard.template')

@section('content')
<div class="pagetitle">
    <h1>Profil Saya</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">Profil</li>
        </ol>
    </nav>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<section class="section profile">
    <div class="row">

        {{-- ── LEFT: Profile Card ── --}}
        <div class="col-xl-4">
            <div class="card text-center">
                <div class="card-body profile-card pt-4 d-flex flex-column align-items-center">
                    <div class="avatar-circle mb-3">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <h4 class="fw-bold mb-1">{{ $user->name }}</h4>
                    <p class="text-muted mb-1" style="font-size:13px;">{{ ucfirst($user->role) }}</p>
                    <span class="badge {{ $user->is_aktive ? 'bg-success' : 'bg-danger' }} mb-3">
                        {{ $user->is_aktive ? 'Aktif' : 'Tidak Aktif' }}
                    </span>
                    <div class="w-100 text-start px-2">
                        <p class="info-item"><i class="bi bi-envelope-fill text-primary"></i>&nbsp; {{ $user->email }}</p>
                        <p class="info-item"><i class="bi bi-person-badge-fill text-success"></i>&nbsp; NUP/NIP: {{ $user->nup_nip ?: '-' }}</p>
                        <p class="info-item"><i class="bi bi-shield-fill-check text-warning"></i>&nbsp; Role: {{ ucfirst($user->role) }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── RIGHT: Tabs ── --}}
        <div class="col-xl-8">
            <div class="card">
                <div class="card-body pt-3">

                    <ul class="nav nav-tabs nav-tabs-bordered">
                        <li class="nav-item">
                            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-overview">
                                <i class="bi bi-person me-1"></i> Overview
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-edit">
                                <i class="bi bi-pencil-square me-1"></i> Edit Profil
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-password">
                                <i class="bi bi-key me-1"></i> Ubah Password
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content pt-3">

                        {{-- Overview Tab --}}
                        <div class="tab-pane fade show active" id="tab-overview">
                            <h5 class="card-title">Informasi Profil</h5>
                            <div class="row profile-overview">
                                <div class="col-md-4 label">Nama Lengkap</div>
                                <div class="col-md-8 fw-semibold">{{ $user->name }}</div>

                                <div class="col-md-4 label mt-3">Email</div>
                                <div class="col-md-8 mt-3">{{ $user->email }}</div>

                                <div class="col-md-4 label mt-3">NUP / NIP</div>
                                <div class="col-md-8 mt-3">{{ $user->nup_nip ?: '-' }}</div>

                                <div class="col-md-4 label mt-3">Role Akses</div>
                                <div class="col-md-8 mt-3">{{ ucfirst($user->role) }}</div>

                                <div class="col-md-4 label mt-3">Status</div>
                                <div class="col-md-8 mt-3">
                                    <span class="badge {{ $user->is_aktive ? 'bg-success' : 'bg-danger' }}">
                                        {{ $user->is_aktive ? 'Aktif' : 'Tidak Aktif' }}
                                    </span>
                                </div>

                                <div class="col-md-4 label mt-3">Bergabung Sejak</div>
                                <div class="col-md-8 mt-3">{{ $user->created_at->format('d F Y') }}</div>
                            </div>
                        </div>

                        {{-- Edit Profile Tab --}}
                        <div class="tab-pane fade" id="tab-edit">
                            <h5 class="card-title">Edit Profil</h5>
                            <form action="{{ route('profile.update') }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="row mb-3">
                                    <label class="col-md-4 col-form-label">Nama Lengkap</label>
                                    <div class="col-md-8">
                                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                               value="{{ old('name', $user->name) }}" required>
                                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label class="col-md-4 col-form-label">Email</label>
                                    <div class="col-md-8">
                                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                               value="{{ old('email', $user->email) }}" required>
                                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label class="col-md-4 col-form-label">NUP / NIP</label>
                                    <div class="col-md-8">
                                        <input type="text" name="nup_nip" class="form-control @error('nup_nip') is-invalid @enderror"
                                               value="{{ old('nup_nip', $user->nup_nip) }}" placeholder="Kosongkan jika tidak ada">
                                        @error('nup_nip') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label class="col-md-4 col-form-label">Role Akses</label>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" value="{{ ucfirst($user->role) }}" disabled>
                                        <small class="text-muted">Role tidak dapat diubah sendiri. Hubungi administrator.</small>
                                    </div>
                                </div>

                                <div class="text-end">
                                    <button type="submit" class="btn btn-primary px-4">
                                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                                    </button>
                                </div>
                            </form>
                        </div>

                        {{-- Change Password Tab --}}
                        <div class="tab-pane fade" id="tab-password">
                            <h5 class="card-title">Ubah Password</h5>
                            <form action="{{ route('profile.password') }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="row mb-3">
                                    <label class="col-md-4 col-form-label">Password Saat Ini</label>
                                    <div class="col-md-8">
                                        <input type="password" name="current_password"
                                               class="form-control @error('current_password') is-invalid @enderror" required>
                                        @error('current_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label class="col-md-4 col-form-label">Password Baru</label>
                                    <div class="col-md-8">
                                        <input type="password" name="password" id="new_password"
                                               class="form-control @error('password') is-invalid @enderror"
                                               required minlength="8">
                                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label class="col-md-4 col-form-label">Konfirmasi Password Baru</label>
                                    <div class="col-md-8">
                                        <input type="password" name="password_confirmation" id="confirm_password"
                                               class="form-control" required>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-8 offset-md-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="showPwdProfile">
                                            <label class="form-check-label" for="showPwdProfile">Tampilkan Password</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="text-end">
                                    <button type="submit" class="btn btn-warning px-4">
                                        <i class="bi bi-key me-1"></i> Ubah Password
                                    </button>
                                </div>
                            </form>
                        </div>

                    </div><!-- End Tab Content -->
                </div>
            </div>
        </div>

    </div>
</section>
@endsection

@push('scripts')
<script>
    // Auto-open the error tab if validation fails
    @if ($errors->has('name') || $errors->has('email') || $errors->has('nup_nip'))
        document.querySelector('[data-bs-target="#tab-edit"]').click();
    @elseif ($errors->has('current_password') || $errors->has('password'))
        document.querySelector('[data-bs-target="#tab-password"]').click();
    @endif

    // Show/hide password toggle
    document.getElementById('showPwdProfile')?.addEventListener('change', function () {
        const type = this.checked ? 'text' : 'password';
        document.getElementById('new_password').type = type;
        document.getElementById('confirm_password').type = type;
    });
</script>

<style>
    .avatar-circle {
        width: 90px; height: 90px;
        background: linear-gradient(135deg, #1a3a6e, #1e52b8);
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 40px; font-weight: 700; color: #fff;
        box-shadow: 0 6px 20px rgba(26,58,110,.3);
    }
    .info-item {
        font-size: 13px; color: #555;
        padding: 6px 0;
        border-bottom: 1px solid #f0f0f0;
        margin: 0;
    }
    .profile-overview .label { font-weight: 600; color: #6c757d; font-size: 13px; }
</style>
@endpush