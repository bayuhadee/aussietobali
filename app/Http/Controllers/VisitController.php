<?php

namespace App\Http\Controllers;

use App\Support\Visitors;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;

class VisitController extends Controller
{
    private const COOKIE = 'last_visit';

    public function __invoke(Request $request): JsonResponse
    {
        if (preg_match('/bot|crawl|spider|headless|lighthouse/i', (string) $request->userAgent())) {
            return response()->json(Visitors::current());
        }

        $lastVisit = $request->cookie(self::COOKIE);
        $lastSeen = is_string($lastVisit) && Date::hasFormat($lastVisit, 'Y-m-d')
            ? Date::createFromFormat('Y-m-d', $lastVisit)
            : null;

        Visitors::record($lastSeen);

        return response()->json(Visitors::current())
            ->cookie(self::COOKIE, Date::now()->toDateString(), 60 * 24 * 366);
    }
}
