<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessCommunicationCash extends Model
{
    protected $table = 'b0934_cash';

    protected $fillable = ['money_title', 'payer_name', 'issued_on', 'net_amount', 'chase_on', 'currency_code'];

    protected $casts = ['issued_on' => 'date', 'net_amount' => 'decimal:2', 'chase_on' => 'date'];
}
