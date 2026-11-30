<div class="modal fade" id="modalTambahSikapMulia" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 24px;">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="modal-title fw-bold">Tambah Sikap Mulia</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            
            @if ($errors->any() && old('_method') != 'PUT')
                <div class="alert alert-danger mx-4">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('sikap-mulia.store') }}" method="POST">
                @csrf

                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Sikap</label>
                        <select name="sikap_id" class="form-control rounded-3" required>
                            <option value="" disabled selected>-- Pilih Sikap --</option>
                            @foreach($sikaps as $s)
                                <option value="{{ $s->id }}" {{ old('sikap_id') == $s->id ? 'selected' : '' }}>
                                    {{ $s->nama_sikap }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Kode</label>
                        <input type="text" name="kode" class="form-control rounded-3" value="{{ old('kode') }}" placeholder="Contoh: S1" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Indikator Perilaku</label>
                        <textarea name="indikator_sikap" class="form-control rounded-3" rows="3" placeholder="Masukkan indikator perilaku" required>{{ old('indikator_sikap') }}</textarea>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label fw-bold">Jenjang</label>
                        <select name="jenjang" class="form-control rounded-3" required>
                            <option value="" disabled selected>-- Pilih Jenjang --</option>
                            <option value="TK A" {{ old('jenjang') == 'TK A' ? 'selected' : '' }}>TK A</option>
                            <option value="TK B" {{ old('jenjang') == 'TK B' ? 'selected' : '' }}>TK B</option>
                            <option value="PG" {{ old('jenjang') == 'PG' ? 'selected' : '' }}>PG</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Tahun Ajaran</label>
                        <select name="tahun_ajaran_id" class="form-control rounded-3" required>
                            @if($tahunAjaranAktif)
                                <option value="{{ $tahunAjaranAktif->id }}" selected>
                                    {{ $tahunAjaranAktif->tahun_ajaran }} - {{ $tahunAjaranAktif->semester }}
                                </option>
                            @else
                                <option value="" selected disabled>-- Belum Ada Data Tahun Ajaran --</option>
                            @endif
                        </select>
                    </div>
                </div>

                <div class="modal-footer border-0 pb-4 px-4">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>