<?php

namespace App\Admin\Repositories;

use App\Models\TgBotAd as Model;
use Dcat\Admin\Repositories\EloquentRepository;

class TgBotAd extends EloquentRepository
{
    /**
     * Model.
     *
     * @var string
     */
    protected $eloquentClass = Model::class;
}
