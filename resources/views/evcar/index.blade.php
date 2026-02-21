@extends('layouts.app')

@section('title', 'Evcar List')
@section('nav_title', 'Evcar Management')

@section('content')

{{-- Header --}}
<div class="flex items-center justify-between mb-8 animate-fade-in">
    <h1 class="text-3xl font-bold text-pink-400 drop-shadow-sm">
        🚗 รายการรถยนต์ไฟฟ้า
    </h1>

    <a
        href="{{ route('evcar.create') }}"
        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl
               bg-gradient-to-r from-pink-300 to-purple-300
               hover:from-pink-400 hover:to-purple-400
               text-white text-sm font-semibold
               shadow-md hover:shadow-lg
               transform hover:-translate-y-0.5 transition-all duration-300"
    >
        ➕ เพิ่มรถใหม่
    </a>
</div>

{{-- Table Card --}}
<div class="bg-white/80 backdrop-blur
            rounded-2xl shadow-xl border border-pink-100
            overflow-x-auto animate-slide-up">

    <table class="min-w-full">
        <thead>
            <tr class="bg-gradient-to-r from-pink-100 to-purple-100 text-gray-700">
                <th class="px-4 py-3 text-left text-sm font-semibold">คีย์หลัก</th>
                <th class="px-4 py-3 text-left text-sm font-semibold">แบรนด์</th>
                <th class="px-4 py-3 text-left text-sm font-semibold">ชื่อรุ่น</th>
                <th class="px-4 py-3 text-left text-sm font-semibold">ปีที่จำหน่าย</th>
                <th class="px-4 py-3 text-left text-sm font-semibold">ราคา</th>
                <th class="px-4 py-3 text-left text-sm font-semibold">ขนาดแบตเตอรี่</th>
                <th class="px-4 py-3 text-center text-sm font-semibold">จัดการ</th>
            </tr>
        </thead>

        <tbody class="divide-y divide-pink-50">
            @foreach ($evcars as $item)
                <tr
                    class="hover:bg-pink-50/60
                           transition-all duration-300
                           hover:scale-[1.01]"
                >
                    <td class="px-4 py-3 text-sm text-gray-700">
                        {{ $item->id }}
                    </td>

                    <td class="px-4 py-3 text-sm">
                        {{ $item->brand?->brd_name }}
                    </td>

                    <td class="px-4 py-3 text-sm">
                        {{ $item->evc_model }}
                    </td>

                    <td class="px-4 py-3 text-sm">
                        {{ $item->evc_year }}
                    </td>

                    <td class="px-4 py-3 text-sm text-green-600 font-medium">
                        {{ number_format($item->evc_price) }}
                    </td>

                    <td class="px-4 py-3 text-sm">
                        {{ $item->evc_battery }}
                    </td>

                    <td class="px-4 py-3">
                        <div class="flex items-center justify-center gap-2">

                            {{-- Detail --}}
                            <a
                                href="{{ route('evcar.show', $item->id) }}"
                                class="px-3 py-1.5 rounded-lg
                                       bg-yellow-200 text-yellow-800
                                       hover:bg-yellow-300
                                       text-xs font-semibold
                                       shadow hover:shadow-md
                                       transition-all duration-200"
                            >
                                Detail
                            </a>

                            {{-- Edit --}}
                            <a
                                href="{{ route('evcar.edit', $item->id) }}"
                                class="px-3 py-1.5 rounded-lg
                                       bg-sky-200 text-sky-800
                                       hover:bg-sky-300
                                       text-xs font-semibold
                                       shadow hover:shadow-md
                                       transition-all duration-200"
                            >
                                Edit
                            </a>

                            {{-- Delete --}}
                            <form
                                action="{{ route('evcar.destroy', $item->id) }}"
                                method="POST"
                                onsubmit="return confirm('ยืนยันการลบข้อมูลรถคันนี้?');"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="px-3 py-1.5 rounded-lg
                                           bg-rose-200 text-rose-800
                                           hover:bg-rose-300
                                           text-xs font-semibold
                                           shadow hover:shadow-md
                                           transition-all duration-200"
                                >
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach

            @if ($evcars->isEmpty())
                <tr>
                    <td colspan="7"
                        class="px-4 py-8 text-center text-sm text-gray-400 italic">
                        ยังไม่มีข้อมูลรถยนต์ไฟฟ้าในระบบ 🌸
                    </td>
                </tr>
            @endif
        </tbody>
    </table>
</div>

{{-- Custom Animations --}}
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
