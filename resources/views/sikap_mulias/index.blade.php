@extends('adminlte::page')

@section('title', 'Sikap Mulia')

@section('content_header')
<div class="d-flex justify-content-between align-items-center">
    <h1 class="m-0">Sikap Mulia</h1>
    <ol class="breadcrumb float-sm-right">
        <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
        <li class="breadcrumb-item active">Sikap Mulia</li>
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

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="icon fas fa-ban mr-1"></i> {{ session('error') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>    
@endif

<div class="card">
    <div class="card-header d-flex align-items-center">
        <h3 class="card-title mb-0"><i class="fas fa-award mr-2"></i>Data Sikap Mulia</h3>
        <div class="card-tools ml-auto d-flex align-items-center">
            <form action="{{ route('sikap-mulia.duplicate') }}" method="POST" class="m-0" onsubmit="return confirm('Apakah Anda yakin ingin menyalin indikator dari semester sebelumnya?')">
                @csrf
                <button type="submit" class="btn">
                    <i class="fas fa-copy"></i>
                </button>
            </form>
            <button type="button" class="btn btn-sm rounded-4 fw-bold mr-2" data-toggle="modal" data-target="#modalTambahSikapMulia">
                <i class="fas fa-plus mr-1"></i>
            </button>
        </div>
    </div>
    
    @php
    $heads = [
        ['label' => 'No', 'width' => 5],
        ['label' => 'Kode', 'width' => 10],
        'Nama Sikap',
        'Indikator Perilaku',
        'Jenjang',
        'Tahun Ajaran',
        ['label' => 'Aksi', 'no-export' => true, 'width' => 15, 'className' => 'text-center'],
    ];

    $config = [
        'order' => [[0, 'asc']],
        'searching' => true,    
        'lengthChange' => true, 
        'columns' => [
            null, null, null, null, null, null,
            ['orderable' => false]
        ],
    ];
    @endphp

    <div class="card-body p-3">
        <x-adminlte-datatable id="tableSikapMulia" :heads="$heads" :config="$config" stripe hoverable buffered text-sm>
            @forelse($sikapMulias as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><span class="badge badge-info">{{ $item->kode }}</span></td>
                    <td>{{ $item->sikap->nama_sikap ?? '-' }}</td>
                    <td>{{ $item->indikator_sikap }}</td>
                    <td>{{ $item->jenjang ?? '-' }}</td>
                    <td>{{ $item->tahunAjaran->tahun_ajaran ?? '-' }} {{ $item->tahunAjaran?->semester ?? '' }}</td>
                    <td class="text-center">
                        <nobr>
                            <button type="button" 
                                    class="btn btn-xs btn-default text-primary mx-1 shadow" 
                                    title="Edit"
                                    data-toggle="modal" 
                                    data-target="#editModal{{ $item->id }}">
                                <i class="fa fa-lg fa-fw fa-pen"></i>
                            </button>
                            <form action="{{ route('sikap-mulia.destroy', $item->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="btn btn-xs btn-default text-danger mx-1 shadow" 
                                        title="Delete"
                                        onclick="return confirm('Hapus data sikap mulia ini?')">
                                    <i class="fa fa-lg fa-fw fa-trash"></i>
                                </button>
                            </form>
                        </nobr>
                    </td>
                </tr>
            @empty
            @endforelse
        </x-adminlte-datatable>
    </div>
</div>

@include('sikap_mulias.create')
@include('sikap_mulias.edit')

@stop

@include('layouts.footer')

@section('css')
<style>
    .table tbody td { font-weight: normal !important; }
    .table thead th { font-weight: 600 !important; }
</style>
@stop

@section('js')
<script>
    @if ($errors->any())
        @if(old('_method') == 'PUT' && old('old_id'))
            $('#editModal{{ old('old_id') }}').modal('show');
        @else
            $('#modalTambahSikapMulia').modal('show');
        @endif
    @endif
</script>
@stop