<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MeetingAgenda extends Model
{
    use SoftDeletes;

    public function meeting()
    {
        return $this->belongsTo(Meeting::class, 'id_meeting');
    }
}
