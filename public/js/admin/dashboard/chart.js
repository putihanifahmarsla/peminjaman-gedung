document.addEventListener("DOMContentLoaded", function () {
    const canvas = document.getElementById("monthlyBorrowingsChart");

    if (!canvas) return;

    const ctx = canvas.getContext("2d");

    const gradient = ctx.createLinearGradient(0, 0, 0, 300);

    gradient.addColorStop(0, "rgba(69,155,134,0.4)");
    gradient.addColorStop(1, "rgba(69,155,134,0)");

    new Chart(ctx, {
        type: "line",

        data: {
            labels: [
                "Jan",
                "Feb",
                "Mar",
                "Apr",
                "Mei",
                "Jun",
                "Jul",
                "Agu",
                "Sep",
                "Okt",
                "Nov",
                "Des",
            ],

            datasets: [
                {
                    label: "Total Peminjaman",

                    data: window.chartData,

                    borderColor: "#459b86",

                    borderWidth: 3,

                    backgroundColor: gradient,

                    fill: true,

                    tension: 0.4,

                    pointBackgroundColor: "#459b86",

                    pointHoverRadius: 7,

                    pointHoverBackgroundColor: "#fff",

                    pointHoverBorderColor: "#459b86",

                    pointHoverBorderWidth: 3,
                },
            ],
        },

        options: {
            responsive: true,

            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: false,
                },

                tooltip: {
                    mode: "index",

                    intersect: false,

                    padding: 12,

                    backgroundColor: "#1e293b",

                    titleColor: "#fff",

                    bodyColor: "#cbd5e1",

                    borderColor: "#334155",

                    borderWidth: 1,

                    usePointStyle: true,
                },
            },

            scales: {
                y: {
                    beginAtZero: true,

                    ticks: {
                        color: "#64748b",
                        stepSize: 1,
                    },

                    grid: {
                        color: "#f1f5f9",
                    },
                },

                x: {
                    ticks: {
                        color: "#64748b",
                    },

                    grid: {
                        display: false,
                    },
                },
            },
        },
    });
});
