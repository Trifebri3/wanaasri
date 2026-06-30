<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    protected $fillable = [
        'name', 'role_id', 'role_en', 'type', 'photo', 'linkedin', 'instagram', 'order'
    ];

    public function getRoleAttribute()
    {
        return app()->getLocale() === 'en' ? $this->role_en : $this->role_id;
    }
}
