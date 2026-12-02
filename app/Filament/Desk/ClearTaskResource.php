<?php

namespace App\Filament\Desk;

use App\Filament\Desk\ClearTaskResource\Pages;
use App\Models\ClearTask;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ClearTaskResource extends Resource
{
    protected static ?string $model = ClearTask::class;

    protected static ?string $navigationIcon = 'heroicon-o-list-bullet';

    protected static ?string $navigationLabel = 'Clear';

    protected static ?string $modelLabel = 'Clear Task List';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('task')->label('Task')->required()->maxLength(180),
                Forms\Components\TextInput::make('next_action')->label('Next action')->required()->maxLength(180),
                Forms\Components\Toggle::make('clear')->label('Clear enough'),
                Forms\Components\Textarea::make('fog')->label('What is still vague')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('task')->label('Task')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('next_action')->label('Next action')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('clear')->label('Clear enough')->boolean(),
                Tables\Columns\TextColumn::make('fog')->label('What is still vague')->limit(40)->toggleable(),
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
