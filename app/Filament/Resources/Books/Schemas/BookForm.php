<?php

namespace App\Filament\Resources\Books\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BookForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),
                TextInput::make('author')
                    ->required(),
                FileUpload::make('image')
                    ->image()
                    ->disk('download')
                    ->directory('books')
                    ->visibility('public')
                    ->deletable(),
            ]);
    }
}
