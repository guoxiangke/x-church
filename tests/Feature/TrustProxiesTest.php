<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

// 橙云后面拿用户真实 IP（2026-12-30）：Caddy 只对 Cloudflare 来的请求保留 X-Forwarded-For
class TrustProxiesTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Route::get('/_ip', fn () => request()->ip())->middleware('web');
    }

    public function test_经过_cloudflare_拿到真实_ip()
    {
        // 手机 203.0.113.9 → Cloudflare 162.158.1.1 → Caddy → docker 网关 192.168.224.1
        $this->withServerVariables(['REMOTE_ADDR' => '192.168.224.1'])
            ->withHeader('X-Forwarded-For', '203.0.113.9, 162.158.1.1')
            ->get('/_ip')->assertSeeText('203.0.113.9');
    }

    public function test_伪造的_x_forwarded_for_不认()
    {
        // 用户自己塞了 1.2.3.4，Cloudflare 往后追加真实 IP
        $this->withServerVariables(['REMOTE_ADDR' => '192.168.224.1'])
            ->withHeader('X-Forwarded-For', '1.2.3.4, 203.0.113.9, 162.158.1.1')
            ->get('/_ip')->assertSeeText('203.0.113.9');
    }

    public function test_直连_caddy_拿到直连_ip()
    {
        // 不经过 Cloudflare：Caddy 把 X-Forwarded-For 换成直连的地址
        $this->withServerVariables(['REMOTE_ADDR' => '192.168.224.1'])
            ->withHeader('X-Forwarded-For', '198.51.100.7')
            ->get('/_ip')->assertSeeText('198.51.100.7');
    }
}
