<div class="row justify-content-center py-2 p-2">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-secondary text-white">
                {{ __("Tickets Stats") }}
            </div>
            <div class="card-body">
				<canvas id="ticketsStatusChartMine" style="height: 400px;"></canvas>
			</div>
		</div>
	</div>

    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-secondary text-white">
                {{ __("Tickets Priority") }}
            </div>
            <div class="card-body">
                <canvas id="ticketsPriorityChartMine" style="height: 400px;"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center py-2 p-2">
    <div class="col-md-12">
        <div class="card shadow">
            <div class="card-header bg-secondary text-white">
                {{ __("Tickets Hours - Last 30 days") }}
            </div>
            <div class="card-body">
                <div class="card-header">
                    Tickets by Hour
                </div>

                <div class="card-body">
                    <div style="height: 350px;">
                        <canvas id="ticketsHourChartMine"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>