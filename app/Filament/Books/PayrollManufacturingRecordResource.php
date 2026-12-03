<?php

namespace App\Filament\Books;

use App\Filament\Books\PayrollManufacturingRecordResource\Pages;
use App\Models\PayrollManufacturingRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PayrollManufacturingRecordResource extends Resource
{
    protected static ?string $model = PayrollManufacturingRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Payroll Manufacturing';

    protected static ?string $modelLabel = 'Payroll Manufacturing';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('pay_period')->label('Pay period')->required()->maxLength(180),
                Forms\Components\TextInput::make('worker_name')->label('Worker')->required()->maxLength(180),
                Forms\Components\TextInput::make('hours_worked')->label('Hours')->numeric(),
                Forms\Components\TextInput::make('machine_code')->label('Machine')->required()->maxLength(180),
                Forms\Components\TextInput::make('owner_name')->label('Owner')->required()->maxLength(180),
                Forms\Components\TextInput::make('handler_name')->label('Handler')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('pay_period')->label('Pay period')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('worker_name')->label('Worker')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('hours_worked')->label('Hours')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('machine_code')->label('Machine')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('owner_name')->label('Owner')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('handler_name')->label('Handler')->searchable()->sortable(),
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
