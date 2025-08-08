<div>
    @if ($getState())
        {{-- Jika ada path gambar, tampilkan gambar dari storage --}}
        <img 
            src="{{ Illuminate\Support\Facades\Storage::url($getState()) }}" 
            alt="Gambar Bukti" 
            style="max-height: 300px; border-radius: 5px; margin-top: 10px;"
        >
    @else
        {{-- Jika tidak ada gambar, tampilkan pesan --}}
        <div 
            style="
                padding: 20px; 
                border: 1px dashed #ccc; 
                border-radius: 5px; 
                text-align: center; 
                color: #888;
                margin-top: 10px;
            "
        >
            Tidak ada gambar bukti yang diunggah.
        </div>
    @endif
</div>
