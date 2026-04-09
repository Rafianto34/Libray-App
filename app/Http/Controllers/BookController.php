<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        $query = Book::with(['author', 'publisher']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('title', 'like', "%{$search}%");
        }

        if ($request->has('author_id') && $request->author_id) {
            $query->where('author_id', $request->author_id);
        }

        if ($request->has('publisher_id') && $request->publisher_id) {
            $query->where('publisher_id', $request->publisher_id);
        }

        $sortBy = $request->get('sort_by', 'id');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        return $this->successResponse($query->paginate($request->get('per_page', 10)));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'genre'          => 'required|string|max:255',
            'author_id'      => 'required|exists:authors,id',
            'publisher_id'   => 'required|exists:publishers,id',
            'published_year' => 'required|integer',
            'photo'          => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('photos', 'public');
        }

        $book = Book::create($validated);
        return $this->successResponse($book->load(['author', 'publisher']), 'Book created successfully', 201);
    }

    public function show(Book $book)
    {
        return $this->successResponse($book->load(['author', 'publisher']));
    }

    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title'          => 'sometimes|required|string|max:255',
            'genre'          => 'sometimes|required|string|max:255',
            'author_id'      => 'sometimes|required|exists:authors,id',
            'publisher_id'   => 'sometimes|required|exists:publishers,id',
            'published_year' => 'sometimes|required|integer',
            'photo'          => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('photo')) {
            if ($book->photo) {
                Storage::disk('public')->delete($book->photo);
            }
            $validated['photo'] = $request->file('photo')->store('photos', 'public');
        }

        $book->update($validated);
        return $this->successResponse($book->load(['author', 'publisher']), 'Book updated successfully');
    }

    public function destroy(Book $book)
    {
        if ($book->photo) {
            Storage::disk('public')->delete($book->photo);
        }
        $book->delete();
        return $this->successResponse(null, 'Book deleted successfully');
    }
}
