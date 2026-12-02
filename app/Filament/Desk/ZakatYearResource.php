<?php

namespace App\Filament\Desk;

use App\Filament\Desk\ZakatYearResource\Pages;
use App\Models\ZakatYear;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ZakatYearResource extends Resource
{
    protected static ?string $model = ZakatYear::class;

    protected static ?string $navigationIcon = 'heroicon-o-gift';

    protected static ?string $navigationLabel = 'Zakat';

    protected static ?string $modelLabel = 'Zakat Calculator';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('hawl_label')->label('Hawl')->required()->maxLength(180),
                Forms\Components\DatePicker::make('due_on')->label('Due'),
                Forms\Components\TextInput::make('wealth')->label('Zakatable wealth')->numeric(),
                Forms\Components\TextInput::make('nisab_used')->label('Nisab used')->numeric(),
                Forms\Components\TextInput::make('zakat_due')->label('Zakat due')->numeric(),
                Forms\Components\Toggle::make('paid')->label('Paid'),
                Forms\Components\Select::make('madhhab')->label('Madhhab')->options(['hanafi' => 'Hanafi', 'maliki' => 'Maliki', 'shafii' => 'Shafii', 'hanbali' => 'Hanbali'])->required(),
                Forms\Components\Textarea::make('working')->label('Working notes')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('hawl_label')->label('Hawl')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('due_on')->label('Due')->date()->sortable(),
                Tables\Columns\TextColumn::make('wealth')->label('Zakatable wealth')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('nisab_used')->label('Nisab used')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('zakat_due')->label('Zakat due')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('paid')->label('Paid')->boolean(),
                Tables\Columns\TextColumn::make('madhhab')->label('Madhhab')->badge()->searchable(),
                Tables\Columns\TextColumn::make('working')->label('Working notes')->limit(40)->toggleable(),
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
