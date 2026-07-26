<section id="email" class="section mb-5">

    <div class="card border-0 shadow-sm">

        <div class="card-body p-5">

            <div class="d-flex align-items-center mb-4">

                <div class="feature-icon me-3">
                    <i class="bi bi-envelope"></i>
                </div>

                <div>
                    <h2 class="mb-1">
                        Email Integration
                    </h2>

                    <p class="text-muted mb-0">
                        Automated email communication through IMAP and SMTP protocols.
                    </p>
                </div>

            </div>

            <p>
                Email integration is one of the core components of the Ticket Management
                System. It enables the application to automatically receive customer
                emails, create or update support tickets, and send responses directly
                from the ticket interface without requiring agents to use an external
                email client.
            </p>

            <p>
                By combining IMAP for incoming messages and SMTP for outgoing
                communication, TMS maintains a complete and synchronized conversation
                history while preserving standard email compatibility.
            </p>

            <hr class="my-5">

            <h4 class="mb-3">
                Email Workflow
            </h4>

<pre class="border rounded bg-light p-4 mb-0">
Customer
    │
    ▼
Incoming Email
    │
    ▼
IMAP Retrieval
    │
    ▼
Ticket Detection
    │
 ┌──┴──────────────┐
 ▼                 ▼
New Ticket     Existing Ticket
 │                 │
 └───────┬─────────┘
         ▼
Create Article
         │
         ▼
Agent Response
         │
         ▼
SMTP Delivery
         │
         ▼
Customer
</pre>

            <hr class="my-5">

            <h4 class="mb-3">
                Incoming Emails
            </h4>

            <p>
                Incoming messages are periodically retrieved from the configured IMAP
                mailbox. Each email is analyzed to determine whether it belongs to an
                existing conversation or represents a new customer request.
            </p>

            <p>
                During processing, the application extracts all relevant information,
                including the sender, recipients, subject, message body, attachments
                and email headers used for conversation tracking.
            </p>

            <hr class="my-5">

            <h4 class="mb-3">
                Outgoing Emails
            </h4>

            <p>
                Support agents respond directly from the ticket interface. Messages are
                queued and delivered through the configured SMTP server while preserving
                the email thread using standard message identifiers.
            </p>

            <p>
                Every outgoing email is automatically stored as an article, ensuring
                that the ticket history always reflects the complete conversation.
            </p>

            <hr class="my-5">

            <h4 class="mb-3">
                Email Components
            </h4>

            <table class="table table-bordered">

                <thead class="table-light">

                <tr>
                    <th style="width:35%">
                        Component
                    </th>
                    <th>
                        Purpose
                    </th>
                </tr>

                </thead>

                <tbody>

                <tr>
                    <td>IMAP</td>
                    <td>Receives incoming customer emails.</td>
                </tr>

                <tr>
                    <td>SMTP</td>
                    <td>Sends replies and notifications.</td>
                </tr>

                <tr>
                    <td>Mail Queue</td>
                    <td>Processes outgoing emails asynchronously.</td>
                </tr>

                <tr>
                    <td>Scheduler</td>
                    <td>Executes automated email retrieval and delivery tasks.</td>
                </tr>

                <tr>
                    <td>Message Threading</td>
                    <td>Maintains conversation continuity using email headers.</td>
                </tr>

                <tr>
                    <td>Attachments</td>
                    <td>Stores files received or sent with each article.</td>
                </tr>

                </tbody>

            </table>

            <hr class="my-5">

            <h4 class="mb-3">
                Supported Features
            </h4>

            <div class="row">

                <div class="col-md-6">

                    <ul>
                        <li>Automatic ticket creation.</li>
                        <li>Automatic ticket updates.</li>
                        <li>Email threading.</li>
                        <li>HTML and plain text support.</li>
                        <li>Multiple recipients (To, CC and BCC).</li>
                    </ul>

                </div>

                <div class="col-md-6">

                    <ul>
                        <li>Attachment processing.</li>
                        <li>Background email delivery.</li>
                        <li>Scheduled mailbox synchronization.</li>
                        <li>Outgoing email history.</li>
                        <li>Error logging and delivery tracking.</li>
                    </ul>

                </div>

            </div>

            <hr class="my-5">

            <h4 class="mb-3">
                Benefits
            </h4>

            <p>
                Integrating email directly into the Ticket Management System eliminates
                the need for separate mail clients and ensures that every customer
                interaction is automatically linked to the appropriate support ticket.
            </p>

            <div class="alert alert-primary border-0 mt-4">

                <h5 class="mb-3">
                    <i class="bi bi-envelope-check me-2"></i>
                    Email Integration Summary
                </h5>

                <p class="mb-0">
                    The Email Integration module provides reliable two-way communication
                    between customers and support agents. By combining automated IMAP
                    retrieval, SMTP delivery, message threading and background
                    processing, TMS delivers a seamless and fully documented support
                    experience while maintaining compatibility with standard email
                    infrastructure.
                </p>

            </div>

        </div>

    </div>

</section>