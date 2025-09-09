<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CourseCategoryResource\Pages;
use App\Filament\Resources\CourseCategoryResource\Pages\ViewCourseCategory;
use App\Filament\Resources\CourseCategoryResource\RelationManagers;
use App\Models\CourseCategory;
use App\Models\User;
use App\Models\Category;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Repeater;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Columns\ViewColumn;
use Filament\Forms\Components\SpatieTagsInput;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\MultiSelect;



class CourseCategoryResource extends Resource
{
    protected static ?string $model = CourseCategory::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
      return $form->schema([
    Section::make('Course Info')
        ->columns(2) // 
        ->schema([
            TextInput::make('course_name')
                ->label('Course Name')
                ->required()
                ->maxLength(255),

            FileUpload::make('thumbnail')
                ->label('Course Thumbnail')
                ->image()
                ->required()
                 ->preserveFilenames()
                 ->disk('public')
  // Folder under storage/app
                 ->visibility('public') 
                ->maxSize(7168), // 2MB

            RichEditor::make('course_description')
                ->label('Course Description')
                ->required(),
                 

            FileUpload::make('promovideo')
                ->label('Promo Video')
                //->acceptedFileTypes(['video/mp4', 'video/mov', 'video/avi'])
                ->maxSize(1048576) // 1GB in KB
                ->rules(['file', 'max:1048576']) 
                ->disk('public')
  // Folder under storage/app
                 ->visibility('private') 
                ->directory('public/promovideos')
                ->required()
                ->nullable(),
     Select::make('category_id')
    ->label('Category')
    ->options(Category::pluck('name', 'id'))
    ->required()
    ->searchable()
    ->preload(),

Select::make('subcat_id')
    ->label('Subcategory')
    ->options(Category::whereNotNull('subcat_id')->pluck('name', 'id'))
    ->searchable()
    ->preload(),


            Toggle::make('allowdrip')
                ->label('Allow Drip Content')
                ->default(true),

            TextInput::make('sessionno')
                ->label('Number of Sessions')
                ->numeric()
                ->minValue(1)
               ->required(),

            TextInput::make('price')
                ->label('Price')
                ->numeric()
                ->required(),
                

            TextInput::make('discount')
                ->label('Discount (%)')
                ->numeric()
                ->minValue(0)
                ->maxValue(100)
                ->required()
                ->nullable(),

            TextInput::make('tax')
                ->label('Tax (%)')
                ->required(),

            Toggle::make('freetrial')
                ->label('Free Trial Available')
                ->default(false),

            Toggle::make('enablereview')
                ->label('Enable Reviews')
                ->default(true),

            TagsInput::make('tags')
                ->label('Course Tags')
                ->suggestions(['Fitness', 'Stress Relief', 'Nutrition'])
                ->placeholder('Add tags like yoga, fitness, etc.')
                ->required(),
            /*  MultiSelect::make('tags')
    ->label('Course Tags')
    ->relationship('tags', 'name')
          ->options([
        'fitness' => 'Fitness',
        'stress_relief' => 'Stress Relief',
        'nutrition' => 'Nutrition',
    ])
    ->searchable()
    ->preload()
    ->required(),*/

            Select::make('diflevel')
                ->label('Difficulty Level')
                ->options([
                    'Beginner' => 'Beginner',
                    'Intermediate' => 'Intermediate',
                    'Advanced' => 'Advanced',
                ])
                ->default('Beginner')
               
                                ,
              /*  Select::make('created_id')->label('created-id')->required()
              ->options(User::all()->pluck('name','id')),
              Forms\Components\Select::make('updated_id')->label('updated-id')->required()
              ->options(User::all()->pluck('name','id')),*/
        ]),

    
           

    Section::make('course category Detailes')
        ->schema([
            Repeater::make('media_files')
                ->label('Media Files')
                ->schema([
                    FileUpload::make('mediafile')
                        ->label('Media File')
                        ->disk('private')
  

                         ->visibility('private') 
                         ->maxSize(1048576)
                       //->preserveFilenames()
                        ->required(),
                  
                       TextInput::make('total_time')
            ->label('Video Duration')
            ->placeholder('e.g. 00:05:30')
            ->helperText('Format: HH:MM:SS')
            ->required()
            ->mask('99:99:99')
            ->rule('regex:/^([0-1]?[0-9]|2[0-3]):[0-5][0-9]:[0-5][0-9]$/'),
                  
                     FileUpload::make('cd_thumbnail')
                        ->label('Thumbnail')
                        ->maxSize(7168)
                         ->visibility('public')  
                        ->image()
                        
                        ->required(),
                   RichEditor::make('description')
                ->label('Description')
                ->required(),
                    TextInput::make('sorting_order')
                        ->numeric()
                        ->default(1)
                        ->columns(2)
                        ->required(),

                    Toggle::make('allowdownload')
                        ->label('Allow Download')
                        ->default(false)
                        ,
                ])
                ->columns(2)
                ->createItemButtonLabel('Add Media File')
                ->columns(1)
               
               ,
        ])
       

]);
          
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('course_name')
                ->label('Course Name')
                ->searchable()
                ->sortable(),

            ImageColumn::make('thumbnail')
    ->label('Thumbnail')
    ->disk('public')           // storage/app/public
             // adjust to your subfolder if needed
    ->visibility('visible')
    ->height(60),

            TextColumn::make('course_description')
                ->label('Description')
                ->limit(50)
                ->formatStateUsing(fn ($state) => strip_tags($state))
                
                ->toggleable(),
TextColumn::make('category.name')
                ->label('Category Name')
                ->sortable()
                ->searchable(),

            TextColumn::make('subcategory.name')
                ->label('Subcategory Name')
                ->sortable()
                ->searchable(),
            TextColumn::make('sessionno')
                ->label('Sessions'),

            TextColumn::make('price')
                ->money('INR', true)
                ->label('Price'),

            TextColumn::make('discount')
                ->label('Discount %'),

            TextColumn::make('tax')
                ->label('Tax %'),

            ToggleColumn::make('allowdrip')
                ->label('Drip Allowed'),

            ToggleColumn::make('freetrial')
                ->label('Free Trial'),

            ToggleColumn::make('enablereview')
                ->label('Reviews'),

            TextColumn::make('diflevel')
                ->label('Difficulty'),

            
          /*  TextColumn::make('created_at')
                ->label('Created')
                ->dateTime()
                ->sortable(),

            TextColumn::make('updated_at')
                ->label('Updated')
                ->since(),*/

                ViewColumn::make('detailes')
                ->label('Detailes')
                ->view('components.course-category-detailes-table'),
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
         
        ];
    }
 /*    protected function mutateFormDataBeforeCreate(array $data): array
{
    unset($data['media_files']); // Prevent media_files from being saved directly
    return $data;
}
public static function mutateFormDataBeforeSave(array $data): array
{
    unset($data['media_files']);
    return $data;
}*/

    
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCourseCategories::route('/'),
            'create' => Pages\CreateCourseCategory::route('/create'),
            'edit' => Pages\EditCourseCategory::route('/{record}/edit'),
            'view' => ViewCourseCategory::route('/{record}'),
        ];
    }
 

}
