<?php

namespace App\Models;

use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Report extends Model
{
    use HasApiTokens, HasFactory, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'reports'; 

    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'id_user',
        'id_location',
        'title',
        'description',
        'image',
        'status',     
        'verified_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'verified_at' => 'datetime',
    ];

    protected function image(): Attribute
    {
        return Attribute::make(
            // ACCESSOR: Mengubah path menjadi URL saat data diambil
            get: function ($value) {
                return $value ? Storage::url($value) : null;
            },
            // MUTATOR: Membersihkan URL menjadi path sebelum data disimpan
            set: function ($value) {
                // Cek jika nilai yang masuk adalah URL lengkap
                if (Str::startsWith($value, 'http')) {
                    // Ganti bagian APP_URL dan /storage/ dengan string kosong,
                    // hanya menyisakan path relatifnya (misal: 'reports/namafile.jpg')
                    return Str::replace(config('app.url') . '/storage/', '', $value);
                }
                // Jika bukan URL, kembalikan nilai apa adanya
                return $value;
            }
        );
    }

    /**
     * Get the user who created the report.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    /**
     * Get the location of the reported facility.
     */
    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'id_location');
    }
}
