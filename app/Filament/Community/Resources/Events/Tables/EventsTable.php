<?php

namespace App\Filament\Community\Resources\Events\Tables;

use App\Enums\EventCategory;
use App\States\Registration\Attended;
use App\States\Registration\Confirmed;
use App\States\Registration\Waitlisted;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class EventsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->withCount([
                'registrations as seats_taken' => fn (Builder $query) => $query->whereState('state', [Confirmed::class, Attended::class]),
                'registrations as waitlisted' => fn (Builder $query) => $query->whereState('state', Waitlisted::class),
            ]))
            ->defaultSort('starts_at', 'desc')
            ->columns([
                TextColumn::make('title')
                    ->searchable()
                    ->description(fn ($record): ?string => $record->location?->name),
                TextColumn::make('category')
                    ->badge(),
                TextColumn::make('starts_at')
                    ->dateTime('M j, Y g:i A')
                    ->sortable(),
                TextColumn::make('seats_taken')
                    ->label('Seats')
                    ->formatStateUsing(fn ($state, $record): string => $record->capacity ? "{$state} / {$record->capacity}" : (string) $state),
                TextColumn::make('waitlisted')
                    ->badge()
                    ->color('warning')
                    ->toggleable(),
                TextColumn::make('price_cents')
                    ->label('Price')
                    ->money('USD', divideBy: 100),
                IconColumn::make('members_only')
                    ->boolean()
                    ->toggleable(),
                TextColumn::make('published_at')
                    ->label('Published')
                    ->dateTime('M j, Y')
                    ->placeholder('Draft')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->options(EventCategory::class),
                Filter::make('upcoming')
                    ->query(fn (Builder $query) => $query->where('starts_at', '>=', now()))
                    ->default(),
            ])
            ->recordActions([
                Action::make('view')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn ($record): string => route('events.show', $record))
                    ->openUrlInNewTab()
                    ->visible(fn ($record): bool => (bool) $record->published_at),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
