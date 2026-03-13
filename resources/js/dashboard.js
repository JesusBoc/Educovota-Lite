import Chart from "chart.js/auto";

const API_URL = "/api/dashboard/resultados";
const REFRESH_INTERVAL = 5000;

const charts = [];

async function fetchDashboard() {
    const response = await fetch(API_URL);
    return await response.json();
}

async function initDashboard() {

    const data = await fetchDashboard();
    const container = document.getElementById("charts");

    data.charts.forEach((chartData, index) => {

        const section = document.createElement("section");
        section.className = 'chartCard'

        const title = document.createElement("h2");
        title.className = 'text-center'
        title.textContent = chartData.title;

        const canvas = document.createElement("canvas");

        section.appendChild(title);
        section.appendChild(canvas);
        container.appendChild(section);

        const chart = new Chart(canvas, {
            type: "bar",
            data: {
                labels: chartData.labels,
                datasets: [{
                    label: chartData.title,
                    data: chartData.data
                }]
            },
            options: {
                responsive: true,
                animation: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 }
                    }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });

        charts[index] = chart;

    });

}

async function updateCharts() {

    const data = await fetchDashboard();

    data.charts.forEach((chartData, index) => {

        const chart = charts[index];
        if (!chart) return;

        chart.data.labels = chartData.labels;
        chart.data.datasets[0].data = chartData.data;

        chart.update();

    });

}

async function startDashboard() {
    await initDashboard();
    setInterval(updateCharts, REFRESH_INTERVAL);
}

startDashboard();