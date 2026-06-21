<?php

namespace App\Jobs\Middleware;

use Illuminate\Contracts\Redis\LimiterTimeoutException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;


class RateLimiterForEdis
{
    /**
     * Process the queued job.
     *
     * @param mixed $job
     * @param callable $next
     * @return void
     * @throws LimiterTimeoutException
     */
    public function handle(mixed $job, callable $next): void
    {
        $block = (int)config('edis.rate_limiter.block', 0);
        $allow = (int)config('edis.rate_limiter.allow', 1);
        $every = (int)config('edis.rate_limiter.every', 30);

        Redis::throttle('edis')
            ->block(0)->allow($allow)->every($every)
            ->then(function () use ($job, $next) {
                Log::info("executed job at " . now());
                $next($job);
            }, function () use ($job, $block) {
                // Could not obtain lock...
                $job->release($block);
            });

    }
}
