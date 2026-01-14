<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ListingResource\Pages;
use App\Models\Listing;
use App\Models\City;
use App\Models\District;
use App\Models\Neighborhood;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ListingResource extends Resource
{
    protected static ?string $model = Listing::class;
    protected static ?string $navigationIcon = 'heroicon-o-building-storefront';
    protected static ?string $navigationLabel = 'İlanlar';
    protected static ?string $modelLabel = 'İlan';
    protected static ?string $pluralModelLabel = 'İlanlar';
    protected static ?string $navigationGroup = 'İçerik Yönetimi';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // SOL SÜTUN
                Forms\Components\Group::make()
                    ->schema([
                        Forms\Components\Section::make('Kurumsal Kimlik')
                            ->schema([
                                Forms\Components\TextInput::make('title')
                                    ->label('Firma Adı')
                                    ->required()
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state))),

                                Forms\Components\TextInput::make('slug')
                                    ->label('URL (Otomatik)')
                                    ->required()
                                    ->unique(ignoreRecord: true),

                                Forms\Components\Select::make('category_id')
                                    ->label('Kategori')
                                    ->relationship('category', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->required(),
                            ]),

                        Forms\Components\Section::make('Açıklama & SEO')
                            ->schema([
                                Forms\Components\RichEditor::make('description')->label('Detaylı Açıklama')->columnSpanFull(),
                                Forms\Components\TextInput::make('seo_title')->label('SEO Başlığı')->placeholder('Otomatik dolacaktır...')->maxLength(255),
                                Forms\Components\Textarea::make('seo_description')->label('SEO Açıklaması')->rows(2)->maxLength(160)->helperText('Maksimum 160 karakter'),
                                Forms\Components\TextInput::make('seo_keywords')->label('SEO Anahtar Kelimeler')->placeholder('virgülle ayrılmış')->helperText('Örn: firma, hizmet, şehir'),
                            ]),

                        Forms\Components\Section::make('Medya Galerisi')
                            ->schema([
                                Forms\Components\FileUpload::make('gallery')
                                    ->label('Galeri Resimleri')
                                    ->multiple()
                                    ->reorderable()
                                    ->directory('listings/gallery')
                                    ->image()
                                    ->disk('public')
                                    ->visibility('public')
                                    ->columnSpanFull(),
                            ]),
                    ])->columnSpan(2),

                // SAĞ SÜTUN
                Forms\Components\Group::make()
                    ->schema([
                        Forms\Components\Section::make('Logo & Kapak')
                            ->schema([
                                Forms\Components\FileUpload::make('logo')
                                    ->image()
                                    ->directory('listings/logos')
                                    ->label('Logo')
                                    ->disk('public')
                                    ->visibility('public'),
                                Forms\Components\FileUpload::make('image')
                                    ->image()
                                    ->directory('listings/covers')
                                    ->label('Kapak Resmi')
                                    ->disk('public')
                                    ->visibility('public'),
                            ]),

                        Forms\Components\Section::make('Akıllı Konum')
                            ->schema([
                                // 1. Şehir Seçimi
                                Forms\Components\Select::make('city_id')
                                    ->label('Şehir')
                                    ->options(City::all()->pluck('name', 'id'))
                                    ->searchable()
                                    ->live()
                                    ->afterStateUpdated(function (Set $set) {
                                        $set('district_id', null);
                                        $set('neighborhood_id', null);
                                    })
                                    ->required(),

                                // 2. İlçe Seçimi (Şehre Göre)
                                Forms\Components\Select::make('district_id')
                                    ->label('İlçe')
                                    ->options(function (Get $get) {
                                        $cityId = $get('city_id');
                                        if (!$cityId) return [];
                                        return District::where('city_id', $cityId)->pluck('name', 'id');
                                    })
                                    ->searchable()
                                    ->live()
                                    ->afterStateUpdated(fn (Set $set) => $set('neighborhood_id', null))
                                    ->required(),

                                // 3. Mahalle Seçimi (İlçeye Göre)
                                Forms\Components\Select::make('neighborhood_id')
                                    ->label('Mahalle')
                                    ->options(function (Get $get) {
                                        $districtId = $get('district_id');
                                        if (!$districtId) return [];
                                        return Neighborhood::where('district_id', $districtId)->pluck('name', 'id');
                                    })
                                    ->searchable()
                                    ->required(),
                                
                                Forms\Components\Textarea::make('address_text')->label('Açık Adres')->rows(2),
                            ]),

                        Forms\Components\Section::make('İletişim')
                            ->schema([
                                Forms\Components\TextInput::make('phone')->tel()->label('Telefon'),
                                Forms\Components\TextInput::make('whatsapp')->label('WhatsApp'),
                                Forms\Components\TextInput::make('email')->email()->label('E-Posta'),
                                Forms\Components\TextInput::make('website')->url()->label('Web Sitesi'),
                            ]),
                        
                        Forms\Components\Section::make('Sosyal Medya')
                            ->schema([
                                Forms\Components\TextInput::make('instagram')->url()->label('Instagram'),
                                Forms\Components\TextInput::make('facebook')->url()->label('Facebook'),
                                Forms\Components\TextInput::make('twitter')->url()->label('Twitter'),
                                Forms\Components\TextInput::make('linkedin')->url()->label('LinkedIn'),
                                Forms\Components\TextInput::make('youtube')->url()->label('YouTube'),
                            ])->collapsible(),
                        
                        Forms\Components\Section::make('Çalışma Saatleri')
                            ->schema([
                                Forms\Components\Repeater::make('working_hours')
                                    ->label('Çalışma Saatleri')
                                    ->schema([
                                        Forms\Components\Select::make('day')
                                            ->label('Gün')
                                            ->options([
                                                'Pazartesi' => 'Pazartesi',
                                                'Salı' => 'Salı',
                                                'Çarşamba' => 'Çarşamba',
                                                'Perşembe' => 'Perşembe',
                                                'Cuma' => 'Cuma',
                                                'Cumartesi' => 'Cumartesi',
                                                'Pazar' => 'Pazar',
                                            ])
                                            ->required(),
                                        Forms\Components\TextInput::make('open')
                                            ->label('Açılış Saati')
                                            ->placeholder('09:00')
                                            ->required(),
                                        Forms\Components\TextInput::make('close')
                                            ->label('Kapanış Saati')
                                            ->placeholder('18:00')
                                            ->required(),
                                        Forms\Components\Toggle::make('closed')
                                            ->label('Kapalı')
                                            ->default(false),
                                    ])
                                    ->defaultItems(7)
                                    ->columns(4)
                                    ->collapsible(),
                            ])
                            ->collapsible()
                            ->collapsed(),
                        
                        Forms\Components\Section::make('Ödeme Yöntemleri')
                            ->schema([
                                Forms\Components\Toggle::make('payment_cash')
                                    ->label('Nakit Ödeme Kabul Ediliyor')
                                    ->default(true),
                                Forms\Components\Toggle::make('payment_credit_card')
                                    ->label('Kredi Kartı Kabul Ediliyor')
                                    ->default(false),
                            ])
                            ->collapsible()
                            ->collapsed(),
                        
                        Forms\Components\Section::make('Detaylar')
                            ->schema([
                                Forms\Components\TagsInput::make('services')
                                    ->label('Hizmetler')
                                    ->placeholder('Hizmet adı ekle ve Enter\'a bas')
                                    ->helperText('Örn: Web Tasarım, SEO, Dijital Pazarlama')
                                    ->columnSpanFull(),
                                
                                Forms\Components\Textarea::make('map_code')
                                    ->label('Google Harita Kodu (Iframe)')
                                    ->rows(3)
                                    ->helperText('Google Maps embed kodunu buraya yapıştırın')
                                    ->columnSpanFull(),
                                
                                Forms\Components\TextInput::make('video_url')
                                    ->url()
                                    ->label('YouTube Video URL')
                                    ->helperText('YouTube video linkini buraya yapıştırın'),
                            ])
                            ->collapsible()
                            ->collapsed(),
                        
                        Forms\Components\Section::make('Durum')
                            ->schema([
                                Forms\Components\Select::make('user_id')
                                    ->label('Kullanıcı')
                                    ->relationship('user', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->nullable(),
                                Forms\Components\Toggle::make('status')->label('Yayında')->default(true),
                                Forms\Components\Toggle::make('is_featured')->label('Vitrine Çıkar'),
                            ]),
                    ])->columnSpan(1),
            ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('logo')
                    ->circular()
                    ->label('Logo')
                    ->disk('public')
                    ->defaultImageUrl(asset('images/placeholder.png'))
                    ->visibility('public'),
                
                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->label('Firma Adı')
                    ->limit(30)
                    ->weight('bold'),
                
                Tables\Columns\TextColumn::make('category.name')
                    ->label('Kategori')
                    ->sortable()
                    ->badge()
                    ->color('info'),
                
                Tables\Columns\TextColumn::make('city.name')
                    ->label('Şehir')
                    ->sortable()
                    ->toggleable(),
                
                Tables\Columns\TextColumn::make('district.name')
                    ->label('İlçe')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                
                Tables\Columns\IconColumn::make('status')
                    ->boolean()
                    ->label('Durum')
                    ->sortable()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),
                
                Tables\Columns\IconColumn::make('is_featured')
                    ->boolean()
                    ->label('Vitrin')
                    ->sortable()
                    ->toggleable(),
                
                Tables\Columns\TextColumn::make('view_count')
                    ->label('Görüntülenme')
                    ->sortable()
                    ->numeric()
                    ->toggleable(),
                
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Kullanıcı')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d.m.Y H:i')
                    ->label('Oluşturulma')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime('d.m.Y H:i')
                    ->label('Güncellenme')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Durum')
                    ->options([
                        1 => 'Yayında',
                        0 => 'Beklemede',
                    ]),
                
                Tables\Filters\SelectFilter::make('is_featured')
                    ->label('Vitrin')
                    ->options([
                        1 => 'Vitrinde',
                        0 => 'Vitrinde Değil',
                    ]),
                
                Tables\Filters\SelectFilter::make('category_id')
                    ->label('Kategori')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload(),
                
                Tables\Filters\SelectFilter::make('city_id')
                    ->label('Şehir')
                    ->relationship('city', 'name')
                    ->searchable()
                    ->preload(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->url(fn (Listing $record): string => route('listing.show', $record->slug))
                    ->openUrlInNewTab(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\BulkAction::make('publish')
                        ->label('Yayınla')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->action(fn ($records) => $records->each->update(['status' => 1]))
                        ->requiresConfirmation(),
                    Tables\Actions\BulkAction::make('unpublish')
                        ->label('Yayından Kaldır')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->action(fn ($records) => $records->each->update(['status' => 0]))
                        ->requiresConfirmation(),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->emptyStateHeading('Henüz ilan bulunmuyor')
            ->emptyStateDescription('İlk ilanı oluşturmak için "Yeni İlan" butonuna tıklayın.')
            ->emptyStateIcon('heroicon-o-building-storefront');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListListings::route('/'),
            'create' => Pages\CreateListing::route('/create'),
            'edit' => Pages\EditListing::route('/{record}/edit'),
        ];
    }
}