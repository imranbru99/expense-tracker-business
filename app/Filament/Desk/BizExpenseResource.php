<?php

namespace App\Filament\Desk;

use App\Filament\Desk\BizExpenseResource\Pages;
use App\Models\BizExpense;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BizExpenseResource extends Resource
{
    protected static ?string $model = BizExpense::class;

    protected static ?string $navigationIcon = 'heroicon-o-receipt-percent';

    protected static ?string $navigationLabel = 'Expenses';

    protected static ?string $modelLabel = 'Expense Tracker Business';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('vendor')->label('Vendor')->required()->maxLength(180),
                Forms\Components\TextInput::make('amount')->label('Amount')->numeric(),
                Forms\Components\Select::make('category')->label('Category')->options(['travel' => 'Travel', 'supplies' => 'Supplies', 'rent' => 'Rent', 'other' => 'Other'])->required(),
                Forms\Components\Toggle::make('has_receipt')->label('Receipt filed'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('vendor')->label('Vendor')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('amount')->label('Amount')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('category')->label('Category')->badge()->searchable(),
                Tables\Columns\IconColumn::make('has_receipt')->label('Receipt filed')->boolean(),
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

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
