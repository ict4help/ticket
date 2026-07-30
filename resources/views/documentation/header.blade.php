<section class="hero p-5 shadow mb-5">
    <span class="badge bg-light text-primary mb-3">
        Version 1.0
    </span>

    <h1 class="display-4 fw-bold">
        🎫 TMS
    </h1>

    <h3 class="mb-4">
        Ticket Management System
    </h3>

    <div class="rounded float-end ms-2 mb-2">
        <x-application-logo />
    </div>

    <p class="lead mb-4">
        A modern Help Desk platform built with Laravel, designed to simplify customer support through email-driven ticket management.
    </p>

    <p>Documentation Version: 1.0 - Last Updated: July 2026 - Platform: Laravel 13</p>

    <div class="d-flex flex-wrap gap-2">
        <span class="badge bg-success">Laravel 13</span>
        <span class="badge bg-primary">Bootstrap 5</span>
        <span class="badge bg-info text-dark">IMAP</span>
        <span class="badge bg-warning text-dark">SMTP</span>
        <span class="badge bg-secondary">MySQL</span>
    </div>
    <div class="d-flex flex-wrap gap-2 mt-4">
        <a href="https://allinsidemarket.eu" class=" text-white" target="_blank">MarketPlace</a> * 
        <a href="https://allinside.eu/ticket-system/" class=" text-white" target="_blank">Changelog</a> * 
        <a href="https://community.allinsidemarket.eu" class=" text-white" target="_blank">Community</a> * 
        <a href="https://helpdesk.allinsidemarket.eu" class=" text-white" target="_blank">HelpDesk</a>
    </div>
</section>

<section id="overview" class="section mb-5">
    <h2 class="mb-3">
        Overview
    </h2>

    <p>
        TMS is a professional Help Desk solution that automatically converts incoming emails into organized support tickets. It centralizes customer communication, improves collaboration between agents and keeps the complete conversation history in a single place.
    </p>
</section>

@include('documentation.system_information')

<section id="features" class="section mb-5">
    <h2 class="mb-4">
        Core Features
    </h2>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card feature-card shadow-sm h-100">
                <div class="card-body">
                    <div class="feature-icon mb-3">
                        <i class="bi bi-ticket-perforated"></i>
                    </div>
                    <h5>Ticket Management</h5>
                    <p class="text-muted mb-0">
                        Organize, assign and track customer requests from creation to resolution.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card feature-card shadow-sm h-100">
                <div class="card-body">
                    <div class="feature-icon mb-3">
                        <i class="bi bi-envelope"></i>
                    </div>
                    <h5>Email Integration</h5>
                    <p class="text-muted mb-0">
                        Automatic IMAP retrieval and SMTP replies with complete email threading.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
