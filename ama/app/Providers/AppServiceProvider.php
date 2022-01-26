<?php

namespace App\Providers;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use PhpOffice\PhpSpreadsheet\Chart\Layout;
use App\Models\Status;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //
        View::composer('admin.layout.sidebar', function($view){
            $status = new Status();
            $menu=$status->getMenu('INS');
            $view->with('menuIns',$menu);
        });
        View::share('admin', 'layout');
    }
}
