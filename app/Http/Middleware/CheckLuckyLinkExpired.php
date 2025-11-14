<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;

class CheckLuckyLinkExpired
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $luckyLink = $request->route('luckyLink');

        return match (true) {
            $luckyLink->expires_at <= now() => $this->handleExpired('Link has expired'),
            ! $luckyLink->is_active => $this->handleExpired('Link is inactive'),
            default => $next($request),
        };
    }

    private function handleExpired(string $message): RedirectResponse
    {
        return redirect()->route('home')->with('error', $message);
    }
}
