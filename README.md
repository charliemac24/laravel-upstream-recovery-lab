# Laravel Upstream Recovery Lab

The main Laravel 13 app fetches dummy profiles from the separate `laravel-upstream-api` simulator.

## Start

Start Docker Desktop and run from this directory

```powershell
docker compose up --build -d
docker compose exec redis redis-cli ping
```

Redis should return `PONG`. Start the simulator from its own directory on port 8001.

## Queue a fetch

Open Tinker

```powershell
docker compose exec app php artisan tinker
```

Enter

```php
\App\Jobs\FetchUpstreamProfile::dispatch('demo-001');
```

Exit Tinker and process one queued job

```powershell
docker compose exec app php artisan queue:work redis --once
```

The job fetches and logs the profile ID. Profile validation and storage remain future work. Logs are in `storage/logs/laravel.log`.

## Tests and stop

```powershell
docker compose exec app php artisan test
docker compose down
```

The Redis data volume survives `down`. Horizon is not configured yet.
