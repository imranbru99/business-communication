<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessCommunicationDiary extends Model
{
    protected $table = 'b0934_diary';

    protected $fillable = ['entry_title', 'happened_on', 'owner_name', 'minutes_spent', 'public_flag', 'diary_note'];

    protected $casts = ['happened_on' => 'date', 'public_flag' => 'boolean'];
}
