@props(['provider', 'size' => '32'])

@php
$iconSize = $size . 'px';
@endphp

@if(strtolower($provider) === 'deepseek')
    <svg width="{{ $size }}" height="{{ $size }}" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg" {{ $attributes }}>
        <rect width="32" height="32" rx="8" fill="#1a1a1a"/>
        <path d="M8 12c0-2.21 1.79-4 4-4s4 1.79 4 4v8c0 2.21-1.79 4-4 4s-4-1.79-4-4v-8z" fill="#00d4ff"/>
        <path d="M16 16c0-1.1.9-2 2-2h4c1.1 0 2 .9 2 2v4c0 1.1-.9 2-2 2h-4c-1.1 0-2-.9-2-2v-4z" fill="#ff6b6b"/>
        <circle cx="22" cy="10" r="2" fill="#ffd93d"/>
    </svg>
@elseif(strtolower($provider) === 'chatgpt')
    <svg width="{{ $size }}" height="{{ $size }}" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg" {{ $attributes }}>
        <rect width="32" height="32" rx="8" fill="#10a37f"/>
        <path d="M16 8a8 8 0 1 0 0 16 8 8 0 0 0 0-16zm0 2a6 6 0 1 1 0 12 6 6 0 0 1 0-12z" fill="#fff"/>
        <path d="M16 12a4 4 0 1 0 0 8 4 4 0 0 0 0-8zm0 2a2 2 0 1 1 0 4 2 2 0 0 1 0-4z" fill="#10a37f"/>
        <circle cx="16" cy="8" r="1" fill="#fff"/>
        <circle cx="24" cy="16" r="1" fill="#fff"/>
        <circle cx="16" cy="24" r="1" fill="#fff"/>
        <circle cx="8" cy="16" r="1" fill="#fff"/>
    </svg>
@elseif(strtolower($provider) === 'gemini')
    <svg width="{{ $size }}" height="{{ $size }}" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg" {{ $attributes }}>
        <rect width="32" height="32" rx="8" fill="#4285f4"/>
        <path d="M8 16l4-4 4 4-4 4-4-4z" fill="#ea4335"/>
        <path d="M16 8l4 4-4 4-4-4 4-4z" fill="#fbbc05"/>
        <path d="M24 16l-4-4-4 4 4 4 4-4z" fill="#34a853"/>
        <path d="M16 24l-4-4 4-4 4 4-4 4z" fill="#ea4335"/>
        <circle cx="16" cy="16" r="2" fill="#fff"/>
    </svg>
@else
    <svg width="{{ $size }}" height="{{ $size }}" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg" {{ $attributes }}>
        <rect width="32" height="32" rx="8" fill="#6b7280"/>
        <rect x="8" y="12" width="16" height="8" rx="2" fill="#fff"/>
        <circle cx="12" cy="16" r="1" fill="#6b7280"/>
        <circle cx="20" cy="16" r="1" fill="#6b7280"/>
    </svg>
@endif 