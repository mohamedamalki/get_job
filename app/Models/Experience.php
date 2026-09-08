<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    protected $fillable = ['resume_id', 'company', 'position',
                            'location', 'start_date', 'end_date', 'is_current'];
    public function resume(){
        return $this->belongsTo(Resume::class);
    }
}
