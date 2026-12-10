<?php

namespace App\Support;

/**
 * Icon Lucide render inline từ resources/svg/lucide (đồng bộ bằng `npm run icons`).
 */
class Icon
{
    /** @var array<string, string> */
    private static array $cache = [];

    public static function svg(string $name, string $class = 'size-5', ?string $label = null): string
    {
        if (! isset(self::$cache[$name])) {
            $path = resource_path('svg/lucide/'.basename($name).'.svg');
            if (! is_file($path)) {
                $path = resource_path('svg/lucide/circle-help.svg');
            }
            self::$cache[$name] = is_file($path)
                ? (string) file_get_contents($path)
                : '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/></svg>';
        }

        $a11y = $label !== null
            ? 'role="img" aria-label="'.e($label).'"'
            : 'aria-hidden="true" focusable="false"';

        // Bỏ class/kích thước mặc định của Lucide, gắn class của hệ thống.
        $svg = preg_replace('/\s(class|width|height)="[^"]*"/', '', self::$cache[$name]);

        return preg_replace('/^<svg/', '<svg class="shrink-0 '.e($class).'" '.$a11y, $svg, 1);
    }
}
