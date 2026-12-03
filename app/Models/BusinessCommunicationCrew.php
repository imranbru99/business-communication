<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessCommunicationCrew extends Model
{
    protected $table = 'b0934_crew';

    protected $fillable = ['crew_name', 'role_title', 'shift_name', 'station_name', 'review_on', 'crew_note'];

    protected $casts = ['review_on' => 'date'];
}
