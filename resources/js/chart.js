import Chart from 'chart.js/auto';
import ChartDataLabels from 'chartjs-plugin-datalabels';

Chart.register(ChartDataLabels);

const dashboardChart = document.getElementById('dashboardChart');

if (dashboardChart) {

    const labels = JSON.parse(dashboardChart.dataset.labels);
    const values = JSON.parse(dashboardChart.dataset.values);

    new Chart(dashboardChart, {

        type: 'line',

        data: {
            labels,

            datasets: [{
                label: 'Jumlah Aduan',

                data: values,

                borderColor: '#0f766e',

                backgroundColor: 'rgba(15, 118, 110, 0.15)',

                fill: true,

                tension: 0.4,

                borderWidth: 3,

                pointRadius: 5,

                pointHoverRadius: 8,

                pointBackgroundColor: '#0f766e',

                pointBorderWidth: 2,

                pointBorderColor: '#ffffff'
            }]
        },


        options: {

            responsive: true,

            maintainAspectRatio: false,


            interaction: {
                intersect: false,
                mode: 'index'
            },


            plugins: {

                legend: {
                    display: false
                },


                tooltip: {

                    backgroundColor: '#111827',

                    padding: 12,

                    callbacks: {

                        label(context) {

                            return `${context.raw} aduan`;
                        }
                    }
                },


                datalabels: {

                    color: '#111827',

                    anchor: 'end',

                    align: 'top',

                    offset: 6,

                    font: {
                        weight: 'bold',
                        size: 13
                    }
                }
            },


            scales: {

                x: {

                    grid: {
                        display: false
                    }
                },


                y: {

                    beginAtZero: true,

                    grid: {
                        color: 'rgba(0,0,0,0.05)'
                    },

                    ticks: {

                        stepSize: 1,

                        precision: 0
                    }
                }
            }
        }
    });
}


