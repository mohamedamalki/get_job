<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PersonalInfo extends Model
{
    protected $table = 'personal_infos';
    protected $fillable = [ 'first_name', 'last_name',
                            'email', 'phone', 'location',
                            'photo', 'linkedin_url', 'portfolio_url'];

    public function user(){
        return $this->belongsTo(User::class);
    }
}
