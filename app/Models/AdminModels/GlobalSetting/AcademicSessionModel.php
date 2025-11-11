<?php

namespace App\Models\AdminModels\GlobalSetting;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Record;

class AcademicSessionModel extends Record
{
    use SoftDeletes;

    protected $table = 'academic_session';   // change if your table name is different

    protected $fillable = [
		'academic_session',		
        'start_date',
        'end_date',
        'default_at',
    ];

    protected $casts = [
        'start_date' => 'date:Y-m-d',
        'end_date'   => 'date:Y-m-d',
    ];
}
