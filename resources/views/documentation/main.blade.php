<x-app-layout>

    <x-slot:title>
        Documentation
    </x-slot:title>

    <style>
        html{
            scroll-behavior:smooth;
        }

        .hero{
            background:linear-gradient(135deg,#0d6efd,#3b82f6);
            color:#fff;
            border-radius:1rem;
        }

        .feature-card{
            border:0;
            transition:.25s;
        }

        .feature-card:hover{
            transform:translateY(-5px);
            box-shadow:0 .75rem 2rem rgba(0,0,0,.15);
        }

        .feature-icon{
            width:60px;
            height:60px;
            display:flex;
            align-items:center;
            justify-content:center;
            border-radius:50%;
            background:#e9f2ff;
            color:#0d6efd;
            font-size:1.5rem;
        }

        /*.sidebar{
            position:sticky;
            top:90px;
        }*/

        .sidebar{
            position:sticky;
            top:90px;
            z-index:100;
        }

        .sidebar .card{
            max-height:calc(100vh - 110px);
            overflow-y:auto;
        }

        .sidebar-menu{
            max-height: calc(100vh - 100px);
            overflow-y: auto;
        }

        .section{
            scroll-margin-top:90px;
        }

        .sidebar .nav-link{
            color:#495057;
            padding:.35rem 1rem;
            border-radius:.4rem;
            transition:.2s;
            margin:0 .5rem;
        }

        .sidebar .nav-link:hover{
            background:#eef4ff;
            color:#0d6efd;
        }

        .sidebar .nav-link.active{
            background:#0d6efd;
            color:#fff;
        }

        .sidebar .text-uppercase{
            letter-spacing:.08rem;
            font-size:.72rem;
        }
    </style>

    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-lg-3">
                @include('documentation.sidebar')
            </div>

            <div class="col-lg-9">
                @include('documentation.header')
                @include('documentation.introduction')
                @include('documentation.sistem_requirements')
                @include('documentation.installation')
                @include('documentation.architecture')
                @include('documentation.dashboard')
                @include('documentation.tickets')
                @include('documentation.articles')
                @include('documentation.notes')
                @include('documentation.attachments')
                @include('documentation.filters')
                @include('documentation.emails')
                @include('documentation.imap')
                @include('documentation.smtp')
                @include('documentation.mailqueue')
                @include('documentation.mailflow')
                @include('documentation.scheduler')
                @include('documentation.administration')
                @include('documentation.users')
                @include('documentation.roles')
                @include('documentation.settings')
                @include('documentation.auditlog')
                @include('documentation.technical')
                @include('documentation.database')
                @include('documentation.storage')
                @include('documentation.security')
                @include('documentation.backup')
                @include('documentation.performance')
                @include('documentation.performance')
                @include('documentation.faq')
                @include('documentation.changelog')
                @include('documentation.glossary')
            </div>
        </div>
    </div>

</x-app-layout>