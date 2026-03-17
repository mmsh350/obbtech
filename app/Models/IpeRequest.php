<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IpeRequest extends Model
{
    protected $fillable = [
        'user_id',
        'trackingId',
        'reply',
        'status',
        'tnx_id',
        'refno',
        'refunded_at',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function transactions()
    {
        return $this->belongsTo(Transaction::class, 'tnx_id');
    }
}
