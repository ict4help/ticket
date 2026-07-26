<section id="scheduler" class="section mb-5">

    <div class="card border-0 shadow-sm">

        <div class="card-body p-5">

            <div class="d-flex align-items-center mb-4">

                <div class="feature-icon me-3">
                    <i class="bi bi-clock-history"></i>
                </div>

                <div>
                    <h2 class="mb-1">
                        Scheduled Tasks
                    </h2>

                    <p class="text-muted mb-0">
                        Automated background tasks executed by the Laravel Scheduler.
                    </p>
                </div>

            </div>

            <p>
                The Scheduled Tasks module automates repetitive operations that are
                required for the Ticket Management System to function efficiently.
                Using Laravel's built-in Scheduler, maintenance and background jobs
                are executed automatically at predefined intervals without requiring
                manual intervention.
            </p>

            <p>
                Scheduled tasks ensure that incoming emails are processed, outgoing
                messages are delivered, temporary data is maintained and routine
                operations continue even when no users are actively using the
                application.
            </p>

            <hr class="my-5">

            <h4 class="mb-3">
                Scheduler Workflow
            </h4>

<pre class="border rounded bg-light p-4 mb-0">
System Cron
      │
      ▼
artisan schedule:run
      │
      ▼
Laravel Scheduler
      │
      ├───────────────┐
      ▼               ▼
IMAP Jobs       Queue Jobs
      │               │
      └───────┬───────┘
              ▼
      Other Scheduled Tasks
              │
              ▼
          Log Results
</pre>

            <hr class="my-5">

            <h4 class="mb-3">
                Typical Scheduled Tasks
            </h4>

            <table class="table table-bordered">

                <thead class="table-light">

                <tr>
                    <th style="width:35%">
                        Task
                    </th>
                    <th>
                        Description
                    </th>
                </tr>

                </thead>

                <tbody>

                <tr>
                    <td>Email Retrieval</td>
                    <td>Checks configured IMAP mailboxes for new incoming messages.</td>
                </tr>

                <tr>
                    <td>Mail Queue Processing</td>
                    <td>Processes pending outgoing emails waiting in the queue.</td>
                </tr>

                <tr>
                    <td>Retry Failed Messages</td>
                    <td>Attempts to resend emails that previously failed.</td>
                </tr>

                <tr>
                    <td>Cleanup Tasks</td>
                    <td>Removes temporary files and expired data when required.</td>
                </tr>

                <tr>
                    <td>Maintenance Operations</td>
                    <td>Executes routine application maintenance tasks.</td>
                </tr>

                </tbody>

            </table>

            <hr class="my-5">

            <h4 class="mb-3">
                Execution Process
            </h4>

            <p>
                The operating system executes a single Cron Job at regular intervals.
                This Cron Job runs Laravel's <code>schedule:run</code> command, which
                evaluates all scheduled tasks and executes only those that are due.
            </p>

<pre class="border rounded bg-light p-4">
Operating System Cron
        │
        ▼
php artisan schedule:run
        │
        ▼
Evaluate Scheduled Tasks
        │
        ▼
Execute Due Jobs
        │
        ▼
Store Results & Logs
</pre>

            <hr class="my-5">

            <h4 class="mb-3">
                Advantages
            </h4>

            <div class="row">

                <div class="col-md-6">

                    <ul>
                        <li>Fully automated background processing.</li>
                        <li>No manual execution required.</li>
                        <li>Centralized task scheduling.</li>
                        <li>Reliable email synchronization.</li>
                        <li>Efficient resource utilization.</li>

                    </ul>

                </div>

                <div class="col-md-6">

                    <ul>
                        <li>Scalable task management.</li>
                        <li>Improved system reliability.</li>
                        <li>Simplified maintenance.</li>
                        <li>Consistent automated operations.</li>
                        <li>Easy administration.</li>

                    </ul>

                </div>

            </div>

            <hr class="my-5">

            <h4 class="mb-3">
                Best Practices
            </h4>

            <ul>

                <li>Configure a single operating system Cron Job.</li>

                <li>Allow Laravel Scheduler to control task execution.</li>

                <li>Keep scheduled commands lightweight whenever possible.</li>

                <li>Monitor scheduled task logs regularly.</li>

                <li>Use queue workers for long-running operations.</li>

            </ul>

            <div class="alert alert-info border-0 mt-5">

                <h5 class="mb-3">
                    <i class="bi bi-calendar-check me-2"></i>
                    Scheduled Tasks Summary
                </h5>

                <p class="mb-0">
                    The Scheduled Tasks module provides the automation layer of the
                    Ticket Management System. By leveraging Laravel Scheduler, the
                    application performs recurring operations such as email retrieval,
                    queue processing and maintenance automatically, ensuring reliable,
                    continuous and efficient system operation with minimal administrative
                    effort.
                </p>

            </div>

        </div>

    </div>

</section>