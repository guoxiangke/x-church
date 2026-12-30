<?php

namespace App\Http\Middleware;

use Illuminate\Http\Middleware\TrustProxies as Middleware;
use Illuminate\Http\Request;

class TrustProxies extends Middleware
{
    /**
     * The trusted proxies for this application.
     *
     * @var array<int, string>|string|null
     */
    // 2026-12-30 开 Cloudflare 橙云：手机 → Cloudflare → Caddy → 容器。只信本机/内网（Caddy、
    // docker 网关）和 Cloudflare 的 IP 段，这样 X-Forwarded-For 从右往左跳过它们，
    // $request->ip() 拿到的是用户真实 IP（签到、/sso 的限流按它算）。
    // Cloudflare IP 段：https://www.cloudflare.com/ips/ ，Caddyfile 里 trusted_proxies 要同步改。
    protected $proxies = [
        '127.0.0.1', '10.0.0.0/8', '172.16.0.0/12', '192.168.0.0/16', '::1',
        '173.245.48.0/20', '103.21.244.0/22', '103.22.200.0/22', '103.31.4.0/22',
        '141.101.64.0/18', '108.162.192.0/18', '190.93.240.0/20', '188.114.96.0/20',
        '197.234.240.0/22', '198.41.128.0/17', '162.158.0.0/15', '104.16.0.0/13',
        '104.24.0.0/14', '172.64.0.0/13', '131.0.72.0/22',
        '2400:cb00::/32', '2606:4700::/32', '2803:f800::/32', '2405:b500::/32',
        '2405:8100::/32', '2a06:98c0::/29', '2c0f:f248::/32',
    ];
    // laravel signedRoute 403 Invalid signature.
    // https://stackoverflow.com/questions/53892356/laravel-5-7-signed-route-returns-403-invalid-signature

    /**
     * The headers that should be used to detect proxies.
     *
     * @var int
     */
    protected $headers =
        Request::HEADER_X_FORWARDED_FOR |
        Request::HEADER_X_FORWARDED_HOST |
        Request::HEADER_X_FORWARDED_PORT |
        Request::HEADER_X_FORWARDED_PROTO |
        Request::HEADER_X_FORWARDED_AWS_ELB;
}
