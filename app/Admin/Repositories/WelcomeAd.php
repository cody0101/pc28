<?php

namespace App\Admin\Repositories;

use App\Models\WelcomeAd as Model;
use Dcat\Admin\Repositories\EloquentRepository;

class WelcomeAd extends EloquentRepository
{
    /**
     * Model.
     *
     * @var string
     */
    protected $eloquentClass = Model::class;
}
