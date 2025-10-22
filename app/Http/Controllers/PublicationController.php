<?php

namespace App\Http\Controllers;

use App\Models\Publication;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PublicationController extends Controller
{
    public function publicationList(){
        $publications = Publication::all();
        return view("backend.publication-list",compact('publications'));
    }

    public function addPublication(Request $request){

        $request->validate([
            'title' => 'required|unique:publications,title',
            'author_id' => 'required',
            'category_id' => 'required|integer',
            'dop' => 'required|date',
            'paper' => 'required|file|mimes:pdf|max:2048',
        ]);

        $title = $request->title;
        $author = $request->author_id;
        $category = $request->category_id;
        $dop = $request->dop;
        $paper = $request->paper;
        $slug = Str::slug($title);

        $destinationPath = 'pdfs';
        $filename = time() . '_' . $paper->getClientOriginalName();
        $paper->move($destinationPath, $filename);
        $url = asset('pdfs/' . $filename);
        Publication::create(
            [
                'title' => $title,
                'user_id' => $author,
                'category_id' => $category,
                'dop' => $dop,
                'slug' => $slug,
                'url'=>$url,
            ]
        );
        return redirect()->back();
    }

    public function deletePublication($id){
        $publication = Publication::find($id);

        $file = $publication->url;

        $filePath = str_replace(url('/'), public_path(), $file);

        if (file_exists($filePath)) {
            unlink($filePath);
        }
        $publication->delete();
        return redirect()->back();
    }

    public function editPublication($id){
        $publications = Publication::orderBy('created_at','DESC')->get();
        $edit = Publication::find($id);
        return view("backend.publication-list",compact('publications','edit'));
    }

    public function updatePublication(Request $request,$id){

        $request->validate([
            'title' => 'required|unique:publications,title,'.$id,
            'author_id' => 'required',
            'category_id' => 'required|integer',
            'dop' => 'required|date',
            'paper' => 'nullable|file|mimes:pdf|max:2048',
        ]);

        $publication = Publication::find($id);
        $publication->title = $request->title;
        $publication->user_id = $request->author_id;
        $publication->category_id = $request->category_id;
        $publication->dop = $request->dop;
        $publication->slug = Str::slug($request->title);

        $destinationPath = 'pdfs';
        if ($request->hasFile('paper')) {
            $new_file = $request->file('paper');
            //dd($new_file);
            $file = $publication->url;

            $filePath = str_replace(url('/'), public_path(), $file);

            if (file_exists($filePath)) {
                unlink($filePath);
            }
            $filename = time() . '_' . $new_file->getClientOriginalExtension();
            $new_file->move($destinationPath, $filename);
            $url = asset('pdfs/' . $filename);
            $publication->url = $url;
        }
        $publication->save();
        return redirect()->back();

    }

}
