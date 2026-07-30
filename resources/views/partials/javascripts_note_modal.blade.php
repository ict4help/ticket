<script>
    document.addEventListener('DOMContentLoaded', function () {

        // Edit
        const editModal = document.getElementById('noteEditModal');

        if (editModal) {
            editModal.addEventListener('show.bs.modal', function (event) {
                const row = event.relatedTarget.closest('tr');
                document.getElementById('noteEditId').textContent = row.dataset.id;
                document.getElementById('noteEditArticleId').textContent = row.dataset.articleId;
                document.getElementById('noteEditBody').value = row.dataset.body;
                document.getElementById('noteEditForm').action = row.dataset.update;

            });
        }

        // Show
        const showModal = document.getElementById('noteShowModal');

        if (showModal) {
            showModal.addEventListener('show.bs.modal', function (event) {
                /*const row = event.relatedTarget.closest('tr');                        
                document.getElementById('noteShowArticleId').textContent = row.dataset.articleId;
                document.getElementById('noteShowBody').value = row.dataset.body;*/

                /*We don not use tr in containers.note_recent_activity because is not table there*/
                /*const trigger = event.relatedTarget;
                document.getElementById('noteShowArticleId').textContent = trigger.dataset.articleId;
                document.getElementById('noteShowBody').value = trigger.dataset.body;*/

                /*We check if we open the modal from table use row (tr) otherwise use trigger*/
                const trigger = event.relatedTarget;
                const row = trigger.closest('tr');
                const data = row ? row.dataset : trigger.dataset;

                document.getElementById('noteShowId').textContent = data.id;
                document.getElementById('noteShowArticleId').textContent = data.articleId;
                document.getElementById('noteShowBody').value = data.body;
            });
        }

    });
</script>