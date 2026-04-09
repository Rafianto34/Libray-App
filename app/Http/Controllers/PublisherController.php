<?php

namespace App\Http\Controllers;

use App\Models\Publisher;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PublisherController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        $query = Publisher::query();
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%");
        }
        $sortBy = $request->get('sort_by', 'id');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        return $this->successResponse($query->paginate($request->get('per_page', 10)));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'photo'   => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('photos', 'public');
        }

        $publisher = Publisher::create($validated);
        return $this->successResponse($publisher, 'Publisher created successfully', 201);
    }

    public function show(Publisher $publisher)
    {
        $publisher->load('books.author');
        return $this->successResponse($publisher);
    }

    public function update(Request $request, Publisher $publisher)
    {
        $validated = $request->validate([
            'name'    => 'sometimes|required|string|max:255',
            'address' => 'sometimes|required|string|max:255',
            'photo'   => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('photo')) {
            if ($publisher->photo) {
                Storage::disk('public')->delete($publisher->photo);
            }
            $validated['photo'] = $request->file('photo')->store('photos', 'public');
        }

        $publisher->update($validated);
        return $this->successResponse($publisher, 'Publisher updated successfully');
    }

    public function destroy(Publisher $publisher)
    {
        if ($publisher->photo) {
            Storage::disk('public')->delete($publisher->photo);
        }
        $publisher->delete();
        return $this->successResponse(null, 'Publisher deleted successfully');
    }
}
