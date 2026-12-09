<?php

namespace App\Http\Requests\Api;

use App\Http\Controllers\Api\Concerns\ResolvesOwnUser;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** POST /users/{user-id}/ratings */
class StoreRatingRequest extends FormRequest
{
    use ResolvesOwnUser;

    /** Сначала 404 / 403 за чужой {user-id}, потом 422 за неверные поля */
    public function authorize(): bool
    {
        $this->ownUser($this, $this->route('userId'));

        return true;
    }

    public function rules(): array
    {
        return [
            'film_id' => ['required', 'integer', Rule::exists('films', 'id')->whereNull('deleted_at')],
            'ball' => ['required', 'integer', 'min:1', 'max:5'],
        ];
    }
}
