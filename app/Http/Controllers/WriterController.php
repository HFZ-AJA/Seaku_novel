<?php

namespace App\Http\Controllers;

use App\Models\Novel;
use App\Models\WriterRequest;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class WriterController extends Controller
{
    public function create()
    {
        if (! Auth::user()->isWriter()) {
            return view('studio.request', ['writerRequest' => Auth::user()->writerRequest]);
        }

        $myNovels = Auth::user()->novels()->withCount('chapters')->latest()->get();
        return view('studio.create', compact('myNovels'));
    }

    public function requestWriter(Request $request)
    {
        if (Auth::user()->isWriter()) {
            return redirect()->route('studio.create');
        }

        $validated = $request->validate([
            'message' => ['nullable', 'string', 'max:500'],
        ]);

        $existing = Auth::user()->writerRequest;

        if ($existing && $existing->status === 'pending') {
            return redirect()->route('studio.create')
                ->with('info', 'Pengajuan Anda sudah menunggu persetujuan admin.');
        }

        WriterRequest::updateOrCreate(
            ['user_id' => Auth::id()],
            [
                'status' => 'pending',
                'message' => $validated['message'] ?? null,
                'reviewed_by' => null,
                'reviewed_at' => null,
            ]
        );

        return redirect()->route('studio.create')
            ->with('success', 'Pengajuan menjadi penulis berhasil dikirim. Tunggu persetujuan admin.');
    }

    public function store(Request $request)
    {
        abort_if(! Auth::user()->isWriter(), 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'genre' => ['required', 'string', 'in:Fantasi,Romansa,Sci-Fi,Misteri,Slice of Life'],
            'synopsis' => ['required', 'string', 'max:1000'],
            'chapter_title' => ['required', 'string', 'max:150'],
            'chapter_content' => ['required', 'string', 'min:20'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'cover_image.image' => 'Sampul novel harus berupa gambar.',
            'cover_image.mimes' => 'Sampul novel harus berformat JPG, JPEG, PNG, atau WebP.',
            'cover_image.max' => 'Ukuran sampul novel maksimal 2 MB.',
        ], [
            'cover_image' => 'sampul novel',
        ]);

        $gradients = [
            'Fantasi' => 'from-indigo-900 via-blue-800 to-cyan-700',
            'Romansa' => 'from-rose-800 via-pink-700 to-orange-500',
            'Sci-Fi' => 'from-slate-900 via-sky-900 to-emerald-700',
            'Misteri' => 'from-zinc-900 via-indigo-950 to-purple-800',
            'Slice of Life' => 'from-amber-800 via-orange-600 to-yellow-500',
        ];

        $novel = DB::transaction(function () use ($validated, $gradients, $request) {
            $coverImage = $request->hasFile('cover_image')
                ? $this->storeCoverFile($request->file('cover_image'))
                : null;

            $novel = Novel::create([
                'user_id' => Auth::id(),
                'title' => $validated['title'],
                'slug' => Str::slug($validated['title']) . '-' . Str::lower(Str::random(5)),
                'genre' => $validated['genre'],
                'synopsis' => $validated['synopsis'],
                'cover_gradient' => $gradients[$validated['genre']] ?? 'from-blue-900 to-indigo-700',
                'cover_icon' => 'feather',
                'cover_image' => $coverImage,
            ]);
            $novel->forceFill(['views_count' => 1, 'rating' => 5.0])->save();

            $chTitle = str_starts_with($validated['chapter_title'], 'Bab')
                ? $validated['chapter_title']
                : 'Bab 1: ' . $validated['chapter_title'];

            $novel->chapters()->create([
                'chapter_number' => 1,
                'title' => $chTitle,
                'content' => $validated['chapter_content'],
            ]);

            return $novel;
        });

        return redirect()->route('novels.read', [$novel->slug, 1])
            ->with('success', "Selamat! Novel \"{$novel->title}\" berhasil diterbitkan di SeakuNovel!");
    }

    public function storeChapter(Request $request, Novel $novel)
    {
        abort_if(! Auth::user()->isWriter(), 403);
        abort_if($novel->user_id !== Auth::id(), 403);

        $titleField = $request->exists("title_{$novel->id}") ? "title_{$novel->id}" : 'title';
        $contentField = $request->exists("content_{$novel->id}") ? "content_{$novel->id}" : 'content';

        $validator = Validator::make($request->all(), [
            $titleField => ['required', 'string', 'max:150'],
            $contentField => ['required', 'string', 'min:20'],
        ], [
            "{$titleField}.required" => 'Judul bab wajib diisi.',
            "{$titleField}.string" => 'Judul bab harus berupa teks.',
            "{$titleField}.max" => 'Judul bab maksimal 150 karakter.',
            "{$contentField}.required" => 'Isi bab wajib diisi.',
            "{$contentField}.string" => 'Isi bab harus berupa teks.',
            "{$contentField}.min" => 'Isi bab minimal 20 karakter.',
        ]);

        if ($validator->fails()) {
            throw ValidationException::withMessages($validator->errors()->toArray());
        }

        $validated = $validator->validated();
        $title = $validated[$titleField];
        $content = $validated[$contentField];

        $nextNumber = 0;
        for ($attempt = 1; $attempt <= 3; $attempt++) {
            $nextNumber = ($novel->chapters()->max('chapter_number') ?? 0) + 1;
            $chTitle = str_starts_with($title, 'Bab')
                ? $title
                : "Bab {$nextNumber}: " . $title;

            try {
                $novel->chapters()->create([
                    'chapter_number' => $nextNumber,
                    'title' => $chTitle,
                    'content' => $content,
                ]);
                break;
            } catch (QueryException $e) {
                if ($attempt === 3) {
                    throw $e;
                }
            }
        }

        return redirect()->route('novels.read', [$novel->slug, $nextNumber])
            ->with('success', "Bab {$nextNumber} berhasil diterbitkan!");
    }

    public function updateCover(Request $request, Novel $novel)
    {
        abort_if(! Auth::user()->isWriter(), 403);
        abort_if($novel->user_id !== Auth::id(), 403);

        $field = "cover_{$novel->id}";

        $validator = Validator::make($request->all(), [
            $field => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            "{$field}.required" => 'Sampul novel wajib diunggah.',
            "{$field}.image" => 'Sampul novel harus berupa gambar.',
            "{$field}.mimes" => 'Sampul novel harus berformat JPG, JPEG, PNG, atau WebP.',
            "{$field}.max" => 'Ukuran sampul novel maksimal 2 MB.',
        ], [
            $field => 'sampul novel',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $newPath = $this->storeCoverFile($request->file($field));
        $this->deleteCoverFile($novel->cover_image);
        $novel->update(['cover_image' => $newPath]);

        return redirect()->back()->with('success', 'Sampul novel berhasil diperbarui.');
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
