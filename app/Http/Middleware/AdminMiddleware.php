<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // التحقق مما إذا كان المستخدم مسجلاً للدخول + نوعه 'admin'
        if (Auth::check() && Auth::user()->usertype === 'admin') {
            return $next($request);
        }

        // إذا لم يكن مديراً، نرجعه للصفحة الرئيسية مع رسالة (اختياري)
        return redirect('/')->with('error', 'ليس لديك صلاحية للدخول هنا!');
    }
}
