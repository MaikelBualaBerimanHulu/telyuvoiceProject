<?php

namespace App\Http\Controllers;

use App\Models\Aspiration;
use App\Models\Upvote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AspirationController extends Controller
{
    public function index(Request $request)
    {
        $query = Aspiration::with(['user', 'upvotes', 'comments'])->withCount('upvotes');

        // Search filter
        if ($request->has('q') && !empty($request->q)) {
            $search = $request->q;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        // Category filter
        if ($request->has('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        // Status filter
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Sorting
        $sort = $request->get('sort', 'recent');
        if ($sort === 'popular') {
            $query->orderBy('upvotes_count', 'desc');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $aspirations = $query->paginate(10)->withQueryString();

        return view('dashboard', compact('aspirations'));
    }

    public function create()
    {
        return view('aspirations.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:150',
            'content' => 'required|string',
            'category' => 'required|in:akademik,fasilitas,layanan,lainnya',
            'type' => 'required|in:text,voice',
            'audio' => 'required_if:type,voice|nullable|file|mimes:webm,wav,ogg,mp3,m4a|max:15360', // Max 15MB
            'is_anonymous' => 'nullable|boolean',
        ]);

        $audioPath = null;
        if ($request->input('type') === 'voice' && $request->hasFile('audio')) {
            // Store file in public storage (storage/app/public/voices)
            $file = $request->file('audio');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $audioPath = $file->storeAs('voices', $filename, 'public');
        }

        Aspiration::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'content' => $request->content,
            'category' => $request->category,
            'type' => $request->type,
            'audio_path' => $audioPath,
            'is_anonymous' => $request->has('is_anonymous') ? true : false,
            'status' => 'pending',
        ]);

        return redirect()->route('dashboard')->with('success', 'Aspirasi Anda berhasil dikirim dan sedang menanti peninjauan.');
    }

    public function show($id)
    {
        $aspiration = Aspiration::with(['user', 'comments.user', 'upvotes'])->findOrFail($id);
        return view('aspirations.show', compact('aspiration'));
    }

    public function toggleUpvote($id)
    {
        $aspiration = Aspiration::findOrFail($id);
        $userId = Auth::id();

        $existingUpvote = Upvote::where('user_id', $userId)
            ->where('aspiration_id', $aspiration->id)
            ->first();

        if ($existingUpvote) {
            $existingUpvote->delete();
            $message = 'Dukungan dihapus.';
        } else {
            Upvote::create([
                'user_id' => $userId,
                'aspiration_id' => $aspiration->id,
            ]);
            $message = 'Dukungan berhasil ditambahkan!';
        }

        return redirect()->back()->with('success', $message);
    }
}
