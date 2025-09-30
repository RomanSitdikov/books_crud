@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h2>Authors</h2>
        <div>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#authorModal" id="createAuthorBtn">Add Author</button>
        </div>
    </div>
    <div class="row mb-3">
        <form method="GET" action="{{ route('authors.index') }}" class="mb-3 d-flex gap-2">
            <div class="col">
                <input name="first_name" class="form-control" placeholder="First name" value="{{ request('first_name') }}">
            </div>
            <div class="col">
                <input name="last_name" class="form-control" placeholder="Last name" value="{{ request('last_name') }}">
            </div>
            <button type="submit" class="btn btn-primary">Search</button>
            <a href="{{ route('authors.index') }}" class="btn btn-secondary">Reset</a>
        </form>
    </div>
    <table class="table">
        <thead>
        <tr>
            <th>ID</th>
            <th>
                <a href="{{ route('authors.index', array_merge(request()->all(), ['sort' => 'last_name', 'dir' => request('dir') == 'asc' ? 'desc' : 'asc'])) }}">
                    Last Name
                    @if(request('sort') == 'last_name')
                        {{ request('dir') == 'asc' ? '↑' : '↓' }}
                    @endif
                </a>
            </th>
            <th>First Name</th>
            <th>Patronymic</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
            @if($authors->count() > 0)
                @foreach($authors as $author)
                    <tr>
                        <td>{{ $author->id }}</td>
                        <td>{{ $author->last_name }}</td>
                        <td>{{ $author->first_name }}</td>
                        <td>{{ $author->patronymic }}</td>
                        <td>
                            <button class="btn btn-sm btn-secondary editAuthorBtn" data-id="{{ $author->id }}">Edit</button>
                            <button class="btn btn-sm btn-danger deleteAuthorBtn" data-id="{{ $author->id }}">Delete</button>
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

    {{ $authors->links('pagination::bootstrap-5') }}

    @include('authors._modal')

@endsection
