document.addEventListener("DOMContentLoaded", function () {

    const ctx = document
        .getElementById("buildingBorrowingChart")
        .getContext("2d");

    new Chart(ctx, {

        type: "bar",

        data: {

            labels: window.chartLabels,

            datasets: [{

                data: window.chartValues,

                backgroundColor: [

                    "#2563eb",
                    "#16a34a",
                    "#f59e0b",
                    "#ef4444",
                    "#8b5cf6",
                    "#06b6d4",
                    "#ec4899",
                    "#84cc16",
                    "#f97316",
                    "#14b8a6"

                ],

                borderRadius: 10,

                barThickness: 22

            }]

        },

        options: {

            indexAxis: "y",

            responsive: true,

            maintainAspectRatio: false,

            plugins: {

                legend: {
                    display: false
                },

                tooltip: {

                    callbacks: {

                        label(context) {

                            return context.raw + " kali digunakan";

                        }

                    }

                }

            },

            scales: {

                x: {

                    beginAtZero: true,

                    ticks: {

                        precision: 0,

                        stepSize: 1

                    }

                },

                y: {

                    ticks: {

                        font: {

                            size: 12,

                            weight: "600"

                        }

                    },

                    grid: {

                        display: false

                    }

                }

            }

        }

    });

});
