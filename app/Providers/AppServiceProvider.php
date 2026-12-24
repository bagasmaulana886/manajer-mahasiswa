<?php

namespace App\Providers;

use App\Database\VerifiedMySqlConnector;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        if ($this->app->environment('production')) {
            $this->app->bind('db.connector.mysql', VerifiedMySqlConnector::class);
        }
    }
}
