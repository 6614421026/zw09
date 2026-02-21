@extends('layouts.app')

@section('title', 'Add Evcar')
@section('nav_title', 'Evcar Management')

@section('content')

<div class="max-w-3xl mx-auto my-12 animate-fade-in">

    {{-- Title --}}
    <h2 class="text-3xl font-bold mb-8 text-pink-400 drop-shadow-sm">
        ➕ เพิ่มข้อมูลรถยนต์ไฟฟ้า
    </h2>

    {{-- Card --}}
    <div
        class="bg-white/80 backdrop-blur
               shadow-xl rounded-2xl
               border border-pink-100
               px-8 py-8
               animate-slide-up"
    >
        <form action="{{ route('evcar.store') }}" method="POST">
            @csrf

            {{-- ยี่ห้อ --}}
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-600 mb-2">
                    ยี่ห้อ
                </label>

                <select
                    name="evc_brd_id"
                    class="w-full rounded-xl border border-pink-200
                           bg-white/70 px-4 py-2 text-sm
                           focus:ring-2 focus:ring-pink-300 focus:border-pink-300
                           transition-all duration-200
                           @error('evc_brd_id') border-red-400 @enderror"
                >
                    <option value="">-- เลือกยี่ห้อ --</option>
                    @foreach ($brands as $brand)
                        <option value="{{ $brand->id }}"
                            @selected(old('evc_brd_id') == $brand->id)
                        >
                            {{ $brand->brd_name }}
                        </option>
                    @endforeach
                </select>

                @error('evc_brd_id')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- รุ่น --}}
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-600 mb-2">
                    ชื่อรุ่น
                </label>

                <input
                    type="text"
                    name="evc_model"
                    value="{{ old('evc_model') }}"
                    placeholder="ชื่อรุ่น"
                    class="w-full rounded-xl border border-pink-200
                           bg-white/70 px-4 py-2 text-sm
                           focus:ring-2 focus:ring-pink-300 focus:border-pink-300
                           transition-all duration-200
                           @error('evc_model') border-red-400 @enderror"
                >

                @error('evc_model')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- ปี --}}
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-600 mb-2">
                    ปีที่จำหน่าย
                </label>

                <input
                    type="number"
                    name="evc_year"
                    value="{{ old('evc_year') }}"
                    placeholder="ปี"
                    class="w-full rounded-xl border border-pink-200
                           bg-white/70 px-4 py-2 text-sm
                           focus:ring-2 focus:ring-pink-300 focus:border-pink-300
                           transition-all duration-200
                           @error('evc_year') border-red-400 @enderror"
                >

                @error('evc_year')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- ราคา --}}
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-600 mb-2">
                    ราคา
                </label>

                <input
                    type="number"
                    name="evc_price"
                    value="{{ old('evc_price') }}"
                    placeholder="ราคา"
                    class="w-full rounded-xl border border-pink-200
                           bg-white/70 px-4 py-2 text-sm
                           focus:ring-2 focus:ring-pink-300 focus:border-pink-300
                           transition-all duration-200
                           @error('evc_price') border-red-400 @enderror"
                >

                @error('evc_price')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- แบตเตอรี่ --}}
            <div class="mb-8">
                <label class="block text-sm font-semibold text-gray-600 mb-2">
                    ขนาดแบตเตอรี่
                </label>

                <input
                    type="number"
                    name="evc_battery"
                    value="{{ old('evc_battery') }}"
                    placeholder="ขนาดแบตเตอรี่"
                    class="w-full rounded-xl border border-pink-200
                           bg-white/70 px-4 py-2 text-sm
                           focus:ring-2 focus:ring-pink-300 focus:border-pink-300
                           transition-all duration-200
                           @error('evc_battery') border-red-400 @enderror"
                >

                @error('evc_battery')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Buttons --}}
            <div class="flex items-center justify-between">
                <a
                    href="{{ route('evcar.index') }}"
                    class="px-5 py-2 rounded-xl text-sm font-semibold
                           bg-gradient-to-r from-gray-400 to-gray-500
                           hover:from-gray-500 hover:to-gray-600
                           text-white shadow hover:shadow-md
                           transition-all duration-300"
                >
                    ← Back
                </a>

                <button
                    type="submit"
                    class="px-6 py-2 rounded-xl text-sm font-semibold
                           bg-gradient-to-r from-pink-400 to-rose-400
                           hover:from-pink-500 hover:to-rose-500
                           text-white shadow-lg hover:shadow-xl
                           transform hover:-translate-y-0.5
                           transition-all duration-300"
                >
                    ✔ Submit
                </button>
            </div>

        </form>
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
