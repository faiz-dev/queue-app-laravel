<?php

namespace App\Filament\Resources\CounterSchedules;

use App\Filament\Resources\CounterSchedules\Pages\CreateCounterSchedule;
use App\Filament\Resources\CounterSchedules\Pages\EditCounterSchedule;
use App\Filament\Resources\CounterSchedules\Pages\ListCounterSchedules;
use App\Filament\Resources\CounterSchedules\Schemas\CounterScheduleForm;
use App\Filament\Resources\CounterSchedules\Tables\CounterSchedulesTable;
use App\Models\CounterSchedule;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CounterScheduleResource extends Resource
{
    protected static ?string $model = CounterSchedule::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return CounterScheduleForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CounterSchedulesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCounterSchedules::route('/'),
            'create' => CreateCounterSchedule::route('/create'),
            'edit' => EditCounterSchedule::route('/{record}/edit'),
        ];
    }
}
