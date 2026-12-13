<?php

declare(strict_types=1);

namespace KrnlLV;

use Illuminate\Support\ServiceProvider;

final class KrnlLVServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(KernelRegistry::class, static fn (): KernelRegistry => new KernelRegistry());
    }

    public function boot(): void
    {
    }
}
