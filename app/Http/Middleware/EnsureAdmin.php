<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    /**
     * Route name patterns and their required permissions.
     * Staff must have at least one of the listed permissions.
     * Admins always pass.
     */
    protected static array $routePermissions = [
        // Auctions / Listings
        'admin.listings.*'           => ['view_listings', 'manage_listings'],
        'admin.bids.*'               => ['view_listings', 'manage_listings'],
        'admin.categories.*'         => ['manage_categories'],
        'admin.category-attributes.*'=> ['manage_categories'],
        'admin.category-commissions.*'=> ['manage_categories'],

        // Users
        'admin.users.*'              => ['view_users', 'manage_users'],
        'admin.sellers.*'            => ['manage_sellers'],
        'admin.store-name-requests.*'=> ['manage_sellers'],
        'admin.seller-reviews.*'     => ['manage_sellers'],

        // Orders & Finance
        'admin.orders.*'             => ['view_orders', 'manage_orders'],
        'admin.shipping-methods.*'   => ['manage_orders'],
        'admin.payment-transactions.*'=> ['view_orders', 'manage_orders'],
        'admin.financial-reports.*'  => ['view_financial_reports'],
        'admin.withdrawals.*'        => ['manage_withdrawals'],

        // Support
        'admin.tickets.*'            => ['view_tickets', 'manage_tickets'],
        'admin.comments.*'           => ['manage_comments'],
        'admin.newsletter.*'         => ['manage_comments'],

        // Settings
        'admin.settings.*'           => ['manage_settings'],
        'admin.homepage.*'           => ['manage_homepage'],
        'admin.pages.*'              => ['manage_pages'],
        'admin.notification-settings.*' => ['manage_notification_settings'],
        'admin.sms-gateways.*'       => ['manage_sms_gateways'],
        'admin.payment-gateways.*'   => ['manage_payment_gateways'],
        'admin.email-settings.*'     => ['manage_settings'],
        'admin.sitemap.*'            => ['manage_sitemap'],
    ];

    /**
     * Routes that are admin-only (no staff access).
     */
    protected static array $adminOnlyRoutes = [
        'admin.staff.*',
        'admin.theme.*',
        'admin.update.*',
        'admin.cron-setup',
        'admin.release-all-deposits',
    ];

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user() || !in_array($request->user()->role, ['admin', 'staff'])) {
            abort(403, 'دسترسی غیرمجاز');
        }

        $user = $request->user();

        // Admins always pass
        if ($user->role === 'admin') {
            return $next($request);
        }

        // Staff permission check
        $routeName = $request->route() ? $request->route()->getName() : null;

        if (!$routeName) {
            return $next($request);
        }

        // Check admin-only routes
        foreach (self::$adminOnlyRoutes as $pattern) {
            if ($this->routeMatches($routeName, $pattern)) {
                abort(403, 'شما دسترسی به این بخش ندارید.');
            }
        }

        // Check route permissions
        foreach (self::$routePermissions as $pattern => $permissions) {
            if ($this->routeMatches($routeName, $pattern)) {
                if (!$user->hasAnyPermission($permissions)) {
                    abort(403, 'شما دسترسی به این بخش ندارید.');
                }
                break;
            }
        }

        return $next($request);
    }

    /**
     * Check if a route name matches a pattern (supports * wildcard).
     */
    protected function routeMatches(string $routeName, string $pattern): bool
    {
        if ($routeName === $pattern) {
            return true;
        }

        if (str_ends_with($pattern, '.*')) {
            $prefix = substr($pattern, 0, -2);
            return $routeName === $prefix || str_starts_with($routeName, $prefix . '.');
        }

        return false;
    }
}
