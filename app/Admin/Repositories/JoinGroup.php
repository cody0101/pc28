<?php

namespace App\Admin\Repositories;

use App\Models\JoinGroups as Model;
use Dcat\Admin\Repositories\EloquentRepository;

class JoinGroup extends EloquentRepository
{
    /**
     * Model.
     *
     * @var string
     */
    protected $eloquentClass = Model::class;
}
