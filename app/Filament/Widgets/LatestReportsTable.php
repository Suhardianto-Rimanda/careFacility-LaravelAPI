<?php

namespace App\Filament\Widgets;

use Filament\Tables;
use App\Models\Report;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use App\Filament\Resources\ReportResource;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestReportsTable extends BaseWidget
{
    protected static ?int $sort = 3;
    protected int | string | array $columnSpan = 'full';
    public function table(Table $table): Table
    {
        return $table
            ->query(ReportResource::getEloquentQuery())
            ->defaultPaginationPageOption(5)
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('title')->label('Judul')->searchable(),
                TextColumn::make('user.name')->label('Pelapor')->searchable(),
                BadgeColumn::make('status')
                    ->colors([
                        'warning' => 'Pending',
                        'success' => 'Verified',
                        'danger' => 'Rejected',
                    ]),
                TextColumn::make('created_at')->label('Waktu Laporan')->since(),
            ])
            ->actions([
                Tables\Actions\Action::make('Lihat')
                    ->url(fn (Report $record): string => ReportResource::getUrl('view', ['record' => $record])),
            ]);
    }
}