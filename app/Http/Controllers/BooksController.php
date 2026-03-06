<?php

namespace App\Http\Controllers;

use App\Models\Books;
use App\Models\Genres;
use App\Models\Authors;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BooksController extends Controller
{
    //
    public function index()
    {
        $books = Books::all();
        return view('books.index', compact('books'));
    }

    // Letakkan di dalam class BooksController
    public function indexUser(Request $request){
        $search = $request->get('search');

        $books = Books::with(['author', 'genre'])
            ->when($search, function ($query) use ($search) {
                return $query->where('judul', 'like', '%' . $search . '%')
                            ->orWhereHas('author', function ($q) use ($search) {
                                $q->where('name_author', 'like', '%' . $search . '%');
                            });
            })
            ->get();

        // Sesuaikan 'index' dengan nama file blade dashboard user Anda
        return view('index', compact('books')); 
    }

        public function create()
    {
        $genres = Genres::all();
        $authors = Authors::all();
        return view('books.create', compact('genres', 'authors'));
    }
    public function store(Request $request)
    {
        // Validate the request data
        $validatedData = $request->validate([
            $books = $request->validate([
                "judul"=>"required|max:255",
                "sinopsis"=>"required",
                "tahun"=>"required",
                "image"=>"required|image|mimes:jpeg,png,jpg,gif|max:2048",
                "id_genre"=>"required",
                "id_author"=>"required"
            ])
        ]);

        $imagePath = $request->file('image')->store('book_images', 'public');

        if (!$books) {
            return redirect()->route('books.index')->with('error');
        }

        Books::create([
            'judul' => $request->judul,
            'sinopsis' => $request->sinopsis,
            'tahun_terbit' => $request->tahun,
            'image' => $imagePath,
            'id_genre' => $request->id_genre,
            'id_author' => $request->id_author
        ]);

        return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    public function detail($id)
    {
        $detail = Books::find($id);
        return view('books.detail', compact('detail'));
    }
    
    public function detailuser($id)
    {
        $detail = Books::find($id);
        return view('user.detail', compact('detail'));
    }

    public function destroy($id)
    {
        $delete = Books::find($id);
        if ($delete->image && Storage::disk('public')->exists($delete->image)) {
            Storage::disk('public')->delete($delete->image);

        }

        $delete->delete();
        return redirect()->route('books.index')->with('success', 'Book deleted successfully');
    }

    public function edit($id)
    {
        $edit = Books::find($id);
        $genres = Genres::all();
        $authors = Authors::all();
        return view('books.edit', compact('edit', 'genres', 'authors'));
    }

    public function update(Request $request, $id)
    {
        $update = Books::find($id);
        $validatedData = $request->validate([
            "judul"=>"required|max:255",
            "sinopsis"=>"required",
            "tahun"=>"required",
            "image"=>"image|mimes:jpeg,png,jpg,gif|max:2048",
            "id_genre"=>"required",
            "id_author"=>"required"
        ]);

        if ($update->image && Storage::disk('public')->exists($update->image)) {
            if ($update->image && Storage::disk('public')->exists($update->image)) {
                Storage::disk('public')->delete($update->image);
            }
            $imagePath = $request->file('image')->store('book_images', 'public');
            $validated['image'] = $imagePath;
        }

        $update->update($validated);

        return redirect()->route('books.index')->with('success', 'Book updated successfully');
    }
}
