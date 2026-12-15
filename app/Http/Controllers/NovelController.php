<?php

namespace App\Http\Controllers;

use App\Models\Follow;
use App\Models\Novel;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NovelController extends Controller
{
    public function index(Request $request)
    {
        $genres = ['Semua', 'Fantasi', 'Romansa', 'Sci-Fi', 'Misteri', 'Slice of Life'];
        $selectedGenre = $request->query('genre', 'Semua');

        $novels = Novel::with('author')
            ->withCount('chapters')
            ->filter($request->only(['genre', 'q']))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $savedNovels = Auth::user()->savedNovels()
            ->with(['chapters' => fn ($q) => $q->select(['id', 'novel_id', 'chapter_number'])])
            ->get();
        $savedIds = $savedNovels->pluck('id')->toArray();
        $continueMap = $savedNovels->mapWithKeys(fn ($n) => [
            $n->id => $n->chapters->firstWhere('id', $n->pivot->last_chapter_id)?->chapter_number ?? 0,
        ])->all();
        $progressMap = $savedNovels->mapWithKeys(fn ($n) => [
            $n->id => $n->pivot->progress_percent,
        ])->all();

        $featuredNovel = Novel::with('author')->withCount('chapters')->first();

        return view('novels.explore', compact(
            'novels',
            'genres',
            'selectedGenre',
            'savedIds',
            'featuredNovel',
            'continueMap',
            'progressMap'
        ));
    }

    public function show(Novel $novel)
    {
        $novel->load([
            'author',
            'chapters' => function ($q) {
                $q->select(['id', 'novel_id', 'chapter_number', 'title', 'created_at', 'updated_at'])
                    ->selectRaw('LENGTH(content) as content_length');
            },
        ]);

        $relatedNovels = Novel::with(['author'])
            ->withCount('chapters')
            ->where('genre', $novel->genre)
            ->whereKeyNot($novel->id)
            ->take(4)
            ->get();

        $user = Auth::user();
        $savedPivot = $user->savedNovels()->where('novels.id', $novel->id)->first()?->pivot;
        $isSaved = $savedPivot !== null;
        $lastReadChapterNumber = $savedPivot?->last_chapter_id
            ? $novel->chapters->firstWhere('id', $savedPivot->last_chapter_id)?->chapter_number
            : null;
        $isFollowingAuthor = $user->following()->where('author_id', $novel->user_id)->exists();
        $followersCount = Follow::where('author_id', $novel->user_id)->count();

        return view('novels.show', compact('novel', 'relatedNovels', 'isSaved', 'isFollowingAuthor', 'followersCount', 'lastReadChapterNumber'));
    }

    public function toggleFollow(User $author)
    {
        abort_if($author->id === Auth::id(), 422, 'Anda tidak dapat mengikuti diri sendiri.');

        $existing = Auth::user()->following()->where('author_id', $author->id)->first();

        if ($existing) {
            $existing->delete();

            return back()->with('success', "Anda berhenti mengikuti {$author->name}.");
        }

        Follow::create([
            'follower_id' => Auth::id(),
            'author_id' => $author->id,
        ]);

        return back()->with('success', "Anda sekarang mengikuti {$author->name}.");
    }

    public function ranking()
    {
        $rankedNovels = Novel::with('author')
            ->withCount('chapters')
            ->orderByDesc('views_count')
            ->take(10)
            ->get();

        return view('novels.ranking', compact('rankedNovels'));
    }
}
