<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Attachment extends Model
{
    use HasFactory;

    protected $fillable = [
        'entry_id', 'user_id',
        'original_name', 'stored_name', 'file_path',
        'disk', 'mime_type', 'file_type', 'file_size',
    ];

    public function entry(): BelongsTo
    {
        return $this->belongsTo(Entry::class);
    }

    public function getUrlAttribute(): string
    {
        return route('attachments.show', $this->id);
    }

    public function getFileSizeHumanAttribute(): string
    {
        $bytes = $this->file_size;
        if ($bytes < 1024)       return $bytes.' B';
        if ($bytes < 1048576)    return round($bytes / 1024, 1).' KB';
        return round($bytes / 1048576, 1).' MB';
    }

    public function isImage(): bool
    {
        return $this->file_type === 'image';
    }

    public function delete(): bool|null
    {
        Storage::disk($this->disk)->delete($this->file_path);
        return parent::delete();
    }
}
