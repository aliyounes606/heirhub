<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\UserRole;
use App\Enums\ProjectStatus;
use App\Models\Project;
use App\Rules\NoOffensiveContent;
use Illuminate\Auth\Access\Response;

class StoreBidRequest extends FormRequest
{
    /**
     * Sends a response with a specific error message for each authorization failure case.
     *
     * This function is used to send different error messages to the frontend for each authorization failure case.
     * Instead of sending a generic "Unauthorized" message, this function allows the frontend to display specific error messages to the user.
     *
     * @return \Illuminate\Http\Response The response with the appropriate error message.
     */
    public function authorize(): Response
    {
        $user = $this->user();

        if ($user->role !== UserRole::Freelancer) {
            return Response::deny('عذراً، فقط المستقلين يمكنهم تقديم العروض.');
        }

        $project = Project::find($this->input('project_id'));
        if (!$project) {
            return Response::deny('المشروع غير موجود.');
        }

        if ($project->client_id === $user->id) {
            return Response::deny('لا يمكنك تقديم عرض على مشروعك الخاص.');
        }

        if ($project->status !== ProjectStatus::Open) {
            return Response::deny('هذا المشروع لم يعد متاحاً لاستقبال العروض.');
        }

        if ($project->bids()->where('freelancer_id', $user->id)->exists()) {
            return Response::deny('لقد قمت بتقديم عرض على هذا المشروع مسبقاً.');
        }

        return Response::allow();
    }

    public function rules(): array
    {
        return [
            'project_id' => ['required', 'exists:projects,id'],
            'amount' => ['required', 'numeric', 'min:5'],
            'delivery_days' => ['required', 'integer', 'min:1', 'max:365'],

            'cover_letter' => ['required', 'string', 'min:50', new NoOffensiveContent()],

            'attachments' => ['nullable', 'array', 'max:3'],
            'attachments.*' => ['file', 'mimes:pdf,jpg,png,zip', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'amount.min' => 'مبلغ العرض يجب أن يكون 5$ على الأقل.',
            'cover_letter.min' => 'خطاب التقديم يجب أن يكون جدياً ومفصلاً (50 حرف على الأقل).',
            'delivery_days.min' => 'مدة التسليم يجب أن تكون يوم واحد على الأقل.',
            'attachments.max' => 'يمكن إرفاق 3 ملفات كحد أقصى.',
        ];
    }
}
