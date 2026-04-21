<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\Availability;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->role === \App\Enums\UserRole::Freelancer;
    }

    public function rules(): array
    {
        return [
            'bio' => ['nullable', 'string', 'min:20'],
            'hourly_rate' => ['nullable', 'numeric', 'min:5'],
            'phone' => ['nullable', 'string', 'max:20'],
            'availability' => ['required', Rule::enum(Availability::class)],
            'portfolio_links' => ['nullable', 'array', 'max:5'],
            'portfolio_links.*' => ['url'],

            'skills' => ['nullable', 'array'],
            'skills.*.id' => ['required', 'exists:skills,id'],
            'skills.*.years_of_experience' => ['required', 'integer', 'min:1', 'max:50'],
        ];
    }

    public function messages(): array
    {
        return [
            'bio.min' => 'النبذة الشخصية يجب أن تكون 20 حرف على الأقل.',
            'hourly_rate.min' => 'سعر الساعة يجب أن يكون 5$ على الأقل.',
            'availability.required' => 'يجب تحديد وضع التوفر.',
            'portfolio_links.*.url' => 'كل رابط في الـ portfolio يجب أن يكون عنوان URL صالح.',
            'skills.*.years_of_experience.min' => 'سنوات الخبرة يجب أن تكون سنة واحدة على الأقل.',
        ];
    }
}
