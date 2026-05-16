<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use App\Models\Kos;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Card;

class StatsOverviewWidget extends BaseWidget
{
    protected function getCards(): array
    {
        return [
            Card::make('Total Kos', Kos::count())
                ->description('Jumlah kos aktif'),
            Card::make('Total Booking', Booking::count())
                ->description('Pesanan yang masuk'),
            Card::make('Pengguna Terdaftar', User::count())
                ->description('Jumlah pengguna'),
        ];
    }
}
