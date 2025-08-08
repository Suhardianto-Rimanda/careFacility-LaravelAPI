<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StudentResource\Pages;
use App\Models\Student;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model; // Import Model

class StudentResource extends Resource
{
    protected static ?string $model = Student::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?string $navigationLabel = 'Data Mahasiswa';
    protected static ?string $navigationGroup = 'Manajemen Pengguna';
    protected static ?int $navigationSort = 2;

    // --- Menonaktifkan Tombol "New Student" ---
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
                TextInput::make('name_student')->label('Nama Profil')->disabled(),
                TextInput::make('NIM')->label('NIM')->disabled(),
                TextInput::make('major')->label('Jurusan')->disabled(),
                TextInput::make('entry_year')->label('Tahun Masuk')->disabled(),
                TextInput::make('phone_number')->label('No. Telepon')->disabled(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')->label('Nama Akun')->searchable()->sortable(),
                TextColumn::make('NIM')->label('NIM')->searchable(),
                TextColumn::make('major')->label('Jurusan')->searchable(),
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
            'index' => Pages\ListStudents::route('/'),
            // Halaman create dan edit tidak lagi diperlukan
            // 'create' => Pages\CreateStudent::route('/create'),
            // 'edit' => Pages\EditStudent::route('/{record}/edit'),
            'view' => Pages\ViewStudent::route('/{record}'),
        ];
    }
}