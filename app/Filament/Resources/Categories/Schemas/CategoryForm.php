<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Category & Collection Details')
                    ->description('Manage display information and spotlight card banner for this collection')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        FileUpload::make('image')
                            ->label('Cover / Showcase Image')
                            ->image()
                            ->directory('categories')
                            ->disk('public')
                            ->imageEditor()
                            ->columnSpanFull(),

                        TextInput::make('name')
                            ->label('Category Name (Arabic)')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (string $operation, ?string $state, $set): void {
                                if ($operation === 'create' && filled($state)) {
                                    $set('slug', Str::slug($state));
                                }
                            }),

                        TextInput::make('slug')
                            ->label('Slug')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),

                        TextInput::make('name_en')
                            ->label('English Name')
                            ->maxLength(255),

                        TextInput::make('badge')
                            ->label('Badge / Ribbon Text')
                            ->placeholder('e.g. مقتنيات نادرة')
                            ->maxLength(255),

                        TextInput::make('suitable_for')
                            ->label('Suitable For')
                            ->placeholder('e.g. عشاق التميز وخريجات الموسم')
                            ->maxLength(255),

                        TextInput::make('sort_order')
                            ->label('Display Order')
                            ->required()
                            ->numeric()
                            ->default(0),

                        Textarea::make('description')
                            ->label('Collection Description')
                            ->rows(3)
                            ->placeholder('Brief poetic description of this collection')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
