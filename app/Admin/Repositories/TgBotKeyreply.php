<?php

namespace App\Admin\Repositories;

use App\Models\TgBotKeyreply as Model;
use Dcat\Admin\Repositories\EloquentRepository;

class TgBotKeyreply extends EloquentRepository
{
    /**
     * Model.
     *
     * @var string
     */
    protected $eloquentClass = Model::class;
}
