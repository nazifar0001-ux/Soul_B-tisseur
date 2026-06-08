<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToTenant;

class DocumentVersion extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'document_id', 'user_id', 'file_path', 'file_name',
        'mime_type', 'file_size', 'checksum', 'version_number', 'comment'
    ];

    public function document()
    {
        return $this->belongsTo(Document::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
