<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessCommunicationParty extends Model
{
    protected $table = 'b0934_party';

    protected $fillable = ['account_name', 'phone_no', 'city_name', 'reference_code', 'approved_flag', 'renewal_on'];

    protected $casts = ['approved_flag' => 'boolean', 'renewal_on' => 'date'];
}
