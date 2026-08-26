<!-- <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> -->
<script type="text/javascript" src="{{ url('quickadmin/js') }}/chart.js"></script>

<script>    
const ticketsStatusCtx = document.getElementById('ticketsStatusChart');

new Chart(ticketsStatusCtx, {
    type: 'bar',
    data: {
        labels: @json(array_keys($ticketStat)),
        datasets: [{
            label: 'Tickets',
            data: @json(array_values($ticketStat)),
            backgroundColor: [
                '#6c757d', // New - Grey
                '#0d6efd', // Open - Blue
                // '#fd7e14', // Pending - Orange
                '#ffc107', // Unresolved - Yellow
                '#198754', // Closed - Green
                '#f54242', // Junk - Red
            ],
            borderColor: [
                '#6c757d',
                '#0d6efd',
                // '#fd7e14',
                '#ffc107',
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

const ticketsActivityCtx = document.getElementById('ticketsActivityChart');

new Chart(ticketsActivityCtx, {
    type: 'line',
    data: {
        labels: @json(
            $activityDates->map(
                fn ($date) => \Carbon\Carbon::parse($date)->format('d M')
            )
        ),
        datasets: @json($activityDatasets),
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: {
            mode: 'index',
            intersect: false
        },
        plugins: {
            legend: {
                position: 'bottom'
            },
            tooltip: {
                callbacks: {
                    label: (context) =>
                        `${context.dataset.label}: ${context.raw} tickets`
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
                }
            }
        }
    }
});

const ticketsPriorityCtx = document.getElementById('ticketsPriorityChart');

new Chart(ticketsPriorityCtx, {
    type: 'doughnut',
    data: {
        labels: @json(array_keys($ticketPriority)),
        datasets: [{
            data: @json(array_values($ticketPriority)),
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

const articleStatusCtx = document.getElementById('articleStatusChart');

new Chart(articleStatusCtx, {
    type: 'polarArea',
    data: {
        labels: @json(array_keys($articleStatus)),
        datasets: [{
            data: @json(array_values($articleStatus)),
            backgroundColor: [
                '#0d6efd', // Received
                '#fd7e14', // Draft
                '#198754', // Send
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
                        return `${context.label}: ${context.raw} articles`;
                    }
                }
            }
        }
    }
});

const articleDirectionCtx = document.getElementById('articleDirectionChart');

new Chart(articleDirectionCtx, {
    type: 'radar',
    data: {
        labels: @json(array_keys($articleDirection)),
        datasets: [{
            data: @json(array_values($articleDirection)),
            backgroundColor: [
                '#0d6efd', // Incoming
                '#fd7e14', // Outgoing
                '#198754', // Received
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
                        return `${context.label}: ${context.raw} articles`;
                    }
                }
            }
        }
    }
});

const ticketsHourCtx = document.getElementById('ticketsHourChart');

new Chart(ticketsHourCtx, {
    type: 'line',
    data: {
        labels: @json(array_keys($ticketHours->toArray())),
        datasets: [{
            label: 'Tickets',
            data: @json(array_values($ticketHours->toArray())),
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