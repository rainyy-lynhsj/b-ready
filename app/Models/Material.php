<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Material extends Model
{
    use HasFactory;

    protected $fillable = [
        'module_id',
        'title',
        'type',
        'file_path',
        'external_url',
        'description',
    ];

    /**
     * The module this material belongs to.
     */
    public function module()
    {
        return $this->belongsTo(Module::class, 'module_id');
    }

    public function storageDisk(): ?string
    {
        if (! $this->file_path) {
            return null;
        }

        foreach (['local', 'public'] as $disk) {
            if (Storage::disk($disk)->exists($this->file_path)) {
                return $disk;
            }
        }

        return null;
    }

    public function downloadName(): string
    {
        $extension = pathinfo($this->file_path ?? '', PATHINFO_EXTENSION);
        $name = trim(preg_replace('/[^A-Za-z0-9_\-\. ]/', '', $this->title)) ?: 'training-material';

        return $extension && ! str_ends_with(strtolower($name), '.' . strtolower($extension))
            ? $name . '.' . $extension
            : $name;
    }

    public function presentationPreviewPath(): ?string
    {
        if ($this->type !== 'presentation' || ! $this->file_path) {
            return null;
        }

        $path = $this->file_path . '.preview.pdf';

        return Storage::disk('local')->exists($path) ? $path : null;
    }
}
