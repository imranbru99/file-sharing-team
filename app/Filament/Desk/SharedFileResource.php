<?php

namespace App\Filament\Desk;

use App\Filament\Desk\SharedFileResource\Pages;
use App\Models\SharedFile;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SharedFileResource extends Resource
{
    protected static ?string $model = SharedFile::class;

    protected static ?string $navigationIcon = 'heroicon-o-share';

    protected static ?string $navigationLabel = 'Shares';

    protected static ?string $modelLabel = 'File Sharing Team';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('file_name')->label('File')->required()->maxLength(180),
                Forms\Components\TextInput::make('team')->label('Team')->required()->maxLength(180),
                Forms\Components\TextInput::make('shared_by')->label('Shared by')->required()->maxLength(180),
                Forms\Components\DatePicker::make('on_date')->label('Date'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('file_name')->label('File')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('team')->label('Team')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('shared_by')->label('Shared by')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('on_date')->label('Date')->date()->sortable(),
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
