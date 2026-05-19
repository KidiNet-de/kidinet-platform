@props(['model', 'size' => 'md', 'circle' => true])

@php
    $src = null;
    $icon = null;
    $initials = null;
    $name = null;

    if ($model instanceof \App\Models\User) {
        $name = $model->name;
        $initials = $model->initials();
    } elseif ($model instanceof \App\Models\ChildProfile) {
        $name = $model->pseudonym;
        $initials = strtoupper(mb_substr($name, 0, 1));
    }

    if ($model->avatar_type === 'image') {
        $src = $model->getFirstMediaUrl('avatar');
    } elseif ($model->avatar_type === 'icon') {
        $icon = $model->avatar_icon;
    }
@endphp

<flux:avatar
    :$src
    :$icon
    :$initials
    :$name
    :$size
    :$circle
    {{ $attributes }}
/>
