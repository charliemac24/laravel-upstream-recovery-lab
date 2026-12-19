<?php

namespace Tests\Feature;

use App\Services\UpstreamProfileClient;
use Illuminate\Http\Client\Request;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use InvalidArgumentException;
use Tests\TestCase;
use UnexpectedValueException;

class UpstreamProfileClientTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config(['services.upstream_api.url' => 'http://host.docker.internal:8001']);
        Http::preventStrayRequests();
    }

    public function test_it_fetches_a_profile(): void
    {
        $payload = ['id' => 'demo-001', 'likes' => 120000, 'revision' => 10];
        Http::fake([
            'http://host.docker.internal:8001/api/profiles/demo-001' => Http::response($payload),
        ]);

        $this->assertSame($payload, (new UpstreamProfileClient)->fetch('demo-001'));
        Http::assertSent(fn (Request $request) => $request->method() === 'GET'
            && $request->url() === 'http://host.docker.internal:8001/api/profiles/demo-001');
    }

    public function test_it_can_request_the_simulators_changed_format(): void
    {
        $payload = ['profile' => ['id' => 'demo-001', 'likes' => 121000], 'revision' => 11];
        Http::fake([
            'http://host.docker.internal:8001/api/profiles/demo-001*' => Http::response($payload),
        ]);

        $this->assertSame($payload, (new UpstreamProfileClient)->fetch('demo-001', 'changed'));
        Http::assertSent(fn (Request $request) => str_ends_with($request->url(), '?format=changed'));
    }

    public function test_it_throws_for_http_errors(): void
    {
        Http::fake([
            'http://host.docker.internal:8001/api/profiles/unknown' => Http::response([], 404),
        ]);

        $this->expectException(RequestException::class);

        (new UpstreamProfileClient)->fetch('unknown');
    }

    public function test_it_rejects_non_json_responses(): void
    {
        Http::fake([
            'http://host.docker.internal:8001/api/profiles/demo-001' => Http::response('invalid JSON'),
        ]);

        $this->expectException(UnexpectedValueException::class);

        (new UpstreamProfileClient)->fetch('demo-001');
    }

    public function test_it_rejects_invalid_ids_before_sending_a_request(): void
    {
        Http::fake();

        try {
            (new UpstreamProfileClient)->fetch('../other');
            $this->fail('Expected an invalid ID to be rejected.');
        } catch (InvalidArgumentException) {
            Http::assertNothingSent();
        }
    }
}
