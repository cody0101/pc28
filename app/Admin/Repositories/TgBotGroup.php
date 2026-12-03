<?php

namespace App\Admin\Repositories;

use App\Models\TgBotGroup as Model;
use Dcat\Admin\Repositories\EloquentRepository;

class TgBotGroup extends EloquentRepository
{
    /**
     * Model.
     *
     * @var string
     */
    protected $eloquentClass = Model::class;
}
