<?php

namespace Tests\Feature;

use App\Jobs\FetchUpstreamProfile;
use App\Services\UpstreamProfileClient;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Queue;
use Mockery;
use RuntimeException;
use Tests\TestCase;

class FetchUpstreamProfileTest extends TestCase
{
    public function test_the_job_can_be_queued(): void
    {
        Queue::fake();

        FetchUpstreamProfile::dispatch('demo-001', 'changed');

        Queue::assertPushed(FetchUpstreamProfile::class, fn ($job) => $job->profileId === 'demo-001'
            && $job->format === 'changed');
    }

    public function test_the_job_calls_the_api_client(): void
    {
        $client = Mockery::mock(UpstreamProfileClient::class);
        $client->shouldReceive('fetch')->once()->with('demo-001', 'changed')
            ->andReturn(['profile' => ['likes' => 121000], 'revision' => 11]);
        Log::shouldReceive('info')->once()->with('Upstream profile fetched.', ['profile_id' => 'demo-001']);

        (new FetchUpstreamProfile('demo-001', 'changed'))->handle($client);
    }

    public function test_fetch_errors_propagate_to_the_worker(): void
    {
        $client = Mockery::mock(UpstreamProfileClient::class);
        $client->shouldReceive('fetch')->once()->with('unknown', null)
            ->andThrow(new RuntimeException('Fetch failed.'));
        $this->expectException(RuntimeException::class);

        (new FetchUpstreamProfile('unknown'))->handle($client);
    }
}
