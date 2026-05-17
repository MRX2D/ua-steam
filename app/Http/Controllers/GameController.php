<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function index()
    {
        $games = Game::all();
        return view('welcome', compact('games'));
    }

    public function create()
    {
        if (!auth()->user()?->is_admin) {
            return redirect('/'); 
        }

        return view('game_create');
    }

    public function store(Request $request)
    {
        if (!auth()->user()?->is_admin) {
            return redirect('/');
        }

        $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
        ]);

        $imagePath = null;
        if ($request->hasFile('cover_image')) {
            $file = $request->file('cover_image');
            $filename = time() . '_' . $file->getClientOriginalName(); 
            $file->move(public_path('images'), $filename);
            $imagePath = '/images/' . $filename;
        }

        $screenshot1Path = null;
        if ($request->hasFile('screenshot1')) {
            $file = $request->file('screenshot1');
            $filename = time() . '_ss1_' . $file->getClientOriginalName(); 
            $file->move(public_path('images'), $filename);
            $screenshot1Path = '/images/' . $filename;
        }

        $screenshot2Path = null;
        if ($request->hasFile('screenshot2')) {
            $file = $request->file('screenshot2');
            $filename = time() . '_ss2_' . $file->getClientOriginalName(); 
            $file->move(public_path('images'), $filename);
            $screenshot2Path = '/images/' . $filename;
        }

        $screenshot3Path = null;
        if ($request->hasFile('screenshot3')) {
            $file = $request->file('screenshot3');
            $filename = time() . '_ss3_' . $file->getClientOriginalName(); 
            $file->move(public_path('images'), $filename);
            $screenshot3Path = '/images/' . $filename;
        }

        $game = new \App\Models\Game();
        $game->title = $request->title;
        $game->description = $request->description;
        
        if ($imagePath) {
            $game->cover_image = $imagePath;
        } else {
            $game->cover_image = '/images/default.jpg';
        }

        $game->screenshot1 = $screenshot1Path;
        $game->screenshot2 = $screenshot2Path;
        $game->screenshot3 = $screenshot3Path;

        $game->rating = 'Змішані';
        $game->developer = 'MRX Studio';
        
        $game->save();

        return redirect('/library');
    }

    public function edit($id)
    {
        if (!auth()->user()?->is_admin) {
            return redirect('/'); 
        }

        $game = Game::findOrFail($id);
        return view('game_edit', compact('game'));
    }

    public function update(Request $request, $id)
    {
        if (!auth()->user()?->is_admin) {
            return redirect('/');
        }

        $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
        ]);

        $game = Game::findOrFail($id);
        $game->title = $request->title;
        $game->description = $request->description;

        if ($request->hasFile('cover_image')) {
            $file = $request->file('cover_image');
            $filename = time() . '_' . $file->getClientOriginalName(); 
            $file->move(public_path('images'), $filename);
            $game->cover_image = '/images/' . $filename;
        }

        if ($request->hasFile('screenshot1')) {
            $file = $request->file('screenshot1');
            $filename = time() . '_ss1_' . $file->getClientOriginalName(); 
            $file->move(public_path('images'), $filename);
            $game->screenshot1 = '/images/' . $filename;
        }

        if ($request->hasFile('screenshot2')) {
            $file = $request->file('screenshot2');
            $filename = time() . '_ss2_' . $file->getClientOriginalName(); 
            $file->move(public_path('images'), $filename);
            $game->screenshot2 = '/images/' . $filename;
        }

        if ($request->hasFile('screenshot3')) {
            $file = $request->file('screenshot3');
            $filename = time() . '_ss3_' . $file->getClientOriginalName(); 
            $file->move(public_path('images'), $filename);
            $game->screenshot3 = '/images/' . $filename;
        }

        $game->save();

        return redirect('/game/' . $id);
    }

    public function show($id)
    {
        $game = Game::findOrFail($id); 
        return view('game_details', compact('game'));
    }

    public function library()
    {
        $games = Game::all();
        return view('library', compact('games'));
    }

    public function destroy($id)
    {
        if (!auth()->user()?->is_admin) {
            return redirect('/library');
        }

        $game = Game::findOrFail($id);
        $game->delete(); 
        
        return redirect('/library');
    }
}