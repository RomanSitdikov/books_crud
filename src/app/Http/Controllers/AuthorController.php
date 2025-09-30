<?php

namespace App\Http\Controllers;

use App\Http\Requests\AuthorRequest;
use App\Models\Author;
use Illuminate\Http\Request;

class AuthorController extends Controller
{
    public function index(Request $request)
    {
        $sort = $request->get('sort', 'id');
        $dir = $request->get('dir', 'desc');

        $query = Author::query();

        if ($request->filled('first_name')) {
            $query->where('first_name', 'like', "%{$request->first_name}%");
        }

        if ($request->filled('last_name')) {
            $query->where('last_name', 'like', "%{$request->last_name}%");
        }

        $query->orderBy($sort, $dir);

        $authors = $query->paginate(15)->appends($request->all());

        return view('authors.index', compact('authors'));
    }

    public function store(AuthorRequest $request)
    {
        $author = Author::create($request->validated());
        return response()->json($author);
    }

    public function show(Author $author)
    {
        return response()->json($author);

    }

    public function update(AuthorRequest $request, Author $author)
    {
        $author->update($request->validated());
        return response()->json($author);
    }

    public function destroy(Author $author)
    {
        $author->delete();
        return response()->json(['success' => true]);
    }
}
