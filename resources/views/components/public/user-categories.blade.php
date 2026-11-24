{{-- Port of components/public/UserCategories.tsx --}}
@php
    $icons = ['building-2', 'school', 'graduation-cap', 'users', 'user-check', 'shield'];
    $gradients = ['from-teal-500 to-teal-700', 'from-blue-500 to-blue-700', 'from-purple-500 to-purple-700', 'from-amber-500 to-amber-700', 'from-green-500 to-green-700', 'from-rose-500 to-rose-700'];
    $uKeys = ['u1', 'u2', 'u3', 'u4', 'u5', 'u6'];
@endphp
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <h2 class="text-2xl lg:text-3xl font-bold text-slate-800 mb-3">{{ $dict['users']['title'] }}</h2>
            <p class="text-slate-500 text-lg">{{ $dict['users']['subtitle'] }}</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach ($uKeys as $i => $k)
                <div class="group relative overflow-hidden rounded-2xl bg-white border border-slate-100 p-6 hover:shadow-xl hover:border-transparent transition-all duration-300">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-bl {{ $gradients[$i] }} opacity-5 rounded-bl-full group-hover:opacity-10 transition-opacity"></div>
                    <div class="w-14 h-14 rounded-xl bg-gradient-to-br {{ $gradients[$i] }} flex items-center justify-center text-white shadow-lg mb-4 group-hover:scale-110 transition-transform">@icon($icons[$i], 'w-7 h-7')</div>
                    <h3 class="text-lg font-bold text-slate-800 mb-2">{{ $dict['users'][$k] }}</h3>
                    <p class="text-sm text-slate-500 leading-relaxed">{{ $dict['users'][$k.'d'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
