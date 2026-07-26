<section id="glossary" class="section mb-5">

    <div class="card border-0 shadow-sm">

        <div class="card-body p-5">

            <div class="d-flex align-items-center mb-4">

                <div class="feature-icon me-3">
                    <i class="bi bi-book"></i>
                </div>

                <div>

                    <h2 class="mb-1">
                        Glossary
                    </h2>

                    <p class="text-muted mb-0">
                        Definitions of common terms used throughout the Ticket Management System.
                    </p>

                </div>

            </div>


            <p>
                This glossary explains the main concepts and terminology used in
                the Ticket Management System. It helps users, administrators and
                technical teams understand the structure and workflow of the
                application.
            </p>


            <hr class="my-5">


            <h4 class="mb-4">
                Ticket Management Terms
            </h4>


            <div class="accordion" id="glossaryTickets">


                <div class="accordion-item">

                    <h2 class="accordion-header">

                        <button class="accordion-button"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#term1">

                            Ticket

                        </button>

                    </h2>

                    <div id="term1"
                         class="accordion-collapse collapse show"
                         data-bs-parent="#glossaryTickets">

                        <div class="accordion-body">

                            A Ticket represents a customer request or support
                            case. It contains the complete communication history,
                            status, priority, assigned agent and related files.

                        </div>

                    </div>

                </div>



                <div class="accordion-item">

                    <h2 class="accordion-header">

                        <button class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#term2">

                            Article

                        </button>

                    </h2>

                    <div id="term2"
                         class="accordion-collapse collapse"
                         data-bs-parent="#glossaryTickets">

                        <div class="accordion-body">

                            An Article is an individual communication entry inside
                            a ticket. It can contain customer messages, agent
                            replies or internal notes.

                        </div>

                    </div>

                </div>



                <div class="accordion-item">

                    <h2 class="accordion-header">

                        <button class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#term3">

                            Ticket Status

                        </button>

                    </h2>

                    <div id="term3"
                         class="accordion-collapse collapse"
                         data-bs-parent="#glossaryTickets">

                        <div class="accordion-body">

                            Defines the current stage of a ticket workflow, such
                            as New, Open, Pending, Resolved or Closed.

                        </div>

                    </div>

                </div>



                <div class="accordion-item">

                    <h2 class="accordion-header">

                        <button class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#term4">

                            Priority

                        </button>

                    </h2>

                    <div id="term4"
                         class="accordion-collapse collapse"
                         data-bs-parent="#glossaryTickets">

                        <div class="accordion-body">

                            Indicates the importance or urgency of a ticket.
                            Example values include Critical, High, Medium and Low.

                        </div>

                    </div>

                </div>


            </div>


            <hr class="my-5">


            <h4 class="mb-4">
                Email & Communication Terms
            </h4>


            <div class="accordion" id="glossaryEmail">


                <div class="accordion-item">

                    <h2 class="accordion-header">

                        <button class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#term5">

                            IMAP

                        </button>

                    </h2>

                    <div id="term5"
                         class="accordion-collapse collapse"
                         data-bs-parent="#glossaryEmail">

                        <div class="accordion-body">

                            Internet Message Access Protocol. TMS uses IMAP to
                            connect to mailboxes and retrieve incoming customer
                            emails that can be converted into tickets.

                        </div>

                    </div>

                </div>



                <div class="accordion-item">

                    <h2 class="accordion-header">

                        <button class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#term6">

                            SMTP

                        </button>

                    </h2>

                    <div id="term6"
                         class="accordion-collapse collapse"
                         data-bs-parent="#glossaryEmail">

                        <div class="accordion-body">

                            Simple Mail Transfer Protocol. Used by TMS to send
                            outgoing emails and agent responses to customers.

                        </div>

                    </div>

                </div>



                <div class="accordion-item">

                    <h2 class="accordion-header">

                        <button class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#term7">

                            Mail Queue

                        </button>

                    </h2>

                    <div id="term7"
                         class="accordion-collapse collapse"
                         data-bs-parent="#glossaryEmail">

                        <div class="accordion-body">

                            A background processing system that stores outgoing
                            emails until they are delivered by the mail worker.

                        </div>

                    </div>

                </div>



                <div class="accordion-item">

                    <h2 class="accordion-header">

                        <button class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#term8">

                            Mail Flow

                        </button>

                    </h2>

                    <div id="term8"
                         class="accordion-collapse collapse"
                         data-bs-parent="#glossaryEmail">

                        <div class="accordion-body">

                            Represents the communication path and processing
                            sequence of emails through the system.

                        </div>

                    </div>

                </div>


            </div>


            <hr class="my-5">


            <h4 class="mb-4">
                User & Security Terms
            </h4>


            <div class="accordion" id="glossarySecurity">


                <div class="accordion-item">

                    <h2 class="accordion-header">

                        <button class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#term9">

                            Agent

                        </button>

                    </h2>

                    <div id="term9"
                         class="accordion-collapse collapse"
                         data-bs-parent="#glossarySecurity">

                        <div class="accordion-body">

                            A support team member responsible for managing,
                            responding to and resolving customer tickets.

                        </div>

                    </div>

                </div>



                <div class="accordion-item">

                    <h2 class="accordion-header">

                        <button class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#term10">

                            Role

                        </button>

                    </h2>

                    <div id="term10"
                         class="accordion-collapse collapse"
                         data-bs-parent="#glossarySecurity">

                        <div class="accordion-body">

                            A collection of permissions assigned to users,
                            defining their access level inside the application.

                        </div>

                    </div>

                </div>



                <div class="accordion-item">

                    <h2 class="accordion-header">

                        <button class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#term11">

                            Permission

                        </button>

                    </h2>

                    <div id="term11"
                         class="accordion-collapse collapse"
                         data-bs-parent="#glossarySecurity">

                        <div class="accordion-body">

                            Defines a specific action that a user is allowed to
                            perform, such as viewing, creating or modifying data.

                        </div>

                    </div>

                </div>



                <div class="accordion-item">

                    <h2 class="accordion-header">

                        <button class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#term12">

                            Audit Log

                        </button>

                    </h2>

                    <div id="term12"
                         class="accordion-collapse collapse"
                         data-bs-parent="#glossarySecurity">

                        <div class="accordion-body">

                            A system history that records important user actions
                            and changes made within the application.

                        </div>

                    </div>

                </div>


            </div>


            <hr class="my-5">


            <h4 class="mb-4">
                Technical Terms
            </h4>


            <table class="table table-bordered">

                <thead class="table-light">

                <tr>
                    <th style="width:35%">
                        Term
                    </th>
                    <th>
                        Definition
                    </th>
                </tr>

                </thead>

                <tbody>

                <tr>
                    <td>
                        Laravel
                    </td>
                    <td>
                        PHP framework used as the foundation of the Ticket
                        Management System.
                    </td>
                </tr>

                <tr>
                    <td>
                        Eloquent ORM
                    </td>
                    <td>
                        Laravel database layer used to manage application data
                        through models and relationships.
                    </td>
                </tr>

                <tr>
                    <td>
                        Migration
                    </td>
                    <td>
                        Version-controlled database structure changes.
                    </td>
                </tr>

                <tr>
                    <td>
                        Storage
                    </td>
                    <td>
                        Laravel file management system used for attachments and
                        internal application files.
                    </td>
                </tr>

                <tr>
                    <td>
                        Scheduler
                    </td>
                    <td>
                        Laravel system used to execute automated tasks at defined
                        intervals.
                    </td>
                </tr>

                </tbody>

            </table>


            <div class="alert alert-info border-0 mt-5">

                <h5 class="mb-3">
                    <i class="bi bi-book-half me-2"></i>
                    Glossary Summary
                </h5>

                <p class="mb-0">

                    Understanding the terminology used by the Ticket Management
                    System helps users work more efficiently and allows technical
                    teams to maintain and extend the platform more easily.

                </p>

            </div>


        </div>

    </div>

</section>