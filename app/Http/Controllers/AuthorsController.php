<?php
namespace App\Http\Controllers;

    use App\Models\Authors;
    use Illuminate\Http\Request;

    class AuthorsController extends Controller
    {
        /**
         * Display a listing of the resource.
         */
        public function index()
        {
            //
            $authors = Authors::all();
            $no =1;
            return view('authors.index', compact('authors', 'no'));
        }

        /**
         * Show the form for creating a new resource.
         */
        public function create()
        {
            //
            return view('authors.create');
        }

        /**
         * Store a newly created resource in storage.
         */
        public function store(Request $request)
        {
            //
            $validation = $request->validate([
                "name_author"=> "required|max:255",
                "age_author"=>"required",
                "alamat"=>"required|max:255"
            ]);

            if(!$validation){
                return redirect()->route('authors.index')->with('error');
            }

            Authors::create($validation);
            return redirect()->route('authors.index')->with('success','berhasil menambahkan data');
        }

        /**
         * Display the specified resource.
         */
        public function show($id)
        {
            //
            $writter = Authors::with('books.genre')->findOrFail($id);
            return view('authors.show',compact('writter'));
        }

        /**
         * Show the form for editing the specified resource.
         */
        public function edit($id)
        {
            //
            $edit = Authors::find($id);
            return view('authors.edit', compact('edit'));
        }

        /**
         * Update the specified resource in storage.
         */
        public function update(Request $request,$id)
        {
            //
            $update = Authors::find($id);

            if(!$update){
                return redirect()->route('author.index')->with("error");
            }

            $update->update([
                "name_author"=> $request->name_author,
                "age_author"=> $request->age_author,
                "alamat"=> $request->alamat
                ]
            );
                return redirect()->route('authors.index')->with("success", "berhasil mengubah data");

        }

        /**
         * Remove the specified resource from storage.
         */
        public function destroy($id)
        {
            //
            $delete = Authors::find($id);

            if(!$delete){
                return redirect()->route('authors.index')->with('eror');
            }

            $delete->delete();
            return redirect()->route('authors.index')->with('success', 'berhasil menghapus data');

        }
    }
