<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MeetingMinute extends Model
{
    use SoftDeletes;

    public function meeting()
    {
        return $this->belongsTo(Meeting::class, 'id_meeting');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function comments()
    {
        return $this->hasMany(MeetingMinuteComment::class, 'id_meeting_minute');
    }
}
