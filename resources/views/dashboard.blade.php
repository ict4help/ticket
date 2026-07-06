<x-app-layout>

    <!-- <div class="py-2">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 text-center">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div> -->

    @if(Auth::user()->role == 'Admin' OR Auth::user()->role == 'Agent')
        @include('containers.ticket_chart')        
    @else        
    @endif    

    <x-slot:right>
        @include('containers.user_online')
    @if(Auth::user()->role == 'Admin' OR Auth::user()->role == 'Agent')
        @include('containers.user_status_count')
        @include('containers.ticket_status_count')
        @include('containers.ticket_recent_activity')
    @else        
    @endif
    </x-slot:right>



</x-app-layout>

@if(Auth::user()->role == 'Admin' OR Auth::user()->role == 'Agent')
<!-- <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> -->
<script type="text/javascript" src="{{ url('public/quickadmin/js') }}/chart.js"></script>
<script>
const statsCtx = document.getElementById('ticketsStatusChart');

new Chart(statsCtx, {
    type: 'bar',
    data: {
        labels: @json(array_keys($ticketStats)),
        datasets: [{
            label: 'Tickets',
            data: @json(array_values($ticketStats)),
            backgroundColor: [
                '#0d6efd', // New - Blue
                '#ffc107', // Open - Yellow
                '#fd7e14', // Pending - Orange
                '#198754', // Resolved - Green
                '#6c757d', // Closed - Gray
            ],
            borderColor: [
                '#0d6efd',
                '#ffc107',
                '#fd7e14',
                '#198754',
                '#6c757d',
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

const priorityCtx = document.getElementById('ticketsPriorityChart');

new Chart(priorityCtx, {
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

const hourCtx = document.getElementById('ticketsHourChart');

new Chart(hourCtx, {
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
@else        
@endif 