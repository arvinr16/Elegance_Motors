<?php

namespace App\Providers;

use App\Models\Alternative;
use App\Models\Criterion;
use App\Models\DssPeriod;
use App\Models\Evaluation;
use App\Models\Message;
use App\Services\TopsisService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\ServiceProvider;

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
        date_default_timezone_set(config('app.timezone', 'Asia/Jakarta'));
        Carbon::setLocale(config('app.locale', 'id'));

        // Bersihkan cache mitra resmi publik saat data SPK TOPSIS atau periode berubah
        $clearPartners = static fn () => TopsisService::clearPublicPartnersCache();
        DssPeriod::saved($clearPartners);
        DssPeriod::deleted($clearPartners);
        Alternative::saved($clearPartners);
        Alternative::deleted($clearPartners);
        Criterion::saved($clearPartners);
        Criterion::deleted($clearPartners);
        Evaluation::saved($clearPartners);
        Evaluation::deleted($clearPartners);

        // Bersihkan cache jumlah pesan belum dibaca saat ada perubahan pesan
        $clearUnread = static fn () => Cache::forget('admin_unread_messages_count');
        Message::saved($clearUnread);
        Message::deleted($clearUnread);
    }
}
