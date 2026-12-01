@extends('adminlte::page')

@section('content')
<style>
    .card-narasi {
        border: 1px solid #dee2e6;
        border-radius: 6px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        background-color: #ffffff;
    }

    .nav-tabs-clean {
        border-bottom: 1px solid #dee2e6;
        background-color: #f8f9fa;
        padding: 0 12px;
        border-radius: 6px 6px 0 0;
    }

    .nav-tabs-clean .nav-link {
        color: #495057;
        font-weight: 500;
        border: none;
        border-bottom: 2px solid transparent;
        padding: 12px 16px;
        margin-bottom: -1px;
    }

    .nav-tabs-clean .nav-link:hover {
        color: #007bff;
    }

    .nav-tabs-clean .nav-link.active {
        color: #007bff;
        font-weight: 600;
        background-color: #ffffff;
        border-bottom: 2px solid #007bff;
    }

    .textarea-narasi {
        background-color: #fcfcfd;
        border: 1px solid #ced4da;
        border-radius: 4px;
        padding: 12px 14px;
        font-size: 0.95rem;
        line-height: 1.65;
        color: #212529;
        box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.04);
    }

    .textarea-narasi:focus {
        background-color: #ffffff;
        border-color: #80bdff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.15);
    }

    .info-siswa-table th {
        width: 140px;
        font-weight: 600;
        color: #495057;
        padding: 4px 8px 4px 0;
    }

    .info-siswa-table td {
        padding: 4px 0;
        color: #212529;
    }

    .alert-soft-success {
        color: #155724;
        background-color: #d4edda;
        border-color: #c3e6cb;
    }
    .alert-soft-success .close {
        color: #155724;
    }

    .modal-rounded .modal-content {
        border: none;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        overflow: hidden;
    }
    .modal-rounded .modal-header {
        border-bottom: 1px solid #f1f3f5;
        padding: 16px 20px;
    }
    .modal-rounded .modal-body {
        padding: 20px;
        color: #495057;
        line-height: 1.6;
    }
    .modal-rounded .modal-footer {
        border-top: none;
        background-color: #f8f9fa;
        padding: 12px 20px;
    }
    .modal-rounded .btn {
        border-radius: 6px;
        padding: 6px 14px;
    }
</style>

@php
    $namaSiswa = $anggotaKelas->siswa->nama_siswa ?? 'Siswa';

    $sections = [
        [
            'key'   => 'nilai_agama',
            'tab'   => '1. Nilai Agama & Budi Pekerti',
            'title' => 'Nilai Agama dan Budi Pekerti',
            'icon'  => 'fas fa-mosque',
        ],
        [
            'key'   => 'jati_diri',
            'tab'   => '2. Jati Diri',
            'title' => 'Jati Diri',
            'icon'  => 'fas fa-child',
        ],
        [
            'key'   => 'literasi_steam',
            'tab'   => '3. Literasi & STEAM',
            'title' => 'Dasar-dasar Literasi dan STEAM',
            'icon'  => 'fas fa-book-reader',
        ],
        [
            'key'   => 'sikap_mulia',
            'tab'   => '4. 20 Sikap Mulia',
            'title' => 'Catatan 20 Sikap Mulia',
            'icon'  => 'fas fa-award',
        ],
    ];
