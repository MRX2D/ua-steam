<?php

namespace App\Http\Controllers;

use App\Models\Post; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

class CommunityController extends Controller
{
    public function setup()
    {
        if (!Schema::hasTable('posts')) {
            Schema::create('posts', function (Blueprint $table) {
                $table->id();
                $table->text('content');
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->timestamps();
            });
            return "Done";
        }
        return "Exists";
    }

    public function index()
    {
        $posts = Post::with('user')->latest()->get();
        
        return view('community', compact('posts'));
    }

    public function store(Request $request)
    {
        $request->validate(['content' => 'required|max:500']);
        
        Post::create([
            'content' => $request->content,
            'user_id' => auth()->id(),
        ]);
        
        return back();
    }

    public function destroy($id)
{
    $post = \App\Models\Post::findOrFail($id);

    if ($post->user_id !== auth()->id() && !auth()->user()->is_admin) {
        return redirect()->back()->with('error', 'Ви не можете видаляти чужі пости!');
    }

    $post->delete();

    return redirect()->back()->with('success', 'Пост видалено!');
}
}