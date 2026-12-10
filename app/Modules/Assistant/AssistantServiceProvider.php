<?php

namespace App\Modules\Assistant;

use App\Modules\Assistant\Contracts\AssistantProvider;
use App\Modules\Assistant\Providers\HttpChatProvider;
use App\Modules\Assistant\Providers\NullProvider;
use App\Modules\Assistant\Providers\ScriptedDemoProvider;
use App\Modules\Platform\Models\ProviderConfiguration;
use App\Support\Demo;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AssistantServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Provider được chọn theo cấu hình trong CMS (provider_configurations.key = "ai") ở mỗi lần resolve.
        $this->app->bind(AssistantProvider::class, function () {
            try {
                $config = ProviderConfiguration::where('key', 'ai')->first();
            } catch (Throwable) {
                return new NullProvider('not_configured');
            }

            if (! $config || in_array($config->status, ['not_configured', 'error'], true) || $config->driver === 'none') {
                return new NullProvider('not_configured');
            }
            if ($config->driver === 'simulator') {
                // Kịch bản mô phỏng không bao giờ chạy ở production.
                return Demo::enabled() ? new ScriptedDemoProvider : new NullProvider('not_configured');
            }
            if ($config->driver === 'http_chat' && in_array($config->status, ['active', 'sandbox'], true)) {
                return new HttpChatProvider((array) ($config->settings ?? []));
            }

            return new NullProvider('not_configured');
        });
    }
}
