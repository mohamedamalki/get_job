<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PersonalInfo extends Model
{
    protected $fillable = ['resume_id', 'first_name', 'last_name',
                            'job_title', 'email', 'phone', 'country',
                            'city', 'summary', 'photo', 'linkedin_url', 'portfolio_url'];

    public function resume(){
        return $this->belongsTo(Resume::class);
    }
}
