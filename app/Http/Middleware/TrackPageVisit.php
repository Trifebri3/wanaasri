<?php

namespace App\Http\Middleware;

use App\Models\PageVisit;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class TrackPageVisit
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        try {
            if (
                $request->isMethod('GET') &&
                !$request->ajax() &&
                !$request->expectsJson() &&
                !$request->is('admin*') &&
                !$request->is('lang/*') &&
                !$request->is('up') &&
                !$request->is('storage/*') &&
                !$request->is('images/*') &&
                $response->getStatusCode() < 400 &&
                Schema::hasTable('page_visits')
            ) {
                $ua = (string) $request->userAgent();
                if ($this->isBot($ua)) {
                    return $response;
                }

                $referrer = $request->headers->get('referer');
                $referrerDomain = null;
                if ($referrer) {
                    $parsed = parse_url($referrer, PHP_URL_HOST);
                    if ($parsed && $parsed !== $request->getHost()) {
                        $referrerDomain = $parsed;
                    } else {
                        $referrer = null;
                    }
                }

                PageVisit::create([
                    'url' => substr($request->fullUrl(), 0, 500),
                    'path' => '/' . ltrim($request->path(), '/'),
                    'route_name' => $request->route()?->getName(),
                    'ip_address' => $request->ip(),
                    'session_id' => $request->hasSession() ? $request->session()->getId() : null,
                    'referrer' => $referrer ? substr($referrer, 0, 500) : null,
                    'referrer_domain' => $referrerDomain,
                    'utm_source' => $request->query('utm_source'),
                    'utm_medium' => $request->query('utm_medium'),
                    'utm_campaign' => $request->query('utm_campaign'),
                    'device_type' => $this->detectDevice($ua),
                    'browser' => $this->detectBrowser($ua),
                    'os' => $this->detectOs($ua),
                    'locale' => app()->getLocale(),
                    'user_agent' => substr($ua, 0, 500),
                    'visited_at' => now(),
                ]);
            }
        } catch (\Throwable $e) {
            // Never break public page rendering if tracking fails
        }

        return $response;
    }

    private function isBot(string $ua): bool
    {
        if ($ua === '') {
            return false;
        }
        return (bool) preg_match('/bot|crawl|spider|slurp|mediapartners|headlesschrome|lighthouse/i', $ua);
    }

    private function detectDevice(string $ua): string
    {
        if (preg_match('/tablet|ipad|playbook|silk/i', $ua)) {
            return 'tablet';
        }
        if (preg_match('/mobile|android|iphone|ipod|blackberry|opera mini|iemobile/i', $ua)) {
            return 'mobile';
        }
        return 'desktop';
    }

    private function detectBrowser(string $ua): string
    {
        if (stripos($ua, 'Edg') !== false) return 'Edge';
        if (stripos($ua, 'OPR') !== false || stripos($ua, 'Opera') !== false) return 'Opera';
        if (stripos($ua, 'Chrome') !== false) return 'Chrome';
        if (stripos($ua, 'Safari') !== false) return 'Safari';
        if (stripos($ua, 'Firefox') !== false) return 'Firefox';
        return 'Lainnya';
    }

    private function detectOs(string $ua): string
    {
        if (stripos($ua, 'Windows') !== false) return 'Windows';
        if (stripos($ua, 'Android') !== false) return 'Android';
        if (stripos($ua, 'iPhone') !== false || stripos($ua, 'iPad') !== false) return 'iOS';
        if (stripos($ua, 'Mac OS') !== false) return 'macOS';
        if (stripos($ua, 'Linux') !== false) return 'Linux';
        return 'Lainnya';
    }
}
