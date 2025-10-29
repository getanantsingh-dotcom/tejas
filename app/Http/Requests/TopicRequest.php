<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TopicRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()?->isAdmin() ?? false; }
    public function rules(): array {
        return [
            'chapter_id' => ['required','exists:chapters,id'],
            'topic_name' => ['required','string','max:255'],
            'description' => ['nullable','string'],
            'position' => ['nullable','integer','min:0'],
        ];
    }
}
