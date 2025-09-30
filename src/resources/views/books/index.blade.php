@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h2>Books</h2>
        <div>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#bookModal" id="createBookBtn">
                AddBook
            </button>
        </div>
    </div>
    <div class="row mb-3">
        <form method="GET" action="{{ route('books.index') }}" class="mb-3 d-flex gap-2">
            <div class="col">
                <input name="title" id="bookSearch" class="form-control" placeholder="Title"
                       value="{{ request('title') }}">
            </div>
            <div class="col">
                <select name="filterAuthor" id="filterAuthor" class="form-select">
                    <option value="">All authors</option>
                    @foreach(App\Models\Author::orderBy('last_name')->get() as $a)
                        <option value="{{ $a->id }}" {{ request('filterAuthor') == $a->id ? 'selected' : '' }}>
                            {{ $a->last_name }} {{ $a->first_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Search</button>
            <a href="{{ route('books.index') }}" class="btn btn-secondary">Reset</a>
        </form>
    </div>
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>
                    <a href="{{ route('books.index', array_merge(request()->all(), ['sort' => 'title', 'dir' => request('dir') == 'asc' ? 'desc' : 'asc'])) }}">
                        Title
                        @if(request('sort') == 'title')
                            {{ request('dir') == 'asc' ? '↑' : '↓' }}
                        @endif
                    </a>
                </th>
                <th>Author</th>
                <th>Image</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @if($books->count() > 0)
                @foreach($books as $book)
                    <tr>
                        <td>{{ $book->id }}</td>
                        <td>{{ $book->title }}</td>
                        <td>{{ $book->authors->pluck('last_name')->join(', ') }}</td>
                        <td>
                            @if($book->image_path)
                                <img src="/{{ $book->image_path }}" style="height:60px">
                            @endif
                        </td>
                        <td>
                            <button class="btn btn-sm btn-secondary editBookBtn" data-id="{{ $book->id }}">Edit</button>
                            <button class="btn btn-sm btn-danger deleteBookBtn" data-id="{{ $book->id }}">Delete</button>
                        </td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="5" class="text-center">No results found</td>
                </tr>
            @endif
        </tbody>
    </table>

    {{ $books->links('pagination::bootstrap-5') }}


    @include('books._modal')

@endsection
