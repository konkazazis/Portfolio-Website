<?php

namespace App\Livewire\Admin\Settings;

use App\Models\Setting;
use App\Support\SocialLinks;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Social links settings')]
class Social extends Component
{
    /** @var array<string, string> */
    public array $links = [];

    public function mount(): void
    {
        $this->links = collect(Setting::many(array_map(fn (string $network) => "social.{$network}", array_keys(SocialLinks::networks()))))
            ->mapWithKeys(fn (?string $url, string $key) => [str_replace('social.', '', $key) => $url ?? ''])
            ->all();
    }

    public function save(): void
    {
        $rules = collect(SocialLinks::networks())
            ->mapWithKeys(fn (array $network, string $key) => ["links.{$key}" => ['nullable', 'url', 'max:255']])
            ->all();

        $validated = $this->validate($rules)['links'];

        foreach ($validated as $network => $url) {
            Setting::store("social.{$network}", $url);
        }

        Flux::toast(variant: 'success', text: __('Social links updated.'));
    }

    public function render(): View
    {
        return view('livewire.admin.settings.social')
            ->layout('app', ['title' => 'Social links']);
    }
}
