<div class="modal fade" id="modalTambahSikapMulia" tabindex="-1" role="dialog" aria-labelledby="modalTambahSikapMuliaLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <form action="{{ route('sikap-mulia.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTambahSikapMuliaLabel"><i class="fas fa-plus-circle mr-1"></i> Tambah Sikap Mulia</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="kode">Kode <span class="text-danger">*</span></label>
                        <input type="text" name="kode" id="kode" class="form-control @error('kode') is-invalid @enderror" value="{{ old('kode') }}" placeholder="Contoh: S01" required>
                        @error('kode')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="nama_sikap">Nama Sikap <span class="text-danger">*</span></label>
                        <input type="text" name="nama_sikap" id="nama_sikap" class="form-control @error('nama_sikap') is-invalid @enderror" value="{{ old('nama_sikap') }}" placeholder="Contoh: Taqwa, Ibadah, Kejujuran" required>
                        @error('nama_sikap')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="indikator_sikap">Indikator Perilaku <span class="text-danger">*</span></label>
                        <textarea name="indikator_sikap" id="indikator_sikap" rows="4" class="form-control @error('indikator_sikap') is-invalid @enderror" placeholder="Tuliskan indikator perilaku..." required>{{ old('indikator_sikap') }}</textarea>
                        @error('indikator_sikap')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>