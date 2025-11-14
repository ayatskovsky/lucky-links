<?php

namespace App\Http\Controllers;

use App\Models\LuckyLink;
use App\Services\LuckyHistory\LuckyHistoryServiceInterface;
use App\Services\LuckyLink\LuckyLinkServiceInterface;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

final class LuckyLinkController extends Controller
{
    public function __construct(
        protected LuckyLinkServiceInterface $linkService,
        protected LuckyHistoryServiceInterface $historyService
    ) {}

    public function show(LuckyLink $luckyLink): Factory|View
    {
        return view('pages.link', compact('luckyLink'));
    }

    public function generate(LuckyLink $luckyLink): Factory|View
    {
        $generatedLink = $this->linkService->generateToken($luckyLink);

        return view('pages.link', compact('luckyLink', 'generatedLink'));

    }

    public function deactivate(LuckyLink $luckyLink): RedirectResponse
    {
        $this->linkService->deactivateLink($luckyLink);

        return redirect()
            ->route('home')
            ->with('status', 'Token deactivated!');
    }

    public function feelingLucky(LuckyLink $luckyLink): JsonResponse
    {
        $result = $this->linkService->playLucky($luckyLink);

        return response()->json([
            'number' => $result['number'],
            'result' => $result['win'] ? 'Win' : 'Lose',
            'win_amount' => $result['win_amount'],
        ]);
    }

    public function history(LuckyLink $luckyLink): Factory|View
    {
        $items = $this->historyService->latestHistory($luckyLink->id, 3);
        $token = $luckyLink->token;

        return view('pages.history', compact('items', 'token'));
    }
}
