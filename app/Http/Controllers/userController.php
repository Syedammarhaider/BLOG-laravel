<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Facades\DB;



class userController extends Controller
{

    public function ShowFullPost($id){
        $post = Post::find($id);
        if (!$post) {
            abort(404, 'Post not found');
        }
        return view('fullpost', compact('post'));
    }
    public function ShowDataInHome(){
        $post = Post::all();
        return view('home', compact('post'));
    
    }
    
    public function index(){
        return view('admin.dashboard');
    }

    public function home(){
        // If admin user tries to access user dashboard, redirect to admin dashboard
        if(Auth::check() && Auth::user()->usertype === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return view('dashboard');
    }
}
