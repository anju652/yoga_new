<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CourseEnrollResource\Pages;
use App\Filament\Resources\CourseEnrollResource\RelationManagers;
use App\Models\CourseEnroll;
use App\Models\Customer;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use App\Models\CourseCategory;
use Filament\Forms\Components\MultiSelect;
use Illuminate\Support\Facades\DB;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Grid;
use Illuminate\Support\Carbon;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\{TextColumn, BadgeColumn};
use Filament\Forms\Components\TextInput;


class CourseEnrollResource extends Resource
{
    protected static ?string $model = CourseEnroll::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    
   




    public static function form(Form $form): Form
    {
        return $form
        
        ->schema([
            /*Forms\Components\Select::make('customer_id')
                ->label('Customer')
                ->options(Customer::pluck('first_name', 'id'))
                ->searchable()
                ->required(),

            MultiSelect::make('course_ids') 
                ->label('Courses')
                ->options(\App\Models\CourseCategory::pluck('course_name', 'id'))
                ->required()
                ->default(fn (?CourseEnroll $record) =>
                $record
                    ? CourseEnroll::where('customer_id', $record->customer_id)->pluck('course_id')->toArray()
                    : []),*/
                Select::make('customer_id')
                ->label('Customer')
                ->options(
                    Customer::query()
                        ->whereNotNull('first_name')
                        ->pluck('first_name', 'id')
                        ->toArray()
                )
                ->searchable()
                ->required(),

            MultiSelect::make('course_ids') 
                ->label('Courses')
                ->options(
                    CourseCategory::query()
                        ->whereNotNull('course_name')
                        ->pluck('course_name', 'id')
                        ->toArray()
                )
                ->required()
                ->default(fn (?CourseEnroll $record) =>
                    $record
                        ? CourseEnroll::where('customer_id', $record->customer_id)->pluck('course_id')->toArray()
                        : []
                ),
 
              Grid::make(2)
                ->schema([
                    
                DateTimePicker::make('start_date')
                    ->label('Start Date')
                    ->required()
                    ->seconds(false)
                    ->afterStateUpdated(function ($state, Set $set, Get $get) {
                        // Example: reset end_date if start_date changes
                        $set('end_date', null);
                    })
                    ->rules(function (Get $get) {
                        return [
                            'required',
                            'date',
                            'after_or_equal:today',
                            function ($attribute, $value, $fail) use ($get) {
                                $endDate = $get('end_date');
                                if ($endDate && $value  && Carbon::parse($value)->gt(Carbon::parse($endDate))) {
                                    $fail('Start date must be before or equal to end date.');
                                }
                            },
                        ];
                    }),

                DateTimePicker::make('end_date')
                    ->label('End Date')
                    ->required()
                    ->reactive()
                    ->seconds(false)
                    ->rules(function (Get $get) {
                        return [
                            
                            'date',
                            function ($attribute, $value, $fail) use ($get) {
                                $startDate = $get('start_date');
                                if ($startDate && Carbon::parse($value)->lt(Carbon::parse($startDate))) {
                                    $fail('End date must be after or equal to start date.');
                                }
                            },
                        ];
                    }),


                    Radio::make('free_or_paid')
                    ->label('Free or Paid')
                    ->options([
                        'free' => 'Free',
                        'paid' => 'Paid',
                    ])
                    ->required()
                    ->reactive(),

                DateTimePicker::make('paymentDetail.paymentdate')
                    ->label('Paid Date')
                    ->required(fn ($get) => $get('free_or_paid') === 'paid')
                    ->visible(fn ($get) => $get('free_or_paid') === 'paid'),
                ]),

                Select::make('payment_type')
        ->label('Payment Type')
        ->options([
            'cash' => 'Cash',
            'card' => 'Card',
            'upi' => 'UPI',
            'other' => 'Other',
        ])
        ->required(fn ($get) => $get('free_or_paid') === 'paid')
        ->visible(fn ($get) => $get('free_or_paid') === 'paid'),

    // Transaction Number
    TextInput::make('transactionno')
        ->label('Transaction Number')
        ->required(fn ($get) => $get('free_or_paid') === 'paid')
        ->visible(fn ($get) => $get('free_or_paid') === 'paid'),

    // Amount
    
    TextInput::make('amount')
        ->label('Amount')
        ->numeric()
        ->required(fn ($get) => $get('free_or_paid') === 'paid')
        ->visible(fn ($get) => $get('free_or_paid') === 'paid'),
        ]);
}


protected static function isPaid(?\App\Models\CourseEnroll $record): bool
{
    return $record?->free_or_paid === 'paid';
}

public static function table(Table $table): Table
{
    return $table
        ->columns([
            TextColumn::make('customer.first_name')
                ->label('Customer')
                ->searchable(),

            TextColumn::make('course.course_name')
                ->label('Course')
                ->searchable(),

            TextColumn::make('start_date')
                ->label('Start Date')
                ->dateTime('M d, Y H:i:s'),

            TextColumn::make('end_date')
                ->label('End Date')
               ->dateTime('M d, Y H:i:s'),

            TextColumn::make('free_or_paid')
                ->label('Type')
                ->badge()
                ->colors([
                    'success' => 'free',
                    'warning' => 'paid',
                ])
                ->formatStateUsing(fn ($state) => ucfirst($state)),
                TextColumn::make('paid_date')
                    ->label('Paid Date')
                    ->date()
                    ->formatStateUsing(function ($state, $record) {
                        return $record && $record->free_or_paid === 'paid' ? $state : null;
                    }),

                TextColumn::make('payment.transactionno')
                    ->label('Transaction No')
                    ->formatStateUsing(function ($state, $record) {
                        return $record && $record->free_or_paid === 'paid' ? $state : null;
                    }),

                TextColumn::make('payment.amount')
                    ->label('Amount')
                    ->money('INR')
                    ->formatStateUsing(function ($state, $record) {
                        return $record && $record->free_or_paid === 'paid' ? $state : null;
                    }),


            TextColumn::make('created_at')
                ->label('Enrolled On')
                ->dateTime(),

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
 public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::getEloquentQuery()
            ->with(['customer', 'course', 'payment'])->orderByDesc('created_at');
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
            'index' => Pages\ListCourseEnrolls::route('/'),
            'create' => Pages\CreateCourseEnroll::route('/create'),
            'edit' => Pages\EditCourseEnroll::route('/{record}/edit'),
        ];
    }
}
