<x-admin-layout :title="__('Users')">
    <x-slot:header>{{ __('Users') }}</x-slot:header>

    <x-demo-lock>{{ __('Editing, suspending or deleting accounts is disabled in the live demo.') }}</x-demo-lock>

    @if (session('status'))<div class="mb-5 rounded-lg bg-brand-50 px-4 py-3 text-sm text-brand-700">{{ session('status') }}</div>@endif

    {{-- Filters --}}
    <form method="GET" class="mb-5 flex flex-wrap items-end gap-3">
        <div class="relative min-w-0 flex-1 sm:max-w-xs">
            <svg class="pointer-events-none absolute top-1/2 left-3 h-4 w-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
            <input name="q" value="{{ $filters['q'] }}" class="lf-input pl-9" placeholder="{{ __('Search name or email...') }}">
        </div>
        <select name="plan" class="lf-input !w-auto">
            <option value="">{{ __('All plans') }}</option>
            <option value="free" @selected($filters['plan'] === 'free')>{{ __('Free (no plan)') }}</option>
            @foreach ($plans as $p)
                <option value="{{ $p->id }}" @selected((string) $filters['plan'] === (string) $p->id)>{{ $p->name }}</option>
            @endforeach
        </select>
        <select name="status" class="lf-input !w-auto">
            <option value="">{{ __('Any status') }}</option>
            @foreach (['active', 'suspended', 'pending'] as $st)
                <option value="{{ $st }}" @selected($filters['status'] === $st)>{{ __(ucfirst($st)) }}</option>
            @endforeach
        </select>
        <select name="role" class="lf-input !w-auto">
            <option value="">{{ __('Any role') }}</option>
            <option value="user" @selected($filters['role'] === 'user')>{{ __('User') }}</option>
            <option value="admin" @selected($filters['role'] === 'admin')>{{ __('Admin') }}</option>
        </select>
        <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-slate-700">{{ __('Filter') }}</button>
        <a href="{{ route('admin.users.export', request()->query()) }}" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/></svg>
            {{ __('Export') }}
        </a>
    </form>

    <form method="POST" action="{{ route('admin.users.bulk') }}" data-bulk-form
          data-confirm="{{ __('Apply the selected action to the chosen users?') }}" data-confirm-ok="{{ __('Apply') }}">
        @csrf
        <div class="mb-3 flex flex-wrap items-center gap-3">
            <select name="action" class="lf-input !w-auto">
                <option value="activate">{{ __('Activate') }}</option>
                <option value="suspend">{{ __('Suspend') }}</option>
                <option value="delete">{{ __('Delete') }}</option>
            </select>
            <button type="submit" data-bulk-apply disabled class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-slate-700 disabled:opacity-40">{{ __('Apply to selected') }}</button>
            <span data-bulk-count class="text-xs text-slate-400"></span>
        </div>

        <div class="lf-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50 text-left text-xs tracking-wide text-slate-400 uppercase">
                        <tr>
                            <th class="py-3 pr-2 pl-5"><input type="checkbox" data-bulk-all class="h-4 w-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500/30"></th>
                            <th class="px-5 py-3 font-medium">{{ __('User') }}</th>
                            <th class="px-5 py-3 font-medium">{{ __('Plan') }}</th>
                            <th class="px-5 py-3 font-medium">{{ __('Status') }}</th>
                            <th class="px-5 py-3 font-medium">{{ __('Usage') }}</th>
                            <th class="px-5 py-3 font-medium">{{ __('Joined') }}</th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($users as $u)
                            @php $sb = ['active' => 'bg-brand-50 text-brand-700', 'suspended' => 'bg-red-50 text-red-700', 'pending' => 'bg-amber-50 text-amber-700'][$u->status] ?? 'bg-slate-100 text-slate-500'; @endphp
                            <tr class="hover:bg-slate-50/50">
                                <td class="py-3 pr-2 pl-5">
                                    <input type="checkbox" name="ids[]" value="{{ $u->id }}" data-bulk-item @disabled($u->role === 'admin')
                                           class="h-4 w-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500/30 disabled:opacity-30" title="{{ $u->role === 'admin' ? __('Admins are protected from bulk actions') : '' }}">
                                </td>
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('admin.users.show', $u) }}" class="font-medium text-slate-900 hover:text-brand-700">{{ $u->name }}</a>
                                        @if ($u->role === 'admin')<span class="rounded-full bg-slate-900 px-2 py-0.5 text-[10px] font-medium text-white">{{ __('admin') }}</span>@endif
                                    </div>
                                    <div class="text-xs text-slate-400">{{ $u->email }}</div>
                                </td>
                                <td class="px-5 py-3 text-slate-600">{{ $u->plan?->name ?? __('Free') }}</td>
                                <td class="px-5 py-3"><span class="rounded-full px-2.5 py-0.5 text-xs font-medium {{ $sb }}">{{ __(ucfirst($u->status)) }}</span></td>
                                <td class="px-5 py-3 text-xs text-slate-500">{{ __(':links links · :bio bio · :qr QR', ['links' => $u->links_count, 'bio' => $u->bio_pages_count, 'qr' => $u->qr_codes_count]) }}</td>
                                <td class="px-5 py-3 text-slate-500">@lfdate($u->created_at)</td>
                                <td class="px-5 py-3 text-right">
                                    <a href="{{ route('admin.users.show', $u) }}" class="rounded-md border border-slate-300 px-3 py-1.5 text-xs font-medium text-slate-600 transition hover:bg-slate-50">{{ __('Manage') }}</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-5 py-8 text-center text-sm text-slate-400">{{ __('No users match these filters.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </form>

    <div class="mt-5">{{ $users->links() }}</div>

    <script>
        (function () {
            var form = document.querySelector('[data-bulk-form]');
            if (!form) return;
            var all = form.querySelector('[data-bulk-all]');
            var apply = form.querySelector('[data-bulk-apply]');
            var count = form.querySelector('[data-bulk-count]');
            var items = Array.prototype.slice.call(form.querySelectorAll('[data-bulk-item]:not([disabled])'));

            function refresh() {
                var n = form.querySelectorAll('[data-bulk-item]:checked').length;
                apply.disabled = n === 0;
                count.textContent = n ? @json(__(':count selected')).replace(':count', n) : '';
            }
            if (all) all.addEventListener('change', function () {
                items.forEach(function (i) { i.checked = all.checked; });
                refresh();
            });
            items.forEach(function (i) { i.addEventListener('change', refresh); });
            refresh();
        })();
    </script>
</x-admin-layout>
