<?php

namespace App\Http\Controllers;

use App\Models\Novel;
use Illuminate\Support\Facades\Auth;

class LibraryController extends Controller
{
    public function index()
    {
        $savedNovels = Auth::user()->savedNovels()
            ->with(['author', 'chapters' => fn ($q) => $q->select(['id', 'novel_id', 'chapter_number', 'title'])])
            ->get()
            ->map(function ($novel) {
                $lastChapter = $novel->chapters->firstWhere('id', $novel->pivot->last_chapter_id) ?? $novel->chapters->first();
                $novel->last_chapter_number = $lastChapter?->chapter_number ?? 1;
                $novel->last_chapter_label = $lastChapter ? "Bab {$lastChapter->chapter_number}" : 'Bab 1';
                return $novel;
            });

        return view('novels.library', compact('savedNovels'));
    }

    public function toggle(Novel $novel)
    {
        $user = Auth::user();
        $exists = $user->savedNovels()->where('novel_id', $novel->id)->exists();

        if ($exists) {
            $user->savedNovels()->detach($novel->id);
            return back()->with('success', "\"{$novel->title}\" dihapus dari Perpustakaan Saya.");
        }

        $firstChapter = $novel->chapters()->first();
        $total = max(1, $novel->chapters()->count());

        $user->savedNovels()->attach($novel->id, [
            'last_chapter_id' => $firstChapter?->id,
            'progress_percent' => (int) round((1 / $total) * 100),
        ]);

        return back()->with('success', "\"{$novel->title}\" ditambahkan ke Perpustakaan Saya!");
    }
}
