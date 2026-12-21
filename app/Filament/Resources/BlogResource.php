<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BlogResource\Pages;
use App\Models\Blog;
use Filament\Forms;
use Filament\Resources\Form;
use Filament\Resources\Resource;
use Filament\Resources\Table;
use Filament\Tables;
use Illuminate\Database\Eloquent\Builder;

class BlogResource extends Resource
{
    protected static ?string $model = Blog::class;

    protected static ?string $navigationIcon = 'heroicon-o-collection';

    protected static ?string $navigationLabel = 'Blogs';

    protected static ?string $navigationGroup = 'Blogs';

    protected static ?string $modelLabel = 'Blog';

    protected static ?string $pluralModelLabel = 'Blogs';


    /*
    |--------------------------------------------------------------------------
    | FORM
    |--------------------------------------------------------------------------
    */

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Forms\Components\TextInput::make('title')
                    ->label('Title')
                    ->required()
                    ->maxLength(255)
                    ->reactive()
                    ->afterStateUpdated(function ($state, callable $set) {
                        $set('slug', \Str::slug($state));
                    }),


                Forms\Components\TextInput::make('slug')
                    ->label('Slug')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),


                Forms\Components\FileUpload::make('featured_image')
                    ->label('Featured Image')
                    ->image()
                    ->disk('public')
                    ->directory('blog-image')
                    ->imagePreviewHeight('250')
                    ->enableOpen()
                    ->enableDownload()
                    ->nullable(),


                Forms\Components\Select::make('category_id')
                    ->label('Category')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),


                /*
                 * We are NOT showing author_id here because
                 * the logged-in Filament user will automatically
                 * become the author.
                 */


                Forms\Components\Textarea::make('excerpt')
                    ->label('Excerpt')
                    ->rows(4)
                    ->maxLength(500)
                    ->nullable()
                    ->columnSpanFull(),


                /*
                 * HTML MODE
                 * Off: write the post in the normal editor below.
                 * On:  paste or write your own HTML (div, h1, p, classes, styles...).
                 *      The normal editor would strip that HTML, so it is hidden.
                 * Opening a post that already contains custom HTML switches this
                 * on by itself, so saving never strips that HTML.
                 * This switch is not saved to the database; both modes save to "content".
                 */
                Forms\Components\Toggle::make('html_mode')
                    ->label('HTML mode (write or paste your own HTML code)')
                    ->helperText('Turn on to paste HTML such as <div>, <h1>, <p>, classes and styles. Turn off to use the normal editor.')
                    ->reactive()
                    ->dehydrated(false)
                    ->default(false)
                    ->afterStateHydrated(function (Forms\Components\Toggle $component, callable $get) {
                        // Tags and attributes the normal editor never creates = custom HTML.
                        $content = (string) $get('content');
                        $component->state((bool) preg_match('/<(p|h[2-6]|section|article|span|table|style)[\s>]|\sstyle=/i', $content));
                    })
                    ->columnSpanFull(),


                Forms\Components\RichEditor::make('content')
                    ->label('Content')
                    ->required()
                    ->hidden(fn (callable $get) => (bool) $get('html_mode'))
                    ->columnSpanFull(),


                Forms\Components\Textarea::make('content')
                    ->label('Content (HTML code)')
                    ->required()
                    ->rows(25)
                    ->extraInputAttributes(['style' => 'font-family: Consolas, Monaco, monospace; font-size: 13px; line-height: 1.5;', 'spellcheck' => 'false'])
                    ->helperText('Paste the HTML of the post body only. The post title and featured image are added by the page, so do not repeat them here.')
                    ->visible(fn (callable $get) => (bool) $get('html_mode'))
                    ->columnSpanFull(),


                Forms\Components\Select::make('status')
                    ->label('Status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Published',
                    ])
                    ->default('draft')
                    ->required(),


                Forms\Components\Toggle::make('is_featured')
                    ->label('Featured Blog')
                    ->default(false),


                Forms\Components\DateTimePicker::make('published_at')
                    ->label('Published At')
                    ->nullable(),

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

                Tables\Columns\ImageColumn::make('featured_image')
                    ->label('Image')
                    ->size(60),


                Tables\Columns\TextColumn::make('title')
                    ->label('Title')
                    ->searchable()
                    ->sortable()
                    ->limit(50),


                Tables\Columns\TextColumn::make('category.name')
                    ->label('Category')
                    ->sortable()
                    ->searchable(),


                // Tables\Columns\TextColumn::make('author.name')
                //     ->label('Author')
                //     ->sortable()
                //     ->searchable(),


                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'warning' => 'draft',
                        'success' => 'published',
                    ]),


                // Tables\Columns\IconColumn::make('is_featured')
                //     ->label('Featured')
                //     ->boolean(),


                Tables\Columns\TextColumn::make('published_at')
                    ->label('Published')
                    ->dateTime()
                    ->sortable(),


                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime()
                    ->sortable(),

            ])

            ->filters([

                Tables\Filters\SelectFilter::make('category_id')
                    ->label('Category')
                    ->relationship('category', 'name'),


                Tables\Filters\SelectFilter::make('author_id')
                    ->label('Author')
                    ->relationship('author', 'name'),


                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Published',
                    ]),


                Tables\Filters\TernaryFilter::make('is_featured')
                    ->label('Featured'),

            ])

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

            'index' => Pages\ListBlogs::route('/'),

            'create' => Pages\CreateBlog::route('/create'),

            'edit' => Pages\EditBlog::route('/{record}/edit'),

        ];
    }
}