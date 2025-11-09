<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;

class CategoryController extends Controller {
    public function index(){
        $categories = Category::whereIn('slug',['interactive-multimedia','software-engineering'])->get();
        return view('categories.index', compact('categories'));
    }
    public function show(string $slug){
        $category = Category::whereSlug($slug)->firstOrFail();
        $posts = $category->posts()->latestPublished()->paginate(6);
        return view('categories.show', compact('category','posts'));
    }
}