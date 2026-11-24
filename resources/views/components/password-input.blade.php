{{--
    Port of components/ui/PasswordInput.tsx.
    `model` is the Alpine expression the input is bound to (x-model).
--}}
@props([
    'model',
    'placeholder' => '••••••••',
    'inputLang' => 'ar',
    'inputClass' => null,
    'id' => null,
    'placeholderExpr' => null,
])
@php $isRtl = $inputLang === 'ar'; @endphp
<div class="relative" x-data="passwordInput">
    <input
        @if ($id) id="{{ $id }}" @endif
        x-bind:type="show ? 'text' : 'password'"
        type="password"
        x-model="{{ $model }}"
        placeholder="{{ $placeholder }}"
        @if ($placeholderExpr) x-bind:placeholder="{{ $placeholderExpr }}" @endif
        dir="ltr"
        class="{{ $inputClass ?? 'w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-500' }}"
        style="{{ $isRtl ? 'padding-left:2.75rem' : 'padding-right:2.75rem' }}"
    />
    <button
        type="button"
        @click="show = !show"
        class="absolute top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700 transition-colors {{ $isRtl ? 'left-3' : 'right-3' }}"
        tabindex="-1"
        x-bind:aria-label="show ? 'Hide password' : 'Show password'"
        aria-label="Show password"
    >
        @icon('eye-off', 'w-4 h-4', ['x-show' => 'show', 'x-cloak' => ''])
        @icon('eye', 'w-4 h-4', ['x-show' => '!show'])
    </button>
</div>
