<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessCommunicationSupply extends Model
{
    protected $table = 'b0934_supply';

    protected $fillable = ['supplier_name', 'item_name', 'pack_qty', 'lead_days', 'min_order', 'tax_number'];

    protected $casts = [];
}
