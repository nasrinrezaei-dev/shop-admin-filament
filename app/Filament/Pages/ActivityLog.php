<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Spatie\Activitylog\Models\Activity;

class ActivityLog extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $navigationIcon = 'heroicon-o-clock';
    protected static ?string $navigationGroup = 'Administration';
    protected static ?int $navigationSort = 3;
    protected static ?string $navigationLabel = 'Activity Log';
    protected static string $view = 'filament.pages.activity-log';

    public static function canAccess(): bool
    {
        return auth()->user()->can('view-users');
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(Activity::query()->latest())
            ->columns([
                Tables\Columns\TextColumn::make('causer.name')
                    ->label('User')
                    ->default('System'),

                Tables\Columns\TextColumn::make('description')
                    ->label('Action'),

                Tables\Columns\TextColumn::make('subject_type')
                    ->label('Model')
                    ->formatStateUsing(fn ($state) => $state ? class_basename($state) : '-'),

                Tables\Columns\TextColumn::make('event')
                    ->badge()
                    ->colors([
                        'success' => 'created',
                        'warning' => 'updated',
                        'danger'  => 'deleted',
                    ]),

                Tables\Columns\TextColumn::make('changes')
                    ->label('Changes')
                    ->state(function (Activity $record) {
                        $changes = $record->attribute_changes;

                        if (empty($changes['attributes'] ?? null)) {
                            return '-';
                        }

                        $lines = [];
                        foreach ($changes['attributes'] as $key => $newValue) {
                            $oldValue = $changes['old'][$key] ?? 'null';
                            $lines[] = "{$key}: {$oldValue} → {$newValue}";
                        }

                        return implode(' | ', $lines);
                    })
                    ->wrap()
                    ->limit(80),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('When')
                    ->dateTime()
                    ->since()
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->poll('30s');
    }
}
