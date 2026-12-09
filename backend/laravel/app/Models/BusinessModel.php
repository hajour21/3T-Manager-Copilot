<?php

namespace App\Models;

use App\Models\Concerns\ReadOnlyBusinessModel;
use Illuminate\Database\Eloquent\Model;

abstract class BusinessModel extends Model
{
    use ReadOnlyBusinessModel;

    protected $connection = 'business';

    public $timestamps = false;

    protected $guarded = [];
}
