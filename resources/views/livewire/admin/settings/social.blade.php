<section class="w-full">
    <x-settings.layout :heading="__('Social links')" :subheading="__('The profiles shown as buttons across the site. Leave a field empty to hide it.')">
        <form wire:submit="save" class="my-6 w-full space-y-6">
            <div class="grid gap-5 sm:grid-cols-2">
                @foreach (\App\Support\SocialLinks::networks() as $network => $meta)
                    <flux:input
                        wire:model="links.{{ $network }}"
                        :label="__($meta['label'])"
                        type="url"
                        placeholder="https://"
                        autocomplete="off"
                    />
                @endforeach
            </div>

            <div class="flex items-center gap-4">
                <button type="submit" class="admin-btn">{{ __('Save') }}</button>
            </div>
        </form>
    </x-settings.layout>
</section>
