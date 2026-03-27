<?php 
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PermissionMiddleware
{
    public function handle(Request $request, Closure $next): mixed
    {
        if (!Auth::check()) {
            abort(403, 'Unauthorized');
        }

      
        $action = $request->route()->getActionMethod();
        $controller = class_basename($request->route()->getController()); 

       
        $resource = strtolower(str_replace('Controller', '', $controller));

       
        $map = [
            'index'   => 'list',
            'show'    => 'list',
            'create'  => 'create',
            'store'   => 'create',
            'edit'    => 'edit',
            'update'  => 'edit',
            'destroy' => 'delete',
        ];

        $permission = $resource . '-' . ($map[$action] ?? $action);

        if (!Auth::user()->can($permission)) {
            abort(403, 'Unauthorized');
        }

        return $next($request);
    }
}
