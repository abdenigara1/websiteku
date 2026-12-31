
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produk - KAIRAVPARAMA</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }
    </style>
</head>

<body class="bg-gray-50">

    <nav class="sticky top-0 z-50 w-full bg-white shadow-sm">
        <div class="max-w-7xl mx-auto flex items-center justify-between px-6 py-5 md:px-16">

            <!-- Logo -->
            <a href="{{ route('home') }}"
               class="text-xl font-extrabold tracking-wider text-black">
                KAIRAVPARAMA<span class="text-blue-400">.</span>
            </a>

            <!-- Navigation Menu -->
            <div class="hidden md:flex items-center gap-8 text-sm font-medium text-gray-700">
                <a href="{{ route('home') }}" class="hover:text-blue-500 transition">
                    Home
                </a>

                <a href="{{ route('about') }}" class="hover:text-blue-500 transition">
                    About
                </a>

                <a href="{{ route('product') }}"  class="text-blue-500 font-semibold">
                    Product
                </a>

                <a href="{{ route('contact') }}"  class="hover:text-blue-500 transition">
                    Contact
                </a>
            </div>

            <!-- Button -->
            <a href="#product"
               class="rounded-full bg-blue-500 px-6 py-3 text-xs font-bold text-white hover:bg-blue-600 transition">
                OUR PRODUCTS
            </a>

        </div>
    </nav>

    <!-- PRODUCT SECTION -->
    <section id="product" class="py-16 px-6 bg-gray-50">

        <div class="max-w-7xl mx-auto">

            <!-- Heading -->
            <div class="text-center mb-12">

                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mt-3">
                    Produk Kami
                </h2>

                <p class="text-gray-500 mt-3 max-w-xl mx-auto">
                    Temukan berbagai produk IT berkualitas dengan harga terbaik
                    untuk memenuhi kebutuhan teknologi Anda.
                </p>

            </div>


            <!-- PRODUCT GRID -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">


                <!-- PRODUK 1 -->
                <a href="https://wa.me/6281234567890?text={{ urlencode('Halo, saya tertarik dengan produk Komputer Desktop. Harga Rp5.500.000. Apakah produk ini masih tersedia?') }}"
                   target="_blank" rel="noopener noreferrer"
                   class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition duration-300 group cursor-pointer">

                    <div class="overflow-hidden">
                        <img
                            src="https://images.unsplash.com/photo-1587829741301-dc798b83add3?w=600"
                            alt="Komputer Desktop"
                            class="w-full h-48 object-cover group-hover:scale-105 transition duration-500"
                        >
                    </div>

                    <div class="p-5">
                        <h3 class="text-lg font-bold text-gray-800">
                            Komputer Desktop
                        </h3>

                        <p class="text-sm text-gray-500 mt-2">
                            Komputer desktop untuk kebutuhan kantor.
                        </p>

                        <p class="text-xl font-bold text-green-700 mt-4">
                            Rp5.500.000
                        </p>

                        <p class="text-sm font-semibold text-green-600 mt-3">
                            Pesan Sekarang →
                        </p>
                    </div>
                </a>


                <!-- PRODUK 2 -->
                <a href="https://wa.me/6281234567890?text={{ urlencode('Halo, saya tertarik dengan produk PC Gaming. Harga Rp8.500.000. Apakah produk ini masih tersedia?') }}"
                   target="_blank" rel="noopener noreferrer"
                   class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition duration-300 group cursor-pointer">

                    <div class="overflow-hidden">
                        <img
                            src="https://images.unsplash.com/photo-1587202372775-e229f172b9d7?w=600"
                            alt="PC Gaming"
                            class="w-full h-48 object-cover group-hover:scale-105 transition duration-500"
                        >
                    </div>

                    <div class="p-5">
                        <h3 class="text-lg font-bold text-gray-800">
                            PC Gaming
                        </h3>

                        <p class="text-sm text-gray-500 mt-2">
                            PC performa tinggi untuk gaming dan editing.
                        </p>

                        <p class="text-xl font-bold text-green-700 mt-4">
                            Rp8.500.000
                        </p>

                        <p class="text-sm font-semibold text-green-600 mt-3">
                            Pesan Sekarang →
                        </p>
                    </div>
                </a>


                <!-- PRODUK 3 -->
                <a href="https://wa.me/6281234567890?text={{ urlencode('Halo, saya tertarik dengan produk Kamera CCTV. Harga Rp450.000. Apakah produk ini masih tersedia?') }}"
                   target="_blank" rel="noopener noreferrer"
                   class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition duration-300 group cursor-pointer">

                    <div class="overflow-hidden">
                        <img
                            src="https://images.unsplash.com/photo-1557597774-9d273605dfa9?w=600"
                            alt="Kamera CCTV"
                            class="w-full h-48 object-cover group-hover:scale-105 transition duration-500"
                        >
                    </div>

                    <div class="p-5">
                        <h3 class="text-lg font-bold text-gray-800">
                            Kamera CCTV
                        </h3>

                        <p class="text-sm text-gray-500 mt-2">
                            Kamera pengawas untuk keamanan.
                        </p>

                        <p class="text-xl font-bold text-green-700 mt-4">
                            Rp450.000
                        </p>

                        <p class="text-sm font-semibold text-green-600 mt-3">
                            Pesan Sekarang →
                        </p>
                    </div>
                </a>


                <!-- PRODUK 4 -->
                <a href="https://wa.me/6281234567890?text={{ urlencode('Halo, saya tertarik dengan produk Router WiFi. Harga Rp350.000. Apakah produk ini masih tersedia?') }}"
                   target="_blank" rel="noopener noreferrer"
                   class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition duration-300 group cursor-pointer">

                    <div class="overflow-hidden">
                        <img
                            src="https://images.unsplash.com/photo-1606904825846-647eb07f5be2?w=600"
                            alt="Router WiFi"
                            class="w-full h-48 object-cover group-hover:scale-105 transition duration-500"
                        >
                    </div>

                    <div class="p-5">
                        <h3 class="text-lg font-bold text-gray-800">
                            Router WiFi
                        </h3>

                        <p class="text-sm text-gray-500 mt-2">
                            Perangkat jaringan internet.
                        </p>

                        <p class="text-xl font-bold text-green-700 mt-4">
                            Rp350.000
                        </p>

                        <p class="text-sm font-semibold text-green-600 mt-3">
                            Pesan Sekarang →
                        </p>
                    </div>
                </a>


                <!-- PRODUK 5 -->
                <a href="https://wa.me/6281234567890?text={{ urlencode('Halo, saya tertarik dengan produk Laptop. Harga Rp6.500.000. Apakah produk ini masih tersedia?') }}"
                   target="_blank" rel="noopener noreferrer"
                   class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition duration-300 group cursor-pointer">

                    <div class="overflow-hidden">
                        <img
                            src="https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=600"
                            alt="Laptop"
                            class="w-full h-48 object-cover group-hover:scale-105 transition duration-500"
                        >
                    </div>

                    <div class="p-5">
                        <h3 class="text-lg font-bold text-gray-800">
                            Laptop
                        </h3>

                        <p class="text-sm text-gray-500 mt-2">
                            Laptop untuk pekerjaan dan produktivitas.
                        </p>

                        <p class="text-xl font-bold text-green-700 mt-4">
                            Rp6.500.000
                        </p>

                        <p class="text-sm font-semibold text-green-600 mt-3">
                            Pesan Sekarang →
                        </p>
                    </div>
                </a>


                <!-- PRODUK 6 -->
                <a href="https://wa.me/6281234567890?text={{ urlencode('Halo, saya tertarik dengan produk Printer. Harga Rp1.750.000. Apakah produk ini masih tersedia?') }}"
                   target="_blank" rel="noopener noreferrer"
                   class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition duration-300 group cursor-pointer">

                    <div class="overflow-hidden">
                        <img
                            src="https://images.unsplash.com/photo-1612815154858-60aa4c59eaa6?w=600"
                            alt="Printer"
                            class="w-full h-48 object-cover group-hover:scale-105 transition duration-500"
                        >
                    </div>

                    <div class="p-5">
                        <h3 class="text-lg font-bold text-gray-800">
                            Printer
                        </h3>

                        <p class="text-sm text-gray-500 mt-2">
                            Printer untuk kebutuhan perkantoran.
                        </p>

                        <p class="text-xl font-bold text-green-700 mt-4">
                            Rp1.750.000
                        </p>

                        <p class="text-sm font-semibold text-green-600 mt-3">
                            Pesan Sekarang →
                        </p>
                    </div>
                </a>


                <!-- PRODUK 7 -->
                <a href="https://wa.me/6281234567890?text={{ urlencode('Halo, saya tertarik dengan produk Network Switch. Harga Rp650.000. Apakah produk ini masih tersedia?') }}"
                   target="_blank" rel="noopener noreferrer"
                   class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition duration-300 group cursor-pointer">

                    <div class="overflow-hidden">
                        <img
                            src="https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=600"
                            alt="Network Switch"
                            class="w-full h-48 object-cover group-hover:scale-105 transition duration-500"
                        >
                    </div>

                    <div class="p-5">
                        <h3 class="text-lg font-bold text-gray-800">
                            Network Switch
                        </h3>

                        <p class="text-sm text-gray-500 mt-2">
                            Perangkat penghubung jaringan LAN.
                        </p>

                        <p class="text-xl font-bold text-green-700 mt-4">
                            Rp650.000
                        </p>

                        <p class="text-sm font-semibold text-green-600 mt-3">
                            Pesan Sekarang →
                        </p>
                    </div>
                </a>


                <!-- PRODUK 8 -->
                <a href="https://wa.me/6281234567890?text={{ urlencode('Halo, saya tertarik dengan produk Monitor LED. Harga Rp1.250.000. Apakah produk ini masih tersedia?') }}"
                   target="_blank" rel="noopener noreferrer"
                   class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition duration-300 group cursor-pointer">

                    <div class="overflow-hidden">
                        <img
                            src="https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?w=600"
                            alt="Monitor LED"
                            class="w-full h-48 object-cover group-hover:scale-105 transition duration-500"
                        >
                    </div>

                    <div class="p-5">
                        <h3 class="text-lg font-bold text-gray-800">
                            Monitor LED
                        </h3>

                        <p class="text-sm text-gray-500 mt-2">
                            Monitor untuk komputer dan workstation.
                        </p>

                        <p class="text-xl font-bold text-green-700 mt-4">
                            Rp1.250.000
                        </p>

                        <p class="text-sm font-semibold text-green-600 mt-3">
                            Pesan Sekarang →
                        </p>
                    </div>
                </a>

            </div>
        </div>

    </section>

</body>
</html>