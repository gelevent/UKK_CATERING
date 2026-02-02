<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pesanan | CateringKu</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: {
                            600: '#0ea5e9',
                            700: '#0284c7'
                        }
                    },
                    fontFamily: {
                        sans: ['Figtree', 'sans-serif']
                    }
                }
            }
        };
    </script>
    <link href="https://fonts.bunny.net/css?family=figtree:400,600,700&display=swap" rel="stylesheet" />
    <style>
        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .animate-slide-in-right {
            animation: slideInRight 0.4s ease-out;
        }

        .opacity-0 {
            opacity: 0 !important;
            transition: opacity 0.5s ease-out;
        }
    </style>
</head>

<body class="bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100 min-h-screen font-sans">

    @include('layouts.navbar')

    <main class="max-w-4xl mx-auto mt-10 p-6 bg-white dark:bg-gray-800 rounded-lg shadow">
        <h2 class="text-2xl font-semibold mb-6">Detail Pemesanan: {{ $paket->nama_paket }}</h2>

        <section class="mb-8">
            <p class="mb-2">{{ $paket->deskripsi }}</p>
            <p class="text-sm text-gray-500">Isi Menu: {{ $paket->fasilitas }}</p>
            <p class="mt-4 text-lg font-bold text-primary-600">Rp {{ number_format($paket->harga_per_pack, 0, ',', '.') }} / pack</p>
        </section>

        <form id="create-reservation-form" method="POST" class="space-y-4">
            @csrf
            <input type="hidden" name="paket_id" value="{{ $paket->id }}">
            <input type="text" value="{{ $pelanggan->nama_lengkap }}" disabled
                class="w-full rounded border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
            <input type="date" name="tgl_reservasi" min="{{ date('Y-m-d', strtotime('+1 day')) }}" required
                class="w-full rounded border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
            <input type="number" name="jumlah_peserta" min="1" value="1" required
                class="w-full rounded border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white" />
            <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded">Buat Pesanan</button>
        </form>

        <section id="payment-section" class="hidden mt-10">
            <h3 class="text-xl font-semibold mb-4">Instruksi Pembayaran</h3>
            <div class="mb-4">
                <p>Transfer ke: <strong>Bank BCA</strong></p>
                <p>No. Rekening: 1234567890</p>
                <p>Atas Nama: PT CateringKu Indonesia</p>
                <p id="payment-amount" class="mt-2 font-semibold"></p>
            </div>

            <form id="payment-upload-form" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" id="reservation-id" name="reservation_id" />
                <input type="file" name="bukti_transfer" required class="block w-full text-sm text-gray-500 mt-2" />
                <button id="upload-button" type="submit"
                    class="mt-4 bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded">Upload Bukti Transfer</button>
            </form>
        </section>
    </main>

    <div id="toast-container" class="fixed top-4 right-4 z-50 space-y-2"></div>

    <script>
        const form = document.getElementById('create-reservation-form');
        const paymentSection = document.getElementById('payment-section');
        const uploadForm = document.getElementById('payment-upload-form');

        form.addEventListener('submit', e => {
            e.preventDefault();
            const data = new FormData(form);

            fetch("{{ route('reservasi.store') }}", {
                method: 'POST',
                body: data,
                headers: {
                    'X-CSRF-TOKEN': data.get('_token'),
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    form.classList.add('hidden');
                    paymentSection.classList.remove('hidden');
                    document.getElementById('reservation-id').value = data.reservasi.id;
                    document.getElementById('payment-amount').textContent = 'Total: Rp ' + new Intl.NumberFormat('id-ID').format(data.reservasi.total_bayar);
                    showSuccess("Reservasi berhasil dibuat. Silakan lakukan pembayaran.");
                } else {
                    showError(data.message);
                }
            })
            .catch(() => showError("Gagal membuat reservasi. Silakan coba lagi."));
        });

        uploadForm.addEventListener('submit', e => {
            e.preventDefault();
            const data = new FormData(uploadForm);
            const btn = document.getElementById('upload-button');
            const fileInput = uploadForm.querySelector('input[type="file"]');

            const file = fileInput.files[0];
            if (!file || !['image/jpeg', 'image/png', 'image/jpg'].includes(file.type)) {
                showError('Format file harus JPEG, PNG, atau JPG');
                return;
            }
            if (file.size > 2 * 1024 * 1024) {
                showError('Ukuran file maksimal 2MB');
                return;
            }

            btn.disabled = true;
            btn.innerText = 'Mengupload...';

            fetch(`/reservasi/${data.get('reservation_id')}/upload`, {
                method: 'POST',
                body: data,
                headers: { 'X-CSRF-TOKEN': data.get('_token') }
            })
            .then(res => res.ok ? res.json() : res.json().then(err => { throw err; }))
            .then(data => {
                if (data.success) {
                    showSuccess("Bukti transfer berhasil diupload!");
                    uploadForm.classList.add('hidden');
                } else {
                    throw new Error(data.message);
                }
            })
            .catch(err => showError(err.message || 'Terjadi kesalahan saat mengupload file'))
            .finally(() => {
                btn.disabled = false;
                btn.innerText = 'Upload Bukti Transfer';
            });
        });

        function showToast(message, type = 'success') {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            toast.className = `
                flex items-start gap-3 max-w-xs w-full px-4 py-3 rounded-xl shadow-lg text-sm
                animate-slide-in-right relative
                ${type === 'success' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}
            `;
            toast.innerHTML = `
                <div class="flex-shrink-0 mt-1">
                    ${type === 'success'
                        ? '<svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" /></svg>'
                        : '<svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12" /></svg>'
                    }
                </div>
                <div class="flex-1">${message}</div>
                <button class="absolute top-2 right-2 text-gray-400 hover:text-gray-700" onclick="this.parentElement.remove()">×</button>
            `;
            container.appendChild(toast);
            setTimeout(() => {
                toast.classList.add('opacity-0', 'translate-x-5');
                setTimeout(() => toast.remove(), 500);
            }, 3000);
        }

        const showSuccess = msg => showToast(msg, 'success');
        const showError = msg => showToast(msg, 'error');
    </script>
</body>

</html>
