<?php

namespace App\Http\Controllers;

use App\Models\Bookmark;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookmarkController extends Controller
{
    public function __construct()
    {
        // Auth middleware diterapkan di route
    }

    public function toggle(Request $request, $edukasiId)
    {
        $user = Auth::user();
        $bookmark = Bookmark::where('user_id', $user->id)
            ->where('edukasi_id', $edukasiId)
            ->first();

        if ($bookmark) {
            $bookmark->delete();
            return response()->json(['status' => 'removed']);
        } else {
            Bookmark::create([
                'user_id' => $user->id,
                'edukasi_id' => $edukasiId
            ]);
            return response()->json(['status' => 'added']);
        }
    }

    public function index()
    {
        $bookmarks = Auth::user()->bookmarks()->with('edukasi')->latest()->paginate(10);
        return view('bookmarks.index', compact('bookmarks'));
    }
}
