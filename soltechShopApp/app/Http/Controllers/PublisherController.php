<?php

namespace App\Http\Controllers;

use App\Models\Publisher;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PublisherController extends Controller
{
    // List all publishers with book counts
    function index() {
        $publishers = Publisher::withCount('books')->orderBy('name')->get();

        return view('publishers.index', compact('publishers'));
    }

    // Show create publisher form
    function create() {
        return view('publishers.create');
    }

    // Show a single publisher and its books
    function show(string $slug) {
        $publisher = Publisher::where('slug', $slug)->firstOrFail();
        $publisher->load(['books.category']);

        return view('publishers.show', compact('publisher'));
    }

    // Validate and store a new publisher
    function store(Request $request) {
        $data = $request->validate([
            'name'    => 'required|string|max:150',
            'email'   => 'required|email|max:255',
            'website' => 'nullable|url|max:255',
            'address' => 'nullable|string|max:255',
        ]);

        $data['slug'] = $this->generateUniqueSlug($data['name']);

        Publisher::create($data);

        return redirect()->route('publishers.index')->with('message', 'Publisher has been added successfully.');
    }

    // Show edit publisher form
    function edit(string $slug) {
        $publisher = Publisher::where('slug', $slug)->firstOrFail();

        return view('publishers.edit', compact('publisher'));
    }

    // Validate and update an existing publisher
    function update(string $slug, Request $request) {
        $publisher = Publisher::where('slug', $slug)->firstOrFail();

        $data = $request->validate([
            'name'    => 'required|string|max:150',
            'email'   => 'required|email|max:255',
            'website' => 'nullable|url|max:255',
            'address' => 'nullable|string|max:255',
        ]);

        if ($data['name'] !== $publisher->name) {
            $data['slug'] = $this->generateUniqueSlug($data['name'], $publisher->id);
        }

        $publisher->update($data);

        return redirect()->route('publishers.index')->with('message', 'Publisher has been updated successfully.');
    }

    // Delete a publisher (cascades to its books via DB foreign key)
    function destroy(string $slug) {
        $publisher = Publisher::where('slug', $slug)->firstOrFail();
        $name = $publisher->name;
        $publisher->delete();

        return redirect()->route('publishers.index')->with('message', '"' . $name . '" has been deleted successfully.');
    }

    // Generate a unique slug within the 160-character column limit
    private function generateUniqueSlug(string $name, $ignoreId = null) {
        $baseSlug = rtrim(substr(Str::slug($name), 0, 150), '-');
        if ($baseSlug === '') {
            $baseSlug = 'publisher';
        }

        $slug = $baseSlug;
        $counter = 2;

        while (
            Publisher::where('slug', $slug)
                ->when($ignoreId, function ($query) use ($ignoreId) {
                    $query->where('id', '!=', $ignoreId);
                })
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}