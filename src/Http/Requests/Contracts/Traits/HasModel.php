<?php

namespace Hans\Valravn\Http\Requests\Contracts\Traits;

trait HasModel
{
    /**
     * Get related model class.
     *
     * @return string
     */
    abstract protected static function modelClass(): string;
}