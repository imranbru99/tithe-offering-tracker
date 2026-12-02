<?php

namespace App\Filament\Desk;

use App\Filament\Desk\OfferingGiftResource\Pages;
use App\Models\OfferingGift;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class OfferingGiftResource extends Resource
{
    protected static ?string $model = OfferingGift::class;

    protected static ?string $navigationIcon = 'heroicon-o-gift';

    protected static ?string $navigationLabel = 'Gifts';

    protected static ?string $modelLabel = 'Tithe and Offering Tracker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('giver_name')->label('Giver')->required()->maxLength(180),
                Forms\Components\DatePicker::make('given_on')->label('Sunday'),
                Forms\Components\Select::make('fund_name')->label('Fund')->options(['general' => 'General', 'mission' => 'Mission', 'building' => 'Building', 'mercy' => 'Mercy'])->required(),
                Forms\Components\TextInput::make('amount')->label('Amount')->numeric(),
                Forms\Components\Toggle::make('receipt_sent')->label('Receipt sent'),
                Forms\Components\Select::make('method')->label('Method')->options(['cash' => 'Cash', 'check' => 'Check', 'card' => 'Card'])->required(),
                Forms\Components\Textarea::make('memo')->label('Memo')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('giver_name')->label('Giver')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('given_on')->label('Sunday')->date()->sortable(),
                Tables\Columns\TextColumn::make('fund_name')->label('Fund')->badge()->searchable(),
                Tables\Columns\TextColumn::make('amount')->label('Amount')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('receipt_sent')->label('Receipt sent')->boolean(),
                Tables\Columns\TextColumn::make('method')->label('Method')->badge()->searchable(),
                Tables\Columns\TextColumn::make('memo')->label('Memo')->limit(40)->toggleable(),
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
