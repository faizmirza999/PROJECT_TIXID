<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;



class Schedule extends Model
{
    use SoftDeletes;

    protected $fillable = ['cinema_id','movie_id','hours','price'];

    protected function casts(): array
    {
        return [
           'hours' => 'array'
        ];
    }

    public function cinema(){
        return $this->belongsTo(Cinema::class);
    }

    public function movie(){
        return $this->belongsTo(Movie::class);
    }

    public function tickets(){
        return $this->hasMany(Ticket::class);
    }
}
