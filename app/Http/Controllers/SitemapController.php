<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\PaymentMethod;
use App\Models\GoodType;
use App\Models\VehicleLocomotiveType;
use App\Models\Trip;
use App\Models\Driver;
use App\Models\Vehicle;
use App\Models\Waybill;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\URL;

class SitemapController extends Controller
{
    public function index()
    {
        $sitemap = Cache::remember('sitemap', now()->addDays(1), function () {
            return $this->generateSitemap();
        });

        return response($sitemap)
            ->header('Content-Type', 'application/xml; charset=utf-8')
            ->header('Cache-Control', 'public, max-age=86400');
    }

    private function generateSitemap()
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";

        $urls = $this->collectAllUrls();

        foreach ($urls as $url) {
            $xml .= $this->formatUrlEntry($url);
        }

        $xml .= '</urlset>';

        return $xml;
    }

    private function collectAllUrls()
    {
        $urls = [];
        $languages = ['en', 'ar', 'ur', 'hi'];

        foreach ($languages as $lang) {
            $urls = array_merge($urls, $this->getStaticPages($lang));
        }

        $urls = array_merge($urls, $this->getDynamicPages($languages));
        $urls = array_merge($urls, $this->getAdminPublicPages($languages));

        return $urls;
    }

    private function getStaticPages($language)
    {
        $baseUrl = URL::to('/');
        $langPrefix = $language !== 'en' ? "?locale={$language}" : '';

        return [
            [
                'url' => "{$baseUrl}/{$langPrefix}",
                'lastmod' => now()->format('Y-m-d'),
                'changefreq' => 'daily',
                'priority' => '1.0',
            ],
            [
                'url' => "{$baseUrl}/subscriptions{$langPrefix}",
                'lastmod' => now()->format('Y-m-d'),
                'changefreq' => 'weekly',
                'priority' => '0.95',
            ],
            [
                'url' => "{$baseUrl}/login{$langPrefix}",
                'lastmod' => now()->format('Y-m-d'),
                'changefreq' => 'never',
                'priority' => '0.7',
            ],
            [
                'url' => "{$baseUrl}/register{$langPrefix}",
                'lastmod' => now()->format('Y-m-d'),
                'changefreq' => 'never',
                'priority' => '0.7',
            ],
            [
                'url' => "{$baseUrl}/contact-info{$langPrefix}",
                'lastmod' => now()->format('Y-m-d'),
                'changefreq' => 'monthly',
                'priority' => '0.6',
            ],
            [
                'url' => "{$baseUrl}/privacy-info{$langPrefix}",
                'lastmod' => now()->format('Y-m-d'),
                'changefreq' => 'yearly',
                'priority' => '0.5',
            ],
            [
                'url' => "{$baseUrl}/terms-and-policy{$langPrefix}",
                'lastmod' => now()->format('Y-m-d'),
                'changefreq' => 'yearly',
                'priority' => '0.5',
            ],
        ];
    }

    private function getDynamicPages($languages)
    {
        $urls = [];
        $baseUrl = URL::to('/');

        $activePlans = Plan::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        foreach ($activePlans as $plan) {
            foreach ($languages as $lang) {
                $langPrefix = $lang !== 'en' ? "?locale={$lang}" : '';
                $urls[] = [
                    'url' => "{$baseUrl}/subscriptions/plans/{$plan->id}{$langPrefix}",
                    'lastmod' => $plan->updated_at->format('Y-m-d'),
                    'changefreq' => 'weekly',
                    'priority' => '0.85',
                ];
            }
        }

        $activePaymentMethods = PaymentMethod::where('is_active', true)
            ->orderBy('sort_order')
            ->limit(50)
            ->get();

        foreach ($activePaymentMethods as $method) {
            foreach ($languages as $lang) {
                $langPrefix = $lang !== 'en' ? "?locale={$lang}" : '';
                $urls[] = [
                    'url' => "{$baseUrl}/subscriptions{$langPrefix}#payment-methods",
                    'lastmod' => $method->updated_at->format('Y-m-d'),
                    'changefreq' => 'weekly',
                    'priority' => '0.6',
                ];
            }
        }

        $goodTypes = GoodType::whereNull('parent_id')
            ->orderBy('id')
            ->limit(100)
            ->get();

        foreach ($goodTypes as $goodType) {
            foreach ($languages as $lang) {
                $langPrefix = $lang !== 'en' ? "?locale={$lang}" : '';
                $urls[] = [
                    'url' => "{$baseUrl}/api/good-types/search{$langPrefix}",
                    'lastmod' => $goodType->updated_at ? $goodType->updated_at->format('Y-m-d') : now()->format('Y-m-d'),
                    'changefreq' => 'weekly',
                    'priority' => '0.5',
                ];
            }
        }

        $locomotiveTypes = VehicleLocomotiveType::orderBy('id')
            ->limit(50)
            ->get();

        foreach ($locomotiveTypes as $type) {
            foreach ($languages as $lang) {
                $langPrefix = $lang !== 'en' ? "?locale={$lang}" : '';
                $urls[] = [
                    'url' => "{$baseUrl}/admin/vehicle-locomotive-types{$langPrefix}",
                    'lastmod' => $type->updated_at ? $type->updated_at->format('Y-m-d') : now()->format('Y-m-d'),
                    'changefreq' => 'monthly',
                    'priority' => '0.4',
                ];
            }
        }

        return array_slice($urls, 0, 48000);
    }

    private function getAdminPublicPages($languages)
    {
        $urls = [];
        $baseUrl = URL::to('/');

        foreach ($languages as $lang) {
            $langPrefix = $lang !== 'en' ? "?locale={$lang}" : '';

            $adminPages = [
                "/admin/login{$langPrefix}",
                "/admin/subscriptions/dashboard{$langPrefix}",
                "/admin/subscriptions{$langPrefix}",
                "/admin/subscriptions/transactions{$langPrefix}",
                "/admin/reports{$langPrefix}",
                "/admin/payment-methods{$langPrefix}",
                "/admin/plans{$langPrefix}",
                "/admin/good-types{$langPrefix}",
                "/admin/drivers{$langPrefix}",
                "/admin/vehicles{$langPrefix}",
                "/admin/trips{$langPrefix}",
                "/admin/transactions{$langPrefix}",
                "/admin/users{$langPrefix}",
                "/admin/settings{$langPrefix}",
                "/admin/terms-policies{$langPrefix}",
                "/admin/vehicle-locomotive-types{$langPrefix}",
                "/admin/chat{$langPrefix}",
            ];

            foreach ($adminPages as $page) {
                $urls[] = [
                    'url' => "{$baseUrl}{$page}",
                    'lastmod' => now()->format('Y-m-d'),
                    'changefreq' => 'weekly',
                    'priority' => '0.3',
                ];
            }
        }

        $trips = Trip::where('status', 'completed')
            ->orderByDesc('updated_at')
            ->limit(100)
            ->get();

        foreach ($trips as $trip) {
            foreach ($languages as $lang) {
                $langPrefix = $lang !== 'en' ? "?locale={$lang}" : '';
                $urls[] = [
                    'url' => "{$baseUrl}/trips/{$trip->id}{$langPrefix}",
                    'lastmod' => $trip->updated_at->format('Y-m-d'),
                    'changefreq' => 'monthly',
                    'priority' => '0.4',
                ];
            }
        }

        $drivers = Driver::where('status', 'active')
            ->orderByDesc('created_at')
            ->limit(100)
            ->get();

        foreach ($drivers as $driver) {
            foreach ($languages as $lang) {
                $langPrefix = $lang !== 'en' ? "?locale={$lang}" : '';
                $urls[] = [
                    'url' => "{$baseUrl}/drivers/{$driver->id}{$langPrefix}",
                    'lastmod' => $driver->updated_at->format('Y-m-d'),
                    'changefreq' => 'monthly',
                    'priority' => '0.4',
                ];
            }
        }

        $vehicles = Vehicle::orderByDesc('created_at')
            ->limit(100)
            ->get();

        foreach ($vehicles as $vehicle) {
            foreach ($languages as $lang) {
                $langPrefix = $lang !== 'en' ? "?locale={$lang}" : '';
                $urls[] = [
                    'url' => "{$baseUrl}/vehicles/{$vehicle->id}{$langPrefix}",
                    'lastmod' => $vehicle->updated_at->format('Y-m-d'),
                    'changefreq' => 'monthly',
                    'priority' => '0.4',
                ];
            }
        }

        $waybills = Waybill::whereIn('status', ['active', 'completed'])
            ->orderByDesc('updated_at')
            ->limit(100)
            ->get();

        foreach ($waybills as $waybill) {
            foreach ($languages as $lang) {
                $langPrefix = $lang !== 'en' ? "?locale={$lang}" : '';
                $urls[] = [
                    'url' => "{$baseUrl}/waybills/{$waybill->id}{$langPrefix}",
                    'lastmod' => $waybill->updated_at->format('Y-m-d'),
                    'changefreq' => 'daily',
                    'priority' => '0.5',
                ];
            }
        }

        return $urls;
    }

    private function formatUrlEntry($url)
    {
        $entry = '  <url>' . "\n";
        $entry .= "    <loc>" . htmlspecialchars($url['url'], ENT_XML1, 'UTF-8') . "</loc>\n";
        $entry .= "    <lastmod>{$url['lastmod']}</lastmod>\n";
        $entry .= "    <changefreq>{$url['changefreq']}</changefreq>\n";
        $entry .= "    <priority>{$url['priority']}</priority>\n";
        $entry .= "  </url>\n";

        return $entry;
    }
}
