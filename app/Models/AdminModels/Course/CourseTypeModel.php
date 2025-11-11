<?php

namespace App\Models\AdminModels\Course;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Record;

class CourseTypeModel extends Record
{
    use SoftDeletes;

    protected $table = 'course_types';   // change if your table name is different

    protected $fillable = [
		'academic_id',
        'user_id',
		'course_type',
        'sequence',
        'description',
        'status',
    ];

    protected $casts = [
        'sequence' => 'integer',
        'description' => 'string',
        'status' => 'string',
    ];

	
}
