<?php

namespace App\Filament\Resources\ReadingProgress\Schemas;

use App\Models\Book;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class ReadingProgressForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Lecture')
                    ->columns(2)
                    ->components([
                        Select::make('user_id')
                            ->label('Utilisateur')
                            ->relationship('user', 'email')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('book_id')
                            ->label('Livre')
                            ->relationship('book', 'title')
                            ->searchable()
                            ->preload()
                            ->live()
                            ->afterStateUpdated(function (Set $set, mixed $state): void {
                                $book = filled($state) ? Book::query()->find($state) : null;

                                if ($book?->page_count) {
                                    $set('page_count', $book->page_count);
                                }
                            })
                            ->required(),
                        TextInput::make('current_page')
                            ->label('Page actuelle')
                            ->numeric()
                            ->default(1)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Get $get, Set $set) => self::syncPercentage($get, $set))
                            ->minValue(1),
                        TextInput::make('page_count')
                            ->label('Nombre de pages')
                            ->numeric()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Get $get, Set $set) => self::syncPercentage($get, $set))
                            ->minValue(1),
                        TextInput::make('percentage')
                            ->label('Pourcentage')
                            ->readOnly()
                            ->helperText('Calcule automatiquement a partir de la page actuelle.')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(100),
                        Select::make('status')
                            ->label('Statut')
                            ->options([
                                'in_progress' => 'En cours',
                                'completed' => 'Termine',
                                'paused' => 'En pause',
                            ])
                            ->default('in_progress')
                            ->required(),
                    ]),
                Section::make('Temps et dates')
                    ->columns(2)
                    ->components([
                        TextInput::make('total_time_ms')
                            ->label('Temps total (ms)')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),
                        TextInput::make('session_time_ms')
                            ->label('Temps session (ms)')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),
                        DateTimePicker::make('last_read_at')
                            ->label('Derniere lecture'),
                        DateTimePicker::make('started_at')
                            ->label('Commence le'),
                        DateTimePicker::make('completed_at')
                            ->label('Termine le'),
                    ]),
            ]);
    }

    private static function syncPercentage(Get $get, Set $set): void
    {
        $pageCount = (int) ($get('page_count') ?? 0);
        $currentPage = (int) ($get('current_page') ?? 0);

        if ($pageCount <= 0 || $currentPage <= 0) {
            return;
        }

        $percentage = round(min(100, ($currentPage / $pageCount) * 100), 1);

        $set('percentage', $percentage);

        if ($percentage >= 100) {
            $set('status', 'completed');

            if (blank($get('completed_at'))) {
                $set('completed_at', now());
            }
        }
    }
}
