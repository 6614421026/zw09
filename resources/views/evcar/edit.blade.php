@extends('layouts.app')

@section('title', 'Edit Evcar')

@section('content')

<div class="max-w-3xl mx-auto my-12 animate-fade-in">

    {{-- Title --}}
    <h2 class="text-3xl font-bold text-center mb-8
               text-sky-400 drop-shadow-sm">
        ✏️ แก้ไขข้อมูลรถยนต์ไฟฟ้า
    </h2>

    {{-- Card --}}
    <div
        class="bg-white/80 backdrop-blur
               shadow-xl rounded-2xl
               border border-sky-100
               px-8 py-8
               animate-slide-up"
    >
        <form action="{{ route('evcar.update', $evcar->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- ยี่ห้อ --}}
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-600 mb-2">
                    ยี่ห้อ
                </label>

                <select
                    name="evc_brd_id"
                    class="w-full rounded-xl border border-sky-200
                           bg-white/70 px-4 py-2 text-sm
                           focus:ring-2 focus:ring-sky-300 focus:border-sky-300
                           transition-all duration-200
                           @error('evc_brd_id') border-red-400 @enderror"
                >
                    @foreach ($brands as $brand)
                        <option value="{{ $brand->id }}"
                            @selected(old('evc_brd_id', $evcar->evc_brd_id) == $brand->id)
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
                    รุ่น
                </label>

                <input
                    type="text"
                    name="evc_model"
                    value="{{ old('evc_model', $evcar->evc_model) }}"
                    class="w-full rounded-xl border border-sky-200
                           bg-white/70 px-4 py-2 text-sm
                           focus:ring-2 focus:ring-sky-300 focus:border-sky-300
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
                    ปี
                </label>

                <input
                    type="number"
                    name="evc_year"
                    value="{{ old('evc_year', $evcar->evc_year) }}"
                    class="w-full rounded-xl border border-sky-200
                           bg-white/70 px-4 py-2 text-sm
                           focus:ring-2 focus:ring-sky-300 focus:border-sky-300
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
                    value="{{ old('evc_price', $evcar->evc_price) }}"
                    class="w-full rounded-xl border border-sky-200
                           bg-white/70 px-4 py-2 text-sm
                           focus:ring-2 focus:ring-sky-300 focus:border-sky-300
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
                    ความจุแบตเตอรี่
                </label>

                <input
                    type="number"
                    name="evc_battery"
                    value="{{ old('evc_battery', $evcar->evc_battery) }}"
                    class="w-full rounded-xl border border-sky-200
                           bg-white/70 px-4 py-2 text-sm
                           focus:ring-2 focus:ring-sky-300 focus:border-sky-300
                           transition-all duration-200
                           @error('evc_battery') border-red-400 @enderror"
                >

                @error('evc_battery')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Buttons --}}
            <div class="flex justify-between items-center">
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
                           bg-gradient-to-r from-sky-400 to-blue-400
                           hover:from-sky-500 hover:to-blue-500
                           text-white shadow-lg hover:shadow-xl
                           transform hover:-translate-y-0.5
                           transition-all duration-300"
                >
                    💾 Save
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
