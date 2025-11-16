<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    protected $fillable = [
        'title',
        'description',
        'status',
        'user_id',
        'agency_id',
        'is_locked',
        'locked_by_id',
        'lock_expires_at',
        'priority',
        'type',
        'latitude',
        'longitude',
        'address_text',
        'internal_notes',
    ];
    public function employee()
    {
        return $this->belongsTo(User::class, 'locked_by_id');
    }
    public function client()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
