<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PostResource\Pages;
use App\Models\Post;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $modelLabel = 'пост';

    protected static ?string $pluralModelLabel = 'новости';

    public static function form(Form $form): Form
    {
        return $form
            ->columns(1)
            ->schema([
                FileUpload::make('image')
                    ->label('Изображение')
                    ->nullable()
                    ->image()
                    ->directory('posts'),

                TextInput::make('title')
                    ->label('Заголовок')
                    ->required(),

                Textarea::make('text')
                    ->label('Текст')
                    ->rows(10)
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID'),

                Tables\Columns\ImageColumn::make('image')
                    ->label('Изображение')
                    ->height(50)
                    ->extraImgAttributes(['style' => 'border-radius: 8px'])
                    ->placeholder('Не задано'),

                Tables\Columns\TextColumn::make('title')
                    ->label('Заголовок'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Опубликовано')
                    ->dateTime(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('id', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPosts::route('/'),
            'create' => Pages\CreatePost::route('/create'),
            'edit' => Pages\EditPost::route('/{record}/edit'),
        ];
    }
}
