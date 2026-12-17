<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    private const MANAGE_ACTIONS = ['create', 'store', 'edit', 'update', 'destroy'];

    public function handle(Request $request, Closure $next, string $module): Response
    {
        $action = $this->isWrite($request) ? 'manage' : 'view';

        if (!auth()->check() || !auth()->user()->hasPermission("{$module}.{$action}")) {
            abort(403, 'You do not have permission to access this section.');
        }

        return $next($request);
    }

    private function isWrite(Request $request): bool
    {
        if (!in_array($request->method(), ['GET', 'HEAD'])) {
            return true;
        }

        return in_array($request->route()?->getActionMethod(), self::MANAGE_ACTIONS, true);
    }
}
