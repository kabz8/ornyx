<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    use HasFactory;

    protected $fillable = ['supplier_id','purchase_date','item_name','quantity','unit_cost','total_cost','notes'];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
}
