<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\ThongBao;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //bind: tạo mới mỗi lần
        $this->app->bind('ThongBaoBind', function(){
            return new ThongBao();
        });

        //singleton: tạo 1 lần duy nhất
        $this->app->singleton('ThongBaoSingleton', function(){
            return new ThongBao();
        });

        //instance: sử dụng instance đã có
        $this->app->instance('ThongBaoInstance', new ThongBao());

    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //share dữ liệu, cấu hình view,...
    }
}
