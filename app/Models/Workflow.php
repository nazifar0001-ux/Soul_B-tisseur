<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToTenant;

class Workflow extends Model
{
    use BelongsToTenant;

    protected $fillable = ['tenant_id', 'document_id', 'user_id', 'step_name', 'status', 'comment'];

    public function document()
    {
        return $this->belongsTo(Document::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
