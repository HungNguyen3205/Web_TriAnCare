<?php

namespace App\Modules\Assistant\Providers;

use App\Modules\Assistant\Contracts\AssistantProvider;
use App\Modules\Assistant\Support\AssistantReply;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Provider HTTP tổng quát gọi từ backend. Cấu hình nằm ở provider_configurations (key `ai`).settings (mã hóa):
 *   endpoint : URL HTTPS đầy đủ của API chat (host phải thuộc config('assistant.allowed_hosts'))
 *   api_key  : khóa bí mật (chỉ ở server)
 *   model    : tên model
 *   format   : "openai" (mặc định; /chat/completions tương thích) hoặc "anthropic" (/v1/messages)
 *
 * TRẠNG THÁI: đã viết và kiểm thử bằng HTTP giả lập; CHƯA kiểm thử với tài khoản provider thật.
 */
class HttpChatProvider implements AssistantProvider
{
    /** @param array<string, mixed> $settings */
    public function __construct(private array $settings) {}

    public function name(): string
    {
        return 'http_chat';
    }

    /** Endpoint hợp lệ: HTTPS + host trong allowlist. Dùng cả khi lưu cấu hình ở trang quản trị. */
    public static function endpointAllowed(?string $endpoint): bool
    {
        if (! $endpoint) {
            return false;
        }
        $parts = parse_url($endpoint);
        if (($parts['scheme'] ?? '') !== 'https' || empty($parts['host']) || isset($parts['user']) || isset($parts['pass'])) {
            return false;
        }

        return in_array(strtolower($parts['host']), array_map('strtolower', (array) config('assistant.allowed_hosts')), true);
    }

    public function complete(array $messages, array $options = []): AssistantReply
    {
        $endpoint = $this->settings['endpoint'] ?? null;
        $key = $this->settings['api_key'] ?? null;
        $model = $this->settings['model'] ?? null;
        $format = $this->settings['format'] ?? 'openai';

        if (! $key || ! $model || ! self::endpointAllowed($endpoint)) {
            return AssistantReply::unavailable('invalid_configuration');
        }

        $maxTokens = (int) ($options['max_tokens'] ?? config('assistant.max_output_tokens'));
        $timeout = (int) ($options['timeout'] ?? config('assistant.timeout_seconds'));

        try {
            $request = Http::timeout($timeout)
                ->connectTimeout((int) config('assistant.connect_timeout_seconds'))
                ->withOptions(['allow_redirects' => false]) // không theo chuyển hướng sang host ngoài allowlist
                ->acceptJson();

            if ($format === 'anthropic') {
                $system = implode("\n\n", array_column(array_filter($messages, fn ($m) => $m['role'] === 'system'), 'content'));
                $response = $request
                    ->withHeaders(['x-api-key' => $key, 'anthropic-version' => '2023-06-01'])
                    ->post($endpoint, [
                        'model' => $model,
                        'max_tokens' => $maxTokens,
                        'system' => $system,
                        'messages' => array_values(array_filter($messages, fn ($m) => $m['role'] !== 'system')),
                    ]);
                $text = collect($response->json('content') ?? [])->where('type', 'text')->pluck('text')->implode("\n");
                $in = $response->json('usage.input_tokens');
                $out = $response->json('usage.output_tokens');
            } else {
                $response = $request->withToken($key)->post($endpoint, [
                    'model' => $model,
                    'max_tokens' => $maxTokens,
                    'messages' => $messages,
                ]);
                $text = (string) $response->json('choices.0.message.content');
                $in = $response->json('usage.prompt_tokens');
                $out = $response->json('usage.completion_tokens');
            }

            if ($response->status() === 429) {
                return AssistantReply::error('provider_rate_limited');
            }
            if (! $response->successful()) {
                // Chỉ ghi mã trạng thái; không ghi nội dung hội thoại hay phản hồi của provider.
                Log::warning('assistant.provider_http_error', ['status' => $response->status()]);

                return AssistantReply::error('provider_http_'.$response->status());
            }
            if (trim($text) === '') {
                return AssistantReply::error('empty_response');
            }

            return AssistantReply::ok($text, (string) ($response->json('model') ?? $model), is_numeric($in) ? (int) $in : null, is_numeric($out) ? (int) $out : null);
        } catch (ConnectionException) {
            return AssistantReply::error('timeout');
        } catch (Throwable $e) {
            Log::warning('assistant.provider_exception', ['type' => $e::class]);

            return AssistantReply::error('exception');
        }
    }
}
