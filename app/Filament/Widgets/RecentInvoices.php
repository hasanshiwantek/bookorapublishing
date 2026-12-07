<?php

namespace App\Filament\Widgets;

use App\Models\Invoice;
use Filament\Tables;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;

class RecentInvoices extends BaseWidget
{

    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        return auth()->user()?->can('view_any_invoice') ?? false;
    }

    protected function getTableQuery(): Builder
    {
        return Invoice::query()
            ->with('customer')
            ->orderByDesc('created_at')
            ->limit(10);
    }

    protected function getTableColumns(): array
    {
        return [
            Tables\Columns\TextColumn::make('invoice_number')
                ->label('Invoice')
                ->searchable(),

            Tables\Columns\TextColumn::make('customer.name')
                ->label('Customer')
                ->searchable(),

            Tables\Columns\TextColumn::make('total')
                ->label('Amount')
                ->formatStateUsing(
                    fn ($state) => '$' . number_format((float) $state, 2)
                ),

            Tables\Columns\BadgeColumn::make('status')
                ->label('Status')
                ->colors([
                    'secondary' => 'draft',
                    'warning' => 'pending',
                    'success' => 'paid',
                    'danger' => 'cancelled',
                ]),

            Tables\Columns\TextColumn::make('invoice_date')
                ->label('Date')
                ->date(),
        ];
    }

    protected function getTableActions(): array
    {
        return [
            Tables\Actions\Action::make('view')
                ->label('View')
                ->icon('heroicon-o-eye')
                ->url(fn ($record) => route(
                    'invoice.show',
                    $record->public_token
                ))
                ->openUrlInNewTab(),
        ];
    }
}