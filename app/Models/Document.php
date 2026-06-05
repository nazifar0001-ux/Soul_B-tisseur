<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Scout\Searchable;

class Document extends Model
{
    use BelongsToTenant, SoftDeletes, Searchable;

    protected $fillable = [
        'tenant_id', 'folder_id', 'user_id', 'title', 'status',
        'extracted_text', 'metadata', 'retention_until',
        'is_signed', 'signature_hash'
    ];

    protected $casts = [
        'metadata' => 'array',
        'retention_until' => 'date',
        'is_signed' => 'boolean',
    ];

    public function folder()
    {
        return $this->belongsTo(Folder::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function versions()
    {
        return $this->hasMany(DocumentVersion::class);
    }

    public function currentVersion()
    {
        return $this->hasOne(DocumentVersion::class)->latestOfMany();
    }

    public function workflows()
    {
        return $this->hasMany(Workflow::class);
    }

    public function toSearchableArray()
    {
        return [
            'id' => (int) $this->id,
            'title' => $this->title,
            'extracted_text' => $this->extracted_text,
            'metadata' => json_encode($this->metadata),
            'tenant_id' => (int) $this->tenant_id,
        ];
    }
}
