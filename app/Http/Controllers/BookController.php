<?php

namespace App\Http\Controllers;

use App\Models\Book;// Menggunakan model Book
use Illuminate\Http\Request; // Menggunakan class Request untuk menangani input 
use Illuminate\Http\RedirectResponse;

class BookController extends Controller
{
    /**
     * Menampilkan daftar semua buku. 
     */
    public function index()
    {
        $books = Book::all(); // Mengambil semua data dari tabel books 
        return view('books.index', compact('books')); // Mengirim data ke view 'books.index' 
    }

    /**
     * Menampilkan form untuk membuat buku baru. 
     */
    public function create()
    {
        return view('books.create');// Mengembalikan view 'books.create'
    }

    /**
     * Menyimpan buku baru ke dalam database. 
     */
    public function store(Request $request)
    {
    // Validasi input dari form
    $request->validate([
        'title' => 'required', // Judul wajib diisi
        'author' => 'required', // Penulis wajib diisi
    ]);

    // Hanya ambil data yang relevan dan buat data buku baru
    Book::create($request->only(['title', 'author', 'description']));

    // Redirect ke halaman index dengan pesan sukses
    return redirect()->route('books.index')
                     ->with('success', 'Book added successfully.');
    }

    /**
     * Menampilkan form untuk mengedit buku.
     *
     * @param  \App\Models\Book  $book
     * @return \Illuminate\Http\Response
     */
    public function edit(Book $book)
    {
        // Mengirim data buku yang akan diedit ke view 'books.edit'
        return view('books.edit', compact('book'));
    }

    /**
     * Memperbarui data buku di database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Book  $book
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Book $book)
    {
        // Validasi input
        $request->validate([
            'title' => 'required',
            'author' => 'required',
        ]);

        // Update data buku di database
        $book->update($request->all());

        // Redirect kembali ke halaman utama dengan pesan sukses
        return redirect()->route('books.index')
                         ->with('success', 'Book updated successfully.');
    }

    /**
     * Menghapus buku dari database. 
     *
     * @param  \App\Models\Book  $book
     * @return \Illuminate\Http\Response
     */
    public function destroy(Book $book)
    {
        // Hapus data buku dari database
        $book->delete();

        // Redirect kembali ke halaman utama dengan pesan sukses
        return redirect()->route('books.index')
                         ->with('success', 'Book deleted successfully.');
    }
}