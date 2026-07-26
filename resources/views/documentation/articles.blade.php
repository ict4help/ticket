<section id="articles" class="section mb-5">

    <div class="card border-0 shadow-sm">

        <div class="card-body p-5">

            <div class="d-flex align-items-center mb-4">

                <div class="feature-icon me-3">
                    <i class="bi bi-chat-left-text"></i>
                </div>

                <div>
                    <h2 class="mb-1">
                        Articles
                    </h2>

                    <p class="text-muted mb-0">
                        Every communication related to a ticket is stored as an individual article.
                    </p>
                </div>

            </div>

            <p>
                The Article module represents the communication history of a ticket.
                Every email, reply, internal note or outgoing message is stored as a
                separate article, creating a complete chronological timeline of all
                interactions between customers and support agents.
            </p>

            <p>
                Unlike traditional help desk systems that store messages in a single
                text field, TMS separates every communication into individual records.
                This approach preserves the original conversation, simplifies searching
                and filtering, and provides complete traceability throughout the ticket
                lifecycle.
            </p>

            <hr class="my-5">

            <h4 class="mb-3">
                Article Types
            </h4>

            <div class="row g-4">

                <div class="col-md-4">

                    <div class="border rounded p-4 h-100">

                        <h5>
                            Incoming
                        </h5>

                        <p class="mb-0">
                            Emails received from customers through the configured
                            IMAP mailbox. Incoming articles are automatically linked
                            to existing tickets or used to create new ones.
                        </p>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="border rounded p-4 h-100">

                        <h5>
                            Outgoing
                        </h5>

                        <p class="mb-0">
                            Responses sent by support agents using the application.
                            Outgoing articles are delivered through SMTP and remain
                            permanently attached to the ticket history.
                        </p>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="border rounded p-4 h-100">

                        <h5>
                            Internal
                        </h5>

                        <p class="mb-0">
                            Private notes visible only to authorized agents.
                            Internal articles are never sent to customers and
                            are intended for internal collaboration.
                        </p>

                    </div>

                </div>

            </div>

            <hr class="my-5">

            <h4 class="mb-3">
                Article Information
            </h4>

            <p>
                Each article contains all information required to reconstruct the
                original email conversation while maintaining compatibility with
                standard email protocols.
            </p>

            <table class="table table-bordered">

                <thead class="table-light">

                <tr>
                    <th style="width:35%">
                        Field
                    </th>
                    <th>
                        Description
                    </th>
                </tr>

                </thead>

                <tbody>

                <tr>
                    <td>Subject</td>
                    <td>Email subject or article title.</td>
                </tr>

                <tr>
                    <td>From</td>
                    <td>Sender email address.</td>
                </tr>

                <tr>
                    <td>To</td>
                    <td>Primary recipient.</td>
                </tr>

                <tr>
                    <td>CC / BCC</td>
                    <td>Additional recipients.</td>
                </tr>

                <tr>
                    <td>Message Body</td>
                    <td>HTML or plain text message content.</td>
                </tr>

                <tr>
                    <td>Direction</td>
                    <td>Incoming, Outgoing or Internal.</td>
                </tr>

                <tr>
                    <td>Message-ID</td>
                    <td>Unique email identifier.</td>
                </tr>

                <tr>
                    <td>References</td>
                    <td>Email thread references.</td>
                </tr>

                <tr>
                    <td>In-Reply-To</td>
                    <td>Relationship to previous email.</td>
                </tr>

                <tr>
                    <td>Mail Date</td>
                    <td>Original date and time of the email.</td>
                </tr>

                <tr>
                    <td>Attachments</td>
                    <td>Files associated with the article.</td>
                </tr>

                </tbody>

            </table>

            <hr class="my-5">

            <h4 class="mb-3">
                Conversation Timeline
            </h4>

            <p>
                Articles are displayed in chronological order, allowing support
                agents to follow the entire conversation without switching between
                multiple windows or external email clients.
            </p>

<pre class="border rounded bg-light p-4 mb-0">
Customer Email
       │
       ▼
Article #1 (Incoming)
       │
       ▼
Agent Reply
       │
       ▼
Article #2 (Outgoing)
       │
       ▼
Internal Note
       │
       ▼
Article #3 (Internal)
       │
       ▼
Customer Reply
       │
       ▼
Article #4 (Incoming)
</pre>

            <hr class="my-5">

            <h4 class="mb-3">
                Main Features
            </h4>

            <div class="row">

                <div class="col-md-6">

                    <ul>
                        <li>Automatic article creation from incoming emails.</li>
                        <li>Manual replies from the web interface.</li>
                        <li>Private internal notes.</li>
                        <li>HTML and plain text support.</li>
                        <li>Email threading using Message-ID headers.</li>
                    </ul>

                </div>

                <div class="col-md-6">

                    <ul>
                        <li>Secure attachment management.</li>
                        <li>Complete communication history.</li>
                        <li>Chronological conversation timeline.</li>
                        <li>Email metadata preservation.</li>
                        <li>Full audit and traceability.</li>
                    </ul>

                </div>

            </div>

            <div class="alert alert-success border-0 mt-5">

                <h5 class="mb-3">
                    <i class="bi bi-chat-dots me-2"></i>
                    Article Summary
                </h5>

                <p class="mb-0">
                    The Article module serves as the communication engine of the
                    Ticket Management System. By storing every interaction as an
                    independent record, the application maintains a complete,
                    searchable and reliable history of customer communication while
                    supporting secure collaboration between support agents.
                </p>

            </div>

        </div>

    </div>

</section>