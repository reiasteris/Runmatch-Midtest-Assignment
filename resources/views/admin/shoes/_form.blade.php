@csrf
<x-form-errors />

{{-- Basic information --}}
<div class="rm-form-section">
    <header><span class="num">1</span><div><h2>Basic information</h2><p>Who makes it and what kind of shoe it is.</p></div></header>
    <div class="row">
        <div class="col-md-6 rm-field">
            <label class="rm-label" for="brand_id">Brand<span class="rm-req" aria-hidden="true">*</span></label>
            <select id="brand_id" name="brand_id" class="form-select @error('brand_id') is-invalid @enderror" required>
                <option value="">Choose a brand</option>
                @foreach ($brands as $b)
                    <option value="{{ $b->id }}" @selected((string) old('brand_id', $shoe->brand_id) === (string) $b->id)>{{ $b->name }}</option>
                @endforeach
            </select>
            @error('brand_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            <div class="rm-hint">Missing a brand? <a href="{{ route('admin.brands.create') }}">Add it first</a>.</div>
        </div>
        <x-field class="col-md-6" name="model" label="Model name" :value="$shoe->model" required placeholder="e.g. Pegasus 41" />
        <div class="col-md-6 rm-field">
            <label class="rm-label" for="category">Category<span class="rm-req" aria-hidden="true">*</span></label>
            <select id="category" name="category" class="form-select @error('category') is-invalid @enderror" required>
                <option value="">Choose a category</option>
                @foreach (\App\Models\Shoe::CATEGORIES as $c)
                    <option value="{{ $c }}" @selected(old('category', $shoe->category) === $c)>{{ $c }}</option>
                @endforeach
            </select>
            @error('category')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>
        <x-field class="col-md-3" name="release_date" type="date" label="Release date" :value="$shoe->release_date?->format('Y-m-d')" optional />
        <x-field class="col-md-3" name="release_region" label="Region" :value="$shoe->release_region" optional placeholder="e.g. Global" />
        <div class="col-12 rm-field">
            <label class="rm-label" for="description">Short description<span class="rm-opt">optional</span></label>
            <textarea id="description" name="description" rows="3" maxlength="2000" class="form-control @error('description') is-invalid @enderror"
                      placeholder="One or two honest sentences about the shoe.">{{ old('description', $shoe->description) }}</textarea>
            @error('description')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>
    </div>
</div>

{{-- Product image and links --}}
<div class="rm-form-section">
    <header><span class="num">2</span><div><h2>Product image and links</h2><p>Use real product photos and links from the manufacturer or a retailer. Leave a field empty if you don't have one, and the matching button is simply hidden.</p></div></header>
    <div class="row g-4">
        <div class="col-lg-7">
            <x-field name="image_url" type="url" label="Image link" :value="$shoe->image_url" optional placeholder="https://..." hint="A direct link to the product photo (it should end in .jpg, .png or .webp, or open the picture on its own)." />
            <x-field name="official_url" type="url" label="Official product page" :value="$shoe->official_url" optional placeholder="https://..." hint="The manufacturer's page for this shoe." />
            <x-field name="product_url" type="url" label="Store link" :value="$shoe->product_url" optional placeholder="https://..." hint="Where people can find or buy it." class="mb-0" />
        </div>
        <div class="col-lg-5">
            <div class="rm-label">Image preview</div>
            <x-shoe-image id="image-preview" class="rm-preview" :src="$shoe->imageSrc()" alt="Image preview" />
            <div class="rm-hint" id="image-status" aria-live="polite"></div>
        </div>
    </div>
</div>

{{-- Technical specifications --}}
<div class="rm-form-section">
    <header><span class="num">3</span><div><h2>Technical specifications</h2><p>Leave a spec empty if it's unknown. Unknown values never count as a match in recommendations.</p></div></header>
    <div class="row">
        <x-field class="col-md-4" name="weight_g" type="number" step="0.1" label="Weight (g)" :value="$shoe->weight_g" optional />
        <x-field class="col-md-4" name="heel_drop_mm" type="number" step="0.1" label="Heel drop (mm)" :value="$shoe->heel_drop_mm" optional />
        <x-field class="col-md-4" name="stack_height_mm" type="number" step="0.1" label="Stack height (mm)" :value="$shoe->stack_height_mm" optional />
        <x-field class="col-md-6" name="midsole" label="Midsole" :value="$shoe->midsole" optional />
        <x-field class="col-md-6" name="outsole" label="Outsole" :value="$shoe->outsole" optional />
        <div class="col-12">
            <div class="form-check">
                <input type="hidden" name="has_carbon_plate" value="0">
                <input class="form-check-input" type="checkbox" id="has_carbon_plate" name="has_carbon_plate" value="1" @checked(old('has_carbon_plate', $shoe->has_carbon_plate))>
                <label class="form-check-label" for="has_carbon_plate">This shoe has a carbon plate</label>
            </div>
            @error('has_carbon_plate')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>
    </div>
</div>

{{-- Pricing and scores --}}
<div class="rm-form-section">
    <header><span class="num">4</span><div><h2>Pricing and scores</h2><p>Shoes with no price are left out of any recommendation that has a budget.</p></div></header>
    <div class="row">
        <x-field class="col-md-6" name="msrp_idr" type="number" step="1" label="Approximate MSRP (IDR)" :value="$shoe->msrp_idr" optional hint="Whole rupiah, for example 2500000." />
        <x-field class="col-md-6" name="score" type="number" step="1" label="Overall score (0-100)" :value="$shoe->score" optional hint="A general rating. It counts a little toward the match." />
    </div>
</div>

<div class="rm-form-bar" data-loading-bar>
    <button class="rm-btn rm-btn-primary rm-btn-lg">Save shoe</button>
    <a href="{{ route('admin.shoes.index') }}" class="rm-btn rm-btn-ghost rm-btn-lg">Cancel</a>
</div>

@push('scripts')
<script>
    (function () {
        var input = document.getElementById('image_url');
        var box = document.getElementById('image-preview');
        var status = document.getElementById('image-status');
        function update() {
            var v = input.value.trim();
            box.querySelectorAll('img').forEach(function (i) { i.remove(); });
            if (!v) { status.textContent = 'Paste an image link to preview it here.'; return; }
            if (!/^https?:\/\//i.test(v)) { status.textContent = 'Use a full link that starts with http:// or https://'; return; }
            var img = new Image();
            img.alt = 'Image preview';
            img.referrerPolicy = 'no-referrer';
            img.onload = function () { status.textContent = 'Looks good.'; };
            img.onerror = function () { img.remove(); status.textContent = "That link didn't load as an image. Check the address."; };
            img.src = v;
            box.appendChild(img);
        }
        input.addEventListener('input', update);
        update();
    })();
</script>
@endpush
