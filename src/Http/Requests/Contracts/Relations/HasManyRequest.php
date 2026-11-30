<?php

namespace Hans\Valravn\Http\Requests\Contracts\Relations;

use Hans\Valravn\Http\Requests\Contracts\RelationsRequest;
use Hans\Valravn\Http\Requests\Contracts\Traits\HasModel;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Exists;

abstract class HasManyRequest extends RelationsRequest
{
    use HasModel;

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'related'      => ['array'],
            'related.*.id' => [
                'required',
                'numeric',
                $this->existence(),
            ],
        ];
    }

    /**
     * Check requested ids are exist.
     *
     * @return Exists
     */
    protected function existence(): Exists
    {
        return Rule::exists(static::modelClass(), 'id');
    }
}
