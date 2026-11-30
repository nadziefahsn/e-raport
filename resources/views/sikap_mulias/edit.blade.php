@foreach($sikapMulias as $item)
    @php
        $slugId = Str::slug($item->id);
    @endphp
    <div class="modal fade" id="editModal{{ $slugId }}" tabindex="-1" role="dialog" aria-labelledby="editModalLabel{{ $slugId }}" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <form action="{{ route('sikap-mulia.update', $item->id) }}" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="old_id" value="{{ $item->id }}">
                
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editModalLabel{{ $slugId }}"><i class="fas fa-edit mr-1"></i> Edit Sikap Mulia</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        @if ($errors->any() && old('old_id') == $item->id)
                            <div class="alert alert-danger p-2 mb-3">
                                <ul class="mb-0 pl-3">
                                    @foreach ($errors->all() as $error)
                                        <li><small>{{ $error }}</small></li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="form-group">
                            <label for="kode_{{ $item->id }}">Kode <span class="text-danger">*</span></label>
                            <input type="text" name="kode" id="kode_{{ $item->id }}" class="form-control" value="{{ old('old_id') == $item->id ? old('kode') : $item->kode }}" required>
                        </div>

                        <div class="form-group">
                            <label for="nama_sikap_{{ $item->id }}">Nama Sikap <span class="text-danger">*</span></label>
                            <input type="text" name="nama_sikap" id="nama_sikap_{{ $item->id }}" class="form-control" value="{{ old('old_id') == $item->id ? old('nama_sikap') : $item->nama_sikap }}" required>
                        </div>

                        <div class="form-group">
                            <label for="indikator_sikap_{{ $item->id }}">Indikator Perilaku <span class="text-danger">*</span></label>
                            <textarea name="indikator_sikap" id="indikator_sikap_{{ $item->id }}" rows="4" class="form-control" required>{{ old('old_id') == $item->id ? old('indikator_sikap') : $item->indikator_sikap }}</textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Perbarui</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endforeach