<?php

namespace App\Filament\Resources\CounterSchedules\Pages;

use App\Filament\Resources\CounterSchedules\CounterScheduleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCounterSchedules extends ListRecords
{
    protected static string $resource = CounterScheduleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
