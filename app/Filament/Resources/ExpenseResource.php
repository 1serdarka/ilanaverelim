<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ExpenseResource\Pages;
use App\Models\Expense;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ExpenseResource extends Resource
{
    protected static ?string $model = Expense::class;
    protected static ?string $navigationIcon = 'heroicon-o-arrow-trending-down';
    protected static ?string $navigationLabel = 'Giderler';
    protected static ?string $modelLabel = 'Gider';
    protected static ?string $pluralModelLabel = 'Giderler';
    protected static ?string $navigationGroup = 'Muhasebe';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Gider Bilgileri')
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
                                'Sunucu' => 'Sunucu',
                                'Domain' => 'Domain',
                                'Reklam' => 'Reklam',
                                'Yazılım' => 'Yazılım',
                                'Personel' => 'Personel',
                                'Ofis' => 'Ofis',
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
                        
                        Forms\Components\TextInput::make('vendor')
                            ->label('Satıcı/Tedarikçi')
                            ->maxLength(255),
                        
                        Forms\Components\TextInput::make('reference_number')
                            ->label('Referans No')
                            ->maxLength(255),
                    ])->columns(2),
                
                Forms\Components\Section::make('İlişki')
                    ->schema([
                        Forms\Components\Select::make('user_id')
                            ->label('Kullanıcı')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload(),
                    ])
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
                    ->color('danger'),
                
                Tables\Columns\TextColumn::make('date')
                    ->label('Tarih')
                    ->date('d.m.Y')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('category')
                    ->label('Kategori')
                    ->badge()
                    ->color('warning'),
                
                Tables\Columns\TextColumn::make('vendor')
                    ->label('Satıcı')
                    ->toggleable(),
                
                Tables\Columns\TextColumn::make('payment_method')
                    ->label('Ödeme Yöntemi')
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
                        'Sunucu' => 'Sunucu',
                        'Domain' => 'Domain',
                        'Reklam' => 'Reklam',
                        'Yazılım' => 'Yazılım',
                        'Personel' => 'Personel',
                        'Ofis' => 'Ofis',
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
            'index' => Pages\ListExpenses::route('/'),
            'create' => Pages\CreateExpense::route('/create'),
            'edit' => Pages\EditExpense::route('/{record}/edit'),
        ];
    }
}
