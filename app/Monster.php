<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Monster extends Model
{
    protected $fillable = [
        'name',
        'defense',
        'pv',
        'attack',
        'type_id'
    ];

    public function type()
    {
        return $this->belongsTo(MonsterType::class);
    }

    public function rarety()
    {
        return $this->belongsTo(Rarety::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
