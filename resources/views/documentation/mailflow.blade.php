<section id="mailflow" class="section mb-5">

    <div class="card border-0 shadow-sm">

        <div class="card-body p-5">

            <div class="d-flex align-items-center mb-4">

                <div class="feature-icon me-3">
                    <i class="bi bi-diagram-2"></i>
                </div>

                <div>
                    <h2 class="mb-1">
                        Mail Flow
                    </h2>

                    <p class="text-muted mb-0">
                        Tracking the complete lifecycle of every outgoing email.
                    </p>
                </div>

            </div>

            <p>
                The Mail Flow module records every stage of the email delivery process.
                Rather than storing only the final result, the application maintains a
                chronological history of all actions performed while an email is being
                processed.
            </p>

            <p>
                This information provides complete visibility into the delivery
                pipeline, allowing administrators to monitor processing progress,
                investigate failures and verify successful message delivery.
            </p>

            <hr class="my-5">

            <h4 class="mb-3">
                Mail Flow Lifecycle
            </h4>

<pre class="border rounded bg-light p-4 mb-0">
Reply Created
      │
      ▼
Queued
      │
      ▼
Processing
      │
      ▼
SMTP Connection
      │
      ▼
Message Sent
      │
      ▼
Completed
</pre>

            <hr class="my-5">

            <h4 class="mb-3">
                Purpose
            </h4>

            <p>
                Every significant event generated during email processing is stored as
                an individual flow record. This allows administrators to reconstruct
                the complete processing history of any outgoing email without relying
                solely on server logs.
            </p>

            <hr class="my-5">

            <h4 class="mb-3">
                Recorded Events
            </h4>

            <table class="table table-bordered">

                <thead class="table-light">

                <tr>
                    <th style="width:35%">
                        Event
                    </th>
                    <th>
                        Description
                    </th>
                </tr>

                </thead>

                <tbody>

                <tr>
                    <td>Queued</td>
                    <td>The email has been added to the outgoing queue.</td>
                </tr>

                <tr>
                    <td>Processing Started</td>
                    <td>The queue worker has started processing the email.</td>
                </tr>

                <tr>
                    <td>SMTP Connected</td>
                    <td>A successful connection to the SMTP server has been established.</td>
                </tr>

                <tr>
                    <td>Sending</td>
                    <td>The email is currently being transmitted.</td>
                </tr>

                <tr>
                    <td>Sent</td>
                    <td>The SMTP server accepted the message successfully.</td>
                </tr>

                <tr>
                    <td>Failed</td>
                    <td>The transmission failed and the error was recorded.</td>
                </tr>

                <tr>
                    <td>Retry</td>
                    <td>A new delivery attempt has been initiated.</td>
                </tr>

                <tr>
                    <td>Completed</td>
                    <td>The email finished processing successfully.</td>
                </tr>

                </tbody>

            </table>

            <hr class="my-5">

            <h4 class="mb-3">
                Stored Information
            </h4>

            <table class="table table-bordered">

                <thead class="table-light">

                <tr>
                    <th style="width:35%">
                        Property
                    </th>
                    <th>
                        Description
                    </th>
                </tr>

                </thead>

                <tbody>

                <tr>
                    <td>Mail Queue</td>
                    <td>Reference to the associated queue entry.</td>
                </tr>

                <tr>
                    <td>Event Type</td>
                    <td>The processing event being recorded.</td>
                </tr>

                <tr>
                    <td>Status</td>
                    <td>Current processing state.</td>
                </tr>

                <tr>
                    <td>Description</td>
                    <td>Detailed explanation of the recorded event.</td>
                </tr>

                <tr>
                    <td>Error Details</td>
                    <td>Error message returned during failed operations.</td>
                </tr>

                <tr>
                    <td>Execution Time</td>
                    <td>Date and time when the event occurred.</td>
                </tr>

                </tbody>

            </table>

            <hr class="my-5">

            <h4 class="mb-3">
                Benefits
            </h4>

            <div class="row">

                <div class="col-md-6">

                    <ul>

                        <li>Complete delivery history.</li>

                        <li>Detailed processing timeline.</li>

                        <li>Simplified troubleshooting.</li>

                        <li>Error diagnostics.</li>

                        <li>Retry monitoring.</li>

                    </ul>

                </div>

                <div class="col-md-6">

                    <ul>

                        <li>Operational transparency.</li>

                        <li>Delivery auditing.</li>

                        <li>Performance analysis.</li>

                        <li>Historical reporting.</li>

                        <li>Administrative monitoring.</li>

                    </ul>

                </div>

            </div>

            <hr class="my-5">

            <h4 class="mb-3">
                Relationship with Other Modules
            </h4>

            <p>
                The Mail Flow module operates alongside the Mail Queue module. While
                the Mail Queue stores the current state of an outgoing email, Mail
                Flow records every transition that occurs during processing, providing
                a complete audit trail from queue creation to successful delivery or
                failure.
            </p>

            <div class="alert alert-primary border-0 mt-5">

                <h5 class="mb-3">
                    <i class="bi bi-diagram-2-fill me-2"></i>
                    Mail Flow Summary
                </h5>

                <p class="mb-0">
                    The Mail Flow module enhances the reliability of the Ticket
                    Management System by recording every stage of email processing.
                    Together with the Mail Queue, it provides full traceability,
                    simplifies diagnostics and offers administrators complete insight
                    into the lifecycle of every outgoing message.
                </p>

            </div>

        </div>

    </div>

</section>