<?php

namespace App\Admin\Repositories;

use App\Models\Azbet as Model;
use Dcat\Admin\Repositories\EloquentRepository;

class Azbet extends EloquentRepository
{
    /**
     * Model.
     *
     * @var string
     */
    protected $eloquentClass = Model::class;
}
