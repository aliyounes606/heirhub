<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Enums\UserRole;

class EnsureFreelancerIsVerified
{
    /**
     * Why is Middleware not authorize() in the Controller?
     * - authorize() is specific to checking "ownership" (does this project belong to you?). On the other hand, 
     * "authorization" is a general case (Global State). Using Middleware prevents code duplication and 
     * promotes system-wide consistency (DRY principle).
     * What is the appropriate response?
     * - Returning a 403 (Forbidden) error message is the appropriate response.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->role === UserRole::Freelancer && !$user->is_verified) {

            return response()->json([
                'error' => 'Forbidden',
                'message' => 'يجب توثيق حسابك قبل التمكن من التقديم على المشاريع أو تعديل بياناتك.'
            ], 403);
        }

        return $next($request);
    }
}
