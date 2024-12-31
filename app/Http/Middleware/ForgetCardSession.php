<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;

class ForgetCardSession
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $currentRouteName = $request->route() ? $request->route()->getName() : null;
        if (Session::has('card') || Session::has('card_info') || Session::has('selected_color') || Session::has('fields')) {
            if ($currentRouteName !== 'user.card.create' && $currentRouteName !== 'user.card.card.info-update' && $currentRouteName !== 'user.card.store' && $currentRouteName !== 'user.card.edit' && $currentRouteName !== 'user.card.update' && $currentRouteName !== 'user.card.card.uploadFile' && $currentRouteName !== 'user.card.image.delete' && $currentRouteName !== 'user.card.card.removeFieldFromSession') {
                // dd('1');
                Session::forget(['card', 'card_info', 'selected_color', 'fields']);
                session()->flash('clear_local_storage', true);
            }
        }
        return $next($request);
    }
}
