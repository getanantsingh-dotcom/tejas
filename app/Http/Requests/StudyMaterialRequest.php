<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StudyMaterialRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()?->isAdmin() ?? false; }
    public function rules(): array {
        return [
            'topic_id' => ['required','exists:topics,id'],
            'material_type' => ['required','in:pdf,video'],
            'title' => ['required','string','max:255'],
            'description' => ['nullable','string'],
            'visibility' => ['nullable','in:draft,published,archived'],
            'position' => ['nullable','integer','min:0'],
            'duration_seconds' => ['nullable','integer','min:1'],
            // one of: file or video url
            'file' => ['required_if:material_type,pdf','file','mimes:pdf','max:20480'], // 20MB
            'file_url' => ['required_if:material_type,video','url','max:2000'],
        ];
    }
}
