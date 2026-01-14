<?php

namespace App\Filament\Resources;

use App\Filament\Resources\IncomeResource\Pages;
use App\Models\Income;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class IncomeResource extends Resource
{
    protected static ?string $model = Income::class;
    protected static ?string $navigationIcon = 'heroicon-o-arrow-trending-up';
    protected static ?string $navigationLabel = 'Gelirler';
    protected static ?string $modelLabel = 'Gelir';
    protected static ?string $pluralModelLabel = 'Gelirler';
    protected static ?string $navigationGroup = 'Muhasebe';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Gelir Bilgileri')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('Başlık')
                            ->required()
                            ->maxLength(255),
                        
                        Forms\Components\Textarea::make('description')
                            ->label('Açıklama')
                            ->rows(3)
                            ->columnSpanFull(),
                        
                        Forms\Components\TextInput::make('amount')
                            ->label('Tutar')
                            ->numeric()
                            ->prefix('₺')
                            ->required()
                            ->default(0),
                        
                        Forms\Components\DatePicker::make('date')
                            ->label('Tarih')
                            ->required()
                            ->default(now())
                            ->displayFormat('d.m.Y'),
                        
                        Forms\Components\Select::make('category')
                            ->label('Kategori')
                            ->options([
                                'Paket Satışı' => 'Paket Satışı',
                                'Vitrin İlanı' => 'Vitrin İlanı',
                                'Reklam' => 'Reklam',
                                'Diğer' => 'Diğer',
                            ])
                            ->searchable(),
                        
                        Forms\Components\Select::make('payment_method')
                            ->label('Ödeme Yöntemi')
                            ->options([
                                'Nakit' => 'Nakit',
                                'Kredi Kartı' => 'Kredi Kartı',
                                'Banka Transferi' => 'Banka Transferi',
                                'Çek' => 'Çek',
                                'Diğer' => 'Diğer',
                            ])
                            ->searchable(),
                        
                        Forms\Components\TextInput::make('reference_number')
                            ->label('Referans No')
                            ->maxLength(255),
                    ])->columns(2),
                
                Forms\Components\Section::make('İlişkiler')
                    ->schema([
                        Forms\Components\Select::make('user_id')
                            ->label('Kullanıcı')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload(),
                        
                        Forms\Components\Select::make('listing_id')
                            ->label('İlan')
                            ->relationship('listing', 'title')
                            ->searchable()
                            ->preload(),
                    ])->columns(2)
                    ->collapsible()
                    ->collapsed(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Başlık')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                
                Tables\Columns\TextColumn::make('amount')
                    ->label('Tutar')
                    ->money('TRY')
                    ->sortable()
                    ->color('success'),
                
                Tables\Columns\TextColumn::make('date')
                    ->label('Tarih')
                    ->date('d.m.Y')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('category')
                    ->label('Kategori')
                    ->badge()
                    ->color('info'),
                
                Tables\Columns\TextColumn::make('payment_method')
                    ->label('Ödeme Yöntemi')
                    ->toggleable(),
                
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Kullanıcı')
                    ->toggleable(),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d.m.Y H:i')
                    ->label('Oluşturulma')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')
                    ->label('Kategori')
                    ->options([
                        'Paket Satışı' => 'Paket Satışı',
                        'Vitrin İlanı' => 'Vitrin İlanı',
                        'Reklam' => 'Reklam',
                        'Diğer' => 'Diğer',
                    ]),
                Tables\Filters\Filter::make('date')
                    ->form([
                        Forms\Components\DatePicker::make('created_from')
                            ->label('Başlangıç Tarihi'),
                        Forms\Components\DatePicker::make('created_until')
                            ->label('Bitiş Tarihi'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when(
                                $data['created_from'],
                                fn ($query, $date) => $query->whereDate('date', '>=', $date),
                            )
                            ->when(
                                $data['created_until'],
                                fn ($query, $date) => $query->whereDate('date', '<=', $date),
                            );
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('date', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListIncomes::route('/'),
            'create' => Pages\CreateIncome::route('/create'),
            'edit' => Pages\EditIncome::route('/{record}/edit'),
        ];
    }
}
