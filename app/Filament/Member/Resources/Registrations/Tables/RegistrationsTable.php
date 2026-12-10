<?php

namespace App\Filament\Member\Resources\Registrations\Tables;

use App\Models\Registration;
use App\States\Registration\Attended;
use App\States\Registration\Cancelled;
use App\States\Registration\Confirmed;
use App\States\Registration\Waitlisted;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class RegistrationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query
                ->join('events', 'events.id', '=', 'registrations.event_id')
                ->select('registrations.*')
                ->orderBy('events.starts_at'))
            ->columns([
                TextColumn::make('event.title')
                    ->label('Event')
                    ->description(fn (Registration $record): ?string => $record->event->location?->name),
                TextColumn::make('event.starts_at')
                    ->label('When')
                    ->dateTime('D, M j · g:i A'),
                TextColumn::make('state')
                    ->badge()
                    ->formatStateUsing(fn ($state): string => $state->label())
                    ->color(fn ($state): string => match ($state::class) {
                        Confirmed::class, Attended::class => 'success',
                        Waitlisted::class => 'warning',
                        default => 'gray',
                    }),
            ])
            ->filters([
                Filter::make('upcoming')
                    ->query(fn (Builder $query) => $query->where('events.starts_at', '>=', now()))
                    ->default(),
            ])
            ->recordActions([
                Action::make('view')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn (Registration $record): string => route('events.show', $record->event)),
                Action::make('cancel')
                    ->icon('heroicon-o-x-mark')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn (Registration $record): bool => $record->state->canTransitionTo(Cancelled::class) && $record->event->starts_at->isFuture())
                    ->action(fn (Registration $record) => $record->cancel()),
            ])
            ->emptyStateHeading('No registrations yet')
            ->emptyStateDescription('Find something to sign up for on the events page.');
    }
}
