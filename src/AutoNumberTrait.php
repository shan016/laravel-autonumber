<?php

namespace Shan016\AutoNumber;

use Shan016\AutoNumber\Observers\AutoNumberObserver;

trait AutoNumberTrait
{
    /**
     * Boot the autonumber trait for a model.
     *
     * The listener is registered directly because observe() instantiates the
     * model, which Laravel 13 does not allow while the model is booting.
     *
     * @return void
     */
    public static function bootAutoNumberTrait()
    {
        static::saving(AutoNumberObserver::class.'@saving');
    }

    /**
     * Return the autonumber configuration array for this model.
     *
     * @return array
     */
    abstract public function getAutoNumberOptions();
}
