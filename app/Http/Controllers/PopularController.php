<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PopularController extends Controller {
    public function index(){
        $posts = Post::popular()->latestPublished()->paginate(3); // 3 per page, 2 halaman
        return view('popular.index', compact('posts'));
    }
}
