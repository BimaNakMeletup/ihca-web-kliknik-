@extends('layouts.app') 

@section('title', 'Admin - Manajemen Booking')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    
    {{-- Header Section --}}
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Manajemen Booking</h1>
        <p class="mt-2 text-sm text-gray-600">Kelola permintaan booking dan konfirmasi penugasan trainer</p>
    </div>

    {{-- Flash Messages --}}
    @if (session('success'))
        <div class="mb-6 bg-gradient-to-r from-green-50 to-green-100 border-l-4 border-green-500 rounded-lg shadow-md overflow-hidden p-4">
            <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
        </div>
    @endif

    @if (session('error'))
        <div class="mb-6 bg-gradient-to-r from-red-50 to-red-100 border-l-4 border-red-500 rounded-lg shadow-md overflow-hidden p-4">
            <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
        </div>
    @endif

    
    {{-- ================================================= --}}
    {{-- BAGIAN 0: FORM TAMBAH BOOKING MANUAL (CRUD: CREATE) --}}
    {{-- ================================================= --}}
    <div x-data="{ open: false }" class="bg-white rounded-2xl shadow-xl border border-blue-300 mb-8 overflow-hidden">
        
        {{-- Tombol Toggle --}}
        <div @click="open = !open" class="cursor-pointer bg-blue-500 hover:bg-blue-600 px-6 py-4 flex items-center justify-between transition duration-200">
            <h2 class="text-xl font-bold text-white">➕ Buat Booking Manual</h2>
            <svg x-bind:class="{ 'rotate-180': open }" class="w-6 h-6 text-white transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
        </div>

        <div x-show="open" x-collapse>
            <div class="p-6">
                <form action="{{ route('admin.bookings.store_manual') }}" method="POST">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        
                        {{-- KOLOM KIRI: PELANGGAN & LAYANAN --}}
                        <div>
                            <h3 class="text-lg font-semibold text-gray-700 mb-3 border-b pb-1">Detail Pelanggan & Layanan</h3>

                            {{-- 1. Pilih Pelanggan --}}
                            <div class="mb-4">
                                <label for="customer_id" class="block text-sm font-medium text-gray-700 mb-1">Pilih Pelanggan</label>
                                <select name="customer_id" id="customer_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                    <option value="" disabled selected>-- Pilih Pelanggan --</option>
                                    @foreach ($customers as $customer)
                                        <option value="{{ $customer->id }}">{{ $customer->name }} ({{ $customer->email }})</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            {{-- 2. Pilih Sub-Layanan --}}
                            <div class="mb-4">
                                <label for="sub_service_id" class="block text-sm font-medium text-gray-700 mb-1">Pilih Layanan</label>
                                <select name="sub_service_id" id="sub_service_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                    <option value="" disabled selected>-- Pilih Layanan --</option>
                                    @foreach ($services as $service)
                                        <optgroup label="{{ $service->name }}">
                                            @foreach ($service->subServices as $subService)
                                                <option value="{{ $subService->id }}">
                                                    {{ $subService->name }} (Rp{{ number_format($subService->price, 0) }})
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- KOLOM KANAN: JADWAL & TRAINER --}}
                        <div>
                            <h3 class="text-lg font-semibold text-gray-700 mb-3 border-b pb-1">Detail Jadwal & Trainer</h3>

                            {{-- 3. Tanggal Booking --}}
                            <div class="mb-4">
                                <label for="booking_date" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Sesi</label>
                                <input type="date" name="booking_date" id="booking_date" required min="{{ date('Y-m-d') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                            </div>
                            
                            {{-- 4. Waktu Sesi --}}
                            <div class="mb-4">
                                <label for="start_time" class="block text-sm font-medium text-gray-700 mb-1">Pilih Sesi Waktu</label>
                                <select name="start_time" id="start_time" required class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                    <option value="" disabled selected>-- Pilih Waktu --</option>
                                    @foreach ($sessionTimes as $time)
                                        <option value="{{ $time['start'] }}">{{ $time['name'] }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- 5. Trainer Ditugaskan --}}
                            <div class="mb-4">
                                <label for="trainer_id" class="block text-sm font-medium text-gray-700 mb-1">Tugaskan Trainer</label>
                                <select name="trainer_id" id="trainer_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                    <option value="" disabled selected>-- Pilih Trainer --</option>
                                    @foreach ($trainers as $trainer)
                                        <option value="{{ $trainer->id }}">{{ $trainer->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end mt-4">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg transition duration-150 shadow-md">
                            Buat & Konfirmasi Booking
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    
    {{-- ================================================= --}}
    {{-- BAGIAN 1: PERMINTAAN BOOKING BARU (BUTUH AKSI) --}}
    {{-- ================================================= --}}
    <div class="bg-white rounded-2xl shadow-xl border border-yellow-200 mb-8 overflow-hidden">
        {{-- Header with Gradient --}}
        <div class="bg-gradient-to-r from-yellow-400 to-orange-400 px-6 py-5">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="flex-shrink-0"><span class="text-xl">🔔</span></div>
                    <div>
                        <h2 class="text-2xl font-bold text-white">Permintaan Booking Baru</h2>
                        <p class="text-sm text-yellow-50 mt-0.5">Membutuhkan tindakan segera</p>
                    </div>
                </div>
                <div class="bg-white px-4 py-2 rounded-full shadow-lg">
                    <span class="text-2xl font-bold text-yellow-600">{{ $requestedBookings->count() }}</span>
                </div>
            </div>
        </div>

        <div class="p-6">
            @if ($requestedBookings->isEmpty())
                <div class="text-center py-12">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-green-100 rounded-full mb-4">
                        <span class="text-3xl">🎉</span>
                    </div>
                    <p class="text-gray-600 text-lg font-medium">Semua permintaan sudah ditindaklanjuti</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr class="bg-gradient-to-r from-yellow-50 to-orange-50">
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">User</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Layanan</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Jadwal</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Trainer Ditunjuk (Saat Ini)</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @foreach ($requestedBookings as $booking)
                            <tr class="hover:bg-yellow-50 transition-all duration-200">
                                {{-- Kolom USER --}}
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="ml-4">
                                        <div class="text-sm font-semibold text-gray-900">{{ $booking->user->name }}</div>
                                    </div>
                                </td>
                                
                                {{-- Kolom LAYANAN --}}
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-gray-900 mb-1">{{ $booking->subService->name }}</div>
                                </td>
                                
                                {{-- Kolom JADWAL --}}
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm">
                                        <div class="flex items-center text-gray-900 font-medium mb-1">
                                            {{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}
                                        </div>
                                        <div class="flex items-center text-orange-600 font-semibold text-sm">
                                            {{ \Carbon\Carbon::parse($booking->schedule->start_time)->format('H:i') }} WIB
                                        </div>
                                    </div>
                                </td>

                                {{-- KOLOM TRAINER DITUNJUK (SAAT INI) --}}
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-xs text-gray-700 font-semibold">
                                        {{ $booking->schedule->trainer->name ?? 'N/A' }}
                                    </div>
                                </td>
                                
                                {{-- Kolom AKSI --}}
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="space-y-2">
                                        {{-- Form Konfirmasi --}}
                                        <form action="{{ route('admin.bookings.assign.confirm', $booking) }}" method="POST" class="flex items-center gap-2">
                                            @csrf
                                            
                                            <select name="trainer_id" required class="flex-1 border-2 border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
                                                @foreach ($trainers as $trainer)
                                                    <option value="{{ $trainer->id }}" 
                                                        @if($booking->schedule->trainer_id == $trainer->id) selected @endif>
                                                        {{ $trainer->name }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg text-sm shadow-md transition-all duration-200 flex-shrink-0">
                                                Konfirmasi
                                            </button>
                                        </form>
                                        
                                        {{-- Tombol Tolak --}}
                                        <form action="{{ route('admin.bookings.reject', $booking) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="w-full bg-red-500 hover:bg-red-600 text-white font-semibold px-4 py-2 rounded-lg text-sm shadow-md transition-all duration-200" onclick="return confirm('Yakin ingin menolak booking ini?')">
                                                Tolak Pesanan
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
    
    
    {{-- ================================================= --}}
    {{-- BAGIAN 2: DAFTAR BOOKING TERKONFIRMASI (CRUD) --}}
    {{-- ================================================= --}}
{{-- ================================================= --}}
    {{-- BAGIAN 2: DAFTAR BOOKING TERKONFIRMASI (CRUD) --}}
    {{-- ================================================= --}}
    <div class="bg-white rounded-2xl shadow-xl border border-green-200 overflow-hidden mt-8">
        {{-- Header with Gradient --}}
        <div class="bg-gradient-to-r from-green-400 to-emerald-500 px-6 py-5">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="flex-shrink-0"><span class="text-xl">✅</span></div>
                    <div>
                        <h2 class="text-2xl font-bold text-white">Booking Terkonfirmasi</h2>
                        <p class="text-sm text-green-50 mt-0.5">Sudah ditugaskan ke trainer</p>
                    </div>
                </div>
                <div class="bg-white px-4 py-2 rounded-full shadow-lg">
                    <span class="text-2xl font-bold text-green-600">{{ $confirmedBookings->count() }}</span>
                </div>
            </div>
        </div>

        <div class="p-6">
            @if ($confirmedBookings->isEmpty())
                <div class="text-center py-12">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-gray-100 rounded-full mb-4">
                        <span class="text-3xl">📭</span>
                    </div>
                    <p class="text-gray-600 text-lg font-medium">Belum ada booking terkonfirmasi</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr class="bg-gradient-to-r from-green-50 to-emerald-50">
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">User</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Layanan</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Harga</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Jadwal</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Trainer</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Opsi CRUD</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @foreach ($confirmedBookings as $booking)
                            <tr class="hover:bg-green-50 transition-all duration-200">
                                {{-- Kolom USER --}}
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="ml-4">
                                        <div class="text-sm font-semibold text-gray-900">{{ $booking->user->name }}</div>
                                    </div>
                                </td>
                                
                                {{-- Kolom LAYANAN --}}
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-gray-900 mb-1">{{ $booking->subService->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $booking->subService->service->name }}</div>
                                </td>
                                
                                {{-- Kolom HARGA --}}
                                <td class="px-6 py-4 whitespace-nowrap font-bold text-sm text-red-600">
                                    Rp{{ number_format($booking->price_paid, 0, ',', '.') }}
                                </td>
                                
                                {{-- KOLOM JADWAL & SESI --}}
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $startTime = \Carbon\Carbon::parse($booking->schedule->start_time)->format('H:i');
                                        $sessionMap = ['09:00' => 'Sesi 1', '13:00' => 'Sesi 2', '16:00' => 'Sesi 3'];
                                        $sessionNumber = $sessionMap[$startTime] ?? 'N/A';
                                    @endphp
                                    <div class="text-sm">
                                        <div class="flex items-center text-gray-900 font-medium mb-1">
                                            {{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}
                                        </div>
                                        <div class="flex items-center text-green-600 font-semibold">
                                            {{ $startTime }} WIB / <span class="font-bold uppercase ml-1">{{ $sessionNumber }}</span>
                                        </div>
                                    </div>
                                </td>
                                
                                {{-- Kolom TRAINER --}}
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm font-semibold text-gray-900">{{ $booking->schedule->trainer->name ?? 'N/A' }}</span>
                                </td>

                                {{-- KOLOM STATUS --}}
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $status = $booking->status;
                                        $statusClass = [
                                            'paid' => 'bg-green-300 text-green-900', // Sudah Bayar
                                            'confirmed' => 'bg-green-100 text-green-800', // Disetujui
                                            'completed' => 'bg-blue-100 text-blue-800', 
                                            'rejected' => 'bg-red-100 text-red-800',
                                            'pending_payment' => 'bg-orange-100 text-orange-800',
                                        ][$status] ?? 'bg-gray-100 text-gray-800';
                                    @endphp
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusClass }}">
                                        {{ ucfirst(str_replace('_', ' ', $status)) }}
                                    </span>
                                </td>

                                {{-- KOLOM OPSI CRUD (EDIT & DELETE) --}}
                                <td class="px-6 py-4 whitespace-nowrap text-sm flex space-x-3">
                                    {{-- Tombol Edit (Memanggil Modal JS) --}}
                                    <button type="button" 
                                        class="text-blue-600 hover:text-blue-800 font-medium text-xs"
                                        onclick="openEditModal('{{ 
                                            route('admin.bookings.update', $booking) 
                                        }}', 
                                        '{{ $booking->booking_date }}', 
                                        '{{ \Carbon\Carbon::parse($booking->schedule->start_time)->format('H:i') }}',
                                        '{{ $booking->schedule->trainer_id }}',
                                        '{{ $booking->user->name }}',
                                        '{{ $booking->sub_service_id }}',
                                        '{{ $booking->status }}')">
                                        Edit
                                    </button>
                                    
                                    {{-- Tombol Delete --}}
                                    <form action="{{ route('admin.bookings.destroy', $booking) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus booking ini secara permanen?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 font-medium text-xs">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

