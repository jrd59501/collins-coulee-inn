<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    // Runs before a page loads. Blocks anyone who isn't the right kind of staff.
    // Used in routes like ->middleware('role:staff') or ->middleware('role:manager')
    public function handle(Request $request, Closure $next, string $level): Response
    {
        $user = $request->user();

        // Front desk pages: front desk and managers can get in
        if ($level == 'staff' && ! $user->isStaff()) {
            abort(403);
        }

        // Manager pages: only managers can get in
        if ($level == 'manager' && ! $user->isManager()) {
            abort(403);
        }

        return $next($request);
    }
}
