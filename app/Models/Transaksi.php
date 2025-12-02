<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\DetilTransaksi;

class Transaksi extends Model
{
    protected $fillable = ['kode', 'total', 'status'];
    public function detailTransaksi()
    {
        return $this->hasMany(DetilTransaksi::class);
    }
}
