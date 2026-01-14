<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Mahasiswa
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- WELCOME SECTION --}}
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 shadow-lg rounded-lg p-8 mb-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-2xl font-bold mb-2">
                            Selamat Datang, {{ auth()->user()->name }}! 👋
                        </h3>
                        <p class="text-blue-100 text-sm">
                            Portal Informasi Mahasiswa - {{ now()->format('l, d F Y') }}
                        </p>
                    </div>
                    <div class="hidden md:block">
                        <div class="bg-white bg-opacity-20 rounded-full p-4 backdrop-blur-sm">
                            <i class="fas fa-user-graduate text-5xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            {{-- QUICK ACCESS BUTTON --}}
            <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-bolt text-yellow-500 mr-2"></i>
                    Akses Cepat
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <a href="{{ route('mahasiswa.index') }}"
                       class="flex items-center gap-4 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white rounded-lg p-5 transition-all duration-200 group shadow-md hover:shadow-lg transform hover:-translate-y-1">
                        <div class="bg-white bg-opacity-20 text-white p-3 rounded-lg transition-transform duration-200 group-hover:scale-110 backdrop-blur-sm">
                            <i class="fas fa-users text-2xl"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-lg">Data Mahasiswa</h4>
                            <p class="text-sm text-blue-100">Lihat daftar lengkap mahasiswa</p>
                        </div>
                        <div class="ml-auto">
                            <i class="fas fa-arrow-right text-xl group-hover:translate-x-2 transition-transform"></i>
                        </div>
                    </a>

                    <a href="{{ route('profile.edit') }}"
                       class="flex items-center gap-4 bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white rounded-lg p-5 transition-all duration-200 group shadow-md hover:shadow-lg transform hover:-translate-y-1">
                        <div class="bg-white bg-opacity-20 text-white p-3 rounded-lg transition-transform duration-200 group-hover:scale-110 backdrop-blur-sm">
                            <i class="fas fa-user-circle text-2xl"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-lg">Profil Saya</h4>
                            <p class="text-sm text-green-100">Kelola informasi profil</p>
                        </div>
                        <div class="ml-auto">
                            <i class="fas fa-arrow-right text-xl group-hover:translate-x-2 transition-transform"></i>
                        </div>
                    </a>
                </div>
            </div>

            {{-- STATISTICS OVERVIEW --}}
            <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-chart-bar text-purple-500 mr-2"></i>
                    Statistik Mahasiswa
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-gradient-to-br from-purple-50 to-purple-100 border border-purple-200 rounded-lg p-5">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-purple-600 font-medium">Total Mahasiswa</p>
                                <h3 class="text-3xl font-bold text-purple-700 mt-2" id="totalMahasiswa">
                                    <i class="fas fa-spinner fa-spin"></i>
                                </h3>
                            </div>
                            <div class="bg-purple-500 text-white p-3 rounded-lg">
                                <i class="fas fa-users text-2xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 border border-blue-200 rounded-lg p-5">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-blue-600 font-medium">Total Prodi</p>
                                <h3 class="text-3xl font-bold text-blue-700 mt-2" id="totalProdi">
                                    <i class="fas fa-spinner fa-spin"></i>
                                </h3>
                            </div>
                            <div class="bg-blue-500 text-white p-3 rounded-lg">
                                <i class="fas fa-graduation-cap text-2xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-green-50 to-green-100 border border-green-200 rounded-lg p-5">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-green-600 font-medium">Total Fakultas</p>
                                <h3 class="text-3xl font-bold text-green-700 mt-2" id="totalFakultas">
                                    <i class="fas fa-spinner fa-spin"></i>
                                </h3>
                            </div>
                            <div class="bg-green-500 text-white p-3 rounded-lg">
                                <i class="fas fa-building text-2xl"></i>
                            </div>
                        </div>
                    </div>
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
                        <i class="fas fa-chart-pie text-orange-500 mr-2"></i>
                        Mahasiswa per Status
                    </h3>
                    <div class="relative" style="height: 280px;">
                        <canvas id="chartStatus"></canvas>
                    </div>
                </div>
            </div>

            {{-- INFO PANEL --}}
            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-info-circle text-blue-500 mr-2"></i>
                    Informasi
                </h3>
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <div class="flex items-start gap-3">
                        <i class="fas fa-lightbulb text-blue-500 text-xl mt-1"></i>
                        <div>
                            <p class="text-sm text-gray-700">
                                Dashboard ini menampilkan statistik dan data mahasiswa secara real-time. 
                                Data akan diperbarui otomatis setiap 30 detik.
                            </p>
                            <p class="text-sm text-gray-700 mt-2">
                                Untuk melihat detail lengkap data mahasiswa, klik tombol "Data Mahasiswa" di atas.
                            </p>
                        </div>
                    </div>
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
        /* Background dengan gradasi */
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
            min-height: 100vh;
        }

        /* Override background putih default */
        .py-6 {
            background: transparent !important;
        }

        .max-w-7xl {
            background: transparent !important;
        }

        canvas {
            max-width: 100%;
            height: 100% !important;
            width: 100% !important;
        }

        .transition-all {
            transition-property: all;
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

        @keyframes pulse-glow {
            0%, 100% {
                transform: scale(1);
                box-shadow: 0 0 20px rgba(255, 255, 255, 0.3);
            }
            50% {
                transform: scale(1.05);
                box-shadow: 0 0 30px rgba(255, 255, 255, 0.5);
            }
        }

        /* Warna cerah untuk cards */
        .bg-white {
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%) !important;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2) !important;
            border: 2px solid rgba(255, 255, 255, 0.8) !important;
        }

        /* Text hitam tegas untuk semua elemen */
        h1, h2, h3, h4, h5, h6, p, span, div, label, a {
            color: #1a202c !important;
        }

        /* Khusus untuk text di card statistik */
        .text-purple-600, .text-purple-700 {
            color: #5b21b6 !important;
            font-weight: 700 !important;
        }

        .text-blue-600, .text-blue-700 {
            color: #1e40af !important;
            font-weight: 700 !important;
        }

        .text-green-600, .text-green-700 {
            color: #15803d !important;
            font-weight: 700 !important;
        }

        /* Info panel text */
        .text-gray-700 {
            color: #1f2937 !important;
            font-weight: 500 !important;
        }

        .text-sm {
            color: #1f2937 !important;
        }

        /* Chart container dengan background cerah */
        .bg-white.shadow-sm.rounded-lg {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%) !important;
            border: 3px solid #f59e0b !important;
        }

        .bg-white.shadow-sm.rounded-lg:nth-of-type(even) {
            background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%) !important;
            border: 3px solid #3b82f6 !important;
        }

        /* Quick access buttons lebih cerah */
        .bg-gradient-to-r.from-blue-500 {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%) !important;
            box-shadow: 0 8px 20px rgba(59, 130, 246, 0.4) !important;
        }

        .bg-gradient-to-r.from-green-500 {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.4) !important;
        }

        /* Statistik cards dengan warna cerah */
        .bg-gradient-to-br.from-purple-50 {
            background: linear-gradient(135deg, #e9d5ff 0%, #c084fc 100%) !important;
            border: 3px solid #9333ea !important;
            animation: pulse-glow 3s infinite;
        }

        .bg-gradient-to-br.from-blue-50 {
            background: linear-gradient(135deg, #bfdbfe 0%, #60a5fa 100%) !important;
            border: 3px solid #2563eb !important;
            animation: pulse-glow 3s infinite 0.5s;
        }

        .bg-gradient-to-br.from-green-50 {
            background: linear-gradient(135deg, #bbf7d0 0%, #4ade80 100%) !important;
            border: 3px solid #16a34a !important;
            animation: pulse-glow 3s infinite 1s;
        }

        /* Icon backgrounds */
        .bg-purple-500 {
            background: #7c3aed !important;
            box-shadow: 0 4px 15px rgba(124, 58, 237, 0.5) !important;
        }

        .bg-blue-500 {
            background: #2563eb !important;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.5) !important;
        }

        .bg-green-500 {
            background: #16a34a !important;
            box-shadow: 0 4px 15px rgba(22, 163, 74, 0.5) !important;
        }

        /* Info panel cerah */
        .bg-blue-50.border.border-blue-200 {
            background: linear-gradient(135deg, #dbeafe 0%, #93c5fd 100%) !important;
            border: 3px solid #2563eb !important;
        }

        /* Welcome section lebih cerah */
        .bg-gradient-to-r.from-blue-500.to-blue-600 {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%) !important;
            box-shadow: 0 10px 30px rgba(245, 158, 11, 0.5) !important;
            border: 3px solid #fff !important;
        }

        /* Quick action heading section */
        .bg-white.shadow-sm.rounded-lg.p-6.mb-6:nth-of-type(2) {
            background: linear-gradient(135deg, #fde68a 0%, #fbbf24 100%) !important;
            border: 3px solid #d97706 !important;
        }

        /* Statistik heading section */
        .bg-white.shadow-sm.rounded-lg.p-6.mb-6:nth-of-type(3) {
            background: linear-gradient(135deg, #c7d2fe 0%, #a78bfa 100%) !important;
            border: 3px solid #7c3aed !important;
        }

        /* Font weights lebih tegas */
        .font-semibold {
            font-weight: 800 !important;
        }

        .font-bold {
            font-weight: 900 !important;
        }

        .text-3xl {
            font-size: 2.5rem !important;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
        }

        /* Hover effects */
        .bg-white:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3) !important;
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
                    labels: data.mahasiswaPerStatus ? data.mahasiswaPerStatus.map(s => s.status) : [],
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
                    
                    // Update last ID untuk notifikasi
                    if (data.lastMahasiswaId) {
                        if (lastMahasiswaId === 0) {
                            lastMahasiswaId = data.lastMahasiswaId;
                        }
                    }
                })
                .catch(error => console.error('Error updating dashboard:', error));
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

        // Load dashboard saat halaman dimuat
        document.addEventListener('DOMContentLoaded', function() {
            // Load data pertama kali
            updateDashboard();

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
                window.scrollTo(window.scrollX, window.scrollY);
            }
        };
    </script>
    @endpush
</x-app-layout>