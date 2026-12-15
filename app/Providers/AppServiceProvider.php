<?php

namespace App\Providers;

use App\Models\WriterRequest;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('layouts.portal', function ($view) {
            if (! Auth::check()) {
                $view->with(['streakDays' => 0, 'libraryCount' => 0, 'pendingWriterRequests' => 0]);
                return;
            }

            $userId = Auth::id();

            $days = collect(DB::table('libraries')->where('user_id', $userId)->pluck('updated_at'))
                ->merge(DB::table('comments')->where('user_id', $userId)->pluck('created_at'))
                ->filter()
                ->map(fn ($d) => Carbon::parse($d)->toDateString())
                ->unique()
                ->sort()
                ->values();

            $streakDays = 0;
            $cursor = Carbon::today();
            if (! $days->contains($cursor->toDateString())) {
                $cursor = $cursor->subDay();
            }
            while ($days->contains($cursor->toDateString())) {
                $streakDays++;
                $cursor = $cursor->subDay();
            }

            $libraryCount = DB::table('libraries')->where('user_id', $userId)->count();

            $pendingWriterRequests = (Auth::user()?->isAdmin()) ? WriterRequest::where('status', 'pending')->count() : 0;

            $view->with(['streakDays' => $streakDays, 'libraryCount' => $libraryCount, 'pendingWriterRequests' => $pendingWriterRequests]);
        });
    }
}
