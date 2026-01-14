<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PackageResource\Pages;
use App\Models\Package;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class PackageResource extends Resource
{
    protected static ?string $model = Package::class;
    protected static ?string $navigationIcon = 'heroicon-o-currency-dollar';
    protected static ?string $navigationLabel = 'Paketler';
    protected static ?string $modelLabel = 'Paket';
    protected static ?string $pluralModelLabel = 'Paketler';
    protected static ?string $navigationGroup = 'Sistem Ayarları';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Paket Bilgileri')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Paket Adı')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Forms\Set $set, ?string $state) => $set('slug', Str::slug($state))),
                        
                        Forms\Components\TextInput::make('slug')
                            ->label('URL (Otomatik)')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        
                        Forms\Components\Textarea::make('description')
                            ->label('Açıklama')
                            ->rows(3)
                            ->columnSpanFull(),
                        
                        Forms\Components\TextInput::make('price')
                            ->label('Fiyat')
                            ->numeric()
                            ->prefix('₺')
                            ->default(0)
                            ->required(),
                        
                        Forms\Components\Select::make('period')
                            ->label('Dönem')
                            ->options([
                                'Süresiz' => 'Süresiz',
                                'Aylık' => 'Aylık',
                                'Yıllık' => 'Yıllık',
                            ])
                            ->default('Aylık')
                            ->required(),
                        
                        Forms\Components\TextInput::make('order')
                            ->label('Sıralama')
                            ->numeric()
                            ->default(0)
                            ->required(),
                    ])->columns(2),
                
                Forms\Components\Section::make('Paket Özellikleri')
                    ->schema([
                        Forms\Components\TextInput::make('listing_limit')
                            ->label('İlan Limiti')
                            ->numeric()
                            ->default(1)
                            ->helperText('0 = Sınırsız')
                            ->required(),
                        
                        Forms\Components\Toggle::make('is_featured')
                            ->label('Vitrin İlanı Hakkı Var')
                            ->default(false),
                        
                        Forms\Components\TextInput::make('featured_count')
                            ->label('Vitrin İlanı Sayısı')
                            ->numeric()
                            ->default(0)
                            ->visible(fn (Forms\Get $get) => $get('is_featured'))
                            ->required(),
                        
                        Forms\Components\TagsInput::make('features')
                            ->label('Özellikler')
                            ->placeholder('Özellik ekle (Enter)')
                            ->helperText('Örn: Öncelikli Listeleme, Özel Logo, Detaylı İstatistikler')
                            ->columnSpanFull(),
                    ]),
                
                Forms\Components\Section::make('Durum')
                    ->schema([
                        Forms\Components\Toggle::make('is_active')
                            ->label('Aktif')
                            ->default(true),
                        
                        Forms\Components\Toggle::make('is_popular')
                            ->label('Popüler Paket')
                            ->default(false)
                            ->helperText('"Popüler" badge\'i gösterilir'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('order')
                    ->label('Sıra')
                    ->numeric()
                    ->sortable()
                    ->width('60px'),
                
                Tables\Columns\TextColumn::make('name')
                    ->label('Paket Adı')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                
                Tables\Columns\TextColumn::make('price')
                    ->label('Fiyat')
                    ->money('TRY')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('period')
                    ->label('Dönem')
                    ->badge()
                    ->color('info'),
                
                Tables\Columns\TextColumn::make('listing_limit')
                    ->label('İlan Limiti')
                    ->formatStateUsing(fn ($state) => $state == 0 ? 'Sınırsız' : $state)
                    ->sortable(),
                
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Durum')
                    ->boolean()
                    ->sortable(),
                
                Tables\Columns\IconColumn::make('is_popular')
                    ->label('Popüler')
                    ->boolean()
                    ->sortable()
                    ->toggleable(),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d.m.Y H:i')
                    ->label('Oluşturulma')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('is_active')
                    ->label('Durum')
                    ->options([
                        1 => 'Aktif',
                        0 => 'Pasif',
                    ]),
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
            ->defaultSort('order', 'asc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPackages::route('/'),
            'create' => Pages\CreatePackage::route('/create'),
            'edit' => Pages\EditPackage::route('/{record}/edit'),
        ];
    }
}
