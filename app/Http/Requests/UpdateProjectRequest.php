<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\BudgetType;
use App\Rules\NoOffensiveContent;
use Illuminate\Validation\Rule;
use Illuminate\Auth\Access\Response;

class UpdateProjectRequest extends FormRequest
{
    /**
     * Only the client who owns the project can update it.
     */
    public function authorize(): Response
    {
        $project = $this->route('project');

        if ($project->client_id !== $this->user()->id) {
            return Response::deny('ليس لديك صلاحية لتعديل هذا المشروع.');
        }

        if (!$project->status->isOpenForEdit()) {
            return Response::deny('لا يمكن تعديل مشروع قيد التنفيذ أو مغلق.');
        }

        return Response::allow();
    }

    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'string', 'min:10', 'max:255', new NoOffensiveContent()],
            'description' => ['sometimes', 'string', 'min:50', new NoOffensiveContent()],

            'budget_type' => ['sometimes', Rule::enum(BudgetType::class)],

            'budget_amount' => [
                'sometimes',
                'numeric',
                'min:1',
            ],

            'deadline' => ['sometimes', 'date', 'after:today'],

            'tags' => ['nullable', 'array', 'max:5'],
            'tags.*' => ['exists:tags,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.min' => 'عنوان المشروع يجب أن يكون واضحاً بما يكفي (10 أحرف على الأقل).',
            'description.min' => 'وصف المشروع يجب أن يكون مفصلاً بما يكفي لتقديم عروض (50 حرف على الأقل).',
            'budget_amount.min' => 'الميزانية يجب أن تكون 1$ على الأقل.',
            'deadline.after' => 'تاريخ التسليم يجب أن يكون في المستقبل.',
            'tags.max' => 'يمكن إضافة 5 وسوم كحد أقصى.',
        ];
    }
}
