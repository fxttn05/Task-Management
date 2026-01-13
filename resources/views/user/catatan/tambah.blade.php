<div class="modal fade" id="modalTambahCatatan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content"  style="background-color: #F7E6D4">

            <!-- Header -->
            <div class="modal-header">
                <div class="d-flex justify-content-between align-items-center w-100">
                    <div>
                        <h5 class="modal-title">Tambah Catatan Baru</h5>
                        <small>Masukkan detail catatan baru</small>
                    </div>
                    <div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                </div>
            </div>

            <!-- Form -->
            <form action="{{ route('tambahCatatan') }}" method="post" onsubmit="return confirm('Yakin ingin menyimpan perubahan?')" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Judul catatan</label>
                        <input type="text" name="judul" class="form-control" placeholder="masukkan judul" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">kategori</label>
                        <input type="text" name="kategori" class="form-control" placeholder="masukkan kategori" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Isi Catatan</label>
                        <textarea class="form-control" placeholder="Isi catatan anda disini" name="isi_catatan" style="height: 120px" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Upload File Tugas</label>
                        <div class="input-group">
                            <input type="file" class="form-control" id="inputGroupFile02" name="file">
                            <label class="input-group-text" for="inputGroupFile02">Upload</label>
                        </div>
                        <small>Format: JPG, PNG, PDF, Word. Maksimal 5MB</small>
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