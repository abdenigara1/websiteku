
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>about</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .hero {
            background-image: url('https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=2000&q=90');
            background-position: center;
            background-size: cover;
        }

        .gradient-overlay {
            background: linear-gradient(
                100deg,
                rgba(48, 37, 255, 0.98) 0%,
                rgba(67, 50, 255, 0.90) 35%,
                rgba(67, 50, 255, 0.35) 65%,
                transparent 100%
            );
        }
    </style>
</head>

<body class="bg-gray-100">

    <!-- HERO SECTION -->
    <section class="hero relative min-h-screen max-h-20% w-full overflow-hidden">

        <nav class="sticky top-0 z-50 w-full bg-white shadow-sm">
            <div class="max-w-7xl mx-auto flex items-center justify-between px-6 py-5 md:px-16">

                <a href="{{ route('home') }}"
                    class="text-xl font-extrabold tracking-wider text-black">
                    KAIRAVPARAMA<span class="text-blue-400">.</span>
                </a>

                <div class="hidden md:flex items-center gap-8 text-sm font-medium text-gray-700">
                    <a href="{{ route('home') }}" class="hover:text-blue-500 transition">Home</a>
                    <a href="{{ route('about') }}" class="hover:text-blue-500 transition">About</a>
                    <a href="{{ route('product') }}" class="hover:text-blue-500 transition">Product</a>
                    <a href="{{ route('contact') }}" class="text-blue-500 font-semibold">Contact</a>
                </div>

                <a href="{{ route('product') }}"
                    class="rounded-full bg-blue-500 px-6 py-3 text-xs font-bold text-white hover:bg-blue-600 transition">
                    OUR PRODUCTS
                </a>

            </div>
        </nav>

        <!-- Gradient Overlay -->
        <div class="gradient-overlay absolute inset-0"></div>

        <!-- Content -->
        <div class="relative z-10 flex min-h-screen items-center px-6 py-16 md:px-16 lg:px-28">

            <div class="w-full max-w-xl text-white">

                <!-- Label -->
                <div class="mb-8 flex items-center gap-3">
                    <span class="text-xl">✳</span>
                    <div class="text-[20px] font-bold uppercase tracking-wide leading-tight">
                        Our
                        Vision
                    </div>
                </div>

                <!-- Testimonial -->
                <div class="min-h-[180px]">

                    <h1 id="testimonial"
                        class="text-xl font-extrabold uppercase leading-[1.3] tracking-tight md:text-2xl">
                        "Mitra Terpercaya dalam Memenuhi Kebutuhan Anda. 
                        Kami berkomitmen menyediakan produk berkualitas, 
                        harga kompetitif, dan pelayanan terbaik 
                        untuk mendukung setiap kebutuhan pelanggan"
                    </h1>

                </div>

                <!-- Author and Navigation -->
                <div class="mt-8 flex items-center justify-between">

                    <div>
                        <h3 id="author" class="text-sm font-extrabold uppercase">
                            David Carter
                        </h3>

                        <p id="position" class="mt-1 text-xs font-medium">
                            Marketing Director
                        </p>
                    </div>

                </div>

                <!-- Divider -->
                <div class="my-8 h-px w-full bg-white/30"></div>

                <!-- Customer Avatars -->
                <div class="flex items-center gap-4">


                    <p class="text-[11px] font-semibold">
                        Trusted by 19,596+ reviews
                    </p>

                </div>

            </div>
        </div>


    </section>

    <section class="py-16 px-6 bg-gray-50">
        <div class="max-w-7xl mx-auto">

            <!-- Heading -->
            <div class="text-center mb-10">
                <h2 class="text-3xl font-bold text-gray-800">
                    Kategori Produk ALKES
                </h2>
                <p class="text-gray-500 mt-2">
                    Temukan berbagai kebutuhan alat kesehatan terbaik Anda
                </p>
            </div>

            <!-- Product Categories -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <!-- Tensimeter -->
                <div class="bg-white rounded-xl overflow-hidden shadow-md
                            hover:shadow-xl transition duration-300
                            group cursor-pointer">
                    <img
                        src="https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=800"
                        alt="Tensimeter"
                        class="w-full h-56 object-cover group-hover:scale-105
                            transition duration-500"
                    >
                    <div class="p-5 text-center">
                        <h3 class="text-xl font-bold text-gray-800">
                            Tensimeter
                        </h3>
                        <p class="text-gray-500 text-sm mt-2">
                            Pengecekan tekanan darah
                        </p>
                    </div>
                </div>

                <!-- Stetoskop -->
                <div class="bg-white rounded-xl overflow-hidden shadow-md
                            hover:shadow-xl transition duration-300
                            group cursor-pointer">
                    <img
                        src="https://images.unsplash.com/photo-1584982751601-97dcc096659c?w=800"
                        alt="Stetoskop"
                        class="w-full h-56 object-cover group-hover:scale-105
                            transition duration-500"
                    >
                    <div class="p-5 text-center">
                        <h3 class="text-xl font-bold text-gray-800">
                            Stetoskop
                        </h3>
                        <p class="text-gray-500 text-sm mt-2">
                            Pemeriksaan detak jantung
                        </p>
                    </div>
                </div>

                <!-- Tempat Tidur Pasien -->
                <div class="bg-white rounded-xl overflow-hidden shadow-md
                            hover:shadow-xl transition duration-300
                            group cursor-pointer">
                    <img
                        src="https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?w=800"
                        alt="Tempat Tidur Pasien"
                        class="w-full h-56 object-cover group-hover:scale-105
                            transition duration-500"
                    >
                    <div class="p-5 text-center">
                        <h3 class="text-xl font-bold text-gray-800">
                            Tempat Tidur Pasien
                        </h3>
                        <p class="text-gray-500 text-sm mt-2">
                            Peralatan perawatan pasien
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <section class="py-6 px-6 bg-gray-50">
            <div class="max-w-7xl mx-auto">

                <!-- Heading -->
                <div class="text-center mb-10">
                    <h2 class="text-3xl font-bold text-gray-800">
                        Kategori Produk IT
                    </h2>
                    <p class="text-gray-500 mt-2">
                        Temukan berbagai kebutuhan teknologi terbaik Anda
                    </p>
                </div>

                <!-- Product Categories -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                    <!-- Komputer -->
                    <div class="bg-white rounded-xl overflow-hidden shadow-md
                                hover:shadow-xl transition duration-300
                                group cursor-pointer">
                        <img
                            src="https://images.unsplash.com/photo-1587829741301-dc798b83add3?w=800"
                            alt="Komputer"
                            class="w-full h-56 object-cover group-hover:scale-105
                                transition duration-500"
                        >
                        <div class="p-5 text-center">
                            <h3 class="text-xl font-bold text-gray-800">
                                Komputer
                            </h3>
                            <p class="text-gray-500 text-sm mt-2">
                                Komputer dan perangkat pendukung
                            </p>
                        </div>
                    </div>

                    <!-- PC Desktop -->
                    <div class="bg-white rounded-xl overflow-hidden shadow-md
                                hover:shadow-xl transition duration-300
                                group cursor-pointer">
                        <img
                            src="https://images.unsplash.com/photo-1587202372775-e229f172b9d7?w=800"
                            alt="PC Desktop"
                            class="w-full h-56 object-cover group-hover:scale-105
                                transition duration-500"
                        >
                        <div class="p-5 text-center">
                            <h3 class="text-xl font-bold text-gray-800">
                                PC Desktop
                            </h3>
                            <p class="text-gray-500 text-sm mt-2">
                                PC rakitan, gaming dan upgrade
                            </p>
                        </div>
                    </div>

                    <!-- CCTV -->
                    <div class="bg-white rounded-xl overflow-hidden shadow-md
                                hover:shadow-xl transition duration-300
                                group cursor-pointer">
                        <img
                            src="https://images.unsplash.com/photo-1557597774-9d273605dfa9?w=800"
                            alt="CCTV"
                            class="w-full h-56 object-cover group-hover:scale-105
                                transition duration-500"
                        >
                        <div class="p-5 text-center">
                            <h3 class="text-xl font-bold text-gray-800">
                                CCTV
                            </h3>
                            <p class="text-gray-500 text-sm mt-2">
                                Kamera pengawas dan keamanan
                            </p>
                        </div>
                    </div>

                </div>
            </div>
     </section>



    <!-- JavaScript Slider -->
    <script>

        const testimonials = [
            {
                text: `"Our office is something we are pleased with. We consider it the little magnet, it is wanting to come here and afterward difficult to leave it."`,
                author: "David Carter",
                position: "Marketing Director"
            },
            {
                text: `"The experience was amazing. Everything was professionally managed and our team absolutely loved the atmosphere."`,
                author: "Sarah Johnson",
                position: "Creative Manager"
            },
            {
                text: `"A fantastic experience from beginning to end. The environment makes collaboration easier and more enjoyable."`,
                author: "Michael Anderson",
                position: "Business Consultant"
            }
        ];

        let currentSlide = 0;

        function changeSlide(direction) {

            currentSlide += direction;

            if (currentSlide >= testimonials.length) {
                currentSlide = 0;
            }

            if (currentSlide < 0) {
                currentSlide = testimonials.length - 1;
            }

            document.getElementById("testimonial").textContent =
                testimonials[currentSlide].text;

            document.getElementById("author").textContent =
                testimonials[currentSlide].author;

            document.getElementById("position").textContent =
                testimonials[currentSlide].position;
        }

    </script>

</body>
</html>
