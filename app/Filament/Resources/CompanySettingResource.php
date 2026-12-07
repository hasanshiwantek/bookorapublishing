<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CompanySettingResource\Pages;
use App\Models\CompanySetting;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use App\Rules\InvoiceNextNumber;

class CompanySettingResource extends Resource
{
    protected static ?string $model = CompanySetting::class;

    protected static ?string $navigationIcon = 'heroicon-o-office-building';

    protected static ?string $navigationLabel = 'Company Settings';

    protected static ?string $navigationGroup = 'Settings';

    protected static ?string $slug = 'company-settings';

    public static function form(
        \Filament\Resources\Form $form
    ): \Filament\Resources\Form {
        return $form
            ->schema([
                Forms\Components\Section::make('Company Information')
                    ->schema([
                        Forms\Components\TextInput::make('company_name')
                            ->label('Company Name')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('phone')
                            ->maxLength(50),

                        Forms\Components\TextInput::make('website')
                            ->url()
                            ->maxLength(255),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Company Address')
                    ->schema([
                        Forms\Components\Textarea::make('address')
                            ->label('Address')
                            ->rows(3)
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('city')
                            ->maxLength(100),

                        Forms\Components\TextInput::make('state')
                            ->maxLength(100),

                        Forms\Components\TextInput::make('country')
                            ->maxLength(100),

                        Forms\Components\TextInput::make('postal_code')
                            ->label('Postal Code')
                            ->maxLength(30),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Company Logo')
                    ->schema([
                        Forms\Components\FileUpload::make('logo')
                            ->label('Logo')
                            ->image()
                            ->disk('public')
                            ->directory('images/company')
                            ->imagePreviewHeight('150')
                            ->enableOpen()
                            ->enableDownload()
                            ->nullable(),
                    ]),

                Forms\Components\Section::make('Invoice Settings')
                ->schema([
                    Forms\Components\TextInput::make('invoice_prefix')
                        ->label('Invoice Number Prefix')
                        ->default('INV-')
                        ->required()
                        ->maxLength(20)
                        ->helperText('Example: INV-, BOOK-, BILL-'),

                    Forms\Components\TextInput::make('invoice_next_number')
                        ->label('Next Invoice Number')
                        ->numeric()
                        ->required()
                        ->minValue(1)
                        ->rules([
                            new InvoiceNextNumber(),
                        ])
                        ->helperText('The next invoice number must be higher than the current number.'),
                ])
                ->columns(2),    
            ]);
    }

    public static function table(
        \Filament\Resources\Table $table
    ): \Filament\Resources\Table {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('company_name')
                    ->label('Company')
                    ->searchable(),

                Tables\Columns\TextColumn::make('email')
                    ->searchable(),

                Tables\Columns\TextColumn::make('phone'),

                Tables\Columns\TextColumn::make('city'),

                Tables\Columns\TextColumn::make('country'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCompanySettings::route('/'),
            'create' => Pages\CreateCompanySetting::route('/create'),
            'edit' => Pages\EditCompanySetting::route('/{record}/edit'),
        ];
    }
}