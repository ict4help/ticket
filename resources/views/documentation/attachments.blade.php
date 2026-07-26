<section id="attachments" class="section mb-5">

    <div class="card border-0 shadow-sm">

        <div class="card-body p-5">

            <div class="d-flex align-items-center mb-4">

                <div class="feature-icon me-3">
                    <i class="bi bi-paperclip"></i>
                </div>

                <div>
                    <h2 class="mb-1">
                        Attachments
                    </h2>

                    <p class="text-muted mb-0">
                        Secure storage and management of files associated with tickets and articles.
                    </p>
                </div>

            </div>

            <p>
                The Attachment module allows support agents and customers to exchange
                files as part of the ticket conversation. Every attachment is linked
                to an individual article, ensuring that files remain associated with
                the exact message in which they were sent or received.
            </p>

            <p>
                Attachments are stored outside the public web directory using Laravel's
                private storage system. This prevents direct access from the internet
                and ensures that files can only be downloaded by authenticated users
                with the appropriate permissions.
            </p>

            <hr class="my-5">

            <h4 class="mb-3">
                Attachment Workflow
            </h4>

<pre class="border rounded bg-light p-4 mb-0">
Customer or Agent
        │
        ▼
 Upload Attachment
        │
        ▼
 Validation
        │
        ▼
 Private Storage
        │
        ▼
 Database Record
        │
        ▼
 Linked to Article
        │
        ▼
 Available for Download
</pre>

            <hr class="my-5">

            <h4 class="mb-3">
                Storage Structure
            </h4>

            <p>
                To simplify maintenance and backups, files are automatically organized
                into a structured directory hierarchy based on the upload date and
                ticket number.
            </p>

<pre class="border rounded bg-light p-4">
storage/
└── app/
    └── private/
        └── attachments/
            └── YYYY/
                └── MM/
                    └── DD/
                        └── TICKET_NUMBER/
                            ├── invoice.pdf
                            ├── screenshot.png
                            └── archive.zip
</pre>

            <p>
                This directory structure keeps related files grouped together while
                preventing large numbers of files from accumulating in a single folder.
            </p>

            <hr class="my-5">

            <h4 class="mb-3">
                Attachment Information
            </h4>

            <table class="table table-bordered">

                <thead class="table-light">

                <tr>
                    <th style="width:35%">Property</th>
                    <th>Description</th>
                </tr>

                </thead>

                <tbody>

                <tr>
                    <td>Original Filename</td>
                    <td>Name of the uploaded file.</td>
                </tr>

                <tr>
                    <td>Stored Filename</td>
                    <td>Unique filename used internally by the application.</td>
                </tr>

                <tr>
                    <td>Storage Path</td>
                    <td>Private location of the file.</td>
                </tr>

                <tr>
                    <td>File Size</td>
                    <td>Size of the uploaded file.</td>
                </tr>

                <tr>
                    <td>MIME Type</td>
                    <td>Detected file type.</td>
                </tr>

                <tr>
                    <td>Article</td>
                    <td>Article to which the attachment belongs.</td>
                </tr>

                <tr>
                    <td>Ticket</td>
                    <td>Parent ticket containing the attachment.</td>
                </tr>

                <tr>
                    <td>Upload Date</td>
                    <td>Date and time when the file was received.</td>
                </tr>

                </tbody>

            </table>

            <hr class="my-5">

            <h4 class="mb-3">
                Supported Operations
            </h4>

            <div class="row">

                <div class="col-md-6">

                    <ul>
                        <li>Upload multiple files.</li>
                        <li>Download attachments.</li>
                        <li>Store files securely.</li>
                        <li>Associate files with articles.</li>
                        <li>Automatic file organization.</li>
                    </ul>

                </div>

                <div class="col-md-6">

                    <ul>
                        <li>Preserve original filenames.</li>
                        <li>Validate uploaded files.</li>
                        <li>Prevent unauthorized access.</li>
                        <li>Maintain attachment history.</li>
                        <li>Support incoming and outgoing emails.</li>
                    </ul>

                </div>

            </div>

            <hr class="my-5">

            <h4 class="mb-3">
                Security
            </h4>

            <p>
                File security is a key aspect of the Ticket Management System.
                Attachments are never exposed directly through public URLs. Every
                download request is processed by the application, allowing user
                authentication and authorization to be verified before access is granted.
            </p>

            <div class="row g-3">

                <div class="col-md-6">

                    <div class="border rounded p-3 h-100">

                        <h5>
                            Private Storage
                        </h5>

                        <p class="mb-0">
                            Files are stored outside the public web directory,
                            preventing direct external access.
                        </p>

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="border rounded p-3 h-100">

                        <h5>
                            Controlled Downloads
                        </h5>

                        <p class="mb-0">
                            Every download passes through the application where
                            user permissions can be validated.
                        </p>

                    </div>

                </div>

            </div>

            <div class="alert alert-secondary border-0 mt-5">

                <h5 class="mb-3">
                    <i class="bi bi-paperclip me-2"></i>
                    Attachment Summary
                </h5>

                <p class="mb-0">
                    The Attachment module provides secure, organized and reliable file
                    management for the Ticket Management System. By storing files in
                    private storage and linking them directly to ticket articles, the
                    application ensures both data security and complete traceability
                    throughout the support process.
                </p>

            </div>

        </div>

    </div>

</section>