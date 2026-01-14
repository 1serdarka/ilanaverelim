<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SiteSettingResource\Pages;
use App\Filament\Resources\SiteSettingResource\RelationManagers;
use App\Models\SiteSetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SiteSettingResource extends Resource
{
    protected static ?string $model = SiteSetting::class;
    protected static ?string $navigationLabel = 'Site Ayarları';
    protected static ?string $modelLabel = 'Site Ayarı';
    protected static ?string $pluralModelLabel = 'Site Ayarları';
    protected static ?string $navigationGroup = 'Sistem Ayarları';
    protected static ?int $navigationSort = 2;
    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

  public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('label')
                    ->label('Ayar Adı')
                    ->disabled() // Kullanıcı ayar ismini bozamasın
                    ->columnSpanFull(),

                Forms\Components\Textarea::make('value')
                    ->label('Değer / İçerik')
                    ->rows(3)
                    ->columnSpanFull()
                    ->helperText('Bu alana girdiğiniz bilgi sitede görünecektir.'),
            ]);
    }
    
    // Tabloda ne görünecek?
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('label')->label('Ayar')->searchable(),
                Tables\Columns\TextColumn::make('value')->label('Değer')->limit(50),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListSiteSettings::route('/'),
            'create' => Pages\CreateSiteSetting::route('/create'),
            'edit' => Pages\EditSiteSetting::route('/{record}/edit'),
        ];
    }
}
