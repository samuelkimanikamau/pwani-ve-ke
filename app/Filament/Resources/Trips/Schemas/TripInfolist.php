<?php

namespace App\Filament\Resources\Trips\Schemas;

use Filament\Infolists\Components\KeyValueEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TripInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Trip Details')
                    ->columnSpanFull()
                    ->columns(3)
                    ->schema([
                        TextEntry::make('title')
                            ->weight('bold')
                            ->size('lg')
                            ->columnSpanFull(),
                        TextEntry::make('description')
                            ->columnSpanFull()
                            ->placeholder('-'),
                        TextEntry::make('status')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'generated' => 'success',
                                'saved' => 'info',
                                'draft' => 'gray',
                                default => 'gray',
                            }),
                        TextEntry::make('duration_days')
                            ->label('Duration')
                            ->formatStateUsing(fn (int $state) => $state . ' ' . ($state === 1 ? 'day' : 'days')),
                        TextEntry::make('estimated_budget')
                            ->label('Estimated Budget')
                            ->money('KES')
                            ->placeholder('-'),
                    ]),

                Grid::make(2)->columnSpanFull()->schema([
                    Section::make('Preferences')
                        ->schema([
                            KeyValueEntry::make('preferences')
                                ->hiddenLabel()
                                ->columnSpanFull(),
                        ]),

                    Section::make('Stats')
                        ->schema([
                            TextEntry::make('views_count')
                                ->label('Views')
                                ->numeric(),
                            TextEntry::make('uuid')
                                ->label('Share URL')
                                ->formatStateUsing(fn (string $state) => url('/trips/' . $state))
                                ->copyable(),
                            TextEntry::make('session_id')
                                ->label('Session')
                                ->placeholder('-'),
                            TextEntry::make('created_at')
                                ->dateTime('l, F j, Y g:i A'),
                        ]),
                ]),

                Section::make('Conversation History')
                    ->columnSpanFull()
                    ->collapsed()
                    ->schema([
                        TextEntry::make('conversation')
                            ->hiddenLabel()
                            ->formatStateUsing(function ($state) {
                                if (empty($state)) {
                                    return 'No conversation history.';
                                }

                                $html = '';
                                foreach ($state as $msg) {
                                    $role = ucfirst($msg['role'] ?? 'unknown');
                                    $content = e($msg['content'] ?? '');
                                    $color = $msg['role'] === 'user' ? 'blue' : 'green';
                                    $html .= "<p><strong style='color:{$color}'>{$role}:</strong> {$content}</p>";
                                }

                                return $html;
                            })
                            ->html()
                            ->columnSpanFull(),
                    ]),

                Section::make('Trip Items')
                    ->columnSpanFull()
                    ->collapsed()
                    ->schema([
                        TextEntry::make('items_summary')
                            ->hiddenLabel()
                            ->state(function ($record) {
                                $items = $record->items;
                                if ($items->isEmpty()) {
                                    return 'No items generated yet.';
                                }

                                $html = '';
                                $grouped = $items->groupBy('day_number');
                                foreach ($grouped as $day => $dayItems) {
                                    $html .= "<h4 style='margin-top:12px;font-weight:bold'>Day {$day}</h4><ul>";
                                    foreach ($dayItems as $item) {
                                        $cost = $item->estimated_cost ? ' — KES ' . number_format($item->estimated_cost) : '';
                                        $html .= "<li>{$item->time_slot} <strong>{$item->title}</strong> ({$item->type}){$cost}</li>";
                                    }
                                    $html .= '</ul>';
                                }

                                return $html;
                            })
                            ->html()
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
