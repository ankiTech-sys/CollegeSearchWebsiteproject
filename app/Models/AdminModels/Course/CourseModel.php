<?php

namespace App\Models\AdminModels\Course;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Record;

class CourseModel extends Record
{
    use SoftDeletes;

    protected $table = 'courses';   // change if your table name is different

    protected $fillable = [
		'academic_id',
        'user_id',
		'course_name',
		'course_type_id',
		'eligibility',
        'sequence',
        'description',
        'status',
    ];

    protected $casts = [
        'sequence' => 'integer',
        'description' => 'string',
        'status' => 'string',
    ];



	public function courseType()
	{
		return $this->belongsTo(CourseTypeModel::class, 'course_type_id');
	}
}
