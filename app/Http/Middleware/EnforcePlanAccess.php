<?php

namespace App\Http\Middleware;

use App\Services\Billing\PlanGate;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnforcePlanAccess
{
    /** Hide a feature in the UI and reject its URLs with the same plan rule. */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || $request->user()->isAdmin()) {
            return $next($request);
        }

        foreach ([
            'links*' => 'links', 'campaigns*' => 'campaigns', 'analytics*' => 'analytics',
            'qr*' => 'qr_codes', 'pixels*' => 'retargeting', 'bio*' => 'bio_pages',
            'domains*' => 'custom_domains', 'monetization*' => 'ad_free',
            'developer*' => 'api', 'api-tokens*' => 'api', 'webhooks*' => 'api',
            'support*' => 'support',
        ] as $pattern => $feature) {
            if ($request->is($pattern)) {
                abort_unless(app(PlanGate::class)->allows($request->user(), $feature), 403, 'This feature is not available on your plan.');
            }
        }

        return $next($request);
    }
}
