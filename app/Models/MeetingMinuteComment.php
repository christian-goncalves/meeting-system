<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MeetingMinuteComment extends Model
{
    use SoftDeletes;

    public function minute()
    {
        return $this->belongsTo(MeetingMinute::class, 'id_meeting_minute');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}
