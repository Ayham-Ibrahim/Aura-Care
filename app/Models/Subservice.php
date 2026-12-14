<?php

namespace App\Models;

use App\Models\Center\Center;
use Illuminate\Database\Eloquent\Model;

class Subservice extends Model
{
    protected $fillable = [
        'name',
        'image',
        'service_id',
        'center_id',
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
    public function center()
    {
        return $this->belongsTo(Center::class);
    }

    public function manageSubservices()
    {
        return $this->hasMany(ManageSubservice::class);
    }

    /**
     * Each subservice is owned by one center, so it has one managed record.
     */
    public function manageSubservice()
    {
        return $this->hasOne(ManageSubservice::class);
    }
}
