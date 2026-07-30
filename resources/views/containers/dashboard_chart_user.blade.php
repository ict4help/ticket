<!-- <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> -->
<script type="text/javascript" src="{{ url('quickadmin/js') }}/chart.js"></script>
<script>
const statsCtx = document.getElementById('ticketsStatusChartMine');

new Chart(statsCtx, {
    type: 'bar',
    data: {
        labels: @json(array_keys($ticketMineStats)),
        datasets: [{
            label: 'Tickets',
            data: @json(array_values($ticketMineStats)),
            backgroundColor: [
                // '#6c757d', // New - Grey
                '#0d6efd', // Open - Blue
                // '#fd7e14', // Pending - Orange
                '#ffc107', // Unresolved - Yellow
                '#198754', // Closed - Green
                '#f54242', // Junk - Red
            ],
            borderColor: [
                '#6c757d',
                '#0d6efd',
                /*'#fd7e14',
                '#ffc107',*/
                '#198754',
                '#f54242',
            ],
            borderWidth: 1,
            borderRadius: 6,
            borderSkipped: false,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                callbacks: {
                    label: (context) => `${context.raw} tickets`
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    precision: 0,
                    stepSize: 1
                }
            }
        }
    }
});

const priorityCtx = document.getElementById('ticketsPriorityChartMine');

new Chart(priorityCtx, {
    type: 'doughnut',
    data: {
        labels: @json(array_keys($ticketMinePriority)),
        datasets: [{
            data: @json(array_values($ticketMinePriority)),
            backgroundColor: [
                '#dc3545', // Critical
                '#fd7e14', // High
                '#ffc107', // Medium
                '#198754'  // Low
            ],
            borderWidth: 0,
            hoverOffset: 12
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '65%',
        plugins: {
            legend: {
                position: 'bottom'
            },
            tooltip: {
                callbacks: {
                    label: (context) => {
                        return `${context.label}: ${context.raw} tickets`;
                    }
                }
            }
        }
    }
});

const hourCtx = document.getElementById('ticketsHourChartMine');

new Chart(hourCtx, {
    type: 'line',
    data: {
        labels: @json(array_keys($ticketMineHours->toArray())),
        datasets: [{
            label: 'Tickets',
            data: @json(array_values($ticketMineHours->toArray())),
            backgroundColor: '#0d6efd',
            hoverBackgroundColor: '#0b5ed7',
            borderRadius: 6,
            borderSkipped: false,
            maxBarThickness: 24
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            },
            title: {
                display: false
            },
            tooltip: {
                callbacks: {
                    label: (context) => `${context.raw} tickets`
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
                ticks: {
                    precision: 0,
                    stepSize: 1
                },
                grid: {
                    color: 'rgba(0,0,0,0.05)'
                }
            }
        }
    }
});
</script>