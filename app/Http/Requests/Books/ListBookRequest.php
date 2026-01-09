<?php

declare(strict_types=1);

namespace App\Http\Requests\Books;

use App\Modules\Books\DTOs\ListBooksQueryDto;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ListBookRequest extends FormRequest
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
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'page' => ['sometimes', 'integer', 'min:1', 'max:100000'],
        ];
    }

    public function toDto(): ListBooksQueryDto
    {
        /** @var array<string, mixed> $data */
        $data = $this->validated();

        return new ListBooksQueryDto(
            perPage: (int)($data['per_page'] ?? 15),
            page: (int)($data['page'] ?? 1),
        );
    }
}
