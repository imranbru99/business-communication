<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessCommunicationRecord extends Model
{
    protected $table = 'b0934_record';

    protected $fillable = ['job_title', 'booked_for', 'charge_amt', 'window_start', 'balance_due', 'sequence_no'];

    protected $casts = ['booked_for' => 'datetime', 'charge_amt' => 'decimal:2', 'window_start' => 'datetime', 'balance_due' => 'decimal:2'];
}
