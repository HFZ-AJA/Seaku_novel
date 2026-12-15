<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Chapter;
use App\Models\Novel;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class NovelAdminController extends Controller
{
    public const GENRES = ['Fantasi', 'Romansa', 'Sci-Fi', 'Misteri', 'Slice of Life'];

    public function index(Request $request)
    {
        $q = $request->input('q');
        $genre = $request->input('genre');
        $genres = self::GENRES;

        $novels = Novel::with('author:id,name')
            ->withCount(['chapters', 'comments'])
            ->when($q, fn ($query) => $query->where('title', 'like', "%{$q}%"))
            ->when(in_array($genre, $genres, true), fn ($query) => $query->where('genre', $genre))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.novels.index', compact('novels', 'genres', 'q', 'genre'));
    }

    public function edit(Novel $novel)
    {
        $novel->load(['author:id,name', 'chapters']);
        $genres = self::GENRES;

        return view('admin.novels.edit', compact('novel', 'genres'));
    }

    public function update(Request $request, Novel $novel)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'genre' => ['required', 'in:' . implode(',', self::GENRES)],
            'synopsis' => ['required', 'string', 'max:2000'],
            'views_count' => ['required', 'integer', 'min:0'],
            'rating' => ['required', 'numeric', 'min:0', 'max:5'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'cover_image.image' => 'Sampul novel harus berupa gambar.',
            'cover_image.mimes' => 'Sampul novel harus berformat JPG, JPEG, PNG, atau WebP.',
            'cover_image.max' => 'Ukuran sampul novel maksimal 2 MB.',
        ], [
            'cover_image' => 'sampul novel',
        ]);

        if ($request->hasFile('cover_image')) {
            $newPath = $this->storeCoverFile($request->file('cover_image'));
            $this->deleteCoverFile($novel->cover_image);
            $validated['cover_image'] = $newPath;
        } else {
            unset($validated['cover_image']);
        }

        // views_count/rating di luar $fillable; forceFill terbatas field tervalidasi saja.
        $novel->forceFill($validated)->save();

        return redirect()->route('admin.novels.edit', $novel)->with('success', 'Novel berhasil diperbarui.');
    }

    public function destroy(Novel $novel)
    {
        $novel->delete();

        return redirect()->route('admin.novels')->with('success', 'Novel berhasil dihapus.');
    }

    public function editChapter(Chapter $chapter)
    {
        $chapter->load('novel:id,title,slug');

        return view('admin.chapters.edit', compact('chapter'));
    }

    public function updateChapter(Request $request, Chapter $chapter)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'content' => ['required', 'string', 'min:20'],
        ]);

        $chapter->update($validated);

        return redirect()->route('admin.novels.edit', $chapter->novel)->with('success', 'Bab berhasil diperbarui.');
    }

    public function destroyChapter(Chapter $chapter)
    {
        $novel = $chapter->novel;
        $chapter->delete();

        return redirect()->route('admin.novels.edit', $novel)->with('success', 'Bab berhasil dihapus.');
    }

    private function storeCoverFile(UploadedFile $file): string
    {
        $dir = public_path('images/covers/users');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension());
        $name = Str::uuid() . '.' . $ext;
        $file->move($dir, $name);

        return 'images/covers/users/' . $name;
    }

    private function deleteCoverFile(?string $rel): void
    {
        if ($rel && str_starts_with($rel, 'images/covers/users/') && file_exists(public_path($rel))) {
            @unlink(public_path($rel));
        }
    }
}
