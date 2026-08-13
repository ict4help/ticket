<style>
    .stat-primary {
    background-color: var(--bs-primary-bg-subtle);
    color: var(--bs-primary-text-emphasis);
    }

    .stat-secondary {
        background-color: var(--bs-secondary-bg-subtle);
        color: var(--bs-secondary-text-emphasis);
    }

    .stat-info {
        background-color: var(--bs-info-bg-subtle);
        color: var(--bs-info-text-emphasis);
    }

    .stat-success {
        background-color: var(--bs-success-bg-subtle);
        color: var(--bs-success-text-emphasis);
    }

    .stat-warning {
        background-color: var(--bs-warning-bg-subtle);
        color: var(--bs-warning-text-emphasis);
    }

    .stat-danger {
        background-color: var(--bs-danger-bg-subtle);
        color: var(--bs-danger-text-emphasis);
    }
    .tms-dashboard {
        --tms-primary: #3f4e5e;
        --tms-border: #e9ecef;
        --tms-muted: #6c757d;
        --tms-bg: #f6f8fa;
    }

    .tms-page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.25rem;
    }

    .tms-page-header h2 {
        font-size: 1.45rem;
        font-weight: 700;
        margin: 0;
        color: #212529;
    }

    .tms-page-header p {
        margin: .3rem 0 0;
        color: var(--tms-muted);
        font-size: .88rem;
    }

    .tms-stat {
        /*background: #fff;*/
        border: 1px solid var(--tms-border);
        border-radius: 14px;
        padding: 1.1rem;
        height: 100%;
        transition: all .2s ease;
    }

    .tms-stat:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(0,0,0,.06);
    }

    .tms-stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: .85rem;
    }

    .tms-stat-icon {
        width: 40px;
        height: 40px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f1f3f5;
        color: var(--tms-primary);
        font-size: 1.1rem;
    }

    .tms-stat-label {
        font-size: .78rem;
        font-weight: 600;
        color: var(--tms-muted);
        text-transform: uppercase;
        letter-spacing: .04em;
    }

    .tms-stat-value {
        font-size: 1.65rem;
        line-height: 1;
        font-weight: 700;
        color: #212529;
    }

    .tms-dashboard-card {
        background: #fff;
        border: 1px solid var(--tms-border);
        border-radius: 14px;
        overflow: hidden;
        height: 100%;
    }

    .tms-dashboard-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem 1.15rem;
        border-bottom: 1px solid var(--tms-border);
    }

    .tms-dashboard-card-title {
        font-weight: 700;
        font-size: .95rem;
        color: #212529;
        margin: 0;
    }

    .tms-dashboard-card-subtitle {
        color: var(--tms-muted);
        font-size: .76rem;
        margin-top: .2rem;
    }

    .tms-dashboard-card-body {
        padding: 1.15rem;
    }

    .tms-chart {
        position: relative;
        height: 300px;
    }

    .tms-chart-sm {
        position: relative;
        height: 285px;
    }

    @media (max-width: 991.98px) {
        .tms-page-header {
            align-items: flex-start;
            gap: 1rem;
        }

        .tms-stat-value {
            font-size: 1.4rem;
        }
    }

    @media (max-width: 575.98px) {
        .tms-page-header {
            flex-direction: column;
        }
    }
</style>