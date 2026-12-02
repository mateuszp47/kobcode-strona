<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BlogPostResource\Pages\CreateBlogPost;
use App\Filament\Resources\BlogPostResource\Pages\EditBlogPost;
use App\Filament\Resources\BlogPostResource\Pages\ListBlogPosts;
use App\Models\BlogPost;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BlogPostResource extends Resource
{
    protected static ?string $model = BlogPost::class;

    protected static ?string $modelLabel = 'wpis';

    protected static ?string $pluralModelLabel = 'Wpisy blogowe';

    protected static ?string $navigationLabel = 'Blog';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Wpis')->schema([
                TextInput::make('title')->label('Tytuł wpisu')->required()->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function (?string $state, Set $set, ?BlogPost $record): void {
                        if ($record === null) {
                            $set('slug', filled($state) ? BlogPost::generateUniqueSlug($state) : null);
                        }
                    }),
                Textarea::make('summary')->label('Zajawka na liście wpisów')->required()->maxLength(320),
                RichEditor::make('body')
                    ->label('Treść')
                    ->toolbarButtons([
                        ['bold', 'italic', 'h2', 'h3', 'h4', 'bulletList', 'orderedList', 'blockquote', 'link'],
                        ['undo', 'redo'],
                    ])
                    ->required(),
            ])->columnSpanFull(),
            Section::make('Okładka')->schema([
                FileUpload::make('cover')->label('Zdjęcie okładkowe')
                    ->disk('public')->directory('blog')->visibility('public')
                    ->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->maxSize(4096)->preventFilePathTampering(),
                TextInput::make('cover_alt')->label('Opis alternatywny zdjęcia')
                    ->requiredWith('cover')->maxLength(255),
            ]),
            Section::make('Publikacja i SEO')->schema([
                Toggle::make('is_published')->label('Opublikuj wpis')->live()
                    ->afterStateHydrated(fn (Toggle $component, ?BlogPost $record) => $component->state($record?->published_at !== null))
                    ->helperText('Wyłącz przełącznik, aby zapisać wpis jako szkic.'),
                DateTimePicker::make('published_at')->label('Data publikacji (czas polski)')
                    ->timezone('Europe/Warsaw')->seconds(false)->native(false)
                    ->visible(fn (Get $get): bool => (bool) $get('is_published'))
                    ->helperText('Pusta data publikuje od razu. Data w przyszłości planuje publikację.'),
                TextInput::make('slug')->label('Końcówka adresu URL')->prefix('/blog/')
                    ->readOnly()->dehydrated(false)
                    ->helperText('Adres powstaje z tytułu podczas tworzenia wpisu i pozostaje stały przy edycji.'),
                TextInput::make('seo_title')->label('Tytuł SEO')->maxLength(255)
                    ->helperText('Domyślnie używany jest tytuł wpisu z nazwą KOBCODE.'),
                Textarea::make('seo_description')->label('Opis SEO')->maxLength(320)
                    ->helperText('Domyślnie używana jest zajawka wpisu.'),
            ]),
        ]);
    }

    public static function publicationData(array $data): array
    {
        $data['published_at'] = ($data['is_published'] ?? false)
            ? ($data['published_at'] ?? now())
            : null;

        unset($data['is_published']);

        return $data;
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('title')->label('Tytuł')->searchable()->sortable(),
            TextColumn::make('slug')->label('Adres')->prefix('/blog/')->searchable(),
            TextColumn::make('status')->label('Status')->badge()
                ->state(fn (BlogPost $record): string => match (true) {
                    $record->published_at === null => 'Szkic',
                    $record->published_at->isFuture() => 'Zaplanowany',
                    default => 'Opublikowany',
                })
                ->color(fn (string $state): string => match ($state) {
                    'Opublikowany' => 'success',
                    'Zaplanowany' => 'warning',
                    default => 'gray',
                }),
            TextColumn::make('published_at')->label('Data publikacji')
                ->dateTime('d.m.Y H:i', 'Europe/Warsaw')->sortable(),
        ])->defaultSort('created_at', 'desc')
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBlogPosts::route('/'),
            'create' => CreateBlogPost::route('/create'),
            'edit' => EditBlogPost::route('/{record}/edit'),
        ];
    }
}
