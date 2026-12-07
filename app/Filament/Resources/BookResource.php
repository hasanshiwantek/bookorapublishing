<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BookResource\Pages;
use App\Filament\Resources\BookResource\RelationManagers;
use App\Models\Book;
use Filament\Forms;
use Filament\Resources\Form;
use Filament\Resources\Resource;
use Filament\Resources\Table;
use Filament\Tables;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class BookResource extends Resource
{
    protected static ?string $model = Book::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationLabel = 'Book Store';

    protected static ?string $navigationGroup = 'Book Store';

    protected static ?string $modelLabel = 'Book';

    protected static ?string $pluralModelLabel = 'Books';


    /*
    |--------------------------------------------------------------------------
    | FORM
    |--------------------------------------------------------------------------
    */

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                /*
                |--------------------------------------------------------------------------
                | Book Cover
                |--------------------------------------------------------------------------
                */

                Forms\Components\FileUpload::make('cover_image')
                    ->label('Book Cover')
                    ->image()
                    ->disk('public')
                    ->directory('images/book-store')
                    ->imagePreviewHeight('300')
                    ->enableOpen()
                    ->enableDownload()
                    ->nullable()
                    ->columnSpanFull(),


                /*
                |--------------------------------------------------------------------------
                | Short Title
                |--------------------------------------------------------------------------
                */

                Forms\Components\TextInput::make('short_title')
                    ->label('Short Title')
                    ->required()
                    ->maxLength(255),


                /*
                |--------------------------------------------------------------------------
                | Complete Title
                |--------------------------------------------------------------------------
                */

                Forms\Components\TextInput::make('title')
                    ->label('Complete Title')
                    ->required()
                    ->maxLength(255)
                    ->reactive()
                    ->afterStateUpdated(function ($state, callable $set) {

                        $set(
                            'slug',
                            \Str::slug($state)
                        );

                    }),


                /*
                |--------------------------------------------------------------------------
                | Slug
                |--------------------------------------------------------------------------
                */

                Forms\Components\TextInput::make('slug')
                    ->label('Slug')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),


                /*
                |--------------------------------------------------------------------------
                | Author
                |--------------------------------------------------------------------------
                */

                Forms\Components\TextInput::make('author')
                    ->label('Author')
                    ->required()
                    ->maxLength(255),


                /*
                |--------------------------------------------------------------------------
                | Publisher
                |--------------------------------------------------------------------------
                */

                Forms\Components\TextInput::make('publisher')
                    ->label('Publisher')
                    ->maxLength(255)
                    ->nullable(),


                /*
                |--------------------------------------------------------------------------
                | Published Date
                |--------------------------------------------------------------------------
                */

                Forms\Components\DatePicker::make('published_date')
                    ->label('Published Date')
                    ->nullable(),

                Forms\Components\Select::make('publish_status')
                ->label('Publish Status')
                ->options([
                    'published' => 'Published',
                    'draft' => 'Draft',
                ])
                ->default('draft')
                ->required(),    

                /*
                |--------------------------------------------------------------------------
                | Button URL
                |--------------------------------------------------------------------------
                */

                Forms\Components\TextInput::make('button_url')
                    ->label('Button URL')
                    ->url()
                    ->placeholder('https://example.com/buy-book')
                    ->maxLength(500)
                    ->nullable(),


                /*
                |--------------------------------------------------------------------------
                | Description
                |--------------------------------------------------------------------------
                */

                Forms\Components\RichEditor::make('description')
                    ->label('Description')
                    ->required()
                    ->columnSpanFull(),

            ]);
    }


    /*
    |--------------------------------------------------------------------------
    | TABLE
    |--------------------------------------------------------------------------
    */

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\ImageColumn::make('cover_image')
                    ->label('Cover')
                    ->size(60),


                Tables\Columns\TextColumn::make('short_title')
                    ->label('Short Title')
                    ->searchable()
                    ->sortable(),


                // Tables\Columns\TextColumn::make('title')
                //     ->label('Title')
                //     ->searchable()
                //     ->sortable()
                //     ->limit(40),


                Tables\Columns\TextColumn::make('author')
                    ->label('Author')
                    ->searchable()
                    ->sortable(),


                // Tables\Columns\TextColumn::make('publisher')
                //     ->label('Publisher')
                //     ->searchable()
                //     ->sortable(),


                Tables\Columns\TextColumn::make('published_date')
                    ->label('Published')
                    ->date()
                    ->sortable(),


                Tables\Columns\BadgeColumn::make('publish_status')
                ->label('Status')
                ->colors([
                    'success' => 'published',
                    'warning' => 'draft',
                ])
                ->formatStateUsing(function ($state) {
                    return ucfirst($state);
                }),    
                
                // Tables\Columns\TextColumn::make('created_at')
                //     ->label('Created')
                //     ->dateTime()
                //     ->sortable(),

            ])

            ->filters([])

            ->actions([

                Tables\Actions\EditAction::make(),

                Tables\Actions\DeleteAction::make(),

            ])

            ->bulkActions([

                Tables\Actions\DeleteBulkAction::make(),

            ]);
    }


    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public static function getRelations(): array
    {
        return [];
    }


    /*
    |--------------------------------------------------------------------------
    | PAGES
    |--------------------------------------------------------------------------
    */

    public static function getPages(): array
    {
        return [

            'index' => Pages\ListBooks::route('/'),

            'create' => Pages\CreateBook::route('/create'),

            'edit' => Pages\EditBook::route('/{record}/edit'),

        ];
    }
}
