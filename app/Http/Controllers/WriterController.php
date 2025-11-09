<?php

namespace App\Http\Controllers;
use App\Models\Writer;

class WriterController extends Controller {
    public function index(){
        $writers = Writer::withCount('posts')->get();
        return view('writers.index', compact('writers'));
    }
    public function show(Writer $writer){
        $posts = $writer->posts()->latestPublished()->paginate(6);
        return view('writers.show', compact('writer','posts'));
    }
}

