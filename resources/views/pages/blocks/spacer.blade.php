@php($height = match ($data['height'] ?? 'md') {
    'sm' => 'h-4',
    'lg' => 'h-12',
    'xl' => 'h-20',
    default => 'h-8',
})
<div class="{{ $height }}" aria-hidden="true"></div>
