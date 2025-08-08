<?php

namespace App\Filament\Resources\StudentResource\Pages;

use App\Filament\Resources\StudentResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewStudent extends ViewRecord
{
    protected static string $resource = StudentResource::class;

    // Karena kita sudah menonaktifkan fitur Edit di Resource utama,
    // tidak perlu menambahkan tombol aksi di sini. Halaman ini
    // akan murni berfungsi sebagai halaman "hanya lihat".
    protected function getHeaderActions(): array
    {
        return [
            // Actions\EditAction::make(), // Tidak ada aksi edit
        ];
    }
}