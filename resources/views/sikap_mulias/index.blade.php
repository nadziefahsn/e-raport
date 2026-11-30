@extends('adminlte::page')

@section('title', 'Sikap Mulia')

@section('content_header')
<div class="d-flex justify-content-between align-items-center">
    <h1 class="m-0"><i class="fas fa-award mr-2"></i> Sikap Mulia</h1>
    <ol class="breadcrumb float-sm-right">
        <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
        <li class="breadcrumb-item active">Sikap Mulia</li>
    </ol>
</div>
@stop

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="icon fas fa-check mr-1"></i> {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

<div class="card">
    <div class="card-header d-flex align-items-center">
        <h3 class="card-title mb-0"><i class="fas fa-award mr-2"></i>Data Sikap Mulia</h3>
        <div class="card-tools ml-auto">
            <button type="button" class="btn btn-sm rounded-pill px-3 fw-bold" data-toggle="modal" data-target="#modalTambahSikapMulia">
                <i class="fas fa-plus mr-1"></i>
            </button>
        </div>
    </div>
    
    @php
    $heads = [
        ['label' => 'No', 'width' => 5],
        ['label' => 'Kode', 'width' => 15],
        'Nama Sikap',
        'Indikator Perilaku',
        ['label' => 'Aksi', 'no-export' => true, 'width' => 10, 'className' => 'text-center'],
    ];

    $config = [
        'order' => [[0, 'asc']],
        'searching' => true,    
        'lengthChange' => true, 
        'columns' => [ null, null, null, null,
            ['orderable' => false] 
        ],
    ];
    @endphp

    <div class="card-body p-3">
        <x-adminlte-datatable id="tableSikapMulia" :heads="$heads" :config="$config" stripe hoverable buffered text-sm>
            @forelse($sikapMulias as $item)
                @php
                    $slugId = Str::slug($item->id);
                @endphp
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><span class="badge badge-secondary">{{ $item->kode }}</span></td>
                    <td>{{ $item->nama_sikap }}</td>
                    <td>{{ $item->indikator_sikap }}</td>
                    <td class="text-center">
                        <nobr>
                            <button type="button" class="btn btn-xs btn-default text-primary mx-1 shadow" title="Edit" data-toggle="modal" data-target="#editModal{{ $slugId }}">
                                <i class="fa fa-lg fa-fw fa-pen"></i>
                            </button>
                            <form action="{{ route('sikap-mulia.destroy', $item->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-xs btn-default text-danger mx-1 shadow" title="Delete" onclick="return confirm('Hapus data sikap mulia ini?')">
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
            $('#editModal{{ Str::slug(old('old_id')) }}').modal('show');
        @else
            $('#modalTambahSikapMulia').modal('show');
        @endif
    @endif
</script>
@stop