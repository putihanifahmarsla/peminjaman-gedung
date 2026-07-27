document.addEventListener("DOMContentLoaded", function () {
    //---------------------------------------------------
    // Pesan Validasi Indonesia
    //---------------------------------------------------

    const validationMessages = {
        borrowing_name: "Nama peminjam wajib diisi.",
        borrowing_type: "Silakan pilih kategori peminjam.",
        identity_number: "Nomor identitas wajib diisi.",
        phone_number: "Nomor HP wajib diisi.",
        email: "Email wajib diisi.",
        event_type: "Jenis kegiatan wajib dipilih.",
        participant_count: "Jumlah peserta wajib diisi.",
        start_date: "Tanggal mulai wajib dipilih.",
        end_date: "Tanggal selesai wajib dipilih.",
        start_time: "Jam mulai wajib dipilih.",
        end_time: "Jam selesai wajib dipilih.",
        document: "Surat permohonan wajib diunggah.",
    };

    //---------------------------------------------------
    // Semua field required
    //---------------------------------------------------

    document.querySelectorAll("#cspForm [required]").forEach(function (input) {
        input.addEventListener("invalid", function () {
            if (this.validity.valueMissing) {
                this.setCustomValidity(
                    validationMessages[this.name] || "Field ini wajib diisi.",
                );
            }

            if (this.validity.typeMismatch && this.type === "email") {
                this.setCustomValidity("Format email tidak valid.");
            }

            if (this.validity.patternMismatch) {
                if (this.name === "identity_number") {
                    const type = $("#borrowing_type").val();

                    if (type === "Mahasiswa") {
                        this.setCustomValidity(
                            "NIM harus terdiri dari 10 digit angka.",
                        );
                    } else if (type === "Dosen") {
                        this.setCustomValidity(
                            "NIP harus terdiri dari 18 digit angka.",
                        );
                    } else {
                        this.setCustomValidity(
                            "NIK harus terdiri dari 16 digit angka.",
                        );
                    }
                }
            }
        });

        input.addEventListener("input", function () {
            this.setCustomValidity("");
        });

        input.addEventListener("change", function () {
            this.setCustomValidity("");
        });
    });

    //---------------------------------------------------
    // Nomor HP
    //---------------------------------------------------

    $("#phone_number").on("input", function () {
        let phone = $(this)
            .val()
            .replace(/[^0-9]/g, "");

        if (phone.length > 13) {
            phone = phone.substring(0, 13);
        }

        $(this).val(phone);

        this.setCustomValidity("");
    });

    $("#phone_number").on("blur", function () {
        if (!this.value) return;

        if (!/^08[0-9]{8,11}$/.test(this.value)) {
            this.setCustomValidity(
                "Nomor HP harus diawali 08 dan terdiri dari 10–13 digit.",
            );
        } else {
            this.setCustomValidity("");
        }
    });

    //---------------------------------------------------
    // Jenis Peminjam
    //---------------------------------------------------

    $("#borrowing_type").change(function () {
        const type = $(this).val();

        const identityInput = $("#identity_number");
        const identityLabel = $("#identity_label");

        identityInput.val("");

        identityInput[0].setCustomValidity("");

        switch (type) {
            case "Mahasiswa":
                identityLabel.html('NIM <span class="text-danger">*</span>');

                identityInput.attr({
                    placeholder: "Masukkan NIM",
                    maxlength: 10,
                    pattern: "[0-9]{10}",
                });

                break;

            case "Dosen":
                identityLabel.html('NIP <span class="text-danger">*</span>');

                identityInput.attr({
                    placeholder: "Masukkan NIP",
                    maxlength: 18,
                    pattern: "[0-9]{18}",
                });

                break;

            case "Umum":
                identityLabel.html('NIK <span class="text-danger">*</span>');

                identityInput.attr({
                    placeholder: "Masukkan NIK",
                    maxlength: 16,
                    pattern: "[0-9]{16}",
                });

                break;
        }
    });

    //---------------------------------------------------
    // Upload Surat
    //---------------------------------------------------

    $("#documentFile").on("change", function () {
        const file = this.files[0];

        if (!file) {
            $("#uploadBox").removeClass("d-none");
            $("#selectedFile").addClass("d-none").empty();
            return;
        }

        let size;

        if (file.size < 1024 * 1024) {
            size = (file.size / 1024).toFixed(1) + " KB";
        } else {
            size = (file.size / 1024 / 1024).toFixed(2) + " MB";
        }

        $("#uploadBox").addClass("d-none");

        $("#selectedFile").removeClass("d-none").html(`
            <div class="card border shadow-sm rounded-3 file-selected"
                style="cursor:pointer;"
                onclick="document.getElementById('documentFile').click()">

                <div class="card-body">

                    <div class="d-flex align-items-center">

                        <div class="me-3">

                            <div class="rounded-3 d-flex align-items-center justify-content-center"
                                style="
                                    width:56px;
                                    height:56px;
                                    background:#fff1f1;
                                ">

                                <i class="fa-solid fa-file-pdf fa-xl text-danger"></i>

                            </div>

                        </div>

                        <div class="flex-grow-1">

                            <div
                                class="fw-semibold text-truncate"
                                title="${file.name}">

                                ${file.name}

                            </div>

                            <div class="small text-muted mt-1">

                                PDF • ${size}

                            </div>

                            <span class="badge bg-success-subtle text-success border border-success-subtle mt-2">

                                <i class="fa-solid fa-circle-check me-1"></i>

                                File berhasil dipilih

                            </span>

                        </div>

                    </div>

                </div>

            </div>
        `);
    });
    
    //---------------------------------------------------
    // Tombol Kembali
    //---------------------------------------------------

    $("#btn-back-form").click(function () {
        $("#step-2-container").addClass("d-none");

        $("html, body").animate(
            {
                scrollTop: 0,
            },
            500,
        );
    });

    //---------------------------------------------------
    // Tanggal
    //---------------------------------------------------

    $("#start_date").on("change", function () {
        const startDate = $(this).val();

        $("#end_date").attr("min", startDate);

        if ($("#end_date").val() < startDate) {
            $("#end_date").val("");
        }
    });
});
