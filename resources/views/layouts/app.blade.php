{{--
    Forwarder layout to components.layouts.app to eliminate 37KB duplicate code.
    Single Source of Truth: resources/views/components/layouts/app.blade.php
--}}
<x-layouts.app {{ $attributes }}>
    {{ $slot ?? '' }}
</x-layouts.app>
