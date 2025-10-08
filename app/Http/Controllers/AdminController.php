<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Post;

class AdminController extends Controller
{
    public function addpost()
    {
        return view('admin.addpost');
    }

    public function createpost(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|max:4096'
        ]);

        $post = new Post();
        $post->post_title = $request->title;
        $post->description = $request->description;

        if ($request->hasFile('image')) {
            $post->image = Post::uploadToCloudinary($request->image, 'blog_images');
        }

        $post->user_name = Auth::user()->name;
        $post->user_id = Auth::id();
        $post->save();

        return redirect()->route('admin.addpost')->with('success', 'Post created successfully!');
    }

    public function allpost()
    {
        $post = Post::all();
        return view('admin.allpost', compact('post'));
    }

    public function updatepost($id)
    {
        $post = Post::findOrFail($id);
        return view('admin.update', compact('post'));
    }

    public function postupdate(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|max:4096'
        ]);

        $post = Post::findOrFail($id);
        $post->post_title = $request->title;
        $post->description = $request->description;

        if ($request->hasFile('image')) {
            if ($post->image && str_contains($post->image, 'cloudinary.com')) {
                $post->deleteFromCloudinary();
            } elseif ($post->image && file_exists(public_path('img/' . $post->image))) {
                unlink(public_path('img/' . $post->image));
            }

            $post->image = Post::uploadToCloudinary($request->image, 'blog_images');
        }

        $post->user_name = Auth::user()->name;
        $post->user_id = Auth::id();
        $post->save();

        return redirect()->route('admin.allpost')->with('success', 'Post updated successfully!');
    }

    public function deletepost($id)
    {
        $post = Post::findOrFail($id);

        if ($post->image && str_contains($post->image, 'cloudinary.com')) {
            $post->deleteFromCloudinary();
        } elseif ($post->image && file_exists(public_path('img/' . $post->image))) {
            unlink(public_path('img/' . $post->image));
        }

        $post->delete();

        return redirect()->route('admin.allpost')->with('success', 'Post deleted successfully!');
    }
}
