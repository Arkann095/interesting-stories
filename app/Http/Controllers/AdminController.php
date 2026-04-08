<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Story;

class AdminController extends Controller
{
    public function index() {
        $storyModerate = Story::where('status', 'pending')->orderBy('created_at', 'desc')->paginate(10);

        // dump($storyModerate);

        return view('admin.index', compact('storyModerate'));

    }

    public function approve($id) {
        $story = Story::findOrFail($id);  
        $story->status = 'approved';      
        $story->save();                   

        return back()->with('success', 'История одобрена');
    }

    public function delete($id) {
        $story = Story::findOrFail($id);     
        $story->delete();                   

        return back()->with('success', 'История удалена');
    }
}
