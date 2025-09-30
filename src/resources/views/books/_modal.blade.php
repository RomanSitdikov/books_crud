<div class="modal fade" id="bookModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="bookForm" class="modal-content" method="post" action="{{ route('books.store') }}"
              enctype="multipart/form-data">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Book</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" id="book_id">
                <div class="mb-3">
                    <label>Title</label>
                    <input type="text" name="title" id="title" class="form-control" required>
                    <span class="text-danger error" data-field="title"></span>
                </div>
                <div class="mb-3">
                    <label>Short description</label>
                    <textarea name="short_description" id="short_description" class="form-control"></textarea>
                    <span class="text-danger error" data-field="short_description"></span>
                </div>
                <div class="mb-3">
                    <label>Authors</label>
                    <select name="authors[]" id="authors" class="form-select" multiple required>
                        @foreach(App\Models\Author::orderBy('last_name')->get() as $a)
                            <option value="{{ $a->id }}">{{ $a->last_name }} {{ $a->first_name }}</option>
                        @endforeach
                    </select>
                    <span class="text-danger error" data-field="authors"></span>
                </div>
                <div class="mb-3">
                    <label>Published at</label>
                    <input type="date" name="published_at" id="published_at" class="form-control">
                    <span class="text-danger error" data-field="published_at"></span>
                </div>
                <div class="mb-3">
                    <label>Image (jpg/png, max 2MB)</label>
                    <input type="file" name="image" id="image" class="form-control">
                    <span class="text-danger error" data-field="image"></span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
        </form>
    </div>
</div>
