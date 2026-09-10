<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    protected $table = 'educations' ;
    protected $fillable = ['resume_id', 'institution', 'degree', 'start_date', 'end_date'];

    public function resume(){
        return $this->belongsTo(Resume::class);
    }
}
