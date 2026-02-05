<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Validator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //


        //    Validator::extend('excel_file', function ($attribute, $value, $parameters, $validator) {
        //     $allowedExtensions = ['xlsx', 'xls', 'csv'];
        //     $extension = strtolower($value->getClientOriginalExtension());
        //     return in_array($extension, $allowedExtensions);
        // });

        // Validator::replacer('excel_file', function ($message, $attribute, $rule, $parameters) {
        //     return "File phải có định dạng: xlsx, xls, csv";
        // });
    }
}
