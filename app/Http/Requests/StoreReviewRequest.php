<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Review;
use Illuminate\Auth\Access\Response;

class StoreReviewRequest extends FormRequest
{
    /**
     * Authorization logic — prevents duplicate reviews and self-reviewing.
     */
    public function authorize(): Response
    {
        $user = $this->user();

        $morphMap = [
            'project'    => \App\Models\Project::class,
            'freelancer' => \App\Models\FreelancerProfile::class,
        ];

        $type = $morphMap[$this->input('reviewable_type')] ?? null;

        if (!$type) {
            return Response::deny('نوع العنصر المراد تقييمه غير صالح.');
        }

        // Prevent duplicate reviews
        $exists = Review::where('reviewer_id', $user->id)
            ->where('reviewable_type', $type)
            ->where('reviewable_id', $this->input('reviewable_id'))
            ->exists();

        if ($exists) {
            return Response::deny('لقد قمت بتقييم هذا العنصر مسبقاً.');
        }

        return Response::allow();
    }

    public function rules(): array
    {
        return [
            'reviewable_type' => ['required', 'string', 'in:project,freelancer'],
            'reviewable_id'   => ['required', 'integer'],
            'rating'          => ['required', 'numeric', 'min:0.5', 'max:5'],
            'comment'         => ['nullable', 'string', 'min:10', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'reviewable_type.in' => 'نوع العنصر يجب أن يكون project أو freelancer.',
            'rating.min'         => 'التقييم يجب أن يكون 0.5 على الأقل.',
            'rating.max'         => 'التقييم يجب ألا يتجاوز 5.',
            'comment.min'        => 'التعليق يجب أن يكون 10 أحرف على الأقل.',
        ];
    }
}
