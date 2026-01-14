
<x-app-layout>
<x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Admin
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- PROFIL --}}
            <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
                <div class="flex items-center gap-4">
                    <img
                        src="{{ auth()->user()->photo 
                            ? asset('storage/' . auth()->user()->photo) 
                            : 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) }}"
                        class="w-16 h-16 rounded-full object-cover border-2 border-gray-200"
                        alt="Profile Photo"
                    >
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">{{ auth()->user()->name }}</h3>
                        <p class="text-sm text-gray-600">{{ auth()->user()->email }}</p>
                        <span class="inline-block mt-1 px-2.5 py-0.5 text-xs font-medium bg-red-100 text-red-700 rounded">
                            ADMIN
                        </span>
                    </div>
                </div>
            </div>

            {{-- STATISTIK CARDS --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-lg shadow-sm overflow-hidden">
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-blue-100">Total Mahasiswa</p>
                                <h3 class="text-3xl font-bold mt-1" id="totalMahasiswa">{{ $totalMahasiswa }}</h3>
                            </div>
                            <div class="bg-white bg-opacity-20 rounded-full p-3">
                                <i class="fas fa-users text-2xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-green-500 to-green-600 text-white rounded-lg shadow-sm overflow-hidden">
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-green-100">Total Prodi</p>
                                <h3 class="text-3xl font-bold mt-1" id="totalProdi">{{ $totalProdi }}</h3>
                            </div>
                            <div class="bg-white bg-opacity-20 rounded-full p-3">
                                <i class="fas fa-graduation-cap text-2xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-purple-500 to-purple-600 text-white rounded-lg shadow-sm overflow-hidden">
                    <div class="p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-purple-100">Total Fakultas</p>
                                <h3 class="text-3xl font-bold mt-1" id="totalFakultas">{{ $totalFakultas }}</h3>
                            </div>
                            <div class="bg-white bg-opacity-20 rounded-full p-3">
                                <i class="fas fa-building text-2xl"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TOMBOL AKSES CEPAT --}}
            <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-bolt text-yellow-500 mr-2"></i>
                    Aksi Cepat
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <a href="{{ route('mahasiswa.index') }}"
                       class="flex items-center gap-3 bg-blue-50 hover:bg-blue-100 border border-blue-200 rounded-lg p-4 transition-colors duration-200 group">
                        <div class="bg-blue-500 text-white p-2.5 rounded-lg transition-transform duration-200 group-hover:scale-110">
                            <i class="fas fa-user-plus text-lg"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-blue-900 text-sm">Tambah Mahasiswa</h4>
                            <p class="text-xs text-blue-700">Input data mahasiswa baru</p>
                        </div>
                    </a>

                    <a href="{{ route('prodi.index') }}"
                       class="flex items-center gap-3 bg-green-50 hover:bg-green-100 border border-green-200 rounded-lg p-4 transition-colors duration-200 group">
                        <div class="bg-green-500 text-white p-2.5 rounded-lg transition-transform duration-200 group-hover:scale-110">
                            <i class="fas fa-graduation-cap text-lg"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-green-900 text-sm">Tambah Prodi</h4>
                            <p class="text-xs text-green-700">Buat program studi baru</p>
                        </div>
                    </a>

                    <a href="{{ route('fakultas.index') }}"
                       class="flex items-center gap-3 bg-purple-50 hover:bg-purple-100 border border-purple-200 rounded-lg p-4 transition-colors duration-200 group">
                        <div class="bg-purple-500 text-white p-2.5 rounded-lg transition-transform duration-200 group-hover:scale-110">
                            <i class="fas fa-building text-lg"></i>
                        </div>
                        <div>
                            <h4 class="font-semibold text-purple-900 text-sm">Tambah Fakultas</h4>
                            <p class="text-xs text-purple-700">Daftarkan fakultas baru</p>
                        </div>
                    </a>
                </div>
            </div>

            {{-- GRAFIK DAN CHARTS --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                
                {{-- Mahasiswa per Prodi --}}
                <div class="bg-white shadow-sm rounded-lg p-6">
                    <h3 class="text-base font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-chart-bar text-blue-500 mr-2"></i>
                        Mahasiswa per Program Studi
                    </h3>
                    <div class="relative" style="height: 280px;">
                        <canvas id="chartProdi"></canvas>
                    </div>
                </div>

                {{-- Mahasiswa per Gender --}}
                <div class="bg-white shadow-sm rounded-lg p-6">
                    <h3 class="text-base font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-chart-pie text-pink-500 mr-2"></i>
                        Mahasiswa per Jenis Kelamin
                    </h3>
                    <div class="relative" style="height: 280px;">
                        <canvas id="chartGender"></canvas>
                    </div>
                </div>

                {{-- Mahasiswa per Angkatan --}}
                <div class="bg-white shadow-sm rounded-lg p-6">
                    <h3 class="text-base font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-chart-line text-green-500 mr-2"></i>
                        Mahasiswa per Angkatan
                    </h3>
                    <div class="relative" style="height: 280px;">
                        <canvas id="chartAngkatan"></canvas>
                    </div>
                </div>

                {{-- Mahasiswa per Status --}}
                <div class="bg-white shadow-sm rounded-lg p-6">
                    <h3 class="text-base font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-chart-donut text-orange-500 mr-2"></i>
                        Mahasiswa per Status
                    </h3>
                    <div class="relative" style="height: 280px;">
                        <canvas id="chartStatus"></canvas>
                    </div>
                </div>
            </div>

            {{-- MAHASISWA TERBARU --}}
            <div class="bg-white shadow-sm rounded-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-semibold text-gray-900 flex items-center">
                        <i class="fas fa-clock text-indigo-500 mr-2"></i>
                        Mahasiswa Terbaru
                    </h3>
                    <span class="text-xs text-gray-500">5 Data Terakhir</span>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Foto</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NIM</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prodi</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Angkatan</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200" id="tableMahasiswaTerbaru">
                            @foreach($mahasiswaTerbaru as $mhs)
                            <tr class="hover:bg-gray-50 transition-colors duration-150">
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <img src="{{ $mhs->foto ? asset($mhs->foto) : 'https://ui-avatars.com/api/?name=' . urlencode($mhs->nama) }}" 
                                         class="w-10 h-10 rounded-full object-cover border border-gray-200"
                                         alt="Foto">
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">{{ $mhs->nim }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">{{ $mhs->nama }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">{{ $mhs->prodi->nama_prodi ?? '-' }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">{{ $mhs->angkatan }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs font-medium rounded-full 
                                        @if($mhs->status == 'aktif') bg-green-100 text-green-800
                                        @elseif($mhs->status == 'cuti') bg-yellow-100 text-yellow-800
                                        @elseif($mhs->status == 'lulus') bg-blue-100 text-blue-800
                                        @else bg-red-100 text-red-800
                                        @endif">
                                        {{ strtoupper($mhs->status) }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    {{-- Toast Notification --}}
    <div id="toast" class="hidden fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 max-w-sm">
        <div class="flex items-center gap-3">
            <i class="fas fa-check-circle text-xl"></i>
            <div>
                <p class="font-semibold text-sm">Mahasiswa Baru Ditambahkan!</p>
                <p class="text-xs" id="toastMessage"></p>
            </div>
        </div>
    </div>

   @push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
/* ============================================
   EXISTING STYLES (DON'T REMOVE)
   ============================================ */
canvas {
    max-width: 100%;
    height: 100% !important;
    width: 100% !important;
}

.transition-colors {
    transition-property: background-color, border-color, color, fill, stroke;
    transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    transition-duration: 200ms;
}

#toast {
    animation: slideIn 0.3s ease-out;
}

@keyframes slideIn {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

/* ============================================
   FIX FOR STATISTIC CARDS VISIBILITY
   ============================================ */
:root {
    --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    --card-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    --card-shadow-hover: 0 20px 40px -10px rgba(0, 0, 0, 0.15), 0 10px 20px -5px rgba(0, 0, 0, 0.08);
    --transition-smooth: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    --radius-lg: 16px;
    --radius-md: 12px;
    --radius-sm: 8px;
}

/* FIX STATISTIC CARDS - MAKING TEXT MORE VISIBLE */
.grid.grid-cols-1.md\\:grid-cols-3.gap-6.mb-6 > div {
    border-radius: var(--radius-lg) !important;
    box-shadow: var(--card-shadow) !important;
    border: none !important;
    overflow: hidden !important;
    position: relative;
    transition: var(--transition-smooth);
    min-height: 140px;
}

/* TEXT COLOR FIX - SEMUA TEKS PUTIH JELAS */
.grid.grid-cols-1.md\\:grid-cols-3.gap-6.mb-6 > div,
.grid.grid-cols-1.md\\:grid-cols-3.gap-6.mb-6 > div *:not(i) {
    color: #ffffff !important;
}

/* Specific card backgrounds with better contrast */
.grid.grid-cols-1.md\\:grid-cols-3.gap-6.mb-6 > div:nth-child(1) {
    background: linear-gradient(135deg, #3B82F6 0%, #1D4ED8 100%) !important;
}

.grid.grid-cols-1.md\\:grid-cols-3.gap-6.mb-6 > div:nth-child(2) {
    background: linear-gradient(135deg, #10B981 0%, #059669 100%) !important;
}

.grid.grid-cols-1.md\\:grid-cols-3.gap-6.mb-6 > div:nth-child(3) {
    background: linear-gradient(135deg, #8B5CF6 0%, #7C3AED 100%) !important;
}

/* Card content enhancement */
.grid.grid-cols-1.md\\:grid-cols-3.gap-6.mb-6 > div .p-6 {
    position: relative;
    z-index: 2;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

/* Number styling - BIG, BOLD, CLEAR */
.grid.grid-cols-1.md\\:grid-cols-3.gap-6.mb-6 > div h3#totalMahasiswa,
.grid.grid-cols-1.md\\:grid-cols-3.gap-6.mb-6 > div h3#totalProdi,
.grid.grid-cols-1.md\\:grid-cols-3.gap-6.mb-6 > div h3#totalFakultas {
    font-size: 3rem !important;
    font-weight: 800 !important;
    text-shadow: 0 4px 8px rgba(0, 0, 0, 0.2) !important;
    margin: 8px 0 !important;
    color: #ffffff !important;
    letter-spacing: -1px;
    line-height: 1 !important;
}

/* Label styling */
.grid.grid-cols-1.md\\:grid-cols-3.gap-6.mb-6 > div p.text-sm {
    font-size: 0.95rem !important;
    font-weight: 600 !important;
    letter-spacing: 0.5px;
    opacity: 0.9;
    color: rgba(255, 255, 255, 0.95) !important;
    text-transform: uppercase;
    margin-bottom: 4px !important;
}

/* Icon container enhancement */
.grid.grid-cols-1.md\\:grid-cols-3.gap-6.mb-6 > div .bg-white.bg-opacity-20 {
    background: rgba(255, 255, 255, 0.25) !important;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.3) !important;
    transition: var(--transition-smooth);
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.grid.grid-cols-1.md\\:grid-cols-3.gap-6.mb-6 > div:hover .bg-white.bg-opacity-20 {
    transform: scale(1.1) rotate(10deg);
    background: rgba(255, 255, 255, 0.35) !important;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
}

/* Icon styling */
.grid.grid-cols-1.md\\:grid-cols-3.gap-6.mb-6 > div i {
    color: #ffffff !important;
    font-size: 1.75rem !important;
    filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.2));
}

/* Interactive hover effects */
.grid.grid-cols-1.md\\:grid-cols-3.gap-6.mb-6 > div:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: var(--card-shadow-hover) !important;
    cursor: pointer;
}

/* Adding shine effect on hover */
.grid.grid-cols-1.md\\:grid-cols-3.gap-6.mb-6 > div::after {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: linear-gradient(
        45deg,
        transparent 30%,
        rgba(255, 255, 255, 0.1) 50%,
        transparent 70%
    );
    transform: rotate(45deg);
    transition: all 0.6s ease;
    opacity: 0;
}

.grid.grid-cols-1.md\\:grid-cols-3.gap-6.mb-6 > div:hover::after {
    opacity: 1;
    animation: shine 1.5s ease-in-out;
}

@keyframes shine {
    0% {
        transform: rotate(45deg) translateX(-100%);
    }
    100% {
        transform: rotate(45deg) translateX(100%);
    }
}

/* Adding pulse animation to numbers */
@keyframes pulse-glow {
    0%, 100% {
        text-shadow: 0 0 10px rgba(255, 255, 255, 0.3);
    }
    50% {
        text-shadow: 0 0 20px rgba(255, 255, 255, 0.5);
    }
}

.grid.grid-cols-1.md\\:grid-cols-3.gap-6.mb-6 > div:hover h3 {
    animation: pulse-glow 2s infinite;
}

/* Count-up animation for numbers */
@keyframes countUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.grid.grid-cols-1.md\\:grid-cols-3.gap-6.mb-6 > div h3 {
    animation: countUp 0.8s ease-out;
}

/* Responsive fixes */
@media (max-width: 768px) {
    .grid.grid-cols-1.md\\:grid-cols-3.gap-6.mb-6 > div {
        min-height: 120px;
    }
    
    .grid.grid-cols-1.md\\:grid-cols-3.gap-6.mb-6 > div h3#totalMahasiswa,
    .grid.grid-cols-1.md\\:grid-cols-3.gap-6.mb-6 > div h3#totalProdi,
    .grid.grid-cols-1.md\\:grid-cols-3.gap-6.mb-6 > div h3#totalFakultas {
        font-size: 2.5rem !important;
    }
    
    .grid.grid-cols-1.md\\:grid-cols-3.gap-6.mb-6 > div .bg-white.bg-opacity-20 {
        width: 50px;
        height: 50px;
    }
    
    .grid.grid-cols-1.md\\:grid-cols-3.gap-6.mb-6 > div i {
        font-size: 1.5rem !important;
    }
}

/* ============================================
   ENHANCE VISIBILITY FOR OTHER ELEMENTS
   ============================================ */
body {
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%) !important;
    min-height: 100vh;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
}

/* Profile section visibility */
.bg-white.shadow-sm.rounded-lg.p-6.mb-6:first-of-type {
    background: #ffffff !important;
    border: 1px solid #e5e7eb !important;
    box-shadow: var(--card-shadow) !important;
    border-radius: var(--radius-lg) !important;
}

.bg-white.shadow-sm.rounded-lg.p-6.mb-6:first-of-type .text-lg {
    color: #1f2937 !important;
    font-size: 1.5rem !important;
    font-weight: 700 !important;
}

.bg-white.shadow-sm.rounded-lg.p-6.mb-6:first-of-type .text-sm {
    color: #6b7280 !important;
    font-size: 0.95rem !important;
}

/* Quick actions visibility */
.bg-white.shadow-sm.rounded-lg.p-6.mb-6:nth-of-type(3) {
    background: #ffffff !important;
    border: 1px solid #e5e7eb !important;
}

.bg-white.shadow-sm.rounded-lg.p-6.mb-6:nth-of-type(3) .text-lg {
    color: #1f2937 !important;
}

/* Charts visibility */
.grid.grid-cols-1.lg\\:grid-cols-2.gap-6.mb-6 > div {
    background: #ffffff !important;
    border: 1px solid #e5e7eb !important;
}

/* Table visibility */
.bg-white.shadow-sm.rounded-lg.p-6:last-of-type {
    background: #ffffff !important;
    border: 1px solid #e5e7eb !important;
}

/* Font weight enhancement for better readability */
.font-semibold {
    font-weight: 600 !important;
}

.text-gray-800, .text-gray-900 {
    color: #1f2937 !important;
}

.text-gray-600, .text-gray-700 {
    color: #4b5563 !important;
}

/* Improve contrast for all text */
h1, h2, h3, h4, h5, h6,
p, span, div, td, th {
    color: #1f2937 !important;
}

/* Specific fix for header */
.font-semibold.text-xl.text-gray-800.leading-tight {
    color: #1f2937 !important;
    font-weight: 700 !important;
    font-size: 1.5rem !important;
    text-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
}

/* Toast notification contrast */
#toast {
    background: linear-gradient(135deg, #10B981 0%, #059669 100%) !important;
    color: #ffffff !important;
    box-shadow: 0 20px 40px rgba(16, 185, 129, 0.3) !important;
}

#toast p {
    color: #ffffff !important;
}
</style>
@endpush

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        let chartProdi, chartGender, chartAngkatan, chartStatus;
        let lastMahasiswaId = 0;

        // Fungsi untuk membuat/update chart
        function updateCharts(data) {
            // Chart Prodi
            const ctxProdi = document.getElementById('chartProdi');
            if (chartProdi) chartProdi.destroy();
            
            chartProdi = new Chart(ctxProdi, {
                type: 'bar',
                data: {
                    labels: data.mahasiswaPerProdi.map(p => p.nama.length > 20 ? p.nama.substring(0, 20) + '...' : p.nama),
                    datasets: [{
                        label: 'Jumlah Mahasiswa',
                        data: data.mahasiswaPerProdi.map(p => p.jumlah),
                        backgroundColor: 'rgba(59, 130, 246, 0.8)',
                        borderColor: 'rgba(59, 130, 246, 1)',
                        borderWidth: 1,
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: 'rgba(0, 0, 0, 0.8)',
                            padding: 12,
                            cornerRadius: 8,
                            titleFont: { size: 13 },
                            bodyFont: { size: 12 },
                            callbacks: {
                                label: function(context) {
                                    return 'Mahasiswa: ' + context.parsed.y;
                                }
                            }
                        }
                    },
                    scales: {
                        y: { 
                            beginAtZero: true, 
                            ticks: { 
                                stepSize: 1,
                                font: { size: 11 }
                            },
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)'
                            }
                        },
                        x: {
                            ticks: {
                                font: { size: 11 }
                            },
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });

            // Chart Gender
            const ctxGender = document.getElementById('chartGender');
            if (chartGender) chartGender.destroy();
            
            chartGender = new Chart(ctxGender, {
                type: 'doughnut',
                data: {
                    labels: data.mahasiswaPerGender.map(g => g.gender),
                    datasets: [{
                        data: data.mahasiswaPerGender.map(g => g.jumlah),
                        backgroundColor: ['rgba(59, 130, 246, 0.8)', 'rgba(236, 72, 153, 0.8)'],
                        borderColor: ['rgba(255, 255, 255, 1)', 'rgba(255, 255, 255, 1)'],
                        borderWidth: 3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { 
                            position: 'bottom',
                            labels: {
                                padding: 15,
                                font: { size: 12 }
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0, 0, 0, 0.8)',
                            padding: 12,
                            cornerRadius: 8
                        }
                    }
                }
            });

            // Chart Angkatan
            const ctxAngkatan = document.getElementById('chartAngkatan');
            if (chartAngkatan) chartAngkatan.destroy();
            
            chartAngkatan = new Chart(ctxAngkatan, {
                type: 'line',
                data: {
                    labels: data.mahasiswaPerAngkatan.map(a => a.angkatan),
                    datasets: [{
                        label: 'Jumlah Mahasiswa',
                        data: data.mahasiswaPerAngkatan.map(a => a.jumlah),
                        backgroundColor: 'rgba(34, 197, 94, 0.1)',
                        borderColor: 'rgba(34, 197, 94, 1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4,
                        pointRadius: 4,
                        pointBackgroundColor: 'rgba(34, 197, 94, 1)',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointHoverRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: 'rgba(0, 0, 0, 0.8)',
                            padding: 12,
                            cornerRadius: 8
                        }
                    },
                    scales: {
                        y: { 
                            beginAtZero: true, 
                            ticks: { 
                                stepSize: 1,
                                font: { size: 11 }
                            },
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)'
                            }
                        },
                        x: {
                            ticks: {
                                font: { size: 11 }
                            },
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });

            // Chart Status
            const ctxStatus = document.getElementById('chartStatus');
            if (chartStatus) chartStatus.destroy();
            
            chartStatus = new Chart(ctxStatus, {
                type: 'pie',
                data: {
                    labels: data.mahasiswaPerStatus ? data.mahasiswaPerStatus.map(s => s.status.charAt(0).toUpperCase() + s.status.slice(1)) : [],
                    datasets: [{
                        data: data.mahasiswaPerStatus ? data.mahasiswaPerStatus.map(s => s.jumlah) : [],
                        backgroundColor: [
                            'rgba(34, 197, 94, 0.8)',
                            'rgba(251, 191, 36, 0.8)',
                            'rgba(59, 130, 246, 0.8)',
                            'rgba(239, 68, 68, 0.8)',
                            'rgba(156, 163, 175, 0.8)'
                        ],
                        borderColor: '#fff',
                        borderWidth: 3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { 
                            position: 'bottom',
                            labels: {
                                padding: 15,
                                font: { size: 12 }
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0, 0, 0, 0.8)',
                            padding: 12,
                            cornerRadius: 8
                        }
                    }
                }
            });
        }

        // Fungsi untuk update dashboard
        function updateDashboard() {
            fetch('{{ route("dashboard.getData") }}')
                .then(response => response.json())
                .then(data => {
                    // Update statistik
                    document.getElementById('totalMahasiswa').textContent = data.totalMahasiswa;
                    document.getElementById('totalProdi').textContent = data.totalProdi;
                    document.getElementById('totalFakultas').textContent = data.totalFakultas;

                    // Update charts
                    updateCharts(data);

                    // Update tabel mahasiswa terbaru
                    updateTabelMahasiswa(data.mahasiswaTerbaru);
                    
                    // Update last ID untuk notifikasi
                    if (data.lastMahasiswaId) {
                        if (lastMahasiswaId === 0) {
                            lastMahasiswaId = data.lastMahasiswaId;
                        }
                    }
                })
                .catch(error => console.error('Error updating dashboard:', error));
        }

        // Fungsi untuk update tabel mahasiswa terbaru
        function updateTabelMahasiswa(mahasiswa) {
            const tbody = document.getElementById('tableMahasiswaTerbaru');
            tbody.innerHTML = '';

            mahasiswa.forEach(mhs => {
                const statusClass = {
                    'aktif': 'bg-green-100 text-green-800',
                    'cuti': 'bg-yellow-100 text-yellow-800',
                    'lulus': 'bg-blue-100 text-blue-800',
                    'dropout': 'bg-red-100 text-red-800',
                    'non-aktif': 'bg-gray-100 text-gray-800'
                };

                const row = `
                    <tr class="hover:bg-gray-50 transition-colors duration-150">
                        <td class="px-4 py-3 whitespace-nowrap">
                            <img src="${mhs.foto ? '{{ asset('') }}${mhs.foto}' : 'https://ui-avatars.com/api/?name=' + encodeURIComponent(mhs.nama)}" 
                                 class="w-10 h-10 rounded-full object-cover border border-gray-200"
                                 alt="Foto">
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">${mhs.nim}</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">${mhs.nama}</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">${mhs.prodi ? mhs.prodi.nama_prodi : '-'}</td>
                        <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">${mhs.angkatan}</td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs font-medium rounded-full ${statusClass[mhs.status] || 'bg-gray-100 text-gray-800'}">
                                ${mhs.status.toUpperCase()}
                            </span>
                        </td>
                    </tr>
                `;
                tbody.innerHTML += row;
            });
        }

        // Fungsi untuk menampilkan toast
        function showToast(message) {
            const toast = document.getElementById('toast');
            const toastMessage = document.getElementById('toastMessage');
            
            toastMessage.textContent = message;
            toast.classList.remove('hidden');
            
            // Play sound notification
            playNotificationSound();
            
            setTimeout(() => {
                toast.classList.add('hidden');
            }, 5000);
        }
        
        // Fungsi untuk play notification sound
        function playNotificationSound() {
            const audio = new Audio('data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoGAACBhYqFbF1fdJivrJBhNjVgodDbq2EcBj+a2/LDciUFLIHO8tiJNwgZaLvt559NEAxQp+PwtmMcBjiR1/LMeSwFJHfH8N2QQAoUXrTp66hVFApGn+DyvmwhBSpuxvLTgjMGHm7A7+OZSR8OVqzn77BdFwxTquLyum8gBSiSz/LPfC8GJHvG8OCSPwsWY7Xs7qNSEwtKo+LysGkdBCR9xO/dkTsIF2m65+ykTgwOUqvo8bVjGAU=');
            audio.play().catch(e => console.log('Audio play blocked'));
        }

        // Fungsi untuk check mahasiswa baru (notifikasi)
        function checkNewMahasiswa() {
            if (lastMahasiswaId === 0) return;
            
            fetch(`{{ route("dashboard.checkNew") }}?last_id=${lastMahasiswaId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.hasNew && data.mahasiswa) {
                        const mhs = data.mahasiswa;
                        showToast(`${mhs.nama} (${mhs.nim}) telah ditambahkan!`);
                        lastMahasiswaId = mhs.id;
                        
                        // Update dashboard setelah ada mahasiswa baru
                        updateDashboard();
                    }
                })
                .catch(error => console.error('Error checking new mahasiswa:', error));
        }

        // Load charts saat halaman dimuat
        document.addEventListener('DOMContentLoaded', function() {
            const initialData = {
                totalMahasiswa: {{ $totalMahasiswa }},
                totalProdi: {{ $totalProdi }},
                totalFakultas: {{ $totalFakultas }},
                mahasiswaPerProdi: @json($mahasiswaPerProdi),
                mahasiswaPerGender: @json($mahasiswaPerGender),
                mahasiswaPerAngkatan: @json($mahasiswaPerAngkatan),
                mahasiswaPerStatus: @json($mahasiswaPerStatus)
            };

            // Delay chart rendering to prevent scroll issues
            setTimeout(() => {
                updateCharts(initialData);
            }, 100);

            // Set initial last ID
            fetch('{{ route("dashboard.getData") }}')
                .then(response => response.json())
                .then(data => {
                    if (data.lastMahasiswaId) {
                        lastMahasiswaId = data.lastMahasiswaId;
                    }
                });

            // Check mahasiswa baru setiap 10 detik
            setInterval(checkNewMahasiswa, 10000);
            
            // Update dashboard lengkap setiap 30 detik
            setInterval(updateDashboard, 30000);
        });

        // Prevent scroll on chart resize
        Chart.defaults.animation = {
            duration: 750,
            easing: 'easeInOutQuart',
            onComplete: function() {
                // Prevent auto-scroll after chart animation
                window.scrollTo(window.scrollX, window.scrollY);
            }
        };
    </script>
    @endpush
</x-app-layout>