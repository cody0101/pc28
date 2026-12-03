<?php

namespace App\Admin\Repositories;

use App\Models\Azresult as Model;
use Dcat\Admin\Repositories\EloquentRepository;

class Azresult extends EloquentRepository
{
    /**
     * Model.
     *
     * @var string
     */
    protected $eloquentClass = Model::class;
}