@endphp

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Edit Narasi Raport</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ url('/guru/dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ url()->previous() }}">Anggota Kelas</a></li>
                    <li class="breadcrumb-item active">Edit Narasi</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<section class="content pb-4">
    <div class="container-fluid">

        @if(session('success'))
            <div class="alert alert-soft-success alert-dismissible fade show" role="alert">
                <i class="icon fas fa-check mr-1 me-1"></i> {{ session('success') }}
            </div>
        @endif

        <div class="card card-narasi mb-3">
            <div class="card-body py-3">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <table class="info-siswa-table table-borderless mb-0">
                            <tr>
                                <th>Nama Siswa</th>
                                <td>: <strong>{{ $namaSiswa }}</strong></td>
                            </tr>
                            <tr>
                                <th>NIS / Kelas</th>
                                <td>: {{ $anggotaKelas->siswa->nis ?? '-' }} &mdash; Kelas {{ $anggotaKelas->kelas->rombel ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Status Narasi</th>
                                <td>:
                                    @if($anggotaKelas->narasiRaport)
                                        <span class="badge badge-success">Sudah Diedit Guru</span>
                                    @else
                                        <span class="badge badge-secondary">Otomatis Sistem</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-4 text-md-right mt-3 mt-md-0">
                        <a href="{{ route('pdf.show', $anggotaKelas->id) }}" target="_blank" class="btn btn-success btn-sm">
                            <i class="fas fa-print mr-1"></i> Cetak PDF
                        </a>
                        <a href="{{ url()->previous() }}" class="btn btn-default btn-sm ml-1">
                            <i class="fas fa-arrow-left mr-1"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <form id="form-narasi" action="{{ route('narasi.update', $anggotaKelas->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="card card-narasi">
                <ul class="nav nav-tabs nav-tabs-clean" id="narasi-tab" role="tablist">
                    @foreach($sections as $idx => $sec)
                        <li class="nav-item">
                            <a class="nav-link {{ $idx === 0 ? 'active' : '' }}"
                            id="tab-{{ $sec['key'] }}"
                            data-toggle="pill"
                            href="#pane-{{ $sec['key'] }}"
                            role="tab">
                                {{ $sec['tab'] }} <i class="{{ $sec['icon'] }} ml-1"></i>
                            </a>
                        </li>
                    @endforeach
                </ul>

                <div class="card-body">
                    <div class="tab-content" id="narasi-tabContent">
                        @foreach($sections as $idx => $sec)
                            <div class="tab-pane fade {{ $idx === 0 ? 'show active' : '' }}" id="pane-{{ $sec['key'] }}" role="tabpanel">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label for="{{ $sec['key'] }}" class="mb-0 font-weight-bold">
                                        {{ $sec['title'] }}
                                    </label>
                                    <small class="text-muted" id="counter-{{ $sec['key'] }}">0 kata</small>
                                </div>

                                <textarea name="{{ $sec['key'] }}"
                                          id="{{ $sec['key'] }}"
                                          rows="9"
                                          class="form-control textarea-narasi narasi-input"
                                          data-key="{{ $sec['key'] }}"
                                          required>{{ old($sec['key'], $dataNarasi[$sec['key']]) }}</textarea>

                                <small class="form-text text-muted mt-2">
                                    Tekan <strong>Enter</strong> untuk membuat paragraf baru.
                                </small>

                                <div class="d-flex justify-content-between mt-3 pt-3 border-top">
                                    @if($idx > 0)
                                        <button type="button" class="btn btn-default btn-sm btn-switch-tab" data-target="#tab-{{ $sections[$idx - 1]['key'] }}">
                                            &laquo; Sebelumnya
                                        </button>
                                    @else
                                        <div></div>
                                    @endif

                                    @if($idx < count($sections) - 1)
                                        <button type="button" class="btn btn-default btn-sm btn-switch-tab" data-target="#tab-{{ $sections[$idx + 1]['key'] }}">
                                            Berikutnya &raquo;
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="card-footer bg-light">
                    <div class="d-flex justify-content-between align-items-center w-100">
                        <button type="button" class="btn btn-outline-danger btn-sm" data-toggle="modal" data-target="#modalResetNarasi">
                            Reset ke Otomatis
                        </button>

                        <div class="ml-auto d-flex align-items-center">
                            <span id="unsaved-indicator" class="text-muted small mr-3 d-none">
                                * Belum disimpan
                            </span>
                            <button type="submit" class="btn btn-primary btn-sm px-3">
                                <i class="fas fa-save mr-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>

    </div>
</section>

@include('layouts.footer')

<div class="modal fade modal-rounded" id="modalResetNarasi" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-weight-bold text-dark">
                    <i class="fas fa-undo-alt text-danger mr-2"></i>Reset Narasi
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                Kembalikan narasi <strong>{{ $namaSiswa }}</strong> ke teks otomatis dari sistem? Perubahan manual sebelumnya akan dihapus.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Batal</button>
                <form action="{{ route('narasi.destroy', $anggotaKelas->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Ya, Reset</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const inputs = document.querySelectorAll('.narasi-input');
        const unsavedIndicator = document.getElementById('unsaved-indicator');
        let isDirty = false;

        function updateCounter(textarea) {
            const key = textarea.dataset.key;
            const trimmed = textarea.value.trim();
            const words = trimmed ? trimmed.split(/\s+/).length : 0;
            const counterEl = document.getElementById('counter-' + key);
            if (counterEl) {
                counterEl.textContent = `${words} kata`;
            }
        }

        inputs.forEach(textarea => {
            updateCounter(textarea);
            textarea.addEventListener('input', function () {
                updateCounter(this);
                if (!isDirty) {
                    isDirty = true;
                    unsavedIndicator.classList.remove('d-none');
                }
            });
        });

        document.querySelectorAll('.btn-switch-tab').forEach(btn => {
            btn.addEventListener('click', function () {
                const targetTab = document.querySelector(this.dataset.target);
                if (targetTab) targetTab.click();
            });
        });

        document.getElementById('form-narasi').addEventListener('submit', () => { isDirty = false; });

        window.addEventListener('beforeunload', function (e) {
            if (isDirty) {
                e.preventDefault();
                e.returnValue = '';
            }
        });
    });
</script>
@endsection