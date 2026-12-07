<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InvoiceResource\Pages;
use App\Models\Invoice;
use Filament\Forms;
use Filament\Resources\Form;
use Filament\Resources\Resource;
use Filament\Resources\Table;
use Filament\Tables;
use App\Mail\InvoiceMail;
use Illuminate\Support\Facades\Mail;

class InvoiceResource extends Resource
{
    protected static ?string $model = Invoice::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationLabel = 'Invoices';

    protected static ?string $navigationGroup = 'Invoices';

    protected static ?string $modelLabel = 'Invoice';

    protected static ?string $pluralModelLabel = 'Invoices';

    public static function form(Form $form): Form
    {
        return $form->schema([

            /*
            |--------------------------------------------------------------------------
            | Invoice Information
            |--------------------------------------------------------------------------
            */

            Forms\Components\Section::make('Invoice Information')
                ->schema([

                    Forms\Components\Select::make('customer_id')
                        ->label('Customer')
                        ->relationship('customer', 'name')
                        ->searchable()
                        ->preload()
                        ->required(),

                    Forms\Components\TextInput::make('invoice_number')
                        ->label('Invoice Number')
                        ->disabled()
                        ->dehydrated(false)
                        ->placeholder('Generated automatically'),

                    Forms\Components\DatePicker::make('invoice_date')
                        ->label('Invoice Date')
                        ->default(now())
                        ->required(),

                    Forms\Components\DatePicker::make('due_date')
                        ->label('Due Date'),

                    Forms\Components\Select::make('currency')
                        ->label('Currency')
                        ->options([
                            'usd' => 'USD - US Dollar',
                            'eur' => 'EUR - Euro',
                            'gbp' => 'GBP - British Pound',
                            'cad' => 'CAD - Canadian Dollar',
                            'aud' => 'AUD - Australian Dollar',
                        ])
                        ->default('usd')
                        ->disabled()
                        ->required(),

                    Forms\Components\Select::make('status')
                        ->label('Status')
                        ->options([
                            'draft' => 'Draft',
                            'pending' => 'Pending',
                            'paid' => 'Paid',
                            'cancelled' => 'Cancelled',
                        ])
                        ->default('draft')
                        ->required(),

                ])
                ->columns(2),


            /*
            |--------------------------------------------------------------------------
            | Invoice Items
            |--------------------------------------------------------------------------
            */

            Forms\Components\Section::make('Invoice Items')
                ->schema([

                    Forms\Components\Repeater::make('items')
                        ->relationship()
                        ->label('')
                        ->schema([

                            Forms\Components\TextInput::make('description')
                                ->label('Description')
                                ->required()
                                ->columnSpan(5),

                            Forms\Components\TextInput::make('quantity')
                                ->label('Qty')
                                ->numeric()
                                ->default(1)
                                ->minValue(0.01)
                                ->required()
                                ->reactive()
                                ->afterStateUpdated(function (
                                    $state,
                                    callable $set,
                                    callable $get
                                ) {

                                    $quantity = (float) ($state ?: 0);
                                    $unitPrice = (float) ($get('unit_price') ?: 0);

                                    // Calculate item total
                                    $itemTotal = $quantity * $unitPrice;

                                    $set(
                                        'total',
                                        number_format($itemTotal, 2, '.', '')
                                    );

                                    // Get all invoice items
                                    $items = $get('../../items') ?? [];

                                    $subtotal = 0;

                                    foreach ($items as $item) {

                                        $itemQuantity = (float) ($item['quantity'] ?? 0);
                                        $itemUnitPrice = (float) ($item['unit_price'] ?? 0);

                                        $subtotal += $itemQuantity * $itemUnitPrice;
                                    }

                                    // Get discount and tax from parent form
                                    $discount = (float) ($get('../../discount') ?: 0);
                                    $tax = (float) ($get('../../tax') ?: 0);

                                    // Calculate final total
                                    $finalTotal = $subtotal - $discount + $tax;

                                    if ($finalTotal < 0) {
                                        $finalTotal = 0;
                                    }

                                    // Update parent invoice totals
                                    $set(
                                        '../../subtotal',
                                        number_format($subtotal, 2, '.', '')
                                    );

                                    $set(
                                        '../../total',
                                        number_format($finalTotal, 2, '.', '')
                                    );
                                })
                                ->columnSpan(2),

                            Forms\Components\TextInput::make('unit_price')
                                ->label('Unit Price')
                                ->numeric()
                                ->default(0)
                                ->minValue(0)
                                ->required()
                                ->reactive()
                                ->prefix('$')
                                ->afterStateUpdated(function (
                                    $state,
                                    callable $set,
                                    callable $get
                                ) {

                                    $unitPrice = (float) ($state ?: 0);
                                    $quantity = (float) ($get('quantity') ?: 0);

                                    // Calculate item total
                                    $itemTotal = $quantity * $unitPrice;

                                    $set(
                                        'total',
                                        number_format($itemTotal, 2, '.', '')
                                    );

                                    // Get all invoice items
                                    $items = $get('../../items') ?? [];

                                    $subtotal = 0;

                                    foreach ($items as $item) {

                                        $itemQuantity = (float) ($item['quantity'] ?? 0);
                                        $itemUnitPrice = (float) ($item['unit_price'] ?? 0);

                                        $subtotal += $itemQuantity * $itemUnitPrice;
                                    }

                                    // Get discount and tax
                                    $discount = (float) ($get('../../discount') ?: 0);
                                    $tax = (float) ($get('../../tax') ?: 0);

                                    // Calculate final total
                                    $finalTotal = $subtotal - $discount + $tax;

                                    if ($finalTotal < 0) {
                                        $finalTotal = 0;
                                    }

                                    // Update parent totals
                                    $set(
                                        '../../subtotal',
                                        number_format($subtotal, 2, '.', '')
                                    );

                                    $set(
                                        '../../total',
                                        number_format($finalTotal, 2, '.', '')
                                    );
                                })
                                ->columnSpan(2),

                            Forms\Components\TextInput::make('total')
                                ->label('Total')
                                ->numeric()
                                ->disabled()
                                ->dehydrated()
                                ->default(0)
                                ->prefix('$')
                                ->columnSpan(3),

                        ])
                        ->columns(12)
                        ->defaultItems(1)
                        ->createItemButtonLabel('Add Invoice Item')
                        ->collapsible()
                        ->itemLabel(function (array $state): ?string {
                            return $state['description'] ?? 'Invoice Item';
                        }),

                ]),


            /*
            |--------------------------------------------------------------------------
            | Invoice Totals
            |--------------------------------------------------------------------------
            */

            Forms\Components\Section::make('Invoice Totals')
                ->schema([

                    Forms\Components\TextInput::make('subtotal')
                        ->label('Subtotal')
                        ->numeric()
                        ->default(0)
                        ->disabled()
                        ->dehydrated()
                        ->prefix('$'),

                    Forms\Components\TextInput::make('discount')
                        ->label('Discount')
                        ->numeric()
                        ->default(0)
                        ->minValue(0)
                        ->reactive()
                        ->prefix('$')
                        ->afterStateUpdated(function (
                            $state,
                            callable $set,
                            callable $get
                        ) {

                            $items = $get('items') ?? [];

                            $subtotal = 0;

                            foreach ($items as $item) {

                                $quantity = (float) ($item['quantity'] ?? 0);
                                $unitPrice = (float) ($item['unit_price'] ?? 0);

                                $subtotal += $quantity * $unitPrice;
                            }

                            $discount = (float) ($state ?: 0);
                            $tax = (float) ($get('tax') ?: 0);

                            $finalTotal = $subtotal - $discount + $tax;

                            if ($finalTotal < 0) {
                                $finalTotal = 0;
                            }

                            $set(
                                'subtotal',
                                number_format($subtotal, 2, '.', '')
                            );

                            $set(
                                'total',
                                number_format($finalTotal, 2, '.', '')
                            );
                        }),

                    Forms\Components\TextInput::make('tax')
                        ->label('Tax')
                        ->numeric()
                        ->default(0)
                        ->minValue(0)
                        ->reactive()
                        ->prefix('$')
                        ->afterStateUpdated(function (
                            $state,
                            callable $set,
                            callable $get
                        ) {

                            $items = $get('items') ?? [];

                            $subtotal = 0;

                            foreach ($items as $item) {

                                $quantity = (float) ($item['quantity'] ?? 0);
                                $unitPrice = (float) ($item['unit_price'] ?? 0);

                                $subtotal += $quantity * $unitPrice;
                            }

                            $discount = (float) ($get('discount') ?: 0);
                            $tax = (float) ($state ?: 0);

                            $finalTotal = $subtotal - $discount + $tax;

                            if ($finalTotal < 0) {
                                $finalTotal = 0;
                            }

                            $set(
                                'subtotal',
                                number_format($subtotal, 2, '.', '')
                            );

                            $set(
                                'total',
                                number_format($finalTotal, 2, '.', '')
                            );
                        }),

                    Forms\Components\TextInput::make('total')
                        ->label('Total')
                        ->numeric()
                        ->default(0)
                        ->disabled()
                        ->dehydrated()
                        ->prefix('$'),

                ])
                ->columns(4),


            /*
            |--------------------------------------------------------------------------
            | Notes
            |--------------------------------------------------------------------------
            */

            Forms\Components\Section::make('Notes')
                ->schema([

                    Forms\Components\Textarea::make('notes')
                        ->rows(4)
                        ->placeholder('Optional invoice notes...')
                        ->columnSpanFull(),

                ]),

        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('invoice_number')
                    ->label('Invoice')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('customer.name')
                    ->label('Customer')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('total')
                ->label('Total')
                ->formatStateUsing(fn ($state) => '$' . number_format((float) $state, 2))
                ->sortable(),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'secondary' => 'draft',
                        'warning' => 'pending',
                        'success' => 'paid',
                        'danger' => 'cancelled',
                    ])
                    ->formatStateUsing(function ($state) {
                        return ucfirst($state);
                    }),

                Tables\Columns\IconColumn::make('sent_at')
                    ->label('Sent')
                    ->boolean()
                    ->getStateUsing(function ($record) {
                        return !empty($record->sent_at);
                    }),

                Tables\Columns\TextColumn::make('invoice_date')
                    ->label('Invoice Date')
                    ->date('M d, Y')
                    ->sortable(),

                // Tables\Columns\TextColumn::make('created_at')
                //     ->label('Created')
                //     ->dateTime('M d, Y')
                //     ->sortable(),

            ])

            ->filters([

                Tables\Filters\SelectFilter::make('customer_id')
                ->label('Customer')
                ->relationship('customer', 'name')
                ->searchable(),

                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'pending' => 'Pending',
                        'paid' => 'Paid',
                        'cancelled' => 'Cancelled',
                    ]),

            ])

            ->actions([
                Tables\Actions\EditAction::make(),

                Tables\Actions\DeleteAction::make(),

                Tables\Actions\Action::make('sendEmail')
                ->label('Send Email')
                ->icon('heroicon-o-mail')
                ->color('primary')
                ->requiresConfirmation()
                ->action(function ($record) {

                    Mail::to($record->customer->email)
                        ->send(new InvoiceMail($record));

                    $record->update([
                        'sent_at' => now(),
                    ]);

                    \Filament\Notifications\Notification::make()
                        ->title('Invoice email sent')
                        ->body('Invoice sent to ' . $record->customer->email)
                        ->success()
                        ->send();
                }),

                Tables\Actions\Action::make('copyPaymentLink')
                ->label('Copy Link')
                ->icon('heroicon-o-link')
                ->color('gray')
                ->modalHeading('Payment Link')
                ->modalButton('Close')
                ->modalContent(function ($record) {
                    return view('filament.invoices.payment-link', [
                        'link' => route(
                            'invoice.show',
                            $record->public_token
                        ),
                    ]);
                })
                ->action(function () {
                    // Keep this so Filament closes/submits normally.
                }),
            ])

            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ])

            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [];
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