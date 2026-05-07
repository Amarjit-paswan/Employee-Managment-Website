<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    //
    protected $fillable = [
            'name',
            'email',
            'phone',
            'department_id',
            'designation',
            'salary',
            'joining_date',
            'status',
            'profile_photo'
        ];

    public function department(){
        return $this->belongsTo(Department::class);
    }

    public function getFormattedJoiningDateAttribute()
    {
        return Carbon::parse($this->joining_date)
                    ->format('d-M-Y');
    }
    public function getFormattedStatusAttribute(){
        
        return ucfirst($this->status);
    }
}
