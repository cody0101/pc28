<?php

namespace App\Admin\Repositories;

use App\Models\Odds as Model;
use Dcat\Admin\Repositories\EloquentRepository;

class Odd extends EloquentRepository
{
    /**
     * Model.
     *
     * @var string
     */
    protected $eloquentClass = Model::class;
}
