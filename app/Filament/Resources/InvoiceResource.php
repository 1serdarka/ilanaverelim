<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InvoiceResource\Pages;
use App\Models\Invoice;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class InvoiceResource extends Resource
{
    protected static ?string $model = Invoice::class;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationLabel = 'Faturalar';
    protected static ?string $modelLabel = 'Fatura';
    protected static ?string $pluralModelLabel = 'Faturalar';
    protected static ?string $navigationGroup = 'Muhasebe';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Fatura Bilgileri')
                    ->schema([
                        Forms\Components\TextInput::make('invoice_number')
                            ->label('Fatura No')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255)
                            ->default('INV-' . strtoupper(uniqid())),
                        
                        Forms\Components\Select::make('status')
                            ->label('Durum')
                            ->options([
                                'pending' => 'Beklemede',
                                'paid' => 'Ödendi',
                                'overdue' => 'Vadesi Geçti',
                                'cancelled' => 'İptal',
                            ])
                            ->required()
                            ->default('pending'),
                        
                        Forms\Components\DatePicker::make('due_date')
                            ->label('Vade Tarihi')
                            ->displayFormat('d.m.Y'),
                        
                        Forms\Components\DatePicker::make('paid_date')
                            ->label('Ödeme Tarihi')
                            ->displayFormat('d.m.Y'),
                    ])->columns(2),
                
                Forms\Components\Section::make('Müşteri Bilgileri')
                    ->schema([
                        Forms\Components\TextInput::make('customer_name')
                            ->label('Müşteri Adı')
                            ->required()
                            ->maxLength(255),
                        
                        Forms\Components\TextInput::make('customer_email')
                            ->label('E-Posta')
                            ->email()
                            ->maxLength(255),
                        
                        Forms\Components\TextInput::make('customer_phone')
                            ->label('Telefon')
                            ->tel()
                            ->maxLength(20),
                        
                        Forms\Components\Textarea::make('customer_address')
                            ->label('Adres')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])->columns(2),
                
                Forms\Components\Section::make('Fatura Tutarları')
                    ->schema([
                        Forms\Components\TextInput::make('subtotal')
                            ->label('Ara Toplam')
                            ->numeric()
                            ->prefix('₺')
                            ->required()
                            ->default(0)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function ($state, Set $set, Get $get) {
                                $subtotal = $state ?? 0;
                                $tax = $get('tax') ?? 0;
                                $discount = $get('discount') ?? 0;
                                $total = $subtotal + $tax - $discount;
                                $set('total', max(0, $total));
                            }),
                        
                        Forms\Components\TextInput::make('tax')
                            ->label('KDV/Vergi')
                            ->numeric()
                            ->prefix('₺')
                            ->default(0)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function ($state, Set $set, Get $get) {
                                $subtotal = $get('subtotal') ?? 0;
                                $tax = $state ?? 0;
                                $discount = $get('discount') ?? 0;
                                $total = $subtotal + $tax - $discount;
                                $set('total', max(0, $total));
                            }),
                        
                        Forms\Components\TextInput::make('discount')
                            ->label('İndirim')
                            ->numeric()
                            ->prefix('₺')
                            ->default(0)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function ($state, Set $set, Get $get) {
                                $subtotal = $get('subtotal') ?? 0;
                                $tax = $get('tax') ?? 0;
                                $discount = $state ?? 0;
                                $total = $subtotal + $tax - $discount;
                                $set('total', max(0, $total));
                            }),
                        
                        Forms\Components\TextInput::make('total')
                            ->label('Toplam')
                            ->numeric()
                            ->prefix('₺')
                            ->required()
                            ->disabled()
                            ->dehydrated(),
                    ])->columns(2),
                
                Forms\Components\Section::make('İlişkiler')
                    ->schema([
                        Forms\Components\Select::make('user_id')
                            ->label('Kullanıcı')
                            ->relationship('user', 'name')
                            ->required()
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
                
                Forms\Components\Section::make('Notlar')
                    ->schema([
                        Forms\Components\Textarea::make('notes')
                            ->label('Notlar')
                            ->rows(4)
                            ->columnSpanFull(),
                    ])
                    ->collapsible()
                    ->collapsed(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('invoice_number')
                    ->label('Fatura No')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->copyable(),
                
                Tables\Columns\TextColumn::make('customer_name')
                    ->label('Müşteri')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('total')
                    ->label('Toplam')
                    ->money('TRY')
                    ->sortable()
                    ->color('success'),
                
                Tables\Columns\TextColumn::make('status')
                    ->label('Durum')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'paid' => 'success',
                        'pending' => 'warning',
                        'overdue' => 'danger',
                        'cancelled' => 'gray',
                        default => 'gray',
                    }),
                
                Tables\Columns\TextColumn::make('due_date')
                    ->label('Vade Tarihi')
                    ->date('d.m.Y')
                    ->sortable()
                    ->toggleable(),
                
                Tables\Columns\TextColumn::make('paid_date')
                    ->label('Ödeme Tarihi')
                    ->date('d.m.Y')
                    ->sortable()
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
                Tables\Filters\SelectFilter::make('status')
                    ->label('Durum')
                    ->options([
                        'pending' => 'Beklemede',
                        'paid' => 'Ödendi',
                        'overdue' => 'Vadesi Geçti',
                        'cancelled' => 'İptal',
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
            'index' => Pages\ListInvoices::route('/'),
            'create' => Pages\CreateInvoice::route('/create'),
            'edit' => Pages\EditInvoice::route('/{record}/edit'),
        ];
    }
}
