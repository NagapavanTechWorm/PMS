<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\User;
use App\Models\Project;
use App\Models\Task;
use App\Models\Category;
use App\Models\Client;

class SystemOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 0;
    protected function getStats(): array
    {
        return [
              Stat::make('Total Users', User::count()),
              Stat::make('Total Projects', Project::count()),
              Stat::make('Total Clients', Client::count()),
              Stat::make('Total Tasks', Task::count()),
              Stat::make('Total Categories', Category::count()),
        ];
    }
}
