<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    protected $fillable = ['donor_name', 'amount', 'tujuan', 'message', 'bukti'];

    public const TUJUAN = [
        'Korban Bencana Alam',
        'Panti Asuhan',
        'Pendidikan',
        'Kesehatan',
        'Rumah Ibadah',
    ];
}