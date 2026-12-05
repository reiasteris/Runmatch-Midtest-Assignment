@csrf
<x-form-errors />
<div class="rm-form-section" style="max-width: 560px">
    <x-field name="name" label="Brand name" :value="$brand->name" required placeholder="e.g. Nike" class="mb-0" />
</div>
<div class="rm-form-bar">
    <button class="rm-btn rm-btn-primary rm-btn-lg">Save brand</button>
    <a href="{{ route('admin.brands.index') }}" class="rm-btn rm-btn-ghost rm-btn-lg">Cancel</a>
</div>
