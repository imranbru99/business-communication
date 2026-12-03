<?php

namespace App\Filament\Books;

use App\Filament\Books\BusinessCommunicationDiaryResource\Pages;
use App\Models\BusinessCommunicationDiary;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BusinessCommunicationDiaryResource extends Resource
{
    protected static ?string $model = BusinessCommunicationDiary::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationLabel = 'Diary · Hearthpoint';

    protected static ?string $modelLabel = 'Diary · Hearthpoint';

    protected static ?int $navigationSort = 6;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('entry_title')->label('Entry')->required()->maxLength(180),
                Forms\Components\DatePicker::make('happened_on')->label('Happened'),
                Forms\Components\TextInput::make('owner_name')->label('Owner')->required()->maxLength(180),
                Forms\Components\TextInput::make('minutes_spent')->label('Minutes')->numeric(),
                Forms\Components\Toggle::make('public_flag')->label('Visible to the team'),
                Forms\Components\Textarea::make('diary_note')->label('Extra note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('entry_title')->label('Entry')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('happened_on')->label('Happened')->date()->sortable(),
                Tables\Columns\TextColumn::make('owner_name')->label('Owner')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('minutes_spent')->label('Minutes')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('public_flag')->label('Visible to the team')->boolean(),
                Tables\Columns\TextColumn::make('diary_note')->label('Extra note')->limit(40)->toggleable(),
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
