<?php
@props(['type'=> 'submits'])
<button type="{{ $type }}" {{ $attributes }}>
    {{ $slot }}
</button>