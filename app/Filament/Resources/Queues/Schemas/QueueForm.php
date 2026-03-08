<?php

namespace App\Filament\Resources\Queues\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class QueueForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'name'),
                Select::make('counter_id')
                    ->relationship('counter', 'name')
                    ->required(),
                TextInput::make('queue_number')
                    ->required()
                    ->numeric(),
                DatePicker::make('appointment_date')
                    ->required(),
                TextInput::make('status')
                    ->required()
                    ->default('waiting'),
            ]);
    }
}
