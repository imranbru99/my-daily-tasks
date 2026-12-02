<?php

namespace App\Filament\Desk;

use App\Filament\Desk\MineTaskResource\Pages;
use App\Models\MineTask;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MineTaskResource extends Resource
{
    protected static ?string $model = MineTask::class;

    protected static ?string $navigationIcon = 'heroicon-o-user';

    protected static ?string $navigationLabel = 'Mine';

    protected static ?string $modelLabel = 'My Daily Tasks';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('task')->label('Task')->required()->maxLength(180),
                Forms\Components\Select::make('mood')->label('Mood')->options(['heavy' => 'Heavy', 'even' => 'Even', 'light' => 'Light'])->required(),
                Forms\Components\TextInput::make('stake')->label('Why I care')->required()->maxLength(180),
                Forms\Components\Toggle::make('done')->label('Done'),
                Forms\Components\Textarea::make('private_note')->label('Private note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('task')->label('Task')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('mood')->label('Mood')->badge()->searchable(),
                Tables\Columns\TextColumn::make('stake')->label('Why I care')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('done')->label('Done')->boolean(),
                Tables\Columns\TextColumn::make('private_note')->label('Private note')->limit(40)->toggleable(),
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
