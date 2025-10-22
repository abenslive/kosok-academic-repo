<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Publication;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    public function index(){
        return view("frontend.index");
    }
    public function publication(){
        return view("frontend.publication");
    }
    public function category(){
        return view("frontend.category");
    }
    public function publicationByCategory($categorySlug){
        $categories = Category::orderBy('name','ASC')->get();
        $publicationCategory = Category::where('slug', $categorySlug)->first();
        $publications = Publication::where('category_id', $publicationCategory->id)
            ->orderBy('created_at','DESC')->get();
        return view("frontend.publication-by-category",
            compact('categories','publications','publicationCategory'));
    }
}
