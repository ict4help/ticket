<script type="text/javascript" src="{{ asset('quickadmin/js') }}/tom-select.complete.min.js"></script>
<!-- <script src="https://cdn.jsdelivr.net/npm/tom-select/dist/js/tom-select.complete.min.js"></script> -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    const editors = {};

    document.querySelectorAll('.suneditor').forEach((el) => {
        const editor = SUNEDITOR.create(el, {
            height: 200
        });

        if (el.dataset.content) {
           /* We use data-content='@json(old("a_body", ""))' to avoid errors in case the user use "" but "" are seen in the blade and we do not want
            For better result we put the content between textarea tags - like we have in edit blade*/
            /*editor.setContents(el.dataset.content);*/
            editor.setContents(el.value);
        }

        editors[el.id] = editor;
    });

    const form = document.getElementById('ticketForm');

    // ✅ FIX: form may not exist on all pages
    if (!form || Object.keys(editors).length === 0) {
        return;
    }

    form.addEventListener('submit', function (e) {

        // Sync each editor to its hidden input
        Object.keys(editors).forEach((id) => {
            const hidden = document.getElementById(id + '_hidden');
            if (hidden) {
                hidden.value = editors[id].getContents();
            }

            if (editors[id].getText().trim() === '') {
                e.preventDefault();
                alert('Message is required.');
            }
        });
    });
});
</script>

<script>
    document.getElementById('showCC').addEventListener('click', function () {
        document.getElementById('ccRow').classList.remove('d-none');
        this.remove();
    });

    document.getElementById('showBCC').addEventListener('click', function () {
        document.getElementById('bccRow').classList.remove('d-none');
        this.remove();
    });
</script>

<script>
    /*We use a_toTicket as id because gets in conflict with a_to from Article Reply which is just an input*/

    function initTomSelect(selector, options = {}) {
        const element = document.querySelector(selector);

        if (element && !element.tomselect) {
            new TomSelect(element, options);
        }
    }

    initTomSelect('#a_toTicket', {
        plugins: {
            remove_button: {
                title: 'Remove',
                label: '×' // sau '×', '✕', '❌'
            }
        },
        create: true,
        persist: false,
        maxItems: 1,
        createOnBlur: true,
        closeAfterSelect: true,
        hidePlaceholder: false,
        placeholder: 'Type a customer or email. Only one email allowed...',
    });

    initTomSelect('#a_ccTicket', {
        plugins: ['remove_button'],
        create: true,
        createOnBlur: true,
        persist: false,
        maxOptions: null,
        hideSelected: true,
        closeAfterSelect: true,
        placeholder: 'Add CC recipients...'
    });

    /*This is for the User when is logged, so no selection, just input*/
    initTomSelect('#a_ccTicketUser', {
        plugins: ['remove_button'],
        create: true,
        persist: false,
        createOnBlur: true,
        delimiter: ',',
        maxItems: null,
        render: {
            option_create: function(data, escape) {
                return '<div class="create">Add <strong>' + escape(data.input) + '</strong>&hellip;</div>';
            }
        }
    });

    initTomSelect('#a_bccTicket', {
        plugins: ['remove_button'],
        create: true,
        createOnBlur: true,
        persist: false,
        maxOptions: null,
        hideSelected: true,
        closeAfterSelect: true,
        placeholder: 'Add BCC recipients...'
    });
    
    /*This is for the User when is logged, so no selection, just input*/
    initTomSelect('#a_bccTicketUser', {
        plugins: ['remove_button'],
        create: true,
        persist: false,
        createOnBlur: true,
        delimiter: ',',
        maxItems: null,
        render: {
            option_create: function(data, escape) {
                return '<div class="create">Add <strong>' + escape(data.input) + '</strong>&hellip;</div>';
            }
        }
    });
</script>

<script>
    initTomSelect('#a_ccArticle', {
        plugins: ['remove_button'],
        create: true,
        createOnBlur: true,
        persist: false,
        maxOptions: null,
        hideSelected: true,
        closeAfterSelect: true,
        placeholder: 'Add CC recipients...'
    });

    initTomSelect('#a_bccArticle', {
        plugins: ['remove_button'],
        create: true,
        createOnBlur: true,
        persist: false,
        maxOptions: null,
        hideSelected: true,
        closeAfterSelect: true,
        placeholder: 'Add BCC recipients...'
    });
</script>

<script>
    document.getElementById('addAttachment').addEventListener('click', function () {

        let container = document.getElementById('attachmentsContainer');

        let row = document.createElement('div');
        row.className = 'input-group mb-2 attachment-row';

        row.innerHTML = `
            <input type="file" name="attachments[]" class="form-control">

            <button type="button" class="btn btn-outline-danger removeAttachment">
                <i class="bi bi-trash"></i>
            </button>
        `;

        container.appendChild(row);

    });
</script>

<script>
    document.addEventListener('click', function(e){

        if(e.target.closest('.removeAttachment')){
            e.target.closest('.attachment-row').remove();
        }

    });
</script>