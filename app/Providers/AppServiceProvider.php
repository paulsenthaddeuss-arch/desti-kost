<?php

namespace App\Providers;

use App\Models\Kos;
use App\Models\Payment;
use App\Models\Rental;
use App\Models\Room;
use App\Models\RoomApplication;
use App\Policies\KosPolicy;
use App\Policies\PaymentPolicy;
use App\Policies\RentalPolicy;
use App\Policies\RoomApplicationPolicy;
use App\Policies\RoomPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        Gate::policy(Kos::class, KosPolicy::class);
        Gate::policy(Room::class, RoomPolicy::class);
        Gate::policy(RoomApplication::class, RoomApplicationPolicy::class);
        Gate::policy(Payment::class, PaymentPolicy::class);
        Gate::policy(Rental::class, RentalPolicy::class);
    }
}
