<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BannerResource\Pages;
use App\Filament\Resources\BannerResource\RelationManagers;
use App\Models\Banner;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Database\Eloquent\Relations\Relation;
use App\Models\Category;
use Filament\Forms\Components\Select;

class BannerResource extends Resource
{
    protected static ?string $model = Banner::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
              Forms\Components\TextInput::make('banner_name')->required(),
              Forms\Components\TextInput::make('short_name')->required(),
               Forms\Components\FileUpload::make('image')->required()->disk('public')
  // Folder under storage/app
    ->visibility('public')->required() ,
              Select::make('section')
                  ->options([
                        'Header,' => 'Header',
                        'Footer' => 'Footer',
                        'Middle' => 'Middle',
                  ]),
              Forms\Components\Select::make('category_id')->label('category-name')
              ->options(Category::all()->pluck('name','id')),
               Forms\Components\Toggle::make('active')->default(true),
            ]);
           
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('banner_name'),
                Tables\Columns\TextColumn::make('short_name'),
                Tables\Columns\ImageColumn::make('image')
    ->disk('public')            
    ->height(60),
                Tables\Columns\TextColumn::make('category.name')->label('category-name'),
                Tables\Columns\TextColumn::make('section'),
                Tables\Columns\BooleanColumn::make('active'),

            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                 Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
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
            'index' => Pages\ListBanners::route('/'),
            'create' => Pages\CreateBanner::route('/create'),
            'edit' => Pages\EditBanner::route('/{record}/edit'),
        ];
    }
}
