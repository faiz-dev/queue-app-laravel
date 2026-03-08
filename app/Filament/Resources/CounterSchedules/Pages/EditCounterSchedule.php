<?php

namespace App\Filament\Resources\CounterSchedules\Pages;

use App\Filament\Resources\CounterSchedules\CounterScheduleResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCounterSchedule extends EditRecord
{
    protected static string $resource = CounterScheduleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
