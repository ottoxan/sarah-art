<?php

namespace App\Filament\Resources\Artworks\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ArtworkForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Core Artwork Details')
                    ->description('Essential details required for the artwork display')
                    ->schema([
                        TextInput::make('name')
                            ->label('Artwork Name (Arabic)')
                            ->required()
                            ->maxLength(255),

                        Select::make('category_id')
                            ->label('Category')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        TextInput::make('price')
                            ->label('Price')
                            ->required()
                            ->numeric()
                            ->prefix('SAR'),

                        FileUpload::make('image')
                            ->label('Artwork Image')
                            ->image()
                            ->directory('artworks')
                            ->disk('public')
                            ->imageEditor()
                            ->required(),
                    ])->columns(2),

                Section::make('Optional Details')
                    ->collapsible()
                    ->collapsed()
                    ->schema([
                        TextInput::make('name_en')
                            ->label('English Name')
                            ->maxLength(255),

                        Textarea::make('desc')
                            ->label('Description')
                            ->rows(3)
                            ->columnSpanFull(),

                        Toggle::make('is_active')
                            ->label('Visible in Store')
                            ->default(true),

                        TextInput::make('sort_order')
                            ->label('Display Order')
                            ->numeric()
                            ->default(0),
                    ])->columns(2),
            ]);
    }
}
