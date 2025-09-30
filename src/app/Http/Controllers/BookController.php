<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookRequest;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\JsonResponse;


class BookController extends Controller
{
    public function index(Request $request)
    {
        $sort = $request->get('sort', 'id');
        $dir = $request->get('dir', 'desc');

        $query = Book::with('authors');

        if ($request->filled('title')) {
            $query->where('title', 'like', "%{$request->title}%");
        }

        if ($request->filled('filterAuthor')) {
            $query->whereHas('authors', function($q) use ($request) {
                $q->where('id', $request->filterAuthor);
            });
        }

        $query = $query->orderBy($sort, $dir);

        $books = $query->paginate(15)->appends($request->all());

        return view('books.index', compact('books'));
    }

    public function store(BookRequest $request): JsonResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image_path'] = $this->saveBookImage($request->file('image'));
        }

        $book = Book::create($data);

        if ($request->has('authors')) {
            $book->authors()->sync($request->authors);
        }

        return response()->json($book->load('authors'));
    }

    public function show(Book $book)
    {
        $book->load('authors');

        return response()->json($book);
    }

    public function update(BookRequest $request, Book $book): JsonResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            // Удаляем старую картинку
            if ($book->image_path) {
                $old = str_replace('storage/', 'public/', $book->image_path);
                Storage::delete($old);
            }

            $data['image_path'] = $this->saveBookImage($request->file('image'));
        }

        $book->update($data);

        if ($request->has('authors')) {
            $book->authors()->sync($request->authors);
        }

        return response()->json($book->load('authors'));
    }


    public function destroy(Book $book)
    {
        if ($book->image_path) {
            $old = str_replace('storage/', 'public/', $book->image_path);
            Storage::delete($old);
        }
        $book->delete();
        return response()->json(['success' => true]);
    }

    private function saveBookImage($file): string
    {
        $filename = (string) Str::uuid() . '.' . $file->getClientOriginalExtension();
        $bookPath = storage_path('app/public/books');

        if (!file_exists($bookPath)) {
            mkdir($bookPath, 0775, true);
        }

        $fullPath = $bookPath . '/' . $filename;

        if (!move_uploaded_file($file->getRealPath(), $fullPath)) {
            throw new \Exception('Error on uploading file');
        }

        return 'storage/books/' . $filename;
    }
}
