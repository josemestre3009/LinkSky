@php
    $appHost = $appHost ?? request()->getHost();
    $target = $s['custom_domain_target'] ?? '';
    $ip = $s['custom_domain_ip'] ?? '';
@endphp

<form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6">
    @csrf @method('PUT')
    <input type="hidden" name="section" value="domains">

    <div class="lf-card p-6">
        <h3 class="mb-1 text-sm font-semibold text-slate-900">{{ __("Customer custom domains") }}</h3>
        <p class="mb-4 text-xs text-slate-400">{{ __('These values tell users how to point custom domains to your platform. Leave blank to use this installation’s host and IP automatically.') }}</p>

        <div class="space-y-4">
            <div>
                <label class="lf-label" for="custom_domain_target">{{ __("CNAME target") }}</label>
                <input id="custom_domain_target" name="custom_domain_target" value="{{ old('custom_domain_target', $target) }}"
                       class="lf-input" placeholder="{{ $appHost }}">
                <p class="mt-1 text-xs text-slate-400">{{ __('Hostname used for customer subdomain CNAME records. Current host: :host.', ['host' => $appHost]) }}</p>
                @error('custom_domain_target')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="lf-label" for="custom_domain_ip">{{ __("Server IP (for root domains)") }}</label>
                <input id="custom_domain_ip" name="custom_domain_ip" value="{{ old('custom_domain_ip', $ip) }}"
                       class="lf-input" placeholder="{{ $autoServerIp ?? '203.0.113.10' }}">
                <p class="mt-1 text-xs text-slate-400">{{ __('IP used for customer root-domain A records.') }} @if ($autoServerIp){{ __('Detected: :ip', ['ip' => $autoServerIp]) }}@endif</p>
                @error('custom_domain_ip')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="mt-5 flex justify-end">
            <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-brand-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700">{{ __("Save domain settings") }}</button>
        </div>
    </div>
</form>
