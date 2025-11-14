<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRegisterRequest;
use App\Services\LuckyLink\LuckyLinkService;
use App\Services\UserRegistration\UserRegistrationServiceInterface;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Symfony\Component\HttpFoundation\RedirectResponse;

final class HomeController extends Controller
{
    public function __construct(
        protected UserRegistrationServiceInterface $userService,
        protected LuckyLinkService $linkService,
    ) {}

    public function show(): Factory|View
    {
        return view('pages.home');
    }

    public function register(UserRegisterRequest $request): RedirectResponse
    {
        $luckyLink = $this->userService->generateLink($request->toDto());

        return redirect()->route('link.show', $luckyLink->token)->with('status', 'Token generated!');
    }
}
