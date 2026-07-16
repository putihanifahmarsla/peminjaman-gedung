function renderRecommendations(buildings) {
    let container = $("#recommendation-results");

    container.empty();

    if (buildings.length === 0) {
        $("#step-2-container").addClass("d-none");

        alert(
            "Mohon Maaf, Tidak ada gedung yang memenuhi syarat (Jadwal bentrok atau kapasitas kurang).",
        );

        return;
    }

    $("#rec-count").text(buildings.length);

    buildings.forEach(function (b, index) {
        let borderBottom =
            index !== buildings.length - 1 ? "border-bottom" : "";

        let imgHtml = "";

        if (b.images && b.images.length > 0) {
            let slides = "";

            b.images.forEach(function (img, index) {
                slides += `
                    <div class="carousel-item ${index === 0 ? "active" : ""}">
                        <img
                            src="/storage/${img}"
                            class="d-block w-100 rounded"
                            style="height:140px;object-fit:cover;">
                    </div>
                `;
            });

            imgHtml = `
                <div id="carousel-${b.id}"
                    class="carousel slide"
                    data-bs-ride="carousel">

                    <div class="carousel-inner">
                        ${slides}
                    </div>

                    ${
                        b.images.length > 1
                            ? `
                        <button
                            class="carousel-control-prev"
                            type="button"
                            data-bs-target="#carousel-${b.id}"
                            data-bs-slide="prev">

                            <span class="carousel-control-prev-icon"></span>

                        </button>

                        <button
                            class="carousel-control-next"
                            type="button"
                            data-bs-target="#carousel-${b.id}"
                            data-bs-slide="next">

                            <span class="carousel-control-next-icon"></span>

                        </button>
                    `
                            : ""
                    }
                </div>
            `;
        } else {
            imgHtml = `
                <div
                    class="bg-light rounded d-flex align-items-center justify-content-center text-muted"
                    style="width:100%;height:140px;border:1px solid #cbd5e1;">

                    <i class="fa-solid fa-building fa-3x"></i>

                </div>
            `;
        }

        let cardHtml = `
            <div class="row g-0 p-4 ${borderBottom} align-items-center">

                <div class="col-md-2 text-center">
                    ${imgHtml}
                </div>

                <div class="col-md-7 ps-md-4 mt-3 mt-md-0">

                    <h5 class="fw-bold mb-2"
                        style="color:#334155;">

                        ${b.building_name}

                    </h5>

                    <div class="text-muted small mb-1">

                        <i class="fa-solid fa-location-dot me-2"
                            style="color:#94a3b8;"></i>

                        ${b.location}

                    </div>

                    <div class="text-muted small mb-1">

                        <i class="fa-solid fa-users me-2"
                            style="color:#94a3b8;"></i>

                        Kapasitas:
                        ${b.capacity} orang

                    </div>

                    <div class="text-muted small mb-2">

                        <i class="fa-solid fa-list-ul me-2"
                            style="color:#94a3b8;"></i>

                        Fasilitas:
                        AC, Kursi, Proyektor,
                        dan Sound System

                    </div>

                    <div class="small text-muted mt-2">

                        Status:

                        <span class="badge bg-success bg-opacity-25 text-success px-2 py-1 ms-1">

                            Tersedia

                        </span>

                    </div>

                </div>

                <div class="col-md-3 text-md-end mt-4 mt-md-0">

                    <button
                        type="button"
                        class="btn btn-primary btn-open-confirmation"
                        data-id="${b.id}"
                        data-name="${b.building_name}"
                        data-location="${b.location}"
                        data-capacity="${b.capacity}"
                        data-status="${b.status}"
                        data-image="${
                            b.images && b.images.length
                                ? "/storage/" + b.images[0]
                                : ""
                        }">

                        Ajukan Peminjaman

                        <i class="fa-solid fa-arrow-right ms-2"></i>

                    </button>

                </div>

            </div>
        `;

        container.append(cardHtml);
    });
}
