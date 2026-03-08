<?php

namespace App\Filament\Resources\Queues\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Actions\Action;

class QueuesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->searchable(),
                TextColumn::make('counter.name')
                    ->searchable(),
                TextColumn::make('queue_number')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('appointment_date')
                    ->date()
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'waiting' => 'warning',
                        'calling' => 'success',
                        'finished' => 'gray',
                        'skipped' => 'danger',
                        default => 'primary',
                    })
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('queue_number', 'asc')
            ->modifyQueryUsing(fn(\Illuminate\Database\Eloquent\Builder $query) => $query->orderBy('appointment_date', 'desc'))
            ->filters([
                \Filament\Tables\Filters\SelectFilter::make('counter_id')
                    ->relationship('counter', 'name'),
                \Filament\Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'waiting' => 'Waiting',
                        'calling' => 'Calling',
                        'finished' => 'Finished',
                        'skipped' => 'Skipped',
                    ]),
            ])
            ->recordActions([
                Action::make('call')
                    ->label('Call')
                    ->button()
                    ->color('success')
                    ->icon('heroicon-o-speaker-wave')
                    ->visible(fn(\App\Models\Queue $record) => $record->status === 'waiting')
                    ->action(function (\App\Models\Queue $record) {
                        \App\Models\Queue::where('counter_id', $record->counter_id)
                            ->where('status', 'calling')
                            ->update(['status' => 'finished']);

                        $record->update(['status' => 'calling']);
                    }),
                Action::make('skip')
                    ->label('Skip')
                    ->button()
                    ->color('danger')
                    ->visible(fn(\App\Models\Queue $record) => $record->status === 'calling')
                    ->action(fn(\App\Models\Queue $record) => $record->update(['status' => 'skipped'])),
                Action::make('finish')
                    ->label('Finish')
                    ->button()
                    ->color('gray')
                    ->visible(fn(\App\Models\Queue $record) => $record->status === 'calling')
                    ->action(fn(\App\Models\Queue $record) => $record->update(['status' => 'finished'])),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
