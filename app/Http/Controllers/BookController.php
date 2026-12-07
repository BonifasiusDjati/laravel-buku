<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $books = Book::query()
            ->when($search !== '', function ($query) use ($search) {
                $keyword = '%' . strtolower($search) . '%';
                $query->whereRaw('LOWER(title) LIKE ?', [$keyword])
                      ->orWhereRaw('LOWER(author) LIKE ?', [$keyword]);
            })
            ->latest()
            ->get();

        return view('books.index', compact('books', 'search'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'  => 'required|string|max:150',
            'author' => 'required|string|max:100',
            'year'   => 'required|integer|min:1900|max:2100',
            'status' => 'required|in:Tersedia,Dipinjam',
        ]);

        Book::create($validated);

        return redirect()
            ->route('books.index')
            ->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title'  => 'required|string|max:150',
            'author' => 'required|string|max:100',
            'year'   => 'required|integer|min:1900|max:2100',
            'status' => 'required|in:Tersedia,Dipinjam',
        ]);

        $book->update($validated);

        return redirect()
            ->route('books.index')
            ->with('success', 'Data buku berhasil diperbarui.');
    }

    public function destroy(Book $book)
    {
        $book->delete();

        return redirect()
            ->route('books.index')
            ->with('success', 'Buku berhasil dihapus.');
    }
}