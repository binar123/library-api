<?php

declare(strict_types=1);

namespace App\Http\Requests\Books;

use App\Modules\Books\DTOs\UpdateBookDto;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateBookRequest extends FormRequest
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
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'author_ids' => ['sometimes', 'required', 'array', 'min:1'],
            'author_ids.*' => ['required', 'uuid', 'distinct', 'exists:authors,uuid'],
        ];
    }

    public function toDto(): UpdateBookDto
    {
        /** @var array<string, mixed> $data */
        $data = $this->validated();

        return new UpdateBookDto(
            title: (string)$data['title'],
            authorIds: $data['author_ids'],
        );
    }
}
