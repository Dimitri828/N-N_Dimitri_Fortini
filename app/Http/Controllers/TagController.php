<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tag;

class TagController extends Controller
{
    public function create(){
        return view("tag.create");
    }
    
    public function store(Request $request){
        
        Tag::create([
            "name"=>$request->name,
        ]);
        
        return redirect()->back()->with("message","Il tag è stato aggiunto correttamente!");
    }
}
