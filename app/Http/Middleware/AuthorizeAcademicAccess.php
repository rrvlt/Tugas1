<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;
class AuthorizeAcademicAccess {
    public function handle(Request $request, Closure $next): Response {
        Gate::authorize('view-academics');
        // Only these controller actions are read-only; new actions require write permission by default.
        $readOnly = $request->isMethod('GET') || $request->isMethod('HEAD');
        $readOnly = $readOnly && in_array($request->route()->getActionMethod(), ['index','show','laporan','components'], true);
        if (!$readOnly) Gate::authorize('manage-academics');
        return $next($request);
    }
}
