<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReviewResource\Pages;
use App\Models\Review;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ReviewResource extends Resource
{
    protected static ?string $model = Review::class;
    protected static ?string $navigationIcon = 'heroicon-o-star';
    protected static ?string $navigationLabel = 'Yorumlar';
    protected static ?string $modelLabel = 'Yorum';
    protected static ?string $pluralModelLabel = 'Yorumlar';
    protected static ?string $navigationGroup = 'İçerik Yönetimi';
    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Yorum Bilgileri')
                    ->schema([
                        Forms\Components\Select::make('listing_id')
                            ->label('İlan')
                            ->relationship('listing', 'title')
                            ->required()
                            ->searchable()
                            ->preload(),
                        
                        Forms\Components\Select::make('user_id')
                            ->label('Kullanıcı')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload()
                            ->nullable(),
                        
                        Forms\Components\TextInput::make('name')
                            ->label('İsim')
                            ->required()
                            ->maxLength(255),
                        
                        Forms\Components\TextInput::make('email')
                            ->label('E-posta')
                            ->email()
                            ->maxLength(255)
                            ->nullable(),
                        
                        Forms\Components\Select::make('rating')
                            ->label('Puan')
                            ->options([
                                1 => '1 Yıldız',
                                2 => '2 Yıldız',
                                3 => '3 Yıldız',
                                4 => '4 Yıldız',
                                5 => '5 Yıldız',
                            ])
                            ->required()
                            ->default(5),
                        
                        Forms\Components\Textarea::make('comment')
                            ->label('Yorum')
                            ->required()
                            ->rows(4)
                            ->columnSpanFull(),
                        
                        Forms\Components\Toggle::make('is_approved')
                            ->label('Onaylı')
                            ->default(false),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('listing.title')
                    ->label('İlan')
                    ->searchable()
                    ->sortable()
                    ->limit(30),
                
                Tables\Columns\TextColumn::make('name')
                    ->label('İsim')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                
                Tables\Columns\TextColumn::make('rating')
                    ->label('Puan')
                    ->badge()
                    ->colors([
                        'danger' => 1,
                        'warning' => 2,
                        'warning' => 3,
                        'success' => 4,
                        'success' => 5,
                    ])
                    ->formatStateUsing(fn (int $state): string => $state . ' Yıldız')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('comment')
                    ->label('Yorum')
                    ->limit(50)
                    ->wrap(),
                
                Tables\Columns\IconColumn::make('is_approved')
                    ->label('Onaylı')
                    ->boolean()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d.m.Y H:i')
                    ->label('Tarih')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('is_approved')
                    ->label('Onay Durumu')
                    ->options([
                        true => 'Onaylı',
                        false => 'Onaysız',
                    ]),
                Tables\Filters\SelectFilter::make('rating')
                    ->label('Puan')
                    ->options([
                        1 => '1 Yıldız',
                        2 => '2 Yıldız',
                        3 => '3 Yıldız',
                        4 => '4 Yıldız',
                        5 => '5 Yıldız',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\Action::make('approve')
                    ->label('Onayla')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(function (Review $record) {
                        $record->update(['is_approved' => true]);
                    })
                    ->visible(fn (Review $record) => !$record->is_approved),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\BulkAction::make('approve')
                        ->label('Seçilenleri Onayla')
                        ->icon('heroicon-o-check')
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(function ($records) {
                            $records->each->update(['is_approved' => true]);
                        }),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListReviews::route('/'),
            'create' => Pages\CreateReview::route('/create'),
            'edit' => Pages\EditReview::route('/{record}/edit'),
        ];
    }
}
