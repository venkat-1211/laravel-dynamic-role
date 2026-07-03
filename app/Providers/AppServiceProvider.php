<?php

namespace App\Providers;

use App\Repositories\AgencyRepository;
use App\Repositories\BusinessLogicRepository;
use App\Repositories\ClientRepository;
use App\Repositories\Interfaces\AgencyRepositoryInterface;
use App\Repositories\Interfaces\BusinessLogicRepositoryInterface;
use App\Repositories\Interfaces\ClientRepositoryInterface;
use App\Repositories\Interfaces\LocationRepositoryInterface;
use App\Repositories\Interfaces\RoleRepositoryInterface;
use App\Repositories\Interfaces\SiteRepositoryInterface;
use App\Repositories\LocationRepository;
use App\Repositories\RoleRepository;
use App\Repositories\SiteRepository;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(AgencyRepositoryInterface::class, AgencyRepository::class);
        $this->app->bind(BusinessLogicRepositoryInterface::class, BusinessLogicRepository::class);
        $this->app->bind(LocationRepositoryInterface::class, LocationRepository::class);
        $this->app->bind(ClientRepositoryInterface::class, ClientRepository::class);
        $this->app->bind(RoleRepositoryInterface::class, RoleRepository::class);
        $this->app->bind(SiteRepositoryInterface::class, SiteRepository::class);

        Blade::directive('formatDate', function ($expression) {
            return "<?php echo date('d M Y, h:i A', strtotime($expression)); ?>";
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
