<div class="modal fade" id="authorModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="authorForm" class="modal-content" method="post" action="{{ route('authors.store') }}">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Author</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" id="author_id">
                <div class="mb-3">
                    <label>Last name</label>
                    <input type="text" name="last_name" id="last_name" class="form-control" required minlength="3">
                    <span class="text-danger error" data-field="last_name"></span>
                </div>
                <div class="mb-3">
                    <label>First name</label>
                    <input type="text" name="first_name" id="first_name" class="form-control" required>
                    <span class="text-danger error" data-field="first_name"></span>
                </div>
                <div class="mb-3">
                    <label>Patronymic</label>
                    <input type="text" name="patronymic" id="patronymic" class="form-control">
                    <span class="text-danger error" data-field="patronymic"></span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
        </form>
    </div>
</div>
