<?php

namespace App\Filament\Resources\CounterSchedules\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CounterScheduleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('counter_id')
                    ->relationship('counter', 'name')
                    ->required(),
                DatePicker::make('date')
                    ->required(),
                Toggle::make('is_open')
                    ->required(),
                TextInput::make('max_quota')
                    ->required()
                    ->numeric(),
            ]);
    }
}
