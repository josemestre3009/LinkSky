<div class="grid gap-3 sm:grid-cols-2">
    <div>
        <label class="lf-label">{{ __('Campaign') }} <span class="font-normal text-slate-400">{{ __('(optional)') }}</span></label>
        <select name="campaign_id" class="lf-input">
            <option value="">{{ __('No campaign') }}</option>
            @foreach (($campaigns ?? []) as $c)
                <option value="{{ $c->id }}">{{ $c->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="lf-label">{{ __('Tags') }} <span class="font-normal text-slate-400">{{ __('(applied to all)') }}</span></label>
        <input name="tags" type="text" class="lf-input" placeholder="import, q2">
    </div>
</div>
