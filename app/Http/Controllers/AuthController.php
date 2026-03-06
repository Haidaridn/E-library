<?php

namespace App\Http\Controllers;

use App\Models\Books;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Authors;
use App\Models\Genres;

class AuthController extends Controller
{
    //

    public function index(Request $request){
        $search = $request->input('search');
        $books = Books::with(['author', 'genre'])
            ->when($search, function($query, $search) {
                $query->where('judul', 'like', "%$search%")
                    ->orWhereHas('author', function($q) use ($search) {
                        $q->where('name_author', 'like', "%$search%") ;
                    })
                    ->orWhereHas('genre', function($q) use ($search) {
                        $q->where('name_genre', 'like', "%$search%") ;
                    });
            })
            ->get();
        return view('user.index', compact('books'));
    }

    public function login(){
        return view('auth.login');
    }

    public function register(){
        return view('auth.register');
    }

    public function dashboard(Request $request){
        $books = Books::count();
        $authors = Authors::count();
        $genres = Genres::count();

    return view('index', compact('books','authors','genres'));
    }

    public function actionlogin(Request $request){
        $login = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (!$login) {
            return redirect()->back()->with([
                'error' => 'Invalid email or password',
            ]);
        }

        if(Auth::attempt($login)){
            if(Auth::user()->role == 'admin'){
                return redirect()->route('auth.dashboard')->with('success', 'complete to submit as admin');
            }

            return redirect()->route('home')->with('success', 'complete to submit as user');
        }

        return redirect()->back()->with([
            'error' => 'Invalid email or password',
        ]);
        
    }

    public function actionlogout(){
        Auth::logout();
        return redirect()->route('home')->with('success', 'You have been logged out');
    }

    public function actionregister(Request $request){
        $validation = $request->validate([
            "username"=>'required',
            "email"=> 'required|email|unique:users,email',
            "password"=> 'required|min:5'
        ]);

        if(!$validation){
            return redirect()->back()->with('error', 'fill with correctly');
        }

        User::create([
            "name" => $request->username,
            "email" => $request->email,
            "password" => $request->password,
            "role" => "user",
        ]);
        return redirect()->route('login')->with('success', 'Account created successfully');
    }
    

}
