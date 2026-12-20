<?php

namespace App\Providers;

use App\Services\Analytics\GeoResolver;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Open the GeoIP .mmdb reader at most once per request.
        $this->app->singleton(GeoResolver::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Hosts behind a TLS-terminating proxy may reach PHP over HTTP.
        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        // Keep indexed string columns within the 767-byte limit of older
        // shared-hosting MySQL (5.7 / utf8mb4). Critical for portability.
        Schema::defaultStringLength(191);

        // Surface lazy-loading / mass-assignment mistakes during development.
        Model::shouldBeStrict($this->app->isLocal());

        // @lfdate($date) prints a date in the operator's chosen format + timezone.
        Blade::directive('lfdate', fn ($expr) => "<?php echo \App\Support\Dates::format($expr); ?>");
    }
}
