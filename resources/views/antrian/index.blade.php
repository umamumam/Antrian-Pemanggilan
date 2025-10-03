<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ambil Tiket Antrian Anda</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
        /* Custom styles untuk meningkatkan estetika */
        .antrian-button {
            transition: all 0.3s ease;
            transform: translateY(0);
        }

        .antrian-button:hover {
            transform: translateY(-3px);
            /* Efek 'angkat' saat di-hover */
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            /* Shadow yang lebih besar */
        }
    </style>
</head>

<body class="bg-indigo-50 min-h-screen flex items-center justify-center p-4">

    <div class="max-w-xl w-full bg-white rounded-2xl shadow-2xl p-8 sm:p-10 border-t-4 border-indigo-600">

        <header class="text-center mb-10">
            <h1 class="text-3xl font-extrabold text-gray-900 mb-2">AMBIL TIKET ANTRIAN</h1>
            <p class="text-gray-500">Silakan pilih jenis layanan yang Anda butuhkan.</p>
        </header>

        <div class="space-y-6">

            <form action="{{ route('antrian.ambil') }}" method="POST">
                @csrf
                <input type="hidden" name="jenis_layanan" value="Umum">
                <button type="submit"
                    class="antrian-button w-full flex items-center justify-center bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-5 px-6 rounded-xl text-xl uppercase tracking-wider shadow-lg">
                    <i class="fas fa-user-friends text-2xl mr-4"></i> A - UMUM
                </button>
            </form>

            <form action="{{ route('antrian.ambil') }}" method="POST">
                @csrf
                <input type="hidden" name="jenis_layanan" value="BPJS">
                <button type="submit"
                    class="antrian-button w-full flex items-center justify-center bg-green-600 hover:bg-green-700 text-white font-bold py-5 px-6 rounded-xl text-xl uppercase tracking-wider shadow-lg">
                    <i class="fas fa-hand-holding-medical text-2xl mr-4"></i> B - BPJS
                </button>
            </form>

            <form action="{{ route('antrian.ambil') }}" method="POST">
                @csrf
                <input type="hidden" name="jenis_layanan" value="Asuransi Lainnya">
                <button type="submit"
                    class="antrian-button w-full flex items-center justify-center bg-purple-600 hover:bg-purple-700 text-white font-bold py-5 px-6 rounded-xl text-xl uppercase tracking-wider shadow-lg">
                    <i class="fas fa-file-contract text-2xl mr-4"></i> C - ASURANSI LAINNYA
                </button>
            </form>
        </div>

        <div class="mt-10 text-center pt-6 border-t border-gray-100">
            <a href="{{ route('antrian.dashboard') }}"
                class="inline-flex items-center text-indigo-600 hover:text-indigo-800 font-semibold transition duration-150">
                <i class="fas fa-chart-bar mr-2"></i> Lihat Dashboard Antrian Saat Ini
            </a>
        </div>
    </div>
</body>

</html>
