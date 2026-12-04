<div class="modal fade" id="exampleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius:24px;">
            <div class="modal-header border-0 pt-4 px-4">
                <h5 class="modal-title fw-bold">Tambah Tahun Pelajaran</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form action="{{ route('tahun_ajaran.store') }}" method="POST">
                @csrf
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Tahun Pelajaran</label>
                            <input type="text" name="tahun_ajaran" class="form-control" placeholder="Masukkan tahun pelajaran..." value="{{ old('tahun_ajaran') }}" style="border-radius:14px;padding:12px;" required>
                        </div>
                        <div class="mt-2 mb-3">
                            <label class="mr-4">
                                <input type="radio" name="semester" value="Ganjil" {{ old('semester') == 'Ganjil' ? 'checked' : '' }} required>
                                <span class="ml-1">Semester Ganjil</span>
                            </label>
                            <label>
                                <input type="radio" name="semester" value="Genap" {{ old('semester') == 'Genap' ? 'checked' : '' }} required>
                                <span class="ml-1">Semester Genap</span>
                            </label>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Kepala Sekolah</label>
                            <input type="text" name="kepala_sekolah" class="form-control" value="{{ old('kepala_sekolah') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">NIPY</label>
                            <input type="text" name="nipy" class="form-control" value="{{ old('nipy') }}" 
                                inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" maxlength="30" placeholder="NIPY (opsional)">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">NUPTK</label>
                            <input type="text" name="nuptk" class="form-control" value="{{ old('nuptk') }}" required 
                                inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" maxlength="20">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Titimangsa</label>
                            <input type="date" name="titimangsa" class="form-control" value="{{ old('titimangsa') }}" required>
                        </div>
                    </div>
                <div class="modal-footer border-0 pb-4 px-4">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Kembali</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>