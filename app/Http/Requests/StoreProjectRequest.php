<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\UserRole;
use App\Enums\BudgetType;
use App\Rules\NoOffensiveContent;
use Illuminate\Validation\Rule;

class StoreProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        // only clients can create projects
        return $this->user()->role === UserRole::Client;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:10', 'max:255', new NoOffensiveContent()],
            'description' => ['required', 'string', 'min:50', new NoOffensiveContent()],

            'budget_type' => ['required', Rule::enum(BudgetType::class)],


            'budget_amount' => [
                'required',
                'numeric',
                'min:1',
                $this->budget_type === BudgetType::Hourly->value ? 'max:200' : 'min:50'
            ],

            // date must be in the future
            'deadline' => ['required', 'date', 'after:today'],

            'tags' => ['nullable', 'array', 'max:5'],
            'tags.*' => ['exists:tags,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.min' => 'عنوان المشروع يجب أن يكون واضحاً بما يكفي (10 أحرف على الأقل).',
            'description.min' => 'وصف المشروع يجب أن يكون مفصلاً بما يكفي لتقديم عروض (50 حرف على الأقل).',
            'budget_amount.min' => 'الميزانية يجب أن تكون 50$ على الأقل للمشاريع الثابتة.',
            'budget_amount.max' => 'سعر الساعة يجب ألا يتجاوز 200$.',
            'deadline.after' => 'تاريخ التسليم يجب أن يكون في المستقبل.',
            'tags.max' => 'يمكن إضافة 5 وسوم كحد أقصى.',
        ];
    }
}
