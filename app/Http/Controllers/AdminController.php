<?php

namespace App\Http\Controllers;

use App\Models\Aspiration;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $stats = [
            'total' => Aspiration::count(),
            'pending' => Aspiration::where('status', 'pending')->count(),
            'proses' => Aspiration::where('status', 'proses')->count(),
            'selesai' => Aspiration::where('status', 'selesai')->count(),
        ];

        // Fetch all aspirations sorted by date for the admin list
        $aspirations = Aspiration::with(['user', 'upvotes', 'comments'])
            ->withCount('upvotes')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.dashboard', compact('stats', 'aspirations'));
    }

    public function updateStatus(Request $request, $id)
    {
        $aspiration = Aspiration::findOrFail($id);

        $request->validate([
            'status' => 'required|in:pending,proses,selesai',
        ]);

        $aspiration->update([
            'status' => $request->status,
        ]);

        return redirect()->route('aspirations.show', $aspiration->id)
            ->with('success', 'Status aspirasi berhasil diubah menjadi: ' . ucfirst($request->status));
    }
}
