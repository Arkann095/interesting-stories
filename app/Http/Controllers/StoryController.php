<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;
use App\Models\Story;

class StoryController extends Controller {

    public function index()
    {
        
        $stories = Story::where('status', 'approved')->orderBy('created_at', 'desc')->paginate(10);

        return view('stories.index', compact('stories'));
    }

    public function card(Story $story)
    {
        if ($story->status !== 'approved' && !auth()->user()?->is_moderator) {
            abort(404);
        }
        
        return view('stories.card', compact('story'));
    }

    public function create()
    {
        return view('stories.form', ['story' => null]);
    }

    public function myStories() {
        $stories = auth()->user()->stories()->orderBy('created_at','desc')->paginate(10);
        return view('stories.profile', compact('stories'));
    }

    public function store(Request $request) {
    
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string|min:10',
            'tags_input' => 'nullable|string|max:255',
        ]);

        $story = Story::create([
            'title' => $request->input('title'),
            'content' => $request->input('content'),
            'status' => 'pending',
            'user_id' => auth()->id(),
        ]);


        if ($request->tags_input) {
            // Разбиваем строку по запятой
            $tagNames = explode(',', $request->tags_input);
            
            foreach ($tagNames as $tagName) {
                $tagName = trim($tagName); // убираем пробелы
                if (empty($tagName)) continue;
                
                // Найти или создать тег
                $tag = Tag::firstOrCreate(
                    ['name' => $tagName],
                    ['slug' => \Illuminate\Support\Str::slug($tagName)]
                );
                
                // Привязать к истории
                $story->tags()->attach($tag->id);
            }
        }

        return redirect()->route('profile')->with('success', 'История отправлена на модерацию');
    }

    public function destroy(Story $story)
    {
        if ($story->user_id !== auth()->id()) {
            abort(403);
        }
        
        $story->delete();
        return back()->with('success', 'История удалена');
    }

    public function update(Request $request, Story $story)
    {
        if ($story->user_id !== auth()->id()) {
            abort(403);
        }
        
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string|min:10',
            'tags_input' => 'nullable|string',
        ]);
        
        $story->update([
            'title' => $request->input('title'),
            'content' => $request->input('content'),
            'status' => 'pending',
        ]);
    
        $story->tags()->detach();
            if ($request->input('tags_input')) {
                $tagNames = explode(',', $request->input('tags_input'));
                foreach ($tagNames as $tagName) {
                    $tagName = trim($tagName);
                    if (empty($tagName)) continue;
                    
                    $tag = Tag::firstOrCreate(
                        ['name' => $tagName],
                        ['slug' => \Illuminate\Support\Str::slug($tagName)]
                    );
                    $story->tags()->attach($tag->id);
                }
            }
        
        return redirect()->route('profile')->with('success', 'История обновлена');
    }

    public function edit(Story $story)
    {
        if ($story->user_id !== auth()->id()) {
            abort(403);
        }
        return view('stories.form', compact('story'));
    }
    
}