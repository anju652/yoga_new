<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CustomerResource\Pages;
use App\Filament\Resources\CustomerResource\RelationManagers;
use App\Models\Customer;
use App\Models\geo_country;
use App\Models\geo_location;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Select;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\FileUpload;
use Illuminate\Support\Facades\Hash;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\DateTimePicker;
use Illuminate\Support\Facades\DB;
use Filament\Forms\Components\Textarea;

class CustomerResource extends Resource
{
    protected static ?string $model = Customer::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
               Forms\Components\TextInput::make('first_name')->required(),
               Forms\Components\TextInput::make('last_name')->required(),
               Forms\Components\TextInput::make('email')->email()->required(),
               // TextInput::make('password')->password()->required(),
               //Forms\Components\TextInput::make('confirm-password')->password()->required() ,
                //TextInput::make('mobile')->maxLength(15)->required(),
                TextInput::make('height')->numeric()->label('Height (cm)'),
                TextInput::make('weight')->numeric()->label('Weight (kg)'),
                 Forms\Components\TextInput::make('phone')->label('Mobile Number')->required(),
             TextArea::make('address')->required(),
               Select::make('country')
                            ->label('Country')
                            ->options(function () {
                                $options = [];
                                foreach (geo_country::all() as $country) {
                                    $options[$country->name] = $country->name . ' (' . $country->code . ')';
                                }
                                return $options;
                            }),
             /*  Select::make('city')
                           
                            ->options(function () {
                                $options = [];
                                foreach (geo_location::all() as $city) {
                                    $options[$city->name] = $city->name ;
                                }
                                return $options;
                            }),*/
                            
                 Select::make('zip')
                    ->label('Pincode')
                    ->options(function () {
                        return DB::table('geo_locations')
                            ->whereNotNull('pin')
                            
                            ->pluck('pin')
                            ->mapWithKeys(fn ($pin) => [$pin => (string) $pin]);
                    })
                    ->searchable()
                    ->reactive()
                    ->afterStateUpdated(function (callable $set, $state) {
                        $location = DB::table('geo_locations')->where('pin', $state)->first();

                        if ($location) {
                            $set('city', $location->name);
                        } else {
                            $set('city', '');
                        }
                    }),

                TextInput::make('city')
                    ->label('City')
                    ->readOnly()
                    ,
               
                Toggle::make('is_active')->default(true),
              
                
        ]);
               
           
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
            Tables\Columns\TextColumn::make('first_name')->searchable()->sortable(),
            Tables\Columns\TextColumn::make('last_name'),
            Tables\Columns\TextColumn::make('email'),
           // Tables\Columns\TextColumn::make('mobile')->sortable(),
            Tables\Columns\TextColumn::make('address')->limit(30),
            Tables\Columns\TextColumn::make('country'),
            Tables\Columns\TextColumn::make('city'),
            Tables\Columns\TextColumn::make('zip'),
            Tables\Columns\TextColumn::make('height'),
            Tables\Columns\TextColumn::make('weight'),
              Tables\Columns\TextColumn::make('phone')->label('Mobile Number'),
            Tables\Columns\IconColumn::make('is_active')
                ->boolean()
                ->label('Active'),
                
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
            'index' => Pages\ListCustomers::route('/'),
            'create' => Pages\CreateCustomer::route('/create'),
            'edit' => Pages\EditCustomer::route('/{record}/edit'),
        ];
    }
   


}
