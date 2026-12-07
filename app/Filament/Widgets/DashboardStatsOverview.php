<?php

namespace App\Filament\Widgets;

use App\Models\Blog;
use App\Models\Book;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Card;

class DashboardStatsOverview extends BaseWidget
{
    protected function getCards(): array
    {
        $cards = [];

        /*
        |--------------------------------------------------------------------------
        | Blogs
        |--------------------------------------------------------------------------
        */

        if (auth()->user()?->can('view_any_blog')) {
            $cards[] = Card::make(
                'Blogs',
                Blog::count()
            )
                ->description('Total blogs')
                ->descriptionIcon('heroicon-o-document-text')
                ->color('primary');
        }

        /*
        |--------------------------------------------------------------------------
        | Books
        |--------------------------------------------------------------------------
        */

        if (auth()->user()?->can('view_any_book')) {
            $cards[] = Card::make(
                'Books',
                Book::count()
            )
                ->description('Total books')
                ->descriptionIcon('heroicon-o-book-open')
                ->color('success');
        }

        /*
        |--------------------------------------------------------------------------
        | Customers
        |--------------------------------------------------------------------------
        */

        if (auth()->user()?->can('view_any_customer')) {
            $cards[] = Card::make(
                'Customers',
                Customer::count()
            )
                ->description('Total customers')
                ->descriptionIcon('heroicon-o-users')
                ->color('info');
        }

        /*
        |--------------------------------------------------------------------------
        | Invoices
        |--------------------------------------------------------------------------
        */

        if (auth()->user()?->can('view_any_invoice')) {
            $cards[] = Card::make(
                'Invoices',
                Invoice::count()
            )
                ->description('Total invoices')
                ->descriptionIcon('heroicon-o-document')
                ->color('primary');

            /*
            |--------------------------------------------------------------------------
            | Paid Invoices
            |--------------------------------------------------------------------------
            */

            $cards[] = Card::make(
                'Paid Invoices',
                Invoice::where('status', 'paid')->count()
            )
                ->description('Successfully paid')
                ->descriptionIcon('heroicon-o-check-circle')
                ->color('success');

            /*
            |--------------------------------------------------------------------------
            | Unpaid Invoices
            |--------------------------------------------------------------------------
            */

            $unpaidInvoices = Invoice::whereIn('status', [
                'pending',
                'draft',
            ])->count();

            $cards[] = Card::make(
                'Unpaid Invoices',
                $unpaidInvoices
            )
                ->description('Pending or unpaid')
                ->descriptionIcon('heroicon-o-clock')
                ->color('warning');

            /*
            |--------------------------------------------------------------------------
            | Paid Revenue
            |--------------------------------------------------------------------------
            */

            $paidRevenue = Invoice::where('status', 'paid')
                ->sum('total');

            $cards[] = Card::make(
                'Paid Revenue',
                '$' . number_format($paidRevenue, 2)
            )
                ->description('Total paid invoice value')
                ->descriptionIcon('heroicon-o-currency-dollar')
                ->color('success');

            /*
            |--------------------------------------------------------------------------
            | Pending
            |--------------------------------------------------------------------------
            */

            $cards[] = Card::make(
                'Pending Invoices',
                Invoice::where('status', 'pending')->count()
            )
                ->description('Awaiting payment')
                ->descriptionIcon('heroicon-o-clock')
                ->color('warning');

            /*
            |--------------------------------------------------------------------------
            | Draft
            |--------------------------------------------------------------------------
            */

            $cards[] = Card::make(
                'Draft Invoices',
                Invoice::where('status', 'draft')->count()
            )
                ->description('Not yet sent')
                ->descriptionIcon('heroicon-o-pencil')
                ->color('gray');

            /*
            |--------------------------------------------------------------------------
            | Cancelled
            |--------------------------------------------------------------------------
            */

            $cards[] = Card::make(
                'Cancelled Invoices',
                Invoice::where('status', 'cancelled')->count()
            )
                ->description('Cancelled invoices')
                ->descriptionIcon('heroicon-o-x-circle')
                ->color('danger');
        }

        /*
        |--------------------------------------------------------------------------
        | Users
        |--------------------------------------------------------------------------
        */

        if (auth()->user()?->can('view_any_user')) {
            $cards[] = Card::make(
                'Users',
                User::count()
            )
                ->description('Admin users')
                ->descriptionIcon('heroicon-o-user-group')
                ->color('info');
        }

        /*
        |--------------------------------------------------------------------------
        | Categories
        |--------------------------------------------------------------------------
        */

        if (auth()->user()?->can('view_any_category')) {
            $cards[] = Card::make(
                'Categories',
                Category::count()
            )
                ->description('Total categories')
                ->descriptionIcon('heroicon-o-tag')
                ->color('gray');
        }

        /*
        |--------------------------------------------------------------------------
        | Payments
        |--------------------------------------------------------------------------
        */

        if (auth()->user()?->can('view_any_payment')) {
            $cards[] = Card::make(
                'Payments',
                Payment::count()
            )
                ->description('Total payments')
                ->descriptionIcon('heroicon-o-credit-card')
                ->color('info');
        }

        return $cards;
    }
}