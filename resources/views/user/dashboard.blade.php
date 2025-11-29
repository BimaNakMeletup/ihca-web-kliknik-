@extends('layouts.app')

@section('title', 'Katalog Layanan & Harga')

@section('content')
<div class="max-w-7xl mx-auto">

    <h1 class="text-4xl font-extrabold text-gray-900 mb-2">👶 Katalog Layanan & Harga Kami</h1>
    <p class="text-lg text-gray-600 mb-8">Pilih layanan yang sesuai, kemudian klik tombol di bawah untuk membuat janji temu.</p>

    {{-- Container Utama Accordion --}}
    <div class="space-y-6">
        
        {{-- ========================================================================= --}}
        {{-- KATEGORI 1: TREATMENT BABY (Usia 0 - 24 Bulan) --}}
        {{-- ========================================================================= --}}
        <div x-data="{ open: true }" class="bg-white rounded-xl shadow-xl border border-blue-200 overflow-hidden">
            <header @click="open = !open" class="cursor-pointer bg-blue-600 text-white px-6 py-4 flex justify-between items-center transition duration-200 hover:bg-blue-700">
                <h3 class="text-xl font-bold">🧸 1. Treatment Baby (Layanan Bayi & Anak)</h3>
                <span x-text="open ? '▲' : '▼'" class="text-lg font-bold"></span>
            </header>
            <div x-show="open" x-collapse>
                <div class="p-6">
                    <p class="text-gray-700 mb-4 text-sm">Layanan perawatan dasar untuk bayi 0 hingga 24 bulan, termasuk stimulasi, pijat, dan kebersihan harian.</p>
                    
                    <div class="space-y-4">
                        {{-- SUB-SECTION: Layanan Reguler --}}
                        <div class="border rounded-lg p-4 bg-blue-50">
                            <h4 class="font-bold text-lg text-blue-800 mb-2">Layanan Bayi & Anak</h4>
                            <div class="overflow-x-auto">
                                <table class="min-w-full text-sm">
                                    <tbody>
                                        <tr class="border-b"><td class="py-1">Baby Massage (0–12 bulan)</td><td class="py-1 font-semibold text-right text-red-600">Rp65.000</td></tr>
                                        <tr class="border-b"><td class="py-1">Baby Massage (13–24 bulan)</td><td class="py-1 font-semibold text-right text-red-600">Rp70.000</td></tr>
                                        <tr class="border-b"><td class="py-1">Baby Spa 2 (M+S+G)</td><td class="py-1 font-semibold text-right text-red-600">Rp165.000</td></tr>
                                        <tr class="border-b"><td class="py-1">Pediatric Massage (Baby)</td><td class="py-1 font-semibold text-right text-red-600">Rp90.000</td></tr>
                                        <tr><td class="py-1">Baby Gym</td><td class="py-1 font-semibold text-right text-red-600">Rp40.000</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- SUB-SECTION: Paket Bapil --}}
                        <div class="border rounded-lg p-4 bg-red-50">
                            <h4 class="font-bold text-lg text-red-800 mb-2 flex items-center gap-2">👶 Paket Bapil (Bayi Pilek)</h4>
                            <table class="min-w-full text-sm">
                                <tbody>
                                    <tr class="border-b"><td class="py-1">Paket Bapil Lengkap (Uap, Infrared, Pijat)</td><td class="py-1 font-semibold text-right text-red-600">Rp150.000</td></tr>
                                    <tr class="border-b"><td class="py-1">Paket Bapil Hemat (Uap, Infrared, Pijat)</td><td class="py-1 font-semibold text-right text-red-600">Rp130.000</td></tr>
                                    <tr><td class="py-1">Uap (Nebulizer) saja</td><td class="py-1 font-semibold text-right text-red-600">Rp50.000</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ========================================================================= --}}
        {{-- KATEGORI 2: KIDS TREATMENT (Usia 2 Tahun Ke Atas) --}}
        {{-- ========================================================================= --}}
        <div x-data="{ open: false }" class="bg-white rounded-xl shadow-xl border border-yellow-300 overflow-hidden">
            <header @click="open = !open" class="cursor-pointer bg-yellow-600 text-white px-6 py-4 flex justify-between items-center transition duration-200 hover:bg-yellow-700">
                <h3 class="text-xl font-bold">🪁 2. Kids Treatment (Anak 2+ Tahun)</h3>
                <span x-text="open ? '▲' : '▼'" class="text-lg font-bold"></span>
            </header>
            <div x-show="open" x-collapse>
                <div class="p-6">
                    <p class="text-gray-700 mb-4 text-sm">Perawatan menyeluruh untuk anak 2 tahun ke atas, menunjang kesehatan dan kenyamanan.</p>
                    
                    <div class="space-y-4">
                        <div class="border rounded-lg p-4 bg-yellow-50">
                            <h4 class="font-bold text-lg text-yellow-800 mb-2">Harga Pijat & Spa Anak</h4>
                            <table class="min-w-full text-sm">
                                <tbody>
                                    <tr class="border-b"><td class="py-1">Kids Massage (2–3 tahun)</td><td class="py-1 font-semibold text-right text-red-600">Rp80.000</td></tr>
                                    <tr class="border-b"><td class="py-1">Kids Massage (4–5 tahun)</td><td class="py-1 font-semibold text-right text-red-600">Rp90.000</td></tr>
                                    <tr class="border-b"><td class="py-1">Pediatric Massage (Anak)</td><td class="py-1 font-semibold text-right text-red-600">Rp100.000</td></tr>
                                    <tr><td class="py-1">Kids Spa (Massage + Swim)</td><td class="py-1 font-semibold text-right text-red-600">Rp135.000</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ========================================================================= --}}
        {{-- KATEGORI 3: MOM TREATMENT (Ibu Hamil & Pascamelahirkan) --}}
        {{-- ========================================================================= --}}
        <div x-data="{ open: false }" class="bg-white rounded-xl shadow-xl border border-pink-200 overflow-hidden">
            <header @click="open = !open" class="cursor-pointer bg-pink-600 text-white px-6 py-4 flex justify-between items-center transition duration-200 hover:bg-pink-700">
                <h3 class="text-xl font-bold">🤱 3. Mom Treatment (Perawatan Ibu)</h3>
                <span x-text="open ? '▲' : '▼'" class="text-lg font-bold"></span>
            </header>
            <div x-show="open" x-collapse>
                <div class="p-6">
                    <p class="text-gray-700 mb-4 text-sm">Dukungan komprehensif untuk masa kehamilan, menyusui, dan pemulihan pasca melahirkan.</p>
                    
                    <div class="space-y-4">
                        <div class="border rounded-lg p-4 bg-pink-50">
                            <h4 class="font-bold text-lg text-pink-800 mb-2">Pijat & Terapi Laktasi</h4>
                            <table class="min-w-full text-sm">
                                <tbody>
                                    <tr class="border-b"><td class="py-1">Pijat Induksi Persalinan</td><td class="py-1 font-semibold text-right text-red-600">Rp100.000</td></tr>
                                    <tr class="border-b"><td class="py-1">Pijat Laktasi</td><td class="py-1 font-semibold text-right text-red-600">Rp100.000 – Rp150.000</td></tr>
                                    <tr class="border-b"><td class="py-1">Atasi Payudara Bengkak</td><td class="py-1 font-semibold text-right text-red-600">Rp190.000</td></tr>
                                    <tr><td class="py-1">Post Natal Massage</td><td class="py-1 font-semibold text-right text-red-600">Rp175.000</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ========================================================================= --}}
        {{-- KATEGORI 4: TREATMENT PACKAGE (PAKET IBU) --}}
        {{-- ========================================================================= --}}
        <div x-data="{ open: false }" class="bg-white p-6 rounded-xl shadow-xl border border-purple-200 md:col-span-1 xl:col-span-2">
             <header @click="open = !open" class="cursor-pointer bg-purple-600 text-white px-6 py-4 -mx-6 -mt-6 mb-4 flex justify-between items-center transition duration-200 hover:bg-purple-700">
                <h3 class="text-xl font-bold">🎁 4. Paket Pascamelahirkan (Ibu)</h3>
                <span x-text="open ? '▲' : '▼'" class="text-lg font-bold"></span>
            </header>
            <div x-show="open" x-collapse>
                <p class="text-gray-700 mb-4 text-sm">Paket komprehensif untuk pemulihan optimal pasca melahirkan.</p>
                <div class="grid md:grid-cols-3 gap-4 text-center">
                    {{-- Paket Hemat --}}
                    <div class="border rounded-lg p-3 bg-purple-50">
                        <h4 class="font-bold text-purple-800 mb-2">Paket Hemat</h4>
                        <div class="space-y-1">
                            <p class="text-xs">Laktasi, Jahitan, Bengkung</p>
                            <p class="font-bold text-red-600">Rp225.000 (1 Hari)</p>
                            <p class="font-bold text-red-600">Rp920.000 (7 Hari)</p>
                        </div>
                    </div>
                    {{-- Paket Lengkap --}}
                     <div class="border rounded-lg p-3 bg-purple-100">
                        <h4 class="font-bold text-purple-800 mb-2">Paket Lengkap</h4>
                        <div class="space-y-1">
                            <p class="text-xs">Hemat + Herbal Steam Bath</p>
                            <p class="font-bold text-red-600">Rp260.000 (1 Hari)</p>
                            <p class="font-bold text-red-600">Rp960.000 (7 Hari)</p>
                        </div>
                    </div>
                    {{-- Paket Istimewa --}}
                     <div class="border rounded-lg p-3 bg-purple-200">
                        <h4 class="font-bold text-purple-800 mb-2">Paket Istimewa</h4>
                        <div class="space-y-1">
                            <p class="text-xs">Lengkap + Post Natal Massage</p>
                            <p class="font-bold text-red-600">Rp425.000 (1 Hari)</p>
                            <p class="font-bold text-red-600">Rp1.130.000 (7 Hari)</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ========================================================================= --}}
        {{-- KATEGORI 5: NEWBORN PACKAGE (PAKET BAYI BARU LAHIR) --}}
        {{-- ========================================================================= --}}
        <div x-data="{ open: false }" class="bg-white p-6 rounded-xl shadow-xl border border-teal-200">
            <header @click="open = !open" class="cursor-pointer bg-teal-600 text-white px-6 py-4 -mx-6 -mt-6 mb-4 flex justify-between items-center transition duration-200 hover:bg-teal-700">
                <h3 class="text-xl font-bold">🍼 5. Paket Newborn</h3>
                <span x-text="open ? '▲' : '▼'" class="text-lg font-bold"></span>
            </header>
            <div x-show="open" x-collapse>
                <p class="text-gray-700 mb-4 text-sm">Paket perawatan intensif untuk bayi baru lahir.</p>
                <div class="border rounded-lg p-3 bg-teal-50 text-center">
                    <h4 class="font-bold text-teal-800 mb-2">Harga Paket Newborn (7 Hari)</h4>
                    <p class="font-semibold text-red-600">Hemat: Rp380.000</p>
                    <p class="font-semibold text-red-600">Lengkap: Rp520.000</p>
                    <p class="font-semibold text-red-600">Istimewa: Rp540.000</p>
                </div>
            </div>
        </div>
        
    </div>
    
    <hr class="my-12 border-blue-200">

    {{-- FINAL CALL TO ACTION (MENU BOOKING) --}}
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 p-8 rounded-2xl shadow-2xl text-white text-center transform hover:scale-[1.01] transition duration-500">
        <h3 class="text-3xl font-extrabold mb-3">Siap Membuat Janji Temu?</h3>
        <p class="text-lg mb-6 text-blue-100">Klik tombol di bawah untuk memilih layanan spesifik, tanggal, dan sesi.</p>
        
        <a href="{{ route('user.booking.create') }}" class="inline-flex items-center justify-center gap-3 bg-white text-blue-600 font-bold px-8 py-3 rounded-full text-xl shadow-lg hover:shadow-xl transition-all transform hover:translate-y-[-2px] hover:bg-gray-100">
            <span class="text-2xl">🗓️</span>
            Pilih Layanan & Jadwal Sekarang
        </a>
    </div>
</div>
@endsection