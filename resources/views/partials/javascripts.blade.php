<script src="{{ url('public/quickadmin/bootstrap-5.3.3-dist/js') }}/bootstrap.bundle.min.js"></script>

<script src="{{ asset('public/quickadmin/js') }}/jquery-3.7.1.js"></script>
<script src="{{ asset('public/quickadmin/js') }}/dataTables-2.0.2.js"></script> <!-- show the search in table and iDisplayLength (100/page)-->
<script src="{{ asset('public/quickadmin/js') }}/dataTables-2.0.2.bootstrap5.js"></script> <!-- arrange the search in table -->

<script type="text/javascript" src="{{ asset('public/quickadmin/js') }}/2.9.2-semantic.min.js"></script>
<script type="text/javascript" src="{{ asset('public/quickadmin/js') }}/2.0.8-js-dataTables.js"></script>
<script type="text/javascript" src="{{ asset('public/quickadmin/js') }}/2.0.8-js-dataTables.semanticui.js"></script>
<script type="text/javascript" src="{{ asset('public/quickadmin/js') }}/3.0.2-js-dataTables.buttons.js"></script>
<script type="text/javascript" src="{{ asset('public/quickadmin/js') }}/3.0.2-js-buttons.semanticui.js"></script>
<script type="text/javascript" src="{{ asset('public/quickadmin/js') }}/3.10.1-jszip.min.js"></script>
<script type="text/javascript" src="{{ asset('public/quickadmin/js') }}/0.2.7-vfs_fonts.js"></script>
<script type="text/javascript" src="{{ asset('public/quickadmin/js') }}/3.0.2-js-buttons.html5.min.js"></script>
<script type="text/javascript" src="{{ asset('public/quickadmin/js') }}/3.0.2-js-buttons.print.min.js"></script>

<script type="text/javascript" src="{{ url('public/quickadmin/js') }}/3.0.2-dataTables.responsive.js"></script>
<script type="text/javascript" src="{{ url('public/quickadmin/js') }}/3.0.2-responsive.bootstrap5.js"></script>

<script type="text/javascript">
const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]')
const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl))
</script>
<!-- Bootstrap 5.3 JavaScript Bundle for Popover-->
<!-- <script src="{{ asset('public/quickadmin/js') }}/popper.min.js"></script> -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        var popoverTriggerList = document.querySelectorAll('[data-bs-toggle="popover"]');
        var popoverList = [...popoverTriggerList].map(popoverTriggerEl => new bootstrap.Popover(popoverTriggerEl));
    });
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const sidebar = document.getElementById('sidebar');
    const toggle = document.getElementById('sidebarToggle');
    const mediaQuery = window.matchMedia('(max-width: 767.98px)');

    function handleScreenChange(e) {
        sidebar.classList.toggle('collapsed', e.matches);
    }

    handleScreenChange(mediaQuery);
    mediaQuery.addEventListener('change', handleScreenChange);

    toggle.addEventListener('click', () => {
        sidebar.classList.toggle('collapsed');
        const logo = document.querySelector('#sidebar-logo img, #sidebar-logo svg');
        if (!logo) return;

        if (sidebar.classList.contains('collapsed')) {
            logo.style.width = '40px';
            logo.style.height = 'auto';
        } else {
            logo.style.width = '';
            logo.style.height = '';
        }
    });
});
</script>

<script>
    // We use datatable class for all to fetch more than 2 tables in the page - with id="example" as #example doesnt work well when the page is small - cannot be seen the arrows for the hidden columns
    const table = $('.datatable').DataTable({
        autoWidth: true,
        responsive: true,
        width: '100%',
        scrollX: true,
        pageLength: 20,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 100, "All"]], // If we add 100 then All will not be seen as selection in the table
        order: [[0, 'desc']],
        layout: {
            topStart: {
                buttons: ['copy', 'csv', 'excel', 'print', 'pageLength']
            }
        }
    });

    // Sidebar toggle fix (CRITICAL)
    document.getElementById('sidebarToggle')
        .addEventListener('click', function () {
            setTimeout(() => {
                table.columns.adjust().responsive.recalc();
            }, 300); // must match sidebar animation
        });

    // Optional: window resize safety
    window.addEventListener('resize', () => {
        table.columns.adjust().responsive.recalc();
    });
</script>

<script>
    const timezone = @json($setting->timezone ?? '');

    function updateClock() {
        const now = new Date();

        // Get date adjusted to timezone
        const date = new Date(
            now.toLocaleString("en-US", { timeZone: timezone })
        );

        // Weekday (English)
        const weekday = date.toLocaleDateString("en-GB", {
            weekday: "long",
            timeZone: timezone
        });

        // Date & Time: YYYY-MM-DD HH:mm:ss
        const y = date.getFullYear();
        const m = String(date.getMonth() + 1).padStart(2, "0");
        const d = String(date.getDate()).padStart(2, "0");

        const hh = String(date.getHours()).padStart(2, "0");
        const mm = String(date.getMinutes()).padStart(2, "0");
        const ss = String(date.getSeconds()).padStart(2, "0");

        const dateTime = `${y}-${m}-${d} ${hh}:${mm}:${ss}`;

        document.getElementById("weekday").innerHTML = weekday;
        document.getElementById("live-clock").innerHTML = dateTime;
    }

    updateClock();
    setInterval(updateClock, 1000);
</script>

@yield('javascript')
@yield('javascripts')
@yield('script')
@yield('scripts')