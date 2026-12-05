@if ($errors->any())
    <div class="rm-alert rm-alert--error" role="alert">
        <x-icon name="alert" />
        <div>
            <strong>A few things need another look:</strong>
            <ul>@foreach ($errors->all() as $message)<li>{{ $message }}</li>@endforeach</ul>
        </div>
    </div>
@endif
