<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Meeting extends Model
{
    use SoftDeletes;

    public function organization()
    {
        return $this->belongsTo(Organization::class, 'id_organization');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_created_by');
    }

    public function attachments()
    {
        return $this->hasMany(MeetingAttachment::class, 'id_meeting');
    }
}
