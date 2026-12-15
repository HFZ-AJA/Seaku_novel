<?php

namespace App\Http\Controllers;

use App\Models\Appreciation;
use App\Models\Chapter;
use App\Models\Novel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class ChapterController extends Controller
{
    public function show(Novel $novel, int $chapterNumber = 1)
    {
        $chapter = $novel->chapters()->where('chapter_number', $chapterNumber)->firstOrFail();

        if (Cache::add('viewed:' . Auth::id() . ":{$novel->id}", true, now()->addHours(6))) {
            $novel->increment('views_count');
        }

        $novel->load(['author', 'chapters' => fn ($q) => $q->select(['id', 'novel_id', 'chapter_number', 'title', 'created_at', 'updated_at'])]);

        $prevChapter = $novel->chapters->firstWhere('chapter_number', $chapter->chapter_number - 1);
        $nextChapter = $novel->chapters->firstWhere('chapter_number', $chapter->chapter_number + 1);

        $user = Auth::user();
        $isSaved = $user->savedNovels()->where('novel_id', $novel->id)->exists();

        if ($isSaved) {
            $totalChapters = max(1, $novel->chapters->count());
            $progress = (int) round(($chapter->chapter_number / $totalChapters) * 100);
            $user->savedNovels()->updateExistingPivot($novel->id, [
                'last_chapter_id' => $chapter->id,
                'progress_percent' => min(100, $progress),
            ]);
        }

        $comments = $chapter->comments()->with('user:id,name')->latest()->paginate(15);
        $hasAppreciated = $chapter->appreciations()->where('user_id', Auth::id())->exists();
        $appreciationsCount = $chapter->appreciations()->count();

        return view('novels.read', compact(
            'novel',
            'chapter',
            'prevChapter',
            'nextChapter',
            'isSaved',
            'comments',
            'hasAppreciated',
            'appreciationsCount'
        ));
    }

    public function storeComment(Request $request, Novel $novel, Chapter $chapter)
    {
        abort_if($chapter->novel_id !== $novel->id, 404);

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:1000'],
        ]);

        $chapter->comments()->create([
            'user_id' => Auth::id(),
            'novel_id' => $novel->id,
            'body' => $validated['body'],
        ]);

        return back()->with('success', 'Komentar Anda berhasil dipublikasikan!');
    }

    public function toggleAppreciation(Chapter $chapter)
    {
        $existing = Appreciation::where('user_id', Auth::id())->where('chapter_id', $chapter->id)->first();

        if ($existing) {
            $existing->delete();

            return back()->with('success', 'Apresiasi Anda dibatalkan.');
        }

        Appreciation::create([
            'user_id' => Auth::id(),
            'chapter_id' => $chapter->id,
        ]);

        return back()->with('success', 'Terima kasih atas apresiasi Anda!');
    }
}
