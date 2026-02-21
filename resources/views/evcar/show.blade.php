@extends('layouts.app')

@section('title', 'Evcar Detail')
@section('nav_title', 'Evcar Management')

@section('content')

<div class="max-w-3xl mx-auto my-12 animate-fade-in">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-8">
        <h2 class="text-3xl font-bold text-purple-400 drop-shadow-sm">
            🚗 Evcar Detail
        </h2>

        <a
            href="{{ route('evcar.index') }}"
            class="px-5 py-2 rounded-xl text-xs font-semibold text-white
                   bg-gradient-to-r from-gray-400 to-gray-500
                   hover:from-gray-500 hover:to-gray-600
                   shadow hover:shadow-md
                   transition-all duration-300"
        >
            ← Back
        </a>
    </div>

    {{-- Detail Card --}}
    <div
        class="bg-white/80 backdrop-blur
               rounded-2xl shadow-xl
               border border-purple-100
               px-8 py-6
               animate-slide-up"
    >
        <dl class="divide-y divide-purple-100">

            {{-- คีย์หลัก --}}
            <div class="py-4 flex items-start gap-6">
                <dt class="w-1/3 text-sm font-medium text-gray-500">
                    คีย์หลัก
                </dt>
                <dd class="text-sm text-gray-800 font-semibold">
                    {{ $evcar->id }}
                </dd>
            </div>

            {{-- แบรนด์ --}}
            <div class="py-4 flex items-start gap-6">
                <dt class="w-1/3 text-sm font-medium text-gray-500">
                    แบรนด์
                </dt>
                <dd class="text-sm text-gray-800">
                    {{ $evcar->brand?->brd_name }}
                </dd>
            </div>

            {{-- ชื่อรุ่น --}}
            <div class="py-4 flex items-start gap-6">
                <dt class="w-1/3 text-sm font-medium text-gray-500">
                    ชื่อรุ่น
                </dt>
                <dd class="text-sm text-gray-800">
                    {{ $evcar->evc_model }}
                </dd>
            </div>

            {{-- ปี --}}
            <div class="py-4 flex items-start gap-6">
                <dt class="w-1/3 text-sm font-medium text-gray-500">
                    ปีที่จำหน่าย
                </dt>
                <dd class="text-sm text-gray-800">
                    {{ $evcar->evc_year }}
                </dd>
            </div>

            {{-- ราคา --}}
            <div class="py-4 flex items-start gap-6">
                <dt class="w-1/3 text-sm font-medium text-gray-500">
                    ราคา
                </dt>
                <dd class="text-sm text-green-600 font-semibold">
                    {{ number_format($evcar->evc_price) }} บาท
                </dd>
            </div>

            {{-- แบตเตอรี่ --}}
            <div class="py-4 flex items-start gap-6">
                <dt class="w-1/3 text-sm font-medium text-gray-500">
                    ขนาดแบตเตอรี่
                </dt>
                <dd class="text-sm text-gray-800">
                    {{ $evcar->evc_battery }}
                </dd>
            </div>

        </dl>
    </div>
</div>

{{-- Animations --}}
<style>
@keyframes fade-in {
    from { opacity: 0; }
    to { opacity: 1; }
}
.animate-fade-in {
    animation: fade-in 0.8s ease-out;
}

@keyframes slide-up {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
.animate-slide-up {
    animation: slide-up 0.6s ease-out;
}
</style>

@endsection
