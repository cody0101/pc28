<?php

namespace App\Admin\Repositories;

use App\Models\BotKeyboard as Model;
use Dcat\Admin\Repositories\EloquentRepository;

class BotKeyboard extends EloquentRepository
{
    /**
     * Model.
     *
     * @var string
     */
    protected $eloquentClass = Model::class;
}
