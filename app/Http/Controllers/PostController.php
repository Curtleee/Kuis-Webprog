<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller {
    public function show(string $slug){
        $post = Post::whereSlug($slug)->with(['category','writer'])->firstOrFail();
        return view('posts.show', compact('post'));
    }
}
