<?php

namespace App\Filament\Desk;

use App\Filament\Desk\CircleMemberResource\Pages;
use App\Models\CircleMember;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CircleMemberResource extends Resource
{
    protected static ?string $model = CircleMember::class;
    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationLabel = 'Households';
    protected static ?string $modelLabel = 'Household';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('full_name')->label('Name')->required()->maxLength(180),
                Forms\Components\Select::make('role')->label('Role')->options(['household' => 'Household', 'imam' => 'Imam', 'teacher' => 'Teacher', 'student' => 'Student', 'guest' => 'Guest'])->required(),
                Forms\Components\TextInput::make('place_name')->label('Masjid')->required()->maxLength(180),
                Forms\Components\TextInput::make('reach')->label('Phone or note')->required()->maxLength(180),
                Forms\Components\Toggle::make('active')->label('Active'),
                Forms\Components\Textarea::make('pastoral_note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('full_name')->label('Name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('role')->label('Role')->badge()->searchable(),
                Tables\Columns\TextColumn::make('place_name')->label('Masjid')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('reach')->label('Phone or note')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('active')->label('Active')->boolean(),
                Tables\Columns\TextColumn::make('pastoral_note')->label('Note')->limit(40)->toggleable(),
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
