<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CategoryResource\Pages;
use App\Filament\Resources\CategoryResource\RelationManagers;
use App\Models\Category;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Filament\Forms\Components\TextInput;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
              Forms\Components\TextInput::make('name')->required(),
              Forms\Components\Textarea::make('description')->required(),
              Forms\Components\FileUpload::make('imageurl')->required()->disk('public')
  // Folder under storage/app
    ->visibility('public') ,
           /*   Forms\Components\Select::make('created_id')->label('created-id')->required()
              ->options(User::all()->pluck('name','id')),
              Forms\Components\Select::make('updated_id')->label('updated-id')->required()
              ->options(User::all()->pluck('name','id')),*/
              Forms\Components\Select::make('subcat_id')->label('subcat_id')
              ->options(Category::all()->pluck('name','id')),
               Forms\Components\Toggle::make('active')->default(true),
                
                 TextInput::make('code')
                ->default(fn () => bin2hex(random_bytes(8)))
                ->disabled() // show but make read-only
                ,
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')->label('code'),
                Tables\Columns\TextColumn::make('name'),
                Tables\Columns\TextColumn::make('description'),
             Tables\Columns\ImageColumn::make('imageurl')
    ->disk('public')                // Laravel's public disk = storage/app/public
             // Folder inside storage/app/public (if any)
    ->visibility('visible')
    ->height(60),
               /* Tables\Columns\TextColumn::make('user.name')->label('created by'),
                Tables\Columns\TextColumn::make('updated_id')->label('updated-id'),
                Tables\Columns\TextColumn::make('created_date')->label('created date'),
                Tables\Columns\TextColumn::make('updated_date')->label('updated date'),*/
                Tables\Columns\BooleanColumn::make('active'),
                Tables\Columns\TextColumn::make('category.name')->label('sub-category name'),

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
            'index' => Pages\ListCategories::route('/'),
            'create' => Pages\CreateCategory::route('/create'),
            'edit' => Pages\EditCategory::route('/{record}/edit'),
        ];
    }
    public function coderandom(Model $code)
    {
        $uniquecode=Str::random_bytes(8);
        $code['code']=$uniquecode;
        $code->save();

    }
}
