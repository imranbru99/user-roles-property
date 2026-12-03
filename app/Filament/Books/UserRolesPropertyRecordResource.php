<?php

namespace App\Filament\Books;

use App\Filament\Books\UserRolesPropertyRecordResource\Pages;
use App\Models\UserRolesPropertyRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class UserRolesPropertyRecordResource extends Resource
{
    protected static ?string $model = UserRolesPropertyRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'User Roles Property';

    protected static ?string $modelLabel = 'User Roles Property';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('property_code')->label('Property code')->required()->maxLength(180),
                Forms\Components\TextInput::make('address_line')->label('Address')->required()->maxLength(180),
                Forms\Components\DatePicker::make('available_on')->label('Available'),
                Forms\Components\Toggle::make('keys_ready')->label('Keys ready'),
                Forms\Components\DatePicker::make('opened_on')->label('Opened'),
                Forms\Components\TextInput::make('balance_due')->label('Balance')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('property_code')->label('Property code')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('address_line')->label('Address')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('available_on')->label('Available')->date()->sortable(),
                Tables\Columns\IconColumn::make('keys_ready')->label('Keys ready')->boolean(),
                Tables\Columns\TextColumn::make('opened_on')->label('Opened')->date()->sortable(),
                Tables\Columns\TextColumn::make('balance_due')->label('Balance')->searchable()->sortable(),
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
