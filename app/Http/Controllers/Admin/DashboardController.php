<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Chapter;
use App\Models\Comment;
use App\Models\Novel;
use App\Models\User;
use App\Models\WriterRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return $this->dashboard();
    }

    public function dashboard()
    {
        $stats = [
            'users' => User::count(),
            'novels' => Novel::count(),
            'chapters' => Chapter::count(),
            'comments' => Comment::count(),
            'views' => (int) Novel::sum('views_count'),
        ];

        $recentUsers = User::select(['id', 'name', 'email', 'member_code', 'role', 'created_at'])
            ->latest()
            ->take(6)
            ->get();

        $topNovels = Novel::with('author:id,name')
            ->withCount('chapters')
            ->orderByDesc('views_count')
            ->take(5)
            ->get();

        $recentComments = Comment::with([
                'user:id,name',
                'novel:id,title,slug',
                'chapter:id,title,chapter_number',
            ])
            ->latest()
            ->take(6)
            ->get();

        $pendingWriterRequests = WriterRequest::where('status', 'pending')->count();

        return view('admin.dashboard', compact('stats', 'recentUsers', 'topNovels', 'recentComments', 'pendingWriterRequests'));
    }

    public function users(Request $request)
    {
        $q = $request->input('q');

        $users = User::withCount('novels')
            ->when($q, fn ($query) => $query->where(function ($query) use ($q) {
                $query->where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('member_code', 'like', "%{$q}%");
            }))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'q'));
    }

    public function toggleRole(User $user)
    {
        if (Auth::id() === $user->id) {
            return back()->with('error', 'Anda tidak dapat mengubah role akun sendiri.');
        }

        if ($user->role === 'admin' && User::where('role', 'admin')->count() <= 1) {
            return back()->with('error', 'Tidak dapat menurunkan admin terakhir.');
        }

        $user->forceFill(['role' => ($user->role === 'admin') ? 'user' : 'admin'])->save();

        return redirect()->route('admin.users')->with('success', 'Role pengguna berhasil diubah.');
    }

    public function destroyUser(User $user)
    {
        if (Auth::id() === $user->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        if ($user->role === 'admin' && User::where('role', 'admin')->count() <= 1) {
            return back()->with('error', 'Tidak dapat menghapus admin terakhir.');
        }

        $user->delete();

        return redirect()->route('admin.users')->with('success', 'Pengguna berhasil dihapus.');
    }

    public function comments()
    {
        $comments = Comment::with([
                'user:id,name',
                'novel:id,title,slug',
                'chapter:id,title,chapter_number',
            ])
            ->latest()
            ->paginate(15);

        return view('admin.comments.index', compact('comments'));
    }

    public function writerRequests(Request $request)
    {
        $status = $request->query('status');

        $requests = WriterRequest::with(['user:id,name,email,member_code', 'reviewer:id,name'])
            ->when(in_array($status, ['pending', 'approved', 'rejected'], true), fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.writer-requests.index', compact('requests', 'status'));
    }

    public function approve(WriterRequest $writerRequest)
    {
        if ($writerRequest->status === 'approved') {
            return back()->with('error', 'Pengajuan sudah disetujui.');
        }

        $writerRequest->update([
            'status' => 'approved',
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        $writerRequest->user->forceFill(['role' => 'writer'])->save();

        return back()->with('success', 'Pengajuan disetujui. Pengguna kini menjadi penulis.');
    }

    public function reject(WriterRequest $writerRequest)
    {
        $writerRequest->update([
            'status' => 'rejected',
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Pengajuan ditolak.');
    }

    public function destroyComment(Comment $comment)
    {
        $comment->delete();

        return back()->with('success', 'Komentar berhasil dihapus.');
    }
}
