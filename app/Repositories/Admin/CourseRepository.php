<?php


namespace App\Repositories\Admin;
use App\Repositories\RepositoryContract;
use App\Models\AdminModels\Course\CourseTypeModel;
class CourseRepository extends RepositoryContract
{


    public function coursetypelist($search=null)
    {
      if(!isset($search)){$search=[];}
      return CourseTypeModel::query()->where($search)->record()->get();
    }
 
}