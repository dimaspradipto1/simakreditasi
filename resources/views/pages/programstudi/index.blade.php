@extends('pages.dashboard.template')

@section('content')
    <div class="pagetitle">
        <h1>Manajemen Program Studi</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Beranda</a></li>
                <li class="breadcrumb-item">Master Data</li>
                <li class="breadcrumb-item active">Program Studi</li>
            </ol>
        </nav>
    </div>

    <div class="card border-top border-success border-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title m-0">Data Program Studi</h5>
            <a href="{{ route('programstudi.create') }}" class="btn btn-primary rounded btn-sm py-2 px-3">
                <i class="bi bi-plus-lg me-2"></i> Tambah Program Studi
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                {{ $dataTable->table([
                    'class' => 'table table-striped table-bordered',
                    'style' => 'width:100%;',
                ]) }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @if(app()->environment('production'))
        {!! str_replace('http:', 'https:', $dataTable->scripts()) !!}
    @else
        {!! $dataTable->scripts() !!}
    @endif
@endpush
