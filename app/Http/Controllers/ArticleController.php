<?php

namespace App\Http\Controllers;
use App\Models\Tag;
use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $articles = Article::all();

        return view("article.index", compact("articles"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $tags= Tag::all();
        return view("article.create",compact("tags"));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
        $data = ([
            "name" => $request->name,
            "description" => $request->description,
            "price" => $request->price,

        ]);
        if ($request->hasFile("img")) {
            $path = $request->file("img")->store("img", "public");
            $data["img"] = $path;
        }

        $article=Article::create($data);

        $article->tags()->attach($request->tags);

        return redirect()->back()->with("message", "Articolo aggiunto con successo!");
    }

    /**
     * Display the specified resource.
     */
    public function show(Article $article)
    {
        return view("article.show",compact("article"));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Article $article)
    {
        $tags=Tag::all();
        return view("article.edit",compact("article"),compact("tags"));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Article $article)
    {
        $data = ([
            "name" => $request->name,
            "description" => $request->description,
            "price" => $request->price,

        ]);
        if ($request->hasFile("img")) {
            $path = $request->file("img")->store("img", "public");
            $data["img"] = $path;
        }

        $article->update($data);

        $article->tags()->sync($request->tags);
        
        return redirect()->back()->with("message", "Articolo modificato con successo!");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Article $article)
    {
        $article->tags()->detach();
        $article->delete();
        return redirect("article/index");
    }
}
