<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    // Kolom yang boleh diisi lewat form/API
    protected $fillable = [
        'user_id', 'type', 'title', 'amount', 'category', 'note', 'date'
    ];

    // Relasi: satu transaksi milik satu user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}