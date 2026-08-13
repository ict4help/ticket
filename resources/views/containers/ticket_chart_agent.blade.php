<div class="row justify-content-center py-2 p-2">
    <div class="col-md-4">
        <div class="card shadow">
            <div class="card-header">
                {{ __("Tickets Stats") }}
            </div>
            <div class="card-body">
                <canvas id="ticketsStatusChart" style="height: 400px;"></canvas>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow">
            <div class="card-header">
                {{ __("Ticket Activity") }}
            </div>
            <div class="card-body">
                <canvas id="ticketsActivityChart" style="height: 400px;"></canvas>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow">
            <div class="card-header">
                {{ __("Tickets Priority") }}
            </div>
            <div class="card-body">
                <canvas id="ticketsPriorityChart" style="height: 400px;"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center py-2 p-2">
    <div class="col-md-4">
        <div class="card shadow">
            <div class="card-header">
                {{ __("Article Status") }}
            </div>
            <div class="card-body">
                <canvas id="articleStatusChart" style="height: 400px;"></canvas>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow">
            <div class="card-header">
                {{ __("Article Direction") }}
            </div>
            <div class="card-body">
                <canvas id="articleDirectionChart" style="height: 400px;"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center py-2 p-2">
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-header">
                {{ __("Tickets Hours - Last 30 days") }}
            </div>
            <div class="card-body">
                <div class="card-header">
                    Tickets by Hour
                </div>

                <div class="card-body">
                    <div style="height: 350px;">
                        <canvas id="ticketsHourChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>