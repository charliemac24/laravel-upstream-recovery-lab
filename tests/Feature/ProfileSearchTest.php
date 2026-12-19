<?php

namespace Tests\Feature;

use App\Models\Profile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_profiles_can_be_searched_by_name(): void
    {
        $profile = Profile::create([
            'profile_id' => 'demo-001',
            'name' => 'Avery Example',
            'bio' => 'A fictional landscape photographer.',
            'likes' => 120000,
            'revision' => 10,
            'last_failure_reason' => 'Private diagnostic message',
        ]);

        $results = Profile::search('Avery')->get();

        $this->assertCount(1, $results);
        $this->assertTrue($results->first()->is($profile));
        $this->assertCount(0, Profile::search('Private diagnostic')->get());
    }
}
