<?php 

namespace Bbtshivam\InrHelper;

use Illuminate\Support\ServiceProvider;

class InrHelperServiceProvider extends ServiceProvider 
{
    public function register()
    {
        require_once __DIR__ . '/helpers.php';
    }
    public function boot() {}
}