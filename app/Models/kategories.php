<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class kategories extends Model
{
    use HasFactory;

    protected $table = 'kategories';
    protected $fillable = ['code', 'name'];

    public function items()
    {
        return $this->hasMany(MasterItem::class, 'kategori_id');
    }
}
