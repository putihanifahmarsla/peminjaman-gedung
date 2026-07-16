const approvalForm = document.getElementById("approvalForm");

approvalForm.addEventListener("submit", function (e) {
    e.preventDefault();

    const btn = document.getElementById("btnSaveStatus");

    const id = document.getElementById("borrow_id").value;

    const original = btn.innerHTML;

    btn.disabled = true;

    btn.innerHTML = `<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...`;

    fetch(`/admin/borrowings/${id}/status`, {
        method: "PUT",

        headers: {
            "Content-Type": "application/json",
            Accept: "application/json",
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')
                .content,
        },

        body: JSON.stringify({
            status: document.getElementById("action_status").value,

            information: document.getElementById("information").value,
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
            btn.innerHTML =
                '<i class="fa-solid fa-check me-2"></i>Sudah Diverifikasi';

            btn.className = "btn btn-secondary px-5 py-2";

            setTimeout(() => {
                location.reload();
            }, 500);
        })

        .catch((err) => {
            alert(err.message);

            btn.disabled = false;

            btn.innerHTML = original;
        });
});
