<?php

namespace App\Http\Controllers;
use App\Models\Article;

class HomeController extends Controller {
    public function index(){
        $latest = Post::latestPublished()->with(['category','writer'])->take(6)->get();
        return view('home', ['latest'=>$latest]);
    }
}