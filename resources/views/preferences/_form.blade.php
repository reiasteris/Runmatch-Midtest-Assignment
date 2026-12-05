@csrf
<x-form-errors />

<div class="rm-form-section">
    <x-field name="name" label="Profile name" :value="$preference->name" required placeholder="e.g. Weekday easy runs"
             hint="Just for you, so you can spot this profile later." class="mb-0" style="max-width: 420px" />
</div>

{{-- 1. Purpose --}}
<div class="rm-form-section">
    <header>
        <span class="num">1</span>
        <div><h2 id="purpose-legend">What will you use them for? <span class="rm-opt">optional</span></h2>
        <p>This is the biggest factor in your match, so pick the one that fits most of your runs.</p></div>
    </header>
    <x-choice-group name="purpose" :options="\App\Models\Preference::purposeChoices()" :selected="$preference->purpose"
                    none-hint="Show me a bit of everything." />
</div>

{{-- 2. Budget --}}
<div class="rm-form-section">
    <header>
        <span class="num">2</span>
        <div><h2>What's your budget? <span class="rm-opt">optional</span></h2>
        <p>Shoes priced above this are left out of your results.</p></div>
    </header>
    <label class="rm-label" for="max_budget_idr">Maximum budget</label>
    <div class="rm-money">
        <span aria-hidden="true">Rp</span>
        <input type="number" id="max_budget_idr" name="max_budget_idr" min="100000" max="100000000" step="1000" inputmode="numeric"
               placeholder="3000000" value="{{ old('max_budget_idr', $preference->max_budget_idr) }}"
               aria-describedby="budget-preview" class="form-control @error('max_budget_idr') is-invalid @enderror">
    </div>
    <div class="rm-quick" aria-label="Quick budget picks">
        @foreach ([1500000 => 'Rp1,5 jt', 2000000 => 'Rp2 jt', 3000000 => 'Rp3 jt', 5000000 => 'Rp5 jt'] as $amount => $label)
            <button type="button" data-budget="{{ $amount }}">{{ $label }}</button>
        @endforeach
        <button type="button" data-budget="">No limit</button>
    </div>
    <div class="rm-hint" id="budget-preview" aria-live="polite"></div>
    @error('max_budget_idr')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    <div class="rm-explain"><x-icon name="info" :size="16" /><span>Prices in RunMatch are approximate MSRPs converted to rupiah, so what you pay in a store can differ. Shoes with no price listed are left out when you set a budget.</span></div>
</div>

{{-- 3. Cushioning --}}
<div class="rm-form-section">
    <header>
        <span class="num">3</span>
        <div><h2 id="cushioning-legend">How should the ride feel? <span class="rm-opt">optional</span></h2>
        <p>Think about how much "bounce under your foot" you like.</p></div>
    </header>
    <x-choice-group name="cushioning" :options="\App\Models\Preference::choices('cushioning')" :selected="$preference->cushioning" />
    <div class="rm-explain"><x-icon name="info" :size="16" /><span>We estimate cushioning from stack height (the material under your foot), so treat it as a guide. Exact stack numbers are on every shoe's page.</span></div>
</div>

{{-- 4. Weight --}}
<div class="rm-form-section">
    <header>
        <span class="num">4</span>
        <div><h2 id="weight_pref-legend">How heavy should they be? <span class="rm-opt">optional</span></h2>
        <p>Lighter shoes tend to feel quicker. Heavier ones often add structure or cushioning.</p></div>
    </header>
    <x-choice-group name="weight_pref" :options="\App\Models\Preference::choices('weight_pref')" :selected="$preference->weight_pref" />
</div>

{{-- 5. Heel drop --}}
<div class="rm-form-section">
    <header>
        <span class="num">5</span>
        <div><h2 id="drop_pref-legend">Heel drop <span class="rm-opt">optional</span></h2>
        <p>Not sure? Leave it open, it's fine to skip.</p></div>
    </header>
    <x-choice-group name="drop_pref" :options="\App\Models\Preference::choices('drop_pref')" :selected="$preference->drop_pref" />
    <div class="rm-explain"><x-icon name="info" :size="16" /><span>Heel drop is how much higher your heel sits than your forefoot. Lower drops feel flatter; higher drops feel more like a regular sneaker.</span></div>
</div>

{{-- 6. Carbon plate --}}
<div class="rm-form-section">
    <header>
        <span class="num">6</span>
        <div><h2 id="carbon_pref-legend">Carbon plate <span class="rm-opt">optional</span></h2>
        <p>A stiff plate built into some shoes, mostly for racing.</p></div>
    </header>
    <x-choice-group name="carbon_pref" :options="\App\Models\Preference::choices('carbon_pref')" :selected="$preference->carbon_pref" />
    <div class="rm-explain"><x-icon name="info" :size="16" /><span>A carbon plate is a thin, stiff plate inside the midsole. It changes how a shoe rides and often raises the price. It isn't a requirement for good running, and not everyone likes the feel.</span></div>
</div>

{{-- 7. Brand --}}
<div class="rm-form-section">
    <header>
        <span class="num">7</span>
        <div><h2>Brand <span class="rm-opt">optional</span></h2>
        <p>Only pick one if you really want a particular brand.</p></div>
    </header>
    <label class="rm-label" for="brand_id">Preferred brand</label>
    <select id="brand_id" name="brand_id" class="form-select @error('brand_id') is-invalid @enderror" style="max-width: 320px">
        <option value="">No preference</option>
        @foreach ($brands as $b)
            <option value="{{ $b->id }}" @selected((string) old('brand_id', $preference->brand_id) === (string) $b->id)>{{ $b->name }}</option>
        @endforeach
    </select>
    <div class="rm-hint">With a brand picked, only that brand's shoes show up.</div>
    @error('brand_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
</div>

<div class="rm-form-bar" data-loading-bar>
    <button type="submit" name="after" value="recommend" class="rm-btn rm-btn-primary rm-btn-lg"><x-icon name="zap" /> Save &amp; see matches</button>
    <button type="submit" class="rm-btn rm-btn-outline rm-btn-lg">Save profile</button>
    <a href="{{ route('preferences.index') }}" class="rm-btn rm-btn-ghost rm-btn-lg">Cancel</a>
</div>

@push('scripts')
<script>
    (function () {
        var input = document.getElementById('max_budget_idr');
        var preview = document.getElementById('budget-preview');
        function render() {
            var n = parseInt(input.value, 10);
            preview.textContent = n > 0 ? 'Up to Rp' + new Intl.NumberFormat('id-ID').format(n) : 'No limit set.';
        }
        document.querySelectorAll('[data-budget]').forEach(function (btn) {
            btn.addEventListener('click', function () { input.value = btn.dataset.budget; render(); input.focus(); });
        });
        input.addEventListener('input', render);
        render();
    })();
</script>
@endpush
