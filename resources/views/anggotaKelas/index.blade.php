@extends('adminlte::page')

@section('title', 'Anggota Kelas')

@section('content_header')

<div class="d-flex justify-content-between align-items-center">
    <h1 class="m-0">Anggota Kelas</h1>
    <ol class="breadcrumb float-sm-right">
        <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
        <li class="breadcrumb-item active">Anggota Kelas</li>
    </ol>
</div>
@stop

@section('content')
<style>
        .alert-soft-success {
        color: #155724;
        background-color: #d4edda;
        border-color: #c3e6cb;
    }
    .alert-soft-success .close {
        color: #155724;
    }
</style>

    @if(session('success'))
                <div class="alert alert-soft-success alert-dismissible fade show" role="alert">
                    <i class="icon fas fa-check mr-1 me-1"></i> {{ session('success') }}
                </div>
    @endif
<div class="card">
    <div class="card-header d-flex align-items-center">
        <h3 class="card-title mb-0"><i class="fas fa-user-graduates mr-2"></i>Data Anggota Kelas</h3>
        <div class="card-tools ml-auto">
            @hasrole('admin')
            <button type="button" class="btn rounded-4 fw-bold" data-toggle="modal"data-target="#modalTambahAnggotaKelas">
                <i class="fas fa-plus mr-1"></i>
            </button>
            @endhasrole
        </div>
    </div>
    
    @php
    $heads = [
        ['label' => 'No', 'width' => 5],
        ['label' => 'NIS', 'width' => 15],
        'Nama Siswa',
        'Kelas / Rombel',
        ['label' => 'Aksi', 'no-export' => true, 'width' => 15, 'className' => 'text-center'],
    ];

    $config = [
        'order' => [[0, 'asc']],
        'searching' => true,    
        'lengthChange' => true, 
        'columns' => [
            null, null, null, null,
            ['orderable' => false] 
        ],
    ];
    @endphp

    <div class="card-body p-3">
        <x-adminlte-datatable id="tableAnggotaKelas" :heads="$heads" :config="$config" stripe hoverable buffered text-sm>
            @forelse($anggotaKelas as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><span class="badge badge-info">{{ $item->siswa->nis ?? '-' }}</span></td>
                    <td>{{ $item->siswa->nama_siswa ?? '-' }}</td>
                    <td>{{ $item->kelas->rombel ?? '-' }}</td>
                    <td class="text-center">
                        <nobr>
                            @hasrole('admin')
                            <button type="button" 
                                    class="btn btn-xs btn-default text-primary mx-1 shadow" 
                                    title="Edit"
                                    data-toggle="modal" 
                                    data-target="#editModal{{ $item->id }}">
                                <i class="fa fa-lg fa-fw fa-pen"></i>
                            </button>
                            <form action="{{ route('anggota-kelas.destroy', $item->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="btn btn-xs btn-default text-danger mx-1 shadow" 
                                        title="Delete"
                                        onclick="return confirm('Hapus siswa ini dari anggota kelas?')">
                                    <i class="fa fa-lg fa-fw fa-trash"></i>
                                </button>
                            </form>
                            @endhasrole
                            @hasrole('guru')
                            <a href="{{ route('pdf.show', $item->id) }}" 
                                target="_blank" 
                                class="btn btn-xs btn-default text-success mx-1 shadow" 
                                title="Cetak Rapot">
                                    <i class="fa fa-lg fa-fw fa-print"></i>
                            </a>
                            <a href="{{ route('narasi.edit', $item->id) }}" class="btn btn-xs btn-default text-success mx-1 shadow">
                                Edit Narasi
                            </a>
                            @endhasrole
                        </nobr>
                    </td>
                </tr>
            @empty
            @endforelse
        </x-adminlte-datatable>
    </div>
</div>

@include('anggotaKelas.create')
@include('anggotaKelas.edit')

@stop

@include('layouts.footer')

@section('css')
<style>
    .table tbody td {
        font-weight: normal !important;
    }
    
    .table thead th {
        font-weight: 600 !important;
    }
</style>
@stop

@section('js')
@stop