$(function () {
    $.ajaxSetup({
      headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });
    function resetForm(formId) {
        let form = $(formId);
        form.trigger('reset');
    }

    $('#createAuthorBtn').on('click', function () {
        resetForm('#authorForm');
        $('#authorForm').find('input[name="id"]').remove();
        $('#authorModal .modal-title').text('Create Author');
        $('#authorModal').modal('show');
    });

    $('#createBookBtn').on('click', function () {
        resetForm('#bookForm');
        $('#bookForm').find('input[name="id"]').remove();
        $('#bookModal .modal-title').text('Create Book');
        $('#bookModal').modal('show');
    });

    $('#authorForm').on('submit', function (e) {
        e.preventDefault();

        let id = $('#author_id').val();
        let url = id ? '/authors/' + id : $(this).attr('action');
        let method = 'POST';
        if (id) url += '?_method=PUT';

        $('.error').text('');

        $.ajax({
            url: url,
            type: method,
            data: $(this).serialize(),
            success: function () {
                location.reload();
            },
            error: function (xhr) {
                if (xhr.status === 422) { //validation errors
                    let errors = xhr.responseJSON.errors;
                    $.each(errors, function (field, messages) {
                        $('#authorForm [data-field="' + field + '"]').text(messages[0]);
                    });
                } else {
                    alert('Error: ' + xhr.responseJSON.message);
                }
            }
        });
    });

    $(document).on('click', '.editAuthorBtn', function () {
        resetForm('#authorForm');
        let id = $(this).data('id');
        $.get('/authors/' + id, function (html) {
            $.getJSON('/authors/' + id, function (data) {
                $('#author_id').val(data.id);
                $('#last_name').val(data.last_name);
                $('#first_name').val(data.first_name);
                $('#patronymic').val(data.patronymic);
                $('#authorModal .modal-title').text('Update Author #' + id);
                $('#authorModal').modal('show');
                modal.show();
            }).fail(function () {
                alert('Cannot load author data via JSON. Implement JSON response on show.');
            });
        });
    });

    $(document).on('click', '.deleteAuthorBtn', function () {
        if (!confirm('Delete author?')) return;
        let id = $(this).data('id');
        $.ajax({
            url: '/authors/' + id,
            type: 'POST',
            data: {_method: 'DELETE'},
            success: function () {
                location.reload();
            }
        });
    });

    $('#bookForm').on('submit', function (e) {
        e.preventDefault();
        let id = $('#book_id').val();
        let formData = new FormData(this);
        let url = id ? '/books/' + id : $(this).attr('action');
        if (id) formData.append('_method', 'PUT');
        $.ajax({
            url: url,
            data: formData,
            contentType: false,
            processData: false,
            type: 'POST',
            success: function () {
                location.reload()
            },

            error: function (xhr) {
                if (xhr.status === 422) { // validation errors
                    let errors = xhr.responseJSON.errors;
                    $.each(errors, function (field, messages) {
                        $('#bookForm [data-field="' + field + '"]').text(messages[0]);
                    });
                } else {
                    alert('Error: ' + xhr.responseJSON.message);
                }
            }
        });
    });

    $(document).on('click', '.editBookBtn', function () {
        resetForm('#bookForm');
        var id = $(this).data('id');
        $.getJSON('/books/' + id, function (data) {
            $('#book_id').val(data.id);
            $('#title').val(data.title);
            $('#short_description').val(data.short_description);
            $('#published_at').val(data.published_at ? data.published_at.slice(0, 10) : '');
            $('#authors').val(data.authors.map(a => a.id));
            $('#bookModal .modal-title').text('Update Book #' + id);
            $('#bookModal').modal('show');
        }).fail(function () {
            alert('Cannot load book data via JSON.');
        });
    });

    $(document).on('click', '.deleteBookBtn', function () {
        if (!confirm('Delete book?')) return;
        var id = $(this).data('id');
        $.ajax({
            url: '/books/' + id,
            type: 'POST',
            data: {_method: 'DELETE'},
            success: function () {
                location.reload();
            }
        });
    });
});
