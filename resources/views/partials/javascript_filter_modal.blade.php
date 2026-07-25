<script>
	document.getElementById('saveFilterModal').addEventListener('show.bs.modal', function (event) {

	    const button = event.relatedTarget;

	    const model = button.dataset.model;
	    const formId = button.dataset.form;

	    document.getElementById('filterModel').value = model;

	    const source = document.getElementById(formId);
	    const target = document.getElementById('filterHiddenFields');

	    target.innerHTML = '';

	    source.querySelectorAll('input, select').forEach(field => {

	        if (!field.name || field.value === '') {
	            return;
	        }

	        target.insertAdjacentHTML(
	            'beforeend',
	            `<input type="hidden" name="${field.name}" value="${field.value}">`
	        );
	    });
	});
</script>