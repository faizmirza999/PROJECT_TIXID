<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Movie extends Model
{
    //
    use SoftDeletes;
    protected $fillable = ['title', 'genre', 'duration', 'director', 'description', 'age_rating', 'poster', 'actived'];

    public function schedules()
    {
        // hasMany karena 1 movie bisa punya banyak schedule
        // hasOne karena 1 movie hanya punya 1 schedule
        return $this->hasMany(Schedule::class);

    }


}
