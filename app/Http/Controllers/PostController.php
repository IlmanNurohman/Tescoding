<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class PostController extends Controller
{
    // Tampilkan semua post
    public function index()
    {
        if (session('role') === 'admin') {
            $posts = Post::with('account')->latest()->get();
        } else {
            $posts = Post::with('account')->where('username', session('username'))->latest()->get();
        }
        return view('posts.index', compact('posts'));
    }

    // Form tambah
    public function create()
    {
        return view('posts.create');
    }

    // Simpan data
    public function store(Request $request)
    {
        Post::create([
            'title'    => $request->title,
            'content'  => $request->content,
            'date'     => now(),
            'username' => session('username')
        ]);

        return redirect()->route('posts.index')->with('success','Post berhasil ditambahkan');
    }

    // Detail post
    public function show($id)
    {
        $post = Post::findOrFail($id);
        return view('posts.show', compact('post'));
    }

    // Form edit
    public function edit($id)
    {
        $post = Post::findOrFail($id);

        if (session('role') !== 'admin' && $post->username !== session('username')) {
            return redirect()->route('posts.index')->with('error','Tidak boleh edit post orang lain');
        }

        return view('posts.edit', compact('post'));
    }

    // Update
    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);

        if (session('role') !== 'admin' && $post->username !== session('username')) {
            return redirect()->route('posts.index')->with('error','Tidak boleh update post orang lain');
        }

        $post->update([
            'title'   => $request->title,
            'content' => $request->content,
        ]);

        return redirect()->route('posts.index')->with('success','Post berhasil diupdate');
    }

    // Hapus
    public function destroy($id)
    {
        $post = Post::findOrFail($id);

        if (session('role') !== 'admin' && $post->username !== session('username')) {
            return redirect()->route('posts.index')->with('error','Tidak boleh hapus post orang lain');
        }

        $post->delete();
        return redirect()->route('posts.index')->with('success','Post berhasil dihapus');
    }
}