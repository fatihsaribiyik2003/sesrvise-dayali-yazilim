@props(['for'])

@error($for ?? false)
    <p {{ $attributes->merge(['class' => 'text-sm text-corp-red']) }}>{{ $message }}</p>
@enderror
