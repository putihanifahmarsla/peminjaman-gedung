/**
 * ==========================================================
 * SWEETALERT2 HELPER
 * ==========================================================
 */

function showToast(type, message) {
    Swal.fire({
        toast: true,
        position: "top-end",
        icon: type,
        title: message,
        showConfirmButton: false,
        timer: ["error", "warning"].includes(type) ? 3000 : 2500,
        timerProgressBar: true,
    });
}

function reloadWithToast(type, message) {
    sessionStorage.setItem("toast", JSON.stringify({ type, message }));

    window.location.reload();
}

document.addEventListener("DOMContentLoaded", function () {
    const toast = sessionStorage.getItem("toast");

    if (!toast) return;

    const data = JSON.parse(toast);

    showToast(data.type, data.message);

    sessionStorage.removeItem("toast");
});
