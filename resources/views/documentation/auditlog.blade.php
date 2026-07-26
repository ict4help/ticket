<section id="auditlog" class="section mb-5">

    <div class="card border-0 shadow-sm">

        <div class="card-body p-5">

            <div class="d-flex align-items-center mb-4">

                <div class="feature-icon me-3">
                    <i class="bi bi-journal-text"></i>
                </div>

                <div>
                    <h2 class="mb-1">
                        Audit Log
                    </h2>

                    <p class="text-muted mb-0">
                        Complete activity tracking and system auditing.
                    </p>
                </div>

            </div>

            <p>
                The Audit Log module records important activities performed within
                the Ticket Management System. Every significant action can be
                logged, creating a chronological history that improves
                accountability, troubleshooting and security.
            </p>

            <p>
                Audit records help administrators understand who performed an
                action, when it occurred, which object was affected and what
                changes were made. This provides complete transparency across the
                application.
            </p>

            <hr class="my-5">

            <h4 class="mb-3">
                Audit Workflow
            </h4>

<pre class="border rounded bg-light p-4 mb-0">
User Action
      │
      ▼
Application Event
      │
      ▼
Audit Observer
      │
      ▼
Generate Audit Record
      │
      ▼
Store Activity Log
      │
      ▼
Administrator Review
</pre>

            <hr class="my-5">

            <h4 class="mb-3">
                Recorded Information
            </h4>

            <table class="table table-bordered">

                <thead class="table-light">

                <tr>
                    <th style="width:35%">
                        Information
                    </th>
                    <th>
                        Description
                    </th>
                </tr>

                </thead>

                <tbody>

                <tr>
                    <td>User</td>
                    <td>The authenticated user who performed the action.</td>
                </tr>

                <tr>
                    <td>Action</td>
                    <td>Create, update, delete, login, logout or another recorded event.</td>
                </tr>

                <tr>
                    <td>Module</td>
                    <td>The application module affected by the action.</td>
                </tr>

                <tr>
                    <td>Model</td>
                    <td>The data entity involved in the operation.</td>
                </tr>

                <tr>
                    <td>Record ID</td>
                    <td>Unique identifier of the affected record.</td>
                </tr>

                <tr>
                    <td>Changes</td>
                    <td>Summary of modified values recorded for the operation.</td>
                </tr>

                <tr>
                    <td>IP Address</td>
                    <td>Origin of the request.</td>
                </tr>

                <tr>
                    <td>User Agent</td>
                    <td>Browser or client application information.</td>
                </tr>

                <tr>
                    <td>Timestamp</td>
                    <td>Date and time when the action occurred.</td>
                </tr>

                </tbody>

            </table>

            <hr class="my-5">

            <h4 class="mb-3">
                Typical Audited Events
            </h4>

            <div class="row">

                <div class="col-md-6">

                    <ul>

                        <li>User login.</li>

                        <li>User logout.</li>

                        <li>Ticket creation.</li>

                        <li>Ticket updates.</li>

                        <li>Ticket deletion.</li>

                        <li>Article creation.</li>

                        <li>Article modifications.</li>

                    </ul>

                </div>

                <div class="col-md-6">

                    <ul>

                        <li>Attachment management.</li>

                        <li>User administration.</li>

                        <li>Role modifications.</li>

                        <li>Settings changes.</li>

                        <li>Email processing events.</li>

                        <li>Administrative operations.</li>

                        <li>Other configurable activities.</li>

                    </ul>

                </div>

            </div>

            <hr class="my-5">

            <h4 class="mb-3">
                Change Tracking
            </h4>

            <p>
                When a record is modified, the Audit Log stores both the previous
                and updated values for changed fields whenever applicable. This
                allows administrators to understand exactly what information was
                modified during an operation while ignoring unchanged data.
            </p>

            <hr class="my-5">

            <h4 class="mb-3">
                Benefits
            </h4>

            <div class="row">

                <div class="col-md-6">

                    <ul>

                        <li>Complete activity history.</li>

                        <li>Accountability for user actions.</li>

                        <li>Improved troubleshooting.</li>

                        <li>Security investigations.</li>

                        <li>Compliance support.</li>

                    </ul>

                </div>

                <div class="col-md-6">

                    <ul>

                        <li>Operational transparency.</li>

                        <li>Historical reporting.</li>

                        <li>Configuration monitoring.</li>

                        <li>Data change tracking.</li>

                        <li>Administrative oversight.</li>

                    </ul>

                </div>

            </div>

            <hr class="my-5">

            <h4 class="mb-3">
                Security Considerations
            </h4>

            <p>
                Audit records should be protected from unauthorized modification
                and should only be accessible to users with appropriate
                administrative permissions. Retaining accurate audit data is
                essential for maintaining trust and accountability within the
                system.
            </p>

            <div class="alert alert-warning border-0 mt-5">

                <h5 class="mb-3">
                    <i class="bi bi-shield-check me-2"></i>
                    Audit Log Summary
                </h5>

                <p class="mb-0">
                    The Audit Log module provides a comprehensive record of user
                    activities and system events throughout the Ticket Management
                    System. By recording who performed each action, when it
                    occurred and what data was affected, the module supports
                    security, accountability, diagnostics and operational
                    transparency across the entire application.
                </p>

            </div>

        </div>

    </div>

</section>