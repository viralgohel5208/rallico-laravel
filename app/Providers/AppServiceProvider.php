<?php

namespace App\Providers; 

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use App\Models\Settings;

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
        View::composer('*', function ($view) {
            $settingsData = Settings::getAll();

            $globalSettings = array();
            foreach ($settingsData as $key => $value) {
                 $globalSettings[$value->key] = $value->value;
            }


            $infoDeskCategories = array(
                "about" => "About Rallico HD Metal Prints",
                "format" => "Print Format & Sizes",
                "member" => "Pro Membership",
                "hanging" => "Hanging Instructions",
                "clean" => "How to clean",
                "shipping" => "Shipping and Delivery",
                "returns" => "Returns & Refunds",
                "terms" => "Terms & Conditions",
                "privacy" => "Privacy Policy",
                );

            $view->with(compact('globalSettings','infoDeskCategories'));
        });

         
    }
}
