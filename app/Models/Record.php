<?php


namespace App\Models;


use App\Helper\NewEloquentBuilder;
use Carbon\Carbon;
use http\Env\Request;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log;

class Record extends Model
{
    use SoftDeletes;

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
 
            if (in_array('academic_id', $model->fillable))
                $model->academic_id = auth()->user()->active_academic_session->id;

       
            if (in_array('user_id', $model->fillable))
                $model->user_id = auth()->user()->id;

            if (in_array('start_date', $model->fillable))
                $model->start_date = Carbon::createFromDate($model->start_date)->format('Y-m-d');

            if (in_array('end_date', $model->fillable))
                $model->end_date = Carbon::createFromDate($model->end_date)->format('Y-m-d');
});

        static::updating(function ($model) {

            if (in_array('start_date', $model->fillable))
                $model->start_date = Carbon::createFromDate($model->start_date)->format('Y-m-d');

            if (in_array('end_date', $model->fillable))
                $model->end_date = Carbon::createFromDate($model->end_date)->format('Y-m-d');

        });

    }

    public function scopeRecord($query)
    {
        $table=$this->getTable();
        /**
         * table get school_id,branch_id,academic_id,finance_id
         */
      
      Log::info(auth()->user()->academic_id);

        if (in_array('academic_id', $this->fillable))
            $query = $query->where($table.'.academic_id', auth()->user()->academic_id);

   
        return $query;
    }

    public function newEloquentBuilder($query)
    {
        return new NewEloquentBuilder($query);
    }

}
