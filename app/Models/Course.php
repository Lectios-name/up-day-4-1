<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $guarded =['id'];

    public function application()
    {
        return $this->hasMany(Application::class);
    }
}
