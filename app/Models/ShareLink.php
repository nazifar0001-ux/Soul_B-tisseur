<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToTenant;

class ShareLink extends Model
{
    use BelongsToTenant;

    protected $fillable = ['document_id', 'token', 'password', 'expires_at', 'tenant_id'];

    public function document()
    {
        return $this->belongsTo(Document::class);
    }
}
