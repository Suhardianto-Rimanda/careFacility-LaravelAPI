<?php

namespace App\Filament\Resources;

use Carbon\Carbon;
use Filament\Forms;
use Filament\Tables;
use App\Models\Report;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Resources\Resource;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\ReportResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\ReportResource\RelationManagers;

class ReportResource extends Resource
{
    protected static ?string $model = Report::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-chart-bar';

    protected static ?string $navigationLabel = 'Report Facility';

    protected static ?string $navigationGroup = 'Data Management';

    public static function canCreate(): bool
    {
        return false;
    }
    
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Laporan')
                    ->schema([
                        Forms\Components\TextInput::make('user.name')
                            ->label('Pelapor')
                            ->disabled(),
                        Forms\Components\TextInput::make('location.name_location')
                            ->label('Lokasi')
                            ->disabled(),
                        Forms\Components\TextInput::make('title')
                            ->label('Judul Laporan')
                            ->disabled(),
                        Forms\Components\Textarea::make('description')
                            ->label('Deskripsi')
                            ->disabled()
                            ->columnSpanFull(),
                        Forms\Components\ViewField::make('image')
                            ->label('Gambar Bukti')
                            ->view('filament.fields.image-viewer'),
                    ])->columns(2),

                Forms\Components\Section::make('Aksi Admin')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->options([
                                'Pending' => 'Pending',
                                'Verified' => 'Verified',
                                'Rejected' => 'Rejected',
                            ])
                            ->required(),
                        Forms\Components\DateTimePicker::make('verified_at')
                            ->label('Waktu Verifikasi'),
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('Pelapor')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('location.name_location')
                    ->label('Lokasi')
                    ->searchable()
                    ->sortable(),
                ImageColumn::make('image')
                    ->label('Gambar')
                    ->disk('public')
                    ->visibility('public')
                    ->circular()
                    ->size(60),
                TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->limit(30),
                TextColumn::make('description'),
                BadgeColumn::make('status')
                    ->colors([
                        'warning' => 'Pending',
                        'success' => 'Verified',
                        'danger' => 'Rejected',
                    ]),
                TextColumn::make('created_at')
                    ->label('Waktu Laporan')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
                TextColumn::make('verified_at')
                    ->label('Waktu Verifikasi')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
                TextColumn::make('updated_at'),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'Pending' => 'Pending',
                        'Verified' => 'Verified',
                        'Rejected' => 'Rejected',
                    ]),
            ])
            ->actions([
                Action::make('Cetak PDF')
                    ->label('Cetak PDF')
                    ->icon('heroicon-o-printer')
                    ->color('info')
                    ->action(function (Report $record) {
                        // Buat PDF dari view dengan data laporan
                        return response()->streamDownload(function () use ($record) {
                            echo Pdf::loadView('pdf.report', ['report' => $record])->stream();
                        }, 'laporan-' . $record->id . '.pdf');
                    }),
                Tables\Actions\EditAction::make(),
                Tables\Actions\ViewAction::make(),
            ])
            ->headerActions([
                Action::make('Cetak Laporan Bulanan')
                    ->label('Cetak Laporan Bulanan')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('primary')
                    // Form ini akan muncul dalam sebuah modal saat tombol diklik
                    ->form([
                        Forms\Components\DatePicker::make('month')
                            ->label('Pilih Bulan dan Tahun')
                            ->native(false) // Menggunakan kalender kustom Filament
                            ->displayFormat('F Y') // Format tampilan: January 2025
                            ->closeOnDateSelection() // Otomatis tutup setelah memilih
                            ->required(),
                    ])
                    // Logika yang dijalankan setelah form di-submit
                    ->action(function (array $data) {
                        $selectedDate = Carbon::parse($data['month']);
                        $year = $selectedDate->year;
                        $month = $selectedDate->month;
                        // Menggunakan nama bulan dalam bahasa Indonesia
                        $monthName = $selectedDate->translatedFormat('F'); 

                        // Ambil semua laporan pada bulan dan tahun yang dipilih
                        $reports = Report::with(['user', 'location'])
                            ->whereYear('created_at', $year)
                            ->whereMonth('created_at', $month)
                            ->get();

                        // Nama file yang akan diunduh
                        $fileName = 'laporan-bulanan-' . strtolower($monthName) . '-' . $year . '.pdf';

                        // Buat PDF dari view dengan data yang diperlukan
                        return response()->streamDownload(function () use ($reports, $monthName, $year) {
                            echo Pdf::loadView('pdf.monthly-report', [
                                'reports' => $reports,
                                'monthName' => $monthName,
                                'year' => $year,
                            ])->stream();
                        }, $fileName);
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListReports::route('/'),
            // 'create' => Pages\CreateReport::route('/create'),
            'view' => Pages\ViewReport::route('/{record}'),
            'edit' => Pages\EditReport::route('/{record}/edit'),
        ];
    }
}
