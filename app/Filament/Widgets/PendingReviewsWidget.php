<?php

namespace App\Filament\Widgets;

use App\Models\Review;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class PendingReviewsWidget extends BaseWidget
{
    protected static ?int $sort = 3;
    
    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Review::query()->where('is_approved', false)->latest()->limit(5)
            )
            ->columns([
                Tables\Columns\TextColumn::make('listing.title')
                    ->label('İlan')
                    ->searchable()
                    ->limit(30)
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('name')
                    ->label('Yorum Yapan')
                    ->searchable(),
                Tables\Columns\TextColumn::make('rating')
                    ->label('Puan')
                    ->badge()
                    ->color(fn (int $state): string => match ($state) {
                        1 => 'danger',
                        2 => 'warning',
                        3 => 'info',
                        4 => 'primary',
                        5 => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (int $state): string => $state . ' ⭐'),
                Tables\Columns\TextColumn::make('comment')
                    ->label('Yorum')
                    ->limit(50)
                    ->tooltip(fn ($record) => $record->comment),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tarih')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),
            ])
            ->actions([
                Tables\Actions\Action::make('approve')
                    ->label('Onayla')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(fn (Review $record) => $record->update(['is_approved' => true])),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
