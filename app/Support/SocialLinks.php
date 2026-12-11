<?php

namespace App\Support;

use App\Models\Setting;

/**
 * The social profiles edited from the CMS, in display order.
 */
class SocialLinks
{
    /**
     * @return array<string, array{label: string, icon: string}>
     */
    public static function networks(): array
    {
        return [
            'github' => ['label' => 'GitHub', 'icon' => 'fa-brands fa-github'],
            'linkedin' => ['label' => 'LinkedIn', 'icon' => 'fa-brands fa-linkedin-in'],
            'instagram' => ['label' => 'Instagram', 'icon' => 'fa-brands fa-instagram'],
            'x' => ['label' => 'X', 'icon' => 'fa-brands fa-x-twitter'],
        ];
    }

    /**
     * The configured profile URLs, keyed by network. Empty ones are left out.
     *
     * @return array<string, string>
     */
    public static function urls(): array
    {
        $stored = Setting::many(array_map(fn (string $network) => "social.{$network}", array_keys(static::networks())));

        return collect($stored)
            ->filter(fn (?string $url) => $url !== null)
            ->mapWithKeys(fn (string $url, string $key) => [str_replace('social.', '', $key) => $url])
            ->all();
    }

    /**
     * Networks with a configured URL, ready to render as buttons.
     *
     * @return list<array{network: string, label: string, icon: string, url: string}>
     */
    public static function all(): array
    {
        $urls = static::urls();

        return collect(static::networks())
            ->filter(fn (array $network, string $key) => isset($urls[$key]))
            ->map(fn (array $network, string $key) => [
                'network' => $key,
                'label' => $network['label'],
                'icon' => $network['icon'],
                'url' => $urls[$key],
            ])
            ->values()
            ->all();
    }
}
