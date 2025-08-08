<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LocationResource\Pages;
use App\Models\Location;
use Filament\Forms;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class LocationResource extends Resource
{
    protected static ?string $model = Location::class;

    // --- PENYESUAIAN ---
    protected static ?string $navigationIcon = 'heroicon-o-map-pin';
    protected static ?string $navigationLabel = 'Lokasi Facility';
    protected static ?string $navigationGroup = 'Data Management';
    protected static ?int $navigationSort = 5; // Mengatur urutan di sidebar

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Mengelompokkan field dalam 'Section' agar lebih rapi
                Section::make('Detail Lokasi')
                    ->schema([
                        TextInput::make('name_location')
                            ->label('Nama Lokasi (e.g., Gedung TI - Lab Pemrograman)')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('category')
                            ->label('Kategori (e.g., Laboratorium, Ruang Kelas, Toilet)')
                            ->required()
                            ->maxLength(255),
                        Textarea::make('description')
                            ->label('Deskripsi Tambahan (Opsional)')
                            ->columnSpanFull(), // Membuat field ini memakan lebar penuh
                    ])->columns(2), // Menampilkan field dalam 2 kolom
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name_location')
                    ->label('Nama Lokasi')
                    ->searchable() // Menambahkan fitur pencarian
                    ->sortable(),  // Menambahkan fitur pengurutan
                TextColumn::make('category')
                    ->label('Kategori')
                    ->searchable()
                    ->sortable(),
                // Menampilkan jumlah laporan yang terkait dengan lokasi ini
                TextColumn::make('reports_count')->counts('reports')
                    ->label('Jumlah Laporan')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Dibuat Pada')
                    ->dateTime('d M Y') // Format tanggal lebih mudah dibaca
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true), // Kolom bisa disembunyikan
            ])
            ->filters([
                // Filter bisa ditambahkan di sini jika diperlukan
            ])
            ->actions([
                // Menambahkan tombol View di samping Edit dan Delete
                Tables\Actions\ViewAction::make(),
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
            'index' => Pages\ListLocations::route('/'),
            'create' => Pages\CreateLocation::route('/create'),
            'view' => Pages\ViewLocation::route('/{record}'),
            'edit' => Pages\EditLocation::route('/{record}/edit'),
        ];
    }
}
