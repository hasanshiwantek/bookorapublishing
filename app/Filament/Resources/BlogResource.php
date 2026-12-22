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
                 * HOW TO WRITE THE POST (not saved to the database; every mode saves to "content")
                 * - Markdown: paste the article as Markdown (## headings, - lists, | tables |).
                 *   It is turned into HTML when you save (see app/Support/BlogMarkdown.php),
                 *   including the FAQ accordion. After saving, the post opens in HTML mode.
                 * - Normal editor: the usual editor with toolbar buttons.
                 * - HTML code: paste or write your own HTML (div, h1, p, classes, styles...).
                 * Opening a post that already contains custom HTML picks "HTML code" by itself,
                 * so saving never strips that HTML.
                 */
                Forms\Components\Radio::make('content_mode')
                    ->label('How do you want to write this post?')
                    ->options([
                        'markdown' => 'Markdown (easiest: paste from your AI tool)',
                        'editor' => 'Normal editor',
                        'html' => 'HTML code',
                    ])
                    ->inline()
                    ->reactive()
                    ->dehydrated(false)
                    ->afterStateHydrated(function (Forms\Components\Radio $component, callable $get) {
                        $content = \App\Support\BlogSeo::strip((string) $get('content'));
                        if (trim(strip_tags($content)) === '') {
                            $component->state('markdown');          // new post
                        } elseif (preg_match('/<(p|h[2-6]|section|article|span|table|style)[\s>]|\sstyle=/i', $content)) {
                            $component->state('html');              // custom HTML the normal editor would strip
                        } else {
                            $component->state('editor');
                        }
                    })
                    ->columnSpanFull(),


                Forms\Components\Textarea::make('content')
                    ->label('Content (Markdown)')
                    ->required()
                    ->rows(25)
                    ->extraInputAttributes(['style' => 'font-family: Consolas, Monaco, monospace; font-size: 13px; line-height: 1.5;', 'spellcheck' => 'false'])
                    ->helperText(new \Illuminate\Support\HtmlString(
                        'Ask your AI tool: <em>"Give me this article in Markdown. Use ## for section headings, ### for sub-headings, '
                        . '- for bullet lists, Markdown tables for tables, and put the FAQ under ## Frequently Asked Questions '
                        . 'with each question as a ### heading and its answer below it."</em> Then paste the result here. '
                        . 'Do not include the post title or featured image. When you save, it becomes the finished post '
                        . '(headings, lists, tables and the click-to-open FAQ), and the post then opens in HTML code mode.'
                    ))
                    ->afterStateHydrated(fn (Forms\Components\Textarea $component, $state) => $component->state(\App\Support\BlogSeo::strip($state)))
                    ->dehydrateStateUsing(fn ($state, callable $get) => \App\Support\BlogSeo::attach(static::seoValues($get), \App\Support\BlogMarkdown::toHtml($state)))
                    ->visible(fn (callable $get) => $get('content_mode') === 'markdown')
                    ->columnSpanFull(),


                Forms\Components\RichEditor::make('content')
                    ->label('Content')
                    ->required()
                    ->afterStateHydrated(fn (Forms\Components\RichEditor $component, $state) => $component->state(\App\Support\BlogSeo::strip($state)))
                    ->dehydrateStateUsing(fn ($state, callable $get) => \App\Support\BlogSeo::attach(static::seoValues($get), $state))
                    ->visible(fn (callable $get) => $get('content_mode') === 'editor')
                    ->columnSpanFull(),


                Forms\Components\Textarea::make('content')
                    ->label('Content (HTML code)')
                    ->required()
                    ->rows(25)
                    ->extraInputAttributes(['style' => 'font-family: Consolas, Monaco, monospace; font-size: 13px; line-height: 1.5;', 'spellcheck' => 'false'])
                    ->helperText('Paste the HTML of the post body only. The post title and featured image are added by the page, so do not repeat them here.')
                    ->afterStateHydrated(fn (Forms\Components\Textarea $component, $state) => $component->state(\App\Support\BlogSeo::strip($state)))
                    ->dehydrateStateUsing(fn ($state, callable $get) => \App\Support\BlogSeo::attach(static::seoValues($get), $state))
                    ->visible(fn (callable $get) => $get('content_mode') === 'html')
                    ->columnSpanFull(),


                /*
                 * SEO (Google search)
                 * Saved WITHOUT a database change: these four values are stored as a hidden note at
                 * the top of the post content (see app/Support/BlogSeo.php). Empty fields fall back to
                 * the post title / excerpt on the page.
                 */
                Forms\Components\Section::make('SEO (Google search)')
                    ->description('How this post appears in Google. Leave a field empty to use the post title and excerpt instead.')
                    ->schema([
                        Forms\Components\TextInput::make('seo_title')
                            ->label('SEO Title')
                            ->helperText('The blue headline in Google results. Best 30 to 60 characters. Empty = post title + " | Bookora Publishing".')
                            ->maxLength(120)
                            ->dehydrated(false)
                            ->lazy()
                            ->afterStateHydrated(fn (Forms\Components\TextInput $component, $record) => $component->state(\App\Support\BlogSeo::read($record?->content)['title']))
                            ->columnSpanFull(),

                        Forms\Components\Textarea::make('seo_description')
                            ->label('SEO Description')
                            ->helperText('The text under the headline in Google results. Best 120 to 160 characters. Empty = the excerpt.')
                            ->rows(3)
                            ->maxLength(300)
                            ->dehydrated(false)
                            ->lazy()
                            ->afterStateHydrated(fn (Forms\Components\Textarea $component, $record) => $component->state(\App\Support\BlogSeo::read($record?->content)['description']))
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('seo_tags')
                            ->label('SEO Tags')
                            ->helperText('Comma-separated, e.g. book publishing, self-publishing, KDP. Added to the page\'s keywords tag.')
                            ->maxLength(255)
                            ->dehydrated(false)
                            ->afterStateHydrated(fn (Forms\Components\TextInput $component, $record) => $component->state(\App\Support\BlogSeo::read($record?->content)['tags'])),

                        Forms\Components\TextInput::make('seo_keyword')
                            ->label('Focus Keyword')
                            ->helperText('The main phrase you want this post to rank for. Used only for the checklist below; not shown on the page.')
                            ->maxLength(100)
                            ->dehydrated(false)
                            ->lazy()
                            ->afterStateHydrated(fn (Forms\Components\TextInput $component, $record) => $component->state(\App\Support\BlogSeo::read($record?->content)['keyword'])),

                        Forms\Components\Placeholder::make('seo_checklist')
                            ->label('SEO checklist')
                            ->content(function (callable $get) {
                                $rows = '';
                                foreach (\App\Support\BlogSeo::checks((string) $get('seo_keyword'), [
                                    'seo_title' => $get('seo_title'), 'title' => $get('title'),
                                    'seo_description' => $get('seo_description'), 'excerpt' => $get('excerpt'),
                                    'content' => $get('content'), 'slug' => $get('slug'),
                                ]) as [$ok, $text]) {
                                    $rows .= '<li style="margin:3px 0;color:' . ($ok ? '#15803d' : '#b45309') . '">'
                                        . ($ok ? '&#10004; ' : '&#9888; ') . e($text) . '</li>';
                                }
                                return new \Illuminate\Support\HtmlString('<ul style="list-style:none;padding:0;margin:0">' . $rows . '</ul>'
                                    . '<p style="margin-top:6px;font-size:12px;color:#6b7280">Updates when you leave a field. Content changes are counted after you click outside the content box.</p>');
                            })
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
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


    /** The SEO field values from the form, to be saved with the content. */
    protected static function seoValues(callable $get): array
    {
        return [
            'title' => $get('seo_title'),
            'description' => $get('seo_description'),
            'tags' => $get('seo_tags'),
            'keyword' => $get('seo_keyword'),
        ];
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