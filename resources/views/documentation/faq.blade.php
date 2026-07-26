<section id="faq" class="section mb-5">

    <div class="card border-0 shadow-sm">

        <div class="card-body p-5">

            <div class="d-flex align-items-center mb-4">

                <div class="feature-icon me-3">
                    <i class="bi bi-question-circle"></i>
                </div>

                <div>

                    <h2 class="mb-1">
                        Frequently Asked Questions
                    </h2>

                    <p class="text-muted mb-0">
                        Common questions about using and managing the Ticket Management System.
                    </p>

                </div>

            </div>

            <p>
                The FAQ section provides quick answers to common questions related
                to ticket management, email processing, administration and system
                operation.
            </p>

            <p>
                It is designed to help users and administrators understand the main
                concepts of TMS and solve common questions without requiring
                technical assistance.
            </p>

            <hr class="my-5">

            <h4 class="mb-4">
                General Questions
            </h4>

            <div class="accordion" id="faqGeneral">

                <div class="accordion-item">

                    <h2 class="accordion-header">

                        <button class="accordion-button" type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#faq1">

                            What is TMS?

                        </button>

                    </h2>

                    <div id="faq1"
                         class="accordion-collapse collapse show"
                         data-bs-parent="#faqGeneral">

                        <div class="accordion-body">

                            TMS (Ticket Management System) is a Help Desk platform
                            that centralizes customer communication, converts
                            emails into tickets and provides tools for support
                            teams to manage requests efficiently.

                        </div>

                    </div>

                </div>


                <div class="accordion-item">

                    <h2 class="accordion-header">

                        <button class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#faq2">

                            How are tickets created?

                        </button>

                    </h2>

                    <div id="faq2"
                         class="accordion-collapse collapse"
                         data-bs-parent="#faqGeneral">

                        <div class="accordion-body">

                            Tickets can be created manually by users or
                            automatically from incoming customer emails processed
                            through the IMAP integration.

                        </div>

                    </div>

                </div>


                <div class="accordion-item">

                    <h2 class="accordion-header">

                        <button class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#faq3">

                            What is an Article?

                        </button>

                    </h2>

                    <div id="faq3"
                         class="accordion-collapse collapse"
                         data-bs-parent="#faqGeneral">

                        <div class="accordion-body">

                            An Article represents a communication entry inside a
                            ticket. It can contain customer messages, agent
                            replies or internal communication.

                        </div>

                    </div>

                </div>

            </div>


            <hr class="my-5">


            <h4 class="mb-4">
                Email Questions
            </h4>

            <div class="accordion" id="faqEmail">


                <div class="accordion-item">

                    <h2 class="accordion-header">

                        <button class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#faq4">

                            Why did my email not create a ticket?

                        </button>

                    </h2>

                    <div id="faq4"
                         class="accordion-collapse collapse"
                         data-bs-parent="#faqEmail">

                        <div class="accordion-body">

                            Check the IMAP configuration, mailbox connection,
                            scheduled tasks and application logs. The email must
                            be successfully retrieved and processed by the system.

                        </div>

                    </div>

                </div>


                <div class="accordion-item">

                    <h2 class="accordion-header">

                        <button class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#faq5">

                            Why was my reply not sent?

                        </button>

                    </h2>

                    <div id="faq5"
                         class="accordion-collapse collapse"
                         data-bs-parent="#faqEmail">

                        <div class="accordion-body">

                            Verify SMTP settings, mail queue status and failed
                            email records. Messages waiting for delivery are
                            processed through the mail queue system.

                        </div>

                    </div>

                </div>


            </div>


            <hr class="my-5">


            <h4 class="mb-4">
                User & Administration Questions
            </h4>

            <div class="accordion" id="faqAdmin">


                <div class="accordion-item">

                    <h2 class="accordion-header">

                        <button class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#faq6">

                            How are permissions managed?

                        </button>

                    </h2>

                    <div id="faq6"
                         class="accordion-collapse collapse"
                         data-bs-parent="#faqAdmin">

                        <div class="accordion-body">

                            Access is controlled through roles and permissions.
                            Administrators can define which actions and modules
                            are available for each user group.

                        </div>

                    </div>

                </div>


                <div class="accordion-item">

                    <h2 class="accordion-header">

                        <button class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#faq7">

                            Can user activities be tracked?

                        </button>

                    </h2>

                    <div id="faq7"
                         class="accordion-collapse collapse"
                         data-bs-parent="#faqAdmin">

                        <div class="accordion-body">

                            Yes. The Audit Log module records important user
                            activities, including changes made to system data.

                        </div>

                    </div>

                </div>


            </div>


            <hr class="my-5">


            <h4 class="mb-4">
                Maintenance Questions
            </h4>

            <div class="accordion" id="faqMaintenance">


                <div class="accordion-item">

                    <h2 class="accordion-header">

                        <button class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#faq8">

                            How often should the system be updated?

                        </button>

                    </h2>

                    <div id="faq8"
                         class="accordion-collapse collapse"
                         data-bs-parent="#faqMaintenance">

                        <div class="accordion-body">

                            Updates should be applied periodically to receive new
                            features, performance improvements, security fixes and
                            compatibility updates.

                        </div>

                    </div>

                </div>


                <div class="accordion-item">

                    <h2 class="accordion-header">

                        <button class="accordion-button collapsed"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#faq9">

                            Why are backups important?

                        </button>

                    </h2>

                    <div id="faq9"
                         class="accordion-collapse collapse"
                         data-bs-parent="#faqMaintenance">

                        <div class="accordion-body">

                            Backups protect ticket history, customer communication,
                            attachments and system configuration. A complete backup
                            allows the system to be restored after unexpected
                            failures.

                        </div>

                    </div>

                </div>


            </div>


            <div class="alert alert-primary border-0 mt-5">

                <h5 class="mb-3">
                    <i class="bi bi-info-circle me-2"></i>
                    FAQ Summary
                </h5>

                <p class="mb-0">

                    The FAQ section provides quick guidance for common Ticket
                    Management System questions. For technical issues, administrators
                    should consult the Troubleshooting and Technical documentation
                    sections.

                </p>

            </div>


        </div>

    </div>

</section>