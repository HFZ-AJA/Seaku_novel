<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\WriterRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WriterApprovalTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(array $overrides = [], ?string $role = null): User
    {
        static $seq = 0;
        $seq++;

        $user = User::create(array_merge([
            'member_code' => 'WRITER-TEST-' . $seq,
            'name' => 'Penguji Penulis ' . $seq,
            'email' => "writertest{$seq}@example.com",
            'password' => 'password123',
        ], $overrides));

        if ($role !== null) {
            $user->forceFill(['role' => $role])->save();
        }

        return $user;
    }

    public function test_regular_user_sees_writer_request_form_on_studio(): void
    {
        $user = $this->createUser();

        $this->actingAs($user)
            ->get('/studio')
            ->assertOk()
            ->assertSee('Menjadi Penulis');
    }

    public function test_regular_user_can_submit_writer_request(): void
    {
        $user = $this->createUser();

        $this->actingAs($user)
            ->post(route('studio.request-writer'), ['message' => 'Saya ingin menulis'])
            ->assertRedirect('/studio');

        $this->assertDatabaseHas('writer_requests', [
            'user_id' => $user->id,
            'status' => 'pending',
            'message' => 'Saya ingin menulis',
        ]);
    }

    public function test_regular_user_cannot_publish_novel(): void
    {
        $user = $this->createUser();

        $this->actingAs($user)
            ->post(route('studio.store'), [
                'title' => 'Novel Uji',
                'genre' => 'Fantasi',
                'synopsis' => 'Sinopsis uji untuk pengujian.',
                'chapter_title' => 'Bab Pembuka',
                'chapter_content' => 'Ini isi bab pembuka yang cukup panjang untuk uji.',
            ])
            ->assertForbidden();
    }

    public function test_admin_approval_grants_writer_role_and_studio_access(): void
    {
        $admin = $this->createUser(role: 'admin');
        $user = $this->createUser();
        $request = WriterRequest::create([
            'user_id' => $user->id,
            'status' => 'pending',
            'message' => 'Saya ingin menulis',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.writer-requests.approve', $request))
            ->assertRedirect();

        $this->assertDatabaseHas('writer_requests', [
            'id' => $request->id,
            'status' => 'approved',
        ]);
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'role' => 'writer',
        ]);

        $this->actingAs($user->fresh())
            ->get('/studio')
            ->assertOk()
            ->assertSee('Terbitkan');
    }

    public function test_non_admin_cannot_approve_writer_request(): void
    {
        $user = $this->createUser();
        $other = $this->createUser();
        $request = WriterRequest::create([
            'user_id' => $other->id,
            'status' => 'pending',
            'message' => 'Saya ingin menulis',
        ]);

        $this->actingAs($user)
            ->post(route('admin.writer-requests.approve', $request))
            ->assertForbidden();
    }
}
