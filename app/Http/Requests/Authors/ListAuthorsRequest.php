<?php

namespace App\Http\Requests\Authors;

use App\Modules\Authors\DTOs\ListAuthorsQueryDto;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ListAuthorsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'page' => ['sometimes', 'integer', 'min:1', 'max:100000'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'search' => ['sometimes', 'string', 'min:1', 'max:255'],
        ];
    }

    public function toDto(): ListAuthorsQueryDto
    {
        /** @var array<string, mixed> $data */
        $data = $this->validated();

        $search = array_key_exists('search', $data) ? trim((string)$data['search']) : null;
        if ($search === '') {
            $search = null;
        }

        return new ListAuthorsQueryDto(
            page: (int)($data['page'] ?? 1),
            perPage: (int)($data['per_page'] ?? 15),
            search: $search,
        );
    }
}
