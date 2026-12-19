<?php

namespace Tests\Feature;

use App\Models\Profile;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_profile_can_be_stored(): void
    {
        $profile = Profile::create([
            'profile_id' => 'demo-001',
            'name' => 'Avery Example',
            'bio' => 'A fictional landscape photographer.',
            'likes' => 120000,
            'revision' => 10,
        ]);

        $this->assertDatabaseHas('profiles', [
            'profile_id' => 'demo-001',
            'likes' => 120000,
            'revision' => 10,
        ]);
        $this->assertSame(120000, $profile->fresh()->likes);
        $this->assertNull($profile->last_successful_refresh_at);
    }

    public function test_duplicate_profile_ids_are_rejected(): void
    {
        $data = ['profile_id' => 'demo-001', 'likes' => 120000, 'revision' => 10];
        Profile::create($data);

        $this->expectException(UniqueConstraintViolationException::class);

        Profile::create($data);
    }
}