<div id="editModal" class="fixed inset-0 z-50 overflow-y-auto bg-gray-900 bg-opacity-75 hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#9813;</span>
        
        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            
            <form id="editForm" method="POST" action="">
                @csrf
                @method('PUT')
                
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4 border-b pb-2" id="modal-title">
                        Reschedule Booking untuk <span id="modal-user-name" class="font-bold text-blue-600"></span>
                    </h3>
                    
                    {{-- Layanan Baru --}}
                    <div class="mb-4">
                        <label for="new_sub_service_id" class="block text-sm font-medium text-gray-700 mb-1">Layanan Baru</label>
                        <select id="new_sub_service_id" name="sub_service_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                            @foreach ($subServices as $subService)
                                <option value="{{ $subService->id }}">
                                    {{ $subService->service->name }} - {{ $subService->name }} (Rp{{ number_format($subService->price, 0, ',', '.') }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    {{-- Tambahan: Status Booking --}}
                    <div class="mb-4">
                        <label for="new_status" class="block text-sm font-medium text-gray-700 mb-1">Status Booking</label>
                        <select id="new_status" name="new_status" required class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-yellow-50 font-semibold border-2 border-yellow-300">
                            {{-- Daftar ENUM status yang tersedia --}}
                            <option value="pending_payment">Belum Bayar (Pending Payment)</option>
                            <option value="paid">Sudah Bayar (Paid)</option>
                            <option value="requested">Booking Masuk (Requested)</option>
                            <option value="confirmed">Disetujui/Jadwal Aktif (Confirmed)</option>
                            <option value="completed">Selesai (Completed)</option>
                            <option value="cancelled">Dibatalkan (Cancelled)</option>
                            <option value="rejected">Ditolak (Rejected)</option>
                            <option value="failed">Gagal (Failed)</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="new_trainer_id" class="block text-sm font-medium text-gray-700 mb-1">Tugaskan Trainer</label>
                        <select name="new_trainer_id" id="new_trainer_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                            @foreach ($trainers as $trainer)
                                <option value="{{ $trainer->id }}">
                                    {{ $trainer->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div class="mb-4">
                            <label for="new_date" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Sesi</label>
                            <input type="date" name="new_date" id="new_date" required class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                        </div>
                        
                        <div class="mb-4">
                            <label for="new_start_time" class="block text-sm font-medium text-gray-700 mb-1">Pilih Sesi Waktu</label>
                            <select name="new_start_time" id="new_start_time" required class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                                <option value="09:00">09:00 WIB (Pagi)</option>
                                <option value="13:00">13:00 WIB (Siang)</option>
                                <option value="16:00">16:00 WIB (Sore)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 sm:ml-3 sm:w-auto sm:text-sm">
                        Simpan Perubahan
                    </button>
                    <button type="button" onclick="closeEditModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 sm:mt-0 sm:w-auto sm:text-sm">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const modal = document.getElementById('editModal');
    const form = document.getElementById('editForm');
    const trainerSelect = document.getElementById('new_trainer_id');
    const subServiceSelect = document.getElementById('new_sub_service_id');
    const statusSelect = document.getElementById('new_status'); // Ambil element status
    
    // Perhatikan: Fungsi ini sekarang menerima 6 parameter data (URL + 5 data) + 1 status
    function openEditModal(updateUrl, date, startTime, trainerId, userName, currentSubServiceId, currentStatus) {
        // 1. Tampilkan Modal
        modal.classList.remove('hidden');

        // 2. Set Action URL Form
        form.action = updateUrl;
        
        // 3. Isi Data Dasar
        document.getElementById('modal-user-name').innerText = userName;
        document.getElementById('new_date').value = date;
        document.getElementById('new_start_time').value = startTime.substring(0, 5); 
        
        // 4. Set Dropdown Values
        trainerSelect.value = trainerId;
        subServiceSelect.value = currentSubServiceId;
        
        // 5. BARU: Set Status
        statusSelect.value = currentStatus; 
    }

    function closeEditModal() {
        modal.classList.add('hidden');
    }

    // Menutup modal jika user menekan ESC atau mengklik di luar
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeEditModal();
        }
    });

    modal.addEventListener('click', (e) => {
        if (e.target === modal) {
            closeEditModal();
        }
    });
</script>
@endsection