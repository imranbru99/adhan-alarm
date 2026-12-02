<?php

namespace App\Filament\Desk;

use App\Filament\Desk\AdhanSetResource\Pages;
use App\Models\AdhanSet;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AdhanSetResource extends Resource
{
    protected static ?string $model = AdhanSet::class;

    protected static ?string $navigationIcon = 'heroicon-o-clock';

    protected static ?string $navigationLabel = 'Adhan';

    protected static ?string $modelLabel = 'Adhan Alarm';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('alarm_label')->label('Alarm')->required()->maxLength(180),
                Forms\Components\Select::make('salah_name')->label('Salah')->options(['fajr' => 'Fajr', 'dhuhr' => 'Dhuhr', 'asr' => 'Asr', 'maghrib' => 'Maghrib', 'isha' => 'Isha'])->required(),
                Forms\Components\TextInput::make('city_name')->label('City')->required()->maxLength(180),
                Forms\Components\DatePicker::make('alarm_for')->label('Day'),
                Forms\Components\TextInput::make('minutes_before')->label('Minutes before')->numeric(),
                Forms\Components\TextInput::make('voice_name')->label('Muadhin voice')->required()->maxLength(180),
                Forms\Components\Toggle::make('enabled')->label('Enabled'),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('alarm_label')->label('Alarm')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('salah_name')->label('Salah')->badge()->searchable(),
                Tables\Columns\TextColumn::make('city_name')->label('City')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('alarm_for')->label('Day')->date()->sortable(),
                Tables\Columns\TextColumn::make('minutes_before')->label('Minutes before')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('voice_name')->label('Muadhin voice')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('enabled')->label('Enabled')->boolean(),
                Tables\Columns\TextColumn::make('note')->label('Note')->limit(40)->toggleable(),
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
