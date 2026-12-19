<?php

namespace App\Jobs;

use App\Services\UpstreamProfileClient;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class FetchUpstreamProfile implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $profileId,
        public ?string $format = null,
    ) {}

    public function handle(UpstreamProfileClient $client): void
    {
        $client->fetch($this->profileId, $this->format);

        Log::info('Upstream profile fetched.', ['profile_id' => $this->profileId]);
    }
}
