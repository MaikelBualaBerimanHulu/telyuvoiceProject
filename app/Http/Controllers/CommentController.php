<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Aspiration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request, $id)
    {
        $aspiration = Aspiration::findOrFail($id);

        $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        $isOfficial = false;
        // If staff or admin, check if they checked "is_official" or default to true
        if (Auth::user()->isAdmin() || Auth::user()->isStaff()) {
            $isOfficial = $request->has('is_official') ? true : false;
        }

        Comment::create([
            'user_id' => Auth::id(),
            'aspiration_id' => $aspiration->id,
            'content' => $request->content,
            'is_official' => $isOfficial,
        ]);

        return redirect()->route('aspirations.show', $aspiration->id)
            ->with('success', 'Tanggapan Anda berhasil ditambahkan!');
    }
}
