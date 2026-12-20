<x-app-layout :title="__('Analytics')">
    <x-slot:header>{{ __('Analytics') }}</x-slot:header>

    @if (($aiEnabled ?? false) && ($source ?? 'links') === 'links')
        @include('analytics.partials.ask')
    @endif

    @include('analytics.partials.report')
</x-app-layout>
