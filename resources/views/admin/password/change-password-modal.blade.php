<div class="modal fade" id="changePasswordModal" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 shadow rounded-4">

            <div class="modal-header">

                <h5 class="modal-title">
                    <i class="fa-solid fa-key text-success me-2"></i>
                    Ganti Password
                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal">
                </button>

            </div>

            <form id="passwordForm">

                @csrf
                @method('PUT')

                <div class="modal-body">

                    <div class="mb-3">

                        <label class="form-label">
                            Password Lama
                        </label>

                        <input
                            type="password"
                            name="current_password"
                            class="form-control">

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Password Baru
                        </label>

                        <input
                            type="password"
                            name="password"
                            class="form-control">

                    </div>

                    <div class="mb-3">

                        <label class="form-label">
                            Konfirmasi Password Baru
                        </label>

                        <input
                            type="password"
                            name="password_confirmation"
                            class="form-control">

                    </div>

                    <div class="form-check">

                        <input
                            type="checkbox"
                            class="form-check-input"
                            id="showPassword">

                        <label
                            class="form-check-label"
                            for="showPassword">

                            Tampilkan Password

                        </label>

                    </div>

                </div>

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-light"
                        data-bs-dismiss="modal">

                        Batal

                    </button>

                    <button
                        type="submit"
                        class="btn btn-success">

                        <i class="fa-solid fa-key me-1"></i>

                        Simpan Password

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>
