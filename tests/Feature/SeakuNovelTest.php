<?php

namespace Tests\Feature;

use App\Models\Chapter;
use App\Models\Novel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SeakuNovelTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(array $overrides = []): User
    {
        static $seq = 0;
        $seq++;

        return User::create(array_merge([
            'member_code' => '1926' . str_pad((string) $seq, 6, '0', STR_PAD_LEFT),
            'name' => 'Penguji ' . $seq,
            'email' => "uji{$seq}@example.com",
            'password' => 'password123',
        ], $overrides));
    }

    private function createNovel(User $author, string $slug): Novel
    {
        return Novel::create([
            'user_id' => $author->id,
            'title' => 'Novel ' . $slug,
            'slug' => $slug,
            'genre' => 'Fantasi',
            'synopsis' => 'Sinopsis uji.',
            'cover_gradient' => 'from-blue-900 to-indigo-700',
            'cover_icon' => 'book-open',
        ]);
    }

    public function test_login_with_correct_credentials_without_captcha_redirects_to_explore(): void
    {
        $this->createUser([
            'email' => 'pembaca@example.com',
            'password' => Hash::make('password123'),
        ]);

        $this->post('/login', [
            'email' => 'pembaca@example.com',
            'password' => 'password123',
        ])->assertRedirect(route('explore'));

        $this->assertAuthenticated();
    }

    public function test_comment_with_mismatched_chapter_returns_404(): void
    {
        $user = $this->createUser();
        $novelA = $this->createNovel($user, 'novel-a');
        $novelB = $this->createNovel($user, 'novel-b');

        $chapter = Chapter::create([
            'novel_id' => $novelB->id,
            'chapter_number' => 1,
            'title' => 'Bab 1: Uji',
            'content' => 'Isi bab uji yang cukup panjang untuk lolos validasi.',
        ]);

        $this->actingAs($user)
            ->post(route('chapters.comments.store', [$novelA->slug, $chapter->id]), [
                'body' => 'Komentar uji',
            ])
            ->assertNotFound();
    }

    public function test_store_novel_with_invalid_genre_returns_genre_error(): void
    {
        $user = $this->createUser();
        $user->forceFill(['role' => 'writer'])->save();

        $this->actingAs($user)
            ->post('/studio/novels', [
                'title' => 'Novel Genre Uji',
                'genre' => 'Genre Tidak Valid',
                'synopsis' => 'Sinopsis uji.',
                'chapter_title' => 'Bab Pembuka',
                'chapter_content' => 'Isi bab pembuka yang cukup panjang untuk lolos.',
            ])
            ->assertSessionHasErrors('genre');
    }
}
