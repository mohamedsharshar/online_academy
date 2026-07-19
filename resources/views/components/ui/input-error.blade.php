@props(['for'])

@error($for)
    <p {{ $attributes->merge(['class' => 'text-sm text-rose-600']) }}>
        {{ $message }}
    </p>
@enderror
