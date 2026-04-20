<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log Aktivitas - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gradient-to-br from-purple-50 via-blue-50 to-pink-50 min-h-screen">
    <div class="flex h-screen">
        <!-- Sidebar Component -->
        @include('components.sidebar')

        <!-- Main Content -->
        <main class="ml-64 flex-1 overflow-auto">
            <!-- Top Bar -->
            <div class="bg-gradient-to-r from-purple-100 to-blue-100 border-b border-gray-200">
                <div class="px-8 py-6 flex justify-between items-center">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">Log Aktivitas</h1>
                    </div>
                    <div class="flex items-center gap-4">
                        <button id="exportPdfBtn"
                            class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition shadow-sm flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 10v6m0 0l-3-3m3 3l3-3M4 4h16v16H4z" />
                            </svg>
                            Ekspor PDF
                        </button>
                        <span class="text-gray-600 font-medium">{{ Auth::user()->name }}</span>
                        <div
                            class="w-10 h-10 bg-gradient-to-br from-purple-400 to-blue-400 rounded-full flex items-center justify-center text-white font-bold">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content Area -->
            <div class="p-8">
                <!-- Log Aktivitas Table -->
                <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                    <div class="bg-gradient-to-r from-purple-300 to-blue-300 px-8 py-6">
                        <h2 class="text-xl font-bold text-white">Daftar Aktivitas Sistem</h2>
                    </div>

                    @if (count($activities) > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-blue-100 border-b border-blue-200">
                                    <tr>
                                        <th
                                            class="px-8 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">
                                            User</th>
                                        <th
                                            class="px-8 py-4 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">
                                            Aktivitas</th>
                                        <th
                                            class="px-8 py-4 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">
                                            Kategori</th>
                                        <th
                                            class="px-8 py-4 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">
                                            Waktu</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @foreach ($activities as $activity)
                                        <tr class="hover:bg-gray-50 transition">
                                            <td class="px-8 py-4 text-sm text-gray-900 font-medium">
                                                {{ $activity['user'] }}</td>
                                            <td class="px-8 py-4 text-sm text-gray-600">{{ $activity['activity'] }}</td>
                                            <td class="px-8 py-4 text-sm">
                                                @php
                                                    $badgeColors = [
                                                        'blue' => 'text-blue-700 bg-blue-200',
                                                        'green' => 'text-green-700 bg-green-200',
                                                        'red' => 'text-red-700 bg-red-200',
                                                        'purple' => 'text-purple-700 bg-purple-200',
                                                        'amber' => 'text-amber-700 bg-amber-200',
                                                    ];
                                                    $badgeColor =
                                                        $badgeColors[$activity['type_badge']] ??
                                                        'text-blue-700 bg-blue-200';
                                                @endphp
                                                <span
                                                    class="px-3 py-1 text-xs font-semibold {{ $badgeColor }} rounded-full">
                                                    {{ $activity['type'] }}
                                                </span>
                                            </td>
                                            {{-- Kolom Waktu yang sudah dirapihkan --}}
                                            <td class="px-8 py-4 text-sm text-gray-600">
                                                <div class="flex flex-col">
                                                    <span class="font-medium text-gray-900">
                                                        {{ str_replace('@', ',', $activity['time']) }}
                                                    </span>
                                                    <span class="text-xs text-gray-400 uppercase tracking-wider">
                                                        Waktu Aktivitas
                                                    </span>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="px-8 py-16 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4">
                                </path>
                            </svg>
                            <p class="text-gray-600 text-sm">Tidak ada aktivitas ditemukan</p>
                        </div>
                    @endif
                </div>
            </div>
        </main>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<script>
    document.getElementById('exportPdfBtn').addEventListener('click', function() {
        const element = document.querySelector('.bg-white.rounded-lg.shadow-sm.overflow-hidden');
        if (!element) {
            alert('Tabel tidak ditemukan');
            return;
        }
        
        const btn = this;
        const originalText = btn.innerHTML;
        btn.innerHTML = 'Memproses...';
        btn.disabled = true;
        
        html2canvas(element, {
            scale: 2,
            backgroundColor: '#ffffff'
        }).then(canvas => {
            const imgData = canvas.toDataURL('image/png');
            const { jsPDF } = window.jspdf;
            const pdf = new jsPDF('p', 'mm', 'a4');
            const imgWidth = 190;
            const imgHeight = (canvas.height * imgWidth) / canvas.width;
            pdf.addImage(imgData, 'PNG', 10, 20, imgWidth, imgHeight);
            pdf.save('log_aktivitas.pdf');
        }).catch(err => {
            console.error(err);
            alert('Gagal generate PDF. Lihat console untuk detail.');
        }).finally(() => {
            btn.innerHTML = originalText;
            btn.disabled = false;
        });
    });
</script>
</body>
</html>
