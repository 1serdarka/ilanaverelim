<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SettingResource\Pages;
use App\Models\Setting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SettingResource extends Resource
{
    protected static ?string $model = Setting::class;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static ?string $navigationLabel = 'Genel Ayarlar';
    protected static ?string $modelLabel = 'Ayar';
    protected static ?string $pluralModelLabel = 'Ayarlar';
    protected static ?string $navigationGroup = 'Sistem Ayarları';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // 1. KISIM: GENEL BİLGİLER
                Forms\Components\Section::make('Genel Bilgiler')
                    ->schema([
                        Forms\Components\TextInput::make('site_name')
                            ->label('Site Adı')
                            ->required()
                            ->default('ilanaverelim.com')
                            ->maxLength(255),
                        
                        Forms\Components\FileUpload::make('logo')
                            ->label('Site Logosu')
                            ->image()
                            ->directory('settings')
                            ->disk('public')
                            ->visibility('public')
                            ->imageEditor()
                            ->imageEditorAspectRatios([
                                null,
                                '16:9',
                                '4:3',
                                '1:1',
                            ])
                            ->helperText('Site logosu. Önerilen boyut: 200x60px veya daha büyük. PNG formatı önerilir.')
                            ->columnSpan(1),
                        
                        Forms\Components\FileUpload::make('favicon')
                            ->label('Favicon (Tarayıcı Sekmesi İkonu)')
                            ->image()
                            ->directory('settings')
                            ->disk('public')
                            ->visibility('public')
                            ->imageEditor()
                            ->imageEditorAspectRatios([
                                '1:1',
                            ])
                            ->helperText('Favicon. Önerilen boyut: 32x32px veya 64x64px. ICO, PNG veya SVG formatı.')
                            ->columnSpan(1),
                        
                        Forms\Components\Textarea::make('about_text')
                            ->label('Hakkımızda Yazısı (Kısa)')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])->columns(2),

                // 2. KISIM: İLETİŞİM
                Forms\Components\Section::make('İletişim Bilgileri')
                    ->schema([
                        Forms\Components\TextInput::make('phone')
                            ->label('Telefon Numarası')
                            ->tel(),
                        Forms\Components\TextInput::make('email')
                            ->label('E-posta Adresi')
                            ->email(),
                        Forms\Components\Textarea::make('address')
                            ->label('Açık Adres')
                            ->rows(2)
                            ->columnSpanFull(),
                    ]),

                // 3. KISIM: SOSYAL MEDYA
                Forms\Components\Section::make('Sosyal Medya Linkleri')
                    ->schema([
                        Forms\Components\TextInput::make('instagram')
                            ->label('Instagram Kullanıcı Adı')
                            ->prefix('instagram.com/'),
                        Forms\Components\TextInput::make('facebook')
                            ->label('Facebook Linki (Tam Link)'),
                        Forms\Components\TextInput::make('youtube')
                            ->label('Youtube Linki (Tam Link)'),
                    ]),
                
                // 4. KISIM: GOOGLE ANALYTICS & TAG MANAGER
                Forms\Components\Section::make('Google Analytics & Tag Manager')
                    ->description('Site trafiğini ve kullanıcı davranışlarını takip etmek için Google Analytics ayarları')
                    ->schema([
                        Forms\Components\TextInput::make('google_analytics_id')
                            ->label('Google Analytics Measurement ID')
                            ->placeholder('G-XXXXXXXXXX veya UA-XXXXXXXXX-X')
                            ->helperText('Google Analytics 4 (GA4) için G- ile başlayan ID, Universal Analytics için UA- ile başlayan ID girin')
                            ->maxLength(20)
                            ->columnSpan(2),
                        
                        Forms\Components\TextInput::make('google_tag_manager_id')
                            ->label('Google Tag Manager Container ID')
                            ->placeholder('GTM-XXXXXXX')
                            ->helperText('Google Tag Manager kullanıyorsanız Container ID girin')
                            ->maxLength(20)
                            ->columnSpan(2),
                        
                        Forms\Components\Toggle::make('google_analytics_active')
                            ->label('Google Analytics Aktif')
                            ->default(true)
                            ->helperText('Kapalıysa Google Analytics kodları sayfalara eklenmez')
                            ->onColor('success')
                            ->offColor('danger'),
                        
                        Forms\Components\Toggle::make('google_analytics_anonymize_ip')
                            ->label('IP Anonimleştirme')
                            ->default(true)
                            ->helperText('KVKK uyumu için IP adreslerini anonimleştir')
                            ->onColor('success')
                            ->offColor('gray'),
                        
                        Forms\Components\Toggle::make('google_analytics_ecommerce')
                            ->label('E-Ticaret Tracking')
                            ->default(false)
                            ->helperText('Paket satışlarını Google Analytics\'te e-ticaret olarak takip et')
                            ->onColor('info')
                            ->offColor('gray'),
                        
                        Forms\Components\Textarea::make('google_analytics_custom_code')
                            ->label('Özel Google Analytics Kodu')
                            ->helperText('Google Tag Manager veya özel event tracking kodlarını buraya ekleyebilirsiniz')
                            ->rows(5)
                            ->columnSpanFull(),
                    ])->columns(2)
                    ->collapsible(),
                
                Forms\Components\Toggle::make('sms_verification_active')
                    ->label('SMS Doğrulama Sistemi')
                    ->helperText('Açılırsa kayıt ve şifre işlemlerinde SMS kullanılır. Kapalıysa E-Posta kullanılır.')
                    ->onColor('success')
                    ->offColor('danger'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('logo')
                    ->label('Logo')
                    ->disk('public')
                    ->visibility('public')
                    ->circular()
                    ->defaultImageUrl(asset('images/placeholder-logo.png')),
                Tables\Columns\TextColumn::make('site_name')
                    ->label('Site Adı')
                    ->sortable()
                    ->weight('bold'),
                Tables\Columns\ImageColumn::make('favicon')
                    ->label('Favicon')
                    ->disk('public')
                    ->visibility('public')
                    ->circular()
                    ->defaultImageUrl(asset('images/placeholder-favicon.png')),
                Tables\Columns\TextColumn::make('phone')
                    ->label('Telefon')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Son Güncelleme')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSettings::route('/'),
            'create' => Pages\CreateSetting::route('/create'),
            'edit' => Pages\EditSetting::route('/{record}/edit'),
        ];
    }
}