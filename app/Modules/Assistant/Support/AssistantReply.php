<?php

namespace App\Modules\Assistant\Support;

final class AssistantReply
{
    public const OK = 'ok';

    public const UNAVAILABLE = 'provider_unavailable';

    public const ERROR = 'error';

    public function __construct(
        public readonly string $status,
        public readonly ?string $content = null,
        public readonly ?string $model = null,
        public readonly ?int $tokensIn = null,
        public readonly ?int $tokensOut = null,
        public readonly bool $simulated = false,
        public readonly ?string $errorCode = null,
    ) {}

    public static function ok(string $content, ?string $model = null, ?int $tokensIn = null, ?int $tokensOut = null, bool $simulated = false): self
    {
        return new self(self::OK, $content, $model, $tokensIn, $tokensOut, $simulated);
    }

    public static function unavailable(string $errorCode = 'not_configured'): self
    {
        return new self(self::UNAVAILABLE, errorCode: $errorCode);
    }

    public static function error(string $errorCode): self
    {
        return new self(self::ERROR, errorCode: $errorCode);
    }

    public function isOk(): bool
    {
        return $this->status === self::OK && $this->content !== null && trim($this->content) !== '';
    }
}
