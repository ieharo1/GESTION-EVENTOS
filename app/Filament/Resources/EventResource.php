<?php

namespace App\Filament\Resources;

use App\Models\Event;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;

class EventResource extends Resource
{
    protected static ?string $model = Event::class;
    protected static ?string $navigationIcon = 'heroicon-o-calendar';

    public static function form(Form $form): Form
    {
        return $form->schema([
            \Filament\Forms\Components\TextInput::make('title')->required(),
            \Filament\Forms\Components\Textarea::make('description'),
            \Filament\Forms\Components\DateTimePicker::make('event_date'),
            \Filament\Forms\Components\TextInput::make('location'),
            \Filament\Forms\Components\Select::make('organizer_id')->relationship('organizer', 'name')->required(),
            \Filament\Forms\Components\TextInput::make('price')->numeric()->default(0),
            \Filament\Forms\Components\TextInput::make('capacity')->numeric()->default(0),
            \Filament\Forms\Components\Toggle::make('is_published')->label('Publicado'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            \Filament\Tables\Columns\TextColumn::make('title')->searchable(),
            \Filament\Tables\Columns\TextColumn::make('organizer.name')->label('Organizador'),
            \Filament\Tables\Columns\TextColumn::make('event_date')->dateTime(),
            \Filament\Tables\Columns\TextColumn::make('location'),
            \Filament\Tables\Columns\TextColumn::make('price')->money('USD'),
            \Filament\Tables\Columns\BooleanColumn::make('is_published'),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Resources\EventResource\Pages\ListEvents::route('/'),
            'create' => \App\Filament\Resources\EventResource\Pages\CreateEvent::route('/create'),
            'edit' => \App\Filament\Resources\EventResource\Pages\EditEvent::route('/{record}/edit'),
        ];
    }
}