<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MailSettingResource\Pages;
use App\Models\MailSetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MailSettingResource extends Resource
{
    protected static ?string $model = MailSetting::class;
    protected static ?string $navigationIcon = 'heroicon-o-envelope';
    protected static ?string $navigationLabel = 'Mail Ayarları';
    protected static ?string $modelLabel = 'Mail Ayarı';
    protected static ?string $pluralModelLabel = 'Mail Ayarları';
    protected static ?string $navigationGroup = 'Sistem Ayarları';
    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('SMTP Ayarları')
                    ->schema([
                        Forms\Components\Select::make('mailer')
                            ->label('Mail Gönderici')
                            ->options([
                                'smtp' => 'SMTP',
                                'sendmail' => 'Sendmail',
                                'mailgun' => 'Mailgun',
                                'ses' => 'Amazon SES',
                            ])
                            ->default('smtp')
                            ->required(),
                        
                        Forms\Components\TextInput::make('host')
                            ->label('SMTP Host')
                            ->placeholder('smtp.gmail.com')
                            ->maxLength(255),
                        
                        Forms\Components\TextInput::make('port')
                            ->label('Port')
                            ->numeric()
                            ->default(587)
                            ->required(),
                        
                        Forms\Components\Select::make('encryption')
                            ->label('Şifreleme')
                            ->options([
                                'tls' => 'TLS',
                                'ssl' => 'SSL',
                            ])
                            ->default('tls')
                            ->required(),
                        
                        Forms\Components\TextInput::make('username')
                            ->label('Kullanıcı Adı (E-Posta)')
                            ->email()
                            ->maxLength(255),
                        
                        Forms\Components\TextInput::make('password')
                            ->label('Şifre')
                            ->password()
                            ->revealable()
                            ->maxLength(255),
                    ])->columns(2),
                
                Forms\Components\Section::make('Gönderen Bilgileri')
                    ->schema([
                        Forms\Components\TextInput::make('from_address')
                            ->label('Gönderen E-Posta')
                            ->email()
                            ->required()
                            ->maxLength(255),
                        
                        Forms\Components\TextInput::make('from_name')
                            ->label('Gönderen Adı')
                            ->default('ilanaverelim.com')
                            ->maxLength(255),
                    ])->columns(2),
                
                Forms\Components\Section::make('Durum')
                    ->schema([
                        Forms\Components\Toggle::make('is_active')
                            ->label('Mail Ayarlarını Aktif Et')
                            ->default(false)
                            ->helperText('Aktif edildiğinde sistem bu ayarları kullanacaktır'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('from_name')
                    ->label('Gönderen Adı')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                
                Tables\Columns\TextColumn::make('from_address')
                    ->label('E-Posta')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('host')
                    ->label('SMTP Host')
                    ->toggleable(),
                
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Durum')
                    ->boolean()
                    ->sortable()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),
                
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime('d.m.Y H:i')
                    ->label('Güncellenme')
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
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMailSettings::route('/'),
            'create' => Pages\CreateMailSetting::route('/create'),
            'edit' => Pages\EditMailSetting::route('/{record}/edit'),
        ];
    }
}
