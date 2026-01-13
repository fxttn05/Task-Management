<div class="modal fade" id="modalEditUser{{ $t->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content"  style="background-color: #F7E6D4">

            <!-- Header -->
            <div class="modal-header">
                <div class="d-flex justify-content-between align-items-center w-100">
                    <div>
                        <h5 class="modal-title">Tambah User Baru</h5>
                        <small>Masukkan detail user baru</small>
                    </div>
                    <div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                </div>
            </div>

            <!-- Form -->
            <form action="{{ route('updateUserAdmin', $t->id) }}" method="post" onsubmit="return confirm('Yakin ingin menyimpan perubahan?')">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="name" value="{{$t->name}}" class="form-control" placeholder="masukkan nama" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{$t->email}}" class="form-control" placeholder="masukkan email" required>
                    </div>

                    @if($t->id == Auth::id() || $t->is_admin == 'ya')   
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="text" name="password" value="{{$t->password}}" class="form-control" placeholder="masukkan password baru" required>
                    </div>
                    @endif

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="is_admin" class="form-select" required>
                            <option value="tidak"
                                {{ $t->is_admin == 'tidak' ? 'selected' : '' }}>
                                User
                            </option>
                            <option value="ya"
                                {{ $t->is_admin == 'ya' ? 'selected' : '' }}>
                                Admin
                            </option>
                        </select>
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