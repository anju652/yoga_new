<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PurchaseReportResource\Pages;
use App\Filament\Resources\PurchaseReportResource\RelationManagers;
use App\Models\CourseEnroll;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Barryvdh\DomPDF\Facade\Pdf;

use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Table ;

use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Tables\Concerns\InteractsWithTable;

class PurchaseReportResource extends Resource implements HasForms
{
    use InteractsWithForms,InteractsWithTable;
    protected static ?string $model = \App\Models\CourseEnroll::class;

    
         protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
     protected static ?string $modelLabel = 'Purchase Report';

         protected static string $view = 'filament.pages.purchase-report';
    protected static ?string $navigationGroup = 'Reports';
    protected static ?string $title = 'Purchase Report';
   public static function form(Form $form): Form
    {
        return $form
            ->schema([
                ]);
               
           
    }
    
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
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
            'index' => Pages\ListPurchaseReports::route('/'),
            'create' => Pages\CreatePurchaseReport::route('/create'),
            'view' => Pages\ViewPurchaseReport::route('/{record}'),
            'edit' => Pages\EditPurchaseReport::route('/{record}/edit'),
            
        ];
    }
}
