<?php

namespace App\Filament\Resources\LectureResource\Pages;

use App\Filament\Resources\LectureResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewLecture extends ViewRecord
{
    protected static string $resource = LectureResource::class;

    // Sama seperti ViewStudent, tidak ada aksi yang bisa dilakukan
    // dari halaman detail ini.
    protected function getHeaderActions(): array
    {
        return [
            // Actions\EditAction::make(), // Tidak ada aksi edit
        ];
    }
}
