<section id="imap" class="section mb-5">

    <div class="card border-0 shadow-sm">

        <div class="card-body p-5">

            <div class="d-flex align-items-center mb-4">

                <div class="feature-icon me-3">
                    <i class="bi bi-download"></i>
                </div>

                <div>
                    <h2 class="mb-1">
                        IMAP Integration
                    </h2>

                    <p class="text-muted mb-0">
                        Automatic retrieval and processing of incoming customer emails.
                    </p>
                </div>

            </div>

            <p>
                The IMAP Integration module enables the Ticket Management System to
                communicate directly with one or more email accounts. Incoming messages
                are periodically retrieved from the configured mailbox and processed
                automatically without requiring manual intervention.
            </p>

            <p>
                Each retrieved email is analyzed to determine whether it belongs to an
                existing ticket or represents a new customer request. This allows the
                application to maintain complete email conversations while minimizing
                administrative effort.
            </p>

            <hr class="my-5">

            <h4 class="mb-3">
                Processing Workflow
            </h4>

<pre class="border rounded bg-light p-4 mb-0">
Mail Server
      │
      ▼
IMAP Connection
      │
      ▼
Retrieve Messages
      │
      ▼
Read Email Headers
      │
      ▼
Check Existing Ticket
      │
 ┌────┴───────────┐
 ▼                ▼
New Ticket   Existing Ticket
      │             │
      └──────┬──────┘
             ▼
Create Article
             │
             ▼
Download Attachments
             │
             ▼
Update Ticket
</pre>

            <hr class="my-5">

            <h4 class="mb-3">
                Email Analysis
            </h4>

            <p>
                During processing, the application extracts both the message content
                and the technical information required for reliable email threading.
                These values are stored together with the corresponding article.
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
                    <td>Sender</td>
                    <td>Email address of the customer.</td>
                </tr>

                <tr>
                    <td>Recipients</td>
                    <td>To, CC and BCC addresses.</td>
                </tr>

                <tr>
                    <td>Subject</td>
                    <td>Original email subject.</td>
                </tr>

                <tr>
                    <td>HTML / Plain Text Body</td>
                    <td>Complete message content.</td>
                </tr>

                <tr>
                    <td>Message-ID</td>
                    <td>Unique email identifier.</td>
                </tr>

                <tr>
                    <td>In-Reply-To</td>
                    <td>References the previous email in the conversation.</td>
                </tr>

                <tr>
                    <td>References</td>
                    <td>Maintains the complete email thread.</td>
                </tr>

                <tr>
                    <td>Attachments</td>
                    <td>Files included with the email.</td>
                </tr>

                <tr>
                    <td>Received Date</td>
                    <td>Date and time the message was received.</td>
                </tr>

                </tbody>

            </table>

            <hr class="my-5">

            <h4 class="mb-3">
                Ticket Identification
            </h4>

            <p>
                Before creating a new ticket, TMS determines whether the received email
                belongs to an existing conversation. Message headers and ticket
                identifiers are evaluated to ensure that replies are attached to the
                correct ticket whenever possible.
            </p>

            <div class="row g-3">

                <div class="col-md-6">

                    <div class="border rounded p-3 h-100">

                        <h5>
                            New Conversation
                        </h5>

                        <p class="mb-0">
                            A new support ticket is created automatically and the
                            received email becomes the first article of the ticket.
                        </p>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="border rounded p-3 h-100">

                        <h5>
                            Existing Conversation
                        </h5>

                        <p class="mb-0">
                            The email is added as a new incoming article and the
                            corresponding ticket is updated automatically.
                        </p>

                    </div>

                </div>

            </div>

            <hr class="my-5">

            <h4 class="mb-3">
                Attachment Processing
            </h4>

            <p>
                Files attached to incoming emails are downloaded automatically and
                stored using the application's private storage system. Each attachment
                is linked to the corresponding article, preserving the original email
                structure and ensuring secure file access.
            </p>

            <hr class="my-5">

            <h4 class="mb-3">
                Key Features
            </h4>

            <div class="row">

                <div class="col-md-6">

                    <ul>
                        <li>Automatic mailbox synchronization.</li>
                        <li>Multiple mailbox support.</li>
                        <li>Automatic ticket creation.</li>
                        <li>Automatic article creation.</li>
                        <li>Email threading.</li>
                    </ul>

                </div>

                <div class="col-md-6">

                    <ul>
                        <li>Attachment import.</li>
                        <li>HTML email support.</li>
                        <li>Duplicate message prevention.</li>
                        <li>Header analysis.</li>
                        <li>Reliable background processing.</li>
                    </ul>

                </div>

            </div>

            <div class="alert alert-info border-0 mt-5">

                <h5 class="mb-3">
                    <i class="bi bi-envelope-arrow-down me-2"></i>
                    IMAP Summary
                </h5>

                <p class="mb-0">
                    The IMAP Integration module automates the retrieval of customer
                    emails and converts them into structured ticket conversations.
                    By analyzing message headers, downloading attachments and
                    preserving email threads, TMS ensures reliable synchronization
                    between the mail server and the support platform.
                </p>

            </div>

        </div>

    </div>

</section>