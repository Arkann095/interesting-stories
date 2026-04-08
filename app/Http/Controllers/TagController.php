<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tag;

class TagController extends Controller
{
    public function show(Tag $tag)
    {
        $stories = $tag->stories()->where('status', 'approved')->orderBy('created_at', 'desc')->paginate(10);
        
        return view('tags.show', compact('tag', 'stories'));
    }
}
