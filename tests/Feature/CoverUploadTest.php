<?php

namespace Tests\Feature;

use App\Models\Novel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class CoverUploadTest extends TestCase
{
    use RefreshDatabase;

    private ?string $uploadedCover = null;

    protected function tearDown(): void
    {
        if ($this->uploadedCover && file_exists(public_path($this->uploadedCover))) {
            @unlink(public_path($this->uploadedCover));
        }
        $this->uploadedCover = null;

        parent::tearDown();
    }

    private function createUser(string $label): User
    {
        static $seq = 0;
        $seq++;

        return User::create([
            'member_code' => 'COVER-' . $seq,
            'name' => $label . ' ' . $seq,
            'email' => "cover{$seq}@example.com",
            'password' => 'password123',
        ]);
    }

    public function test_author_can_create_novel_with_cover_upload(): void
    {
        $author = $this->createUser('Penulis');
        $author->forceFill(['role' => 'writer'])->save();

        $response = $this->actingAs($author)->post(route('studio.store'), [
            'title' => 'Novel Sampul Uji',
            'genre' => 'Fantasi',
            'synopsis' => 'Sinopsis novel uji sampul.',
            'chapter_title' => 'Bab Pembuka',
            'chapter_content' => 'Isi bab pembuka yang cukup panjang untuk lolos validasi.',
            'cover_image' => UploadedFile::fake()->image('cover.jpg'),
        ]);

        $response->assertRedirect();

        $novel = Novel::where('title', 'Novel Sampul Uji')->first();
        $this->assertNotNull($novel);
        $this->assertNotNull($novel->cover_image);
        $this->uploadedCover = $novel->cover_image;
        $this->assertFileExists(public_path($novel->cover_image));
    }

    public function test_other_user_cannot_update_someone_elses_cover(): void
    {
        $author = $this->createUser('Penulis');
        $other = $this->createUser('Orang Lain');

        $novel = Novel::create([
            'user_id' => $author->id,
            'title' => 'Novel Milik Penulis',
            'slug' => 'novel-milik-penulis-uji',
            'genre' => 'Fantasi',
            'synopsis' => 'Sinopsis uji.',
            'cover_gradient' => 'from-blue-900 to-indigo-700',
            'cover_icon' => 'book-open',
        ]);

        $this->actingAs($other)
            ->post(route('studio.novels.cover', $novel), [
                "cover_{$novel->id}" => UploadedFile::fake()->image('cover.jpg'),
            ])
            ->assertForbidden();
    }
}
