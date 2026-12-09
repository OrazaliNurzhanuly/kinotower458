<?php

namespace App\Http\Requests\Api;

use App\Http\Controllers\Api\Concerns\ResolvesOwnUser;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** POST /users/{user-id}/reviews */
class StoreReviewRequest extends FormRequest
{
    use ResolvesOwnUser;

    /**
     * authorize() выполняется раньше rules(): сначала 404 / 403 за чужой {user-id},
     * и только потом 422 за неверные поля.
     */
    public function authorize(): bool
    {
        $this->ownUser($this, $this->route('userId'));

        return true;
    }

    public function rules(): array
    {
        return [
            'film_id' => ['required', 'integer', Rule::exists('films', 'id')->whereNull('deleted_at')],
            'message' => ['required', 'string', 'min:4', 'max:1024'],
        ];
    }
}
