<section id="queue" class="section mb-5">

    <div class="card border-0 shadow-sm">

        <div class="card-body p-5">

            <div class="d-flex align-items-center mb-4">

                <div class="feature-icon me-3">
                    <i class="bi bi-list-task"></i>
                </div>

                <div>
                    <h2 class="mb-1">
                        Mail Queue
                    </h2>

                    <p class="text-muted mb-0">
                        Background processing for reliable and efficient email delivery.
                    </p>
                </div>

            </div>

            <p>
                The Mail Queue module is responsible for processing all outgoing emails
                asynchronously. Instead of sending messages immediately after an agent
                submits a reply, TMS places each email into a queue where it is processed
                by a background worker.
            </p>

            <p>
                This architecture improves application performance, reduces waiting time
                for users and increases reliability by separating email delivery from the
                main application workflow.
            </p>

            <hr class="my-5">

            <h4 class="mb-3">
                Queue Workflow
            </h4>

<pre class="border rounded bg-light p-4 mb-0">
Agent Sends Reply
        │
        ▼
Create Article
        │
        ▼
Create Queue Record
        │
        ▼
Pending Queue
        │
        ▼
Queue Worker
        │
        ▼
SMTP Server
        │
        ▼
Update Queue Status
</pre>

            <hr class="my-5">

            <h4 class="mb-3">
                Queue Processing
            </h4>

            <p>
                Every outgoing email is stored as a queue record containing all
                information required for delivery. The queue worker continuously
                checks for pending messages and processes them in the background.
            </p>

            <p>
                Once delivery is completed, the queue status is updated automatically,
                allowing administrators to monitor the progress of every outgoing email.
            </p>

            <hr class="my-5">

            <h4 class="mb-3">
                Queue Statuses
            </h4>

            <table class="table table-bordered">

                <thead class="table-light">
                <tr>
                    <th style="width:35%">Status</th>
                    <th>Description</th>
                </tr>
                </thead>

                <tbody>

                <tr>
                    <td>Pending</td>
                    <td>The email is waiting to be processed.</td>
                </tr>

                <tr>
                    <td>Processing</td>
                    <td>The queue worker is currently sending the message.</td>
                </tr>

                <tr>
                    <td>Sent</td>
                    <td>The email was successfully delivered to the SMTP server.</td>
                </tr>

                <tr>
                    <td>Failed</td>
                    <td>The delivery was unsuccessful and the error has been recorded.</td>
                </tr>

                <tr>
                    <td>Cancelled</td>
                    <td>The email was removed from the queue before processing.</td>
                </tr>

                </tbody>

            </table>

            <hr class="my-5">

            <h4 class="mb-3">
                Stored Information
            </h4>

            <p>
                Each queue entry contains all data required to recreate and send the
                original message without user interaction.
            </p>

            <table class="table table-bordered">

                <thead class="table-light">
                <tr>
                    <th style="width:35%">Information</th>
                    <th>Description</th>
                </tr>
                </thead>

                <tbody>

                <tr>
                    <td>Recipients</td>
                    <td>Primary, CC and BCC email addresses.</td>
                </tr>

                <tr>
                    <td>Subject</td>
                    <td>Email subject line.</td>
                </tr>

                <tr>
                    <td>Message Content</td>
                    <td>HTML or plain text email body.</td>
                </tr>

                <tr>
                    <td>Attachments</td>
                    <td>Files associated with the outgoing article.</td>
                </tr>

                <tr>
                    <td>Attempt Counter</td>
                    <td>Number of delivery attempts.</td>
                </tr>

                <tr>
                    <td>Status</td>
                    <td>Current processing state.</td>
                </tr>

                <tr>
                    <td>Error Message</td>
                    <td>Detailed information when delivery fails.</td>
                </tr>

                <tr>
                    <td>Created / Processed Time</td>
                    <td>Timestamps used for monitoring and reporting.</td>
                </tr>

                </tbody>

            </table>

            <hr class="my-5">

            <h4 class="mb-3">
                Advantages
            </h4>

            <div class="row">

                <div class="col-md-6">

                    <ul>
                        <li>Non-blocking email delivery.</li>
                        <li>Faster user experience.</li>
                        <li>Background processing.</li>
                        <li>Automatic retry capability.</li>
                        <li>Error logging.</li>

                    </ul>

                </div>

                <div class="col-md-6">

                    <ul>
                        <li>Delivery monitoring.</li>
                        <li>Scalable architecture.</li>
                        <li>Reduced server load.</li>
                        <li>Reliable SMTP integration.</li>
                        <li>Complete delivery history.</li>

                    </ul>

                </div>

            </div>

            <hr class="my-5">

            <h4 class="mb-3">
                Monitoring
            </h4>

            <p>
                Administrators can review queued messages, monitor delivery progress,
                identify failed transmissions and inspect error details when required.
                This information simplifies troubleshooting and helps maintain reliable
                communication with customers.
            </p>

            <div class="alert alert-warning border-0 mt-5">

                <h5 class="mb-3">
                    <i class="bi bi-clock-history me-2"></i>
                    Mail Queue Summary
                </h5>

                <p class="mb-0">
                    The Mail Queue module provides asynchronous email processing,
                    ensuring that outgoing messages are delivered efficiently and
                    reliably without affecting the responsiveness of the Ticket
                    Management System. By combining background workers, delivery
                    tracking and error logging, the queue mechanism offers a robust
                    foundation for high-volume email communication.
                </p>

            </div>

        </div>

    </div>

</section>