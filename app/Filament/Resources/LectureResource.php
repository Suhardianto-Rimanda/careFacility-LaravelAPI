<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LectureResource\Pages;
use App\Models\Lecture;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model; // Import Model

class LectureResource extends Resource
{
    protected static ?string $model = Lecture::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationLabel = 'Data Dosen';
    protected static ?string $navigationGroup = 'Manajemen Pengguna';
    protected static ?int $navigationSort = 3;

    // --- Menonaktifkan Tombol "New Lecture" ---
    public static function canCreate(): bool
    {
        return false;
    }

    // --- Menonaktifkan Halaman Edit ---
    public static function canEdit(Model $record): bool
    {
        return false;
    }

    // Form ini hanya akan digunakan untuk halaman "View"
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('user.name')->label('Nama Akun')->disabled(),
                TextInput::make('user.email')->label('Email Akun')->disabled(),
                TextInput::make('name_lecture')->label('Nama Profil')->disabled(),
                TextInput::make('NIDN')->label('NIDN')->disabled(),
                TextInput::make('department')->label('Departemen')->disabled(),
                TextInput::make('phone_number')->label('No. Telepon')->disabled(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')->label('Nama Akun')->searchable()->sortable(),
                TextColumn::make('NIDN')->label('NIDN')->searchable(),
                TextColumn::make('department')->label('Departemen')->searchable(),
                TextColumn::make('created_at')->label('Waktu Daftar')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                // Hanya sisakan aksi untuk melihat detail
                Tables\Actions\ViewAction::make(),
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
            'index' => Pages\ListLectures::route('/'),
            // Halaman create dan edit tidak lagi diperlukan
            // 'create' => Pages\CreateLecture::route('/create'),
            // 'edit' => Pages\EditLecture::route('/{record}/edit'),
            'view' => Pages\ViewLecture::route('/{record}'),
        ];
    }
}
