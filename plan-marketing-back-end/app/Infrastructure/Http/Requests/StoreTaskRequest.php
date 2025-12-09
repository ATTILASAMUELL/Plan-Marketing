<?php

namespace App\Infrastructure\Http\Requests;

use App\Domain\Enums\TaskDifficulty;
use App\Domain\Enums\TaskStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255', 'min:3'],
            'difficulty' => ['required', 'string', Rule::in(TaskDifficulty::values())],
            'project_id' => ['required', 'integer', 'exists:projects,id'],
            'completed' => ['sometimes', 'boolean'],
            'status' => ['sometimes', 'string', Rule::in(TaskStatus::values())],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'O título da tarefa é obrigatório.',
            'title.string' => 'O título da tarefa deve ser um texto.',
            'title.max' => 'O título da tarefa não pode ter mais de 255 caracteres.',
            'title.min' => 'O título da tarefa deve ter pelo menos 3 caracteres.',
            'difficulty.required' => 'A dificuldade da tarefa é obrigatória.',
            'difficulty.in' => 'A dificuldade deve ser: baixa, média ou alta.',
            'project_id.required' => 'O ID do projeto é obrigatório.',
            'project_id.integer' => 'O ID do projeto deve ser um número inteiro.',
            'project_id.exists' => 'O projeto selecionado não existe.',
            'completed.boolean' => 'O campo completed deve ser verdadeiro ou falso.',
            'status.in' => 'O status deve ser: pendente, em_progresso ou concluida.',
        ];
    }
}

