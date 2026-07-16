const blockBtn = document.getElementById("btnBlockEmail");

blockBtn.addEventListener("click", function () {
    const email = document.getElementById("v-email").textContent.trim();

    if (
        !confirm(
            `Apakah Anda yakin ingin memblokir email ini?

Pengguna tidak akan dapat mengajukan peminjaman gedung sampai blokir dibuka kembali.`,
        )
    ) {
        return;
    }

    blockBtn.disabled = true;

    blockBtn.innerHTML = `<span class="spinner-border spinner-border-sm me-2"></span>Memblokir...`;

    fetch("/admin/blocked-emails", {
        method: "POST",

        headers: {
            "Content-Type": "application/json",

            Accept: "application/json",

            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')
                .content,
        },

        body: JSON.stringify({
            email: email,

            reason: "Diblokir oleh pengelola",
        }),
    })
        .then(async (res) => {
            const data = await res.json();

            if (!res.ok) {
                throw data;
            }

            return data;
        })

        .then(() => {
            blockBtn.className = "btn btn-secondary px-4";

            blockBtn.innerHTML =
                '<i class="fa-solid fa-check me-2"></i>Email Sudah Diblokir';
        })

        .catch((err) => {
            alert(err.message);

            blockBtn.disabled = false;

            blockBtn.className = "btn btn-outline-danger px-4";

            blockBtn.innerHTML =
                '<i class="fa-solid fa-ban me-2"></i>Blokir Email';
        });
});
