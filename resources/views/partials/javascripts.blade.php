<script src="{{ url('quickadmin/bootstrap-5.3.3-dist/js') }}/bootstrap.bundle.min.js"></script>

<script src="{{ asset('quickadmin/js') }}/jquery-3.7.1.js"></script>
<script src="{{ asset('quickadmin/js') }}/dataTables-2.0.2.js"></script> <!-- show the search in table and iDisplayLength (100/page)-->
<script src="{{ asset('quickadmin/js') }}/dataTables-2.0.2.bootstrap5.js"></script> <!-- arrange the search in table -->

<script type="text/javascript" src="{{ asset('quickadmin/js') }}/2.9.2-semantic.min.js"></script>
<script type="text/javascript" src="{{ asset('quickadmin/js') }}/2.0.8-js-dataTables.js"></script>
<script type="text/javascript" src="{{ asset('quickadmin/js') }}/2.0.8-js-dataTables.semanticui.js"></script> <!-- Handle the Search design -->
<script type="text/javascript" src="{{ asset('quickadmin/js') }}/3.0.2-js-dataTables.buttons.js"></script>
<script type="text/javascript" src="{{ asset('quickadmin/js') }}/3.0.2-js-buttons.semanticui.js"></script>
<script type="text/javascript" src="{{ asset('quickadmin/js') }}/3.10.1-jszip.min.js"></script>
<script type="text/javascript" src="{{ asset('quickadmin/js') }}/0.2.7-vfs_fonts.js"></script>
<script type="text/javascript" src="{{ asset('quickadmin/js') }}/3.0.2-js-buttons.html5.min.js"></script>
<script type="text/javascript" src="{{ asset('quickadmin/js') }}/3.0.2-js-buttons.print.min.js"></script>

<script type="text/javascript" src="{{ asset('quickadmin/js') }}/3.0.2-dataTables.responsive.js"></script>
<script type="text/javascript" src="{{ asset('quickadmin/js') }}/3.0.2-responsive.bootstrap5.js"></script>

<!-- <script type="text/javascript" src="{{ asset('quickadmin/js') }}/tom-select.complete.min.js"></script> -->
<!-- <script src="https://cdn.jsdelivr.net/npm/tom-select/dist/js/tom-select.complete.min.js"></script> -->

<script type="text/javascript">
const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]')
const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl))
</script>
<!-- Bootstrap 5.3 JavaScript Bundle for Popover-->
<!-- <script src="{{ asset('quickadmin/js') }}/popper.min.js"></script> -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        var popoverTriggerList = document.querySelectorAll('[data-bs-toggle="popover"]');
        var popoverList = [...popoverTriggerList].map(popoverTriggerEl => new bootstrap.Popover(popoverTriggerEl));
    });
</script>

<!-- <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> -->
<script src="{{ asset('quickadmin/js/sweetalert2_11.js') }}"></script>
<script>
    // Select All
    $(document).on('change', '#select-all', function () {
        $('#example tbody .row-checkbox').prop('checked', this.checked);
    });

    // Actualize Select All
    $(document).on('change', '#example .row-checkbox', function () {
        $('#select-all').prop(
            'checked',
            $('#example .row-checkbox').length ===
            $('#example .row-checkbox:checked').length
        );
    });

    // DataTables redraw
    $('#example').on('draw.dt', function () {
        $('#select-all').prop('checked', false);
        $('#example tbody .row-checkbox').prop('checked', false);
    });

    $(window).on('pageshow', function () {
        $('#select-all').prop('checked', false);
        $('#example tbody .row-checkbox').prop('checked', false);
    });

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
</script>
<script>
    /* We use datatable class for all tables */    

    let buttons = ['copy', 'csv', 'excel', 'print', 'pageLength'];

    // console.log(buttons);

    // Add Mass Delete button only if the page defines a route
    if (window.route_mass_crud_entries_destroy) {

        buttons.push({
            text: '<i class="fa-solid fa-trash"></i> Delete Selected',
            className: 'btn btn-danger',

            action: function () {

                let ids = $('.row-checkbox:checked').map(function () {
                    return this.value;
                }).get();

                if (ids.length === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'No records selected',
                        text: 'Please select at least one record.'
                    });
                    return;
                }

                Swal.fire({
                    title: 'Delete selected records?',
                    html: `You are about to delete <b>${ids.length}</b> record(s).<br>This action cannot be undone.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Delete',
                    cancelButtonText: 'Cancel'
                }).then((result) => {

                    if (!result.isConfirmed) {
                        return;
                    }

                    $.post(window.route_mass_crud_entries_destroy, {
                        ids: ids
                    }, function () {
                        location.reload();
                    }).fail(function () {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Unable to delete the selected records.'
                        });
                    });

                });

            }
        });

    }

    const table = $('.datatable').DataTable({
        autoWidth: true,
        responsive: true,
        width: '100%',
        scrollX: true,
        pageLength: 25,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 100, "All"]],
        order: [[1, 'desc']],
        layout: {
            topStart: {
                buttons: buttons
            }
        },
        columnDefs: [
            {
                targets: 0,
                orderable: false,
                searchable: false
            }
        ],
    });
</script>

<!-- <script>
    /*We use datatable class for all to fetch more than 2 tables in the page - with id="example" as #example doesnt work well when the page is small - cannot be seen the arrows for the hidden columns*/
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
</script> -->

<script>
    const timezone = @json($appSetting->timezone ?? 'UTC');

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