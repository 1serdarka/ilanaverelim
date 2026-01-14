<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BannerResource\Pages;
use App\Models\Banner;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BannerResource extends Resource
{
    protected static ?string $model = Banner::class;
    protected static ?string $navigationIcon = 'heroicon-o-photo';
    protected static ?string $navigationLabel = 'Bannerlar';
    protected static ?string $modelLabel = 'Banner';
    protected static ?string $pluralModelLabel = 'Bannerlar';
    protected static ?string $navigationGroup = 'Reklam Yönetimi';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Banner Bilgileri')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('Başlık')
                            ->required()
                            ->maxLength(255),
                        
                        Forms\Components\Textarea::make('description')
                            ->label('Açıklama')
                            ->rows(3)
                            ->columnSpanFull(),
                        
                        Forms\Components\FileUpload::make('image')
                            ->label('Banner Görseli')
                            ->image()
                            ->required()
                            ->disk('public')
                            ->directory('banners')
                            ->columnSpanFull(),
                        
                        Forms\Components\TextInput::make('link')
                            ->label('Link (Tıklanınca gidilecek URL)')
                            ->url()
                            ->maxLength(255),
                        
                        Forms\Components\Select::make('position')
                            ->label('Pozisyon')
                            ->options([
                                'home_top' => 'Ana Sayfa Üst',
                                'home_middle' => 'Ana Sayfa Orta',
                                'home_bottom' => 'Ana Sayfa Alt',
                                'listing_top' => 'Liste Sayfası Üst',
                                'listing_sidebar' => 'Liste Sayfası Kenar',
                            ])
                            ->required()
                            ->default('home_top'),
                        
                        Forms\Components\TextInput::make('order')
                            ->label('Sıralama')
                            ->numeric()
                            ->default(0)
                            ->required(),
                        
                        Forms\Components\Toggle::make('is_active')
                            ->label('Aktif')
                            ->default(true),
                    ])->columns(2),
                
                Forms\Components\Section::make('Tarih Aralığı')
                    ->schema([
                        Forms\Components\DatePicker::make('start_date')
                            ->label('Başlangıç Tarihi')
                            ->nullable(),
                        
                        Forms\Components\DatePicker::make('end_date')
                            ->label('Bitiş Tarihi')
                            ->nullable(),
                    ])->columns(2)
                    ->collapsible()
                    ->collapsed(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('Görsel')
                    ->disk('public')
                    ->circular()
                    ->size(50),
                
                Tables\Columns\TextColumn::make('title')
                    ->label('Başlık')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                
                Tables\Columns\TextColumn::make('position')
                    ->label('Pozisyon')
                    ->badge()
                    ->colors([
                        'primary' => 'home_top',
                        'success' => 'home_middle',
                        'warning' => 'home_bottom',
                        'info' => 'listing_top',
                        'gray' => 'listing_sidebar',
                    ])
                    ->formatStateUsing(fn (string $state): string => match($state) {
                        'home_top' => 'Ana Sayfa Üst',
                        'home_middle' => 'Ana Sayfa Orta',
                        'home_bottom' => 'Ana Sayfa Alt',
                        'listing_top' => 'Liste Üst',
                        'listing_sidebar' => 'Liste Kenar',
                        default => $state,
                    }),
                
                Tables\Columns\TextColumn::make('click_count')
                    ->label('Tıklama')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('view_count')
                    ->label('Görüntülenme')
                    ->sortable(),
                
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d.m.Y H:i')
                    ->label('Oluşturulma')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('position')
                    ->label('Pozisyon')
                    ->options([
                        'home_top' => 'Ana Sayfa Üst',
                        'home_middle' => 'Ana Sayfa Orta',
                        'home_bottom' => 'Ana Sayfa Alt',
                        'listing_top' => 'Liste Sayfası Üst',
                        'listing_sidebar' => 'Liste Sayfası Kenar',
                    ]),
                Tables\Filters\Filter::make('is_active')
                    ->label('Sadece Aktifler')
                    ->query(fn ($query) => $query->where('is_active', true)),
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
            'index' => Pages\ListBanners::route('/'),
            'create' => Pages\CreateBanner::route('/create'),
            'edit' => Pages\EditBanner::route('/{record}/edit'),
        ];
    }
}
