<div class="modal fade" id="modalEditTugas{{ $t->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content"  style="background-color: #F7E6D4">

            <!-- Header -->
            <div class="modal-header">
                <div class="d-flex justify-content-between align-items-center w-100">
                    <div>
                        <h5 class="modal-title">Edit Tugas</h5>
                        <small>Perbarui detail tugas/small>
                    </div>
                    <div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                </div>
            </div>

            <!-- Form -->
            <form action="{{ route('tugas.updateTugas', $t->id) }}" method="post" enctype="multipart/form-data" onsubmit="return confirm('Yakin ingin menyimpan perubahan?')">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Tugas</label>
                        <input type="text" value="{{$t->judul}}" name="judul" class="form-control" placeholder="masukkan nama tugas" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="belum selesai"
                                {{ $t->status == 'belum selesai' ? 'selected' : '' }}>
                                Belum Selesai
                            </option>
                            <option value="selesai"
                                {{ $t->status == 'selesai' ? 'selected' : '' }}>
                                Selesai
                            </option>
                        </select>
                    </div>

                    <div class="mb-3 ">
                        <label class="form-label">Deadline</label>
                        <input type="datetime-local" value="{{$t->deadline}}" name="deadline" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Upload File Tugas</label>
                        <div class="input-group">
                            <input type="file" class="form-control" id="inputGroupFile02" name="file">
                            <label class="input-group-text" for="inputGroupFile02">Upload</label>
                        </div>
                        @if($t->file)
                            <a href="{{ asset('storage/'.$t->file) }}" target="_blank">
                                {{ basename($t->file) }}
                            </a>
                        @else
                            <span class="text-muted">Belum ada file</span>
                        @endif
                        <br>
                        <small>Format: JPG, PNG, PDF, Word. Maksimal 5MB</small>
                    </div>

                    <input type="hidden" value="{{ $m_id->id }}" name="id">

                    <div class="border border-dark border-1 rounded-3 px-2 pt-2 pb-1">
                        <p><strong>Note:</strong> Upload file hanya bisa dilakukan setelah tugas selesai</p>
                    </div>
                </div>

                <!-- Footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary">
                        Simpan
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>