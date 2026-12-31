
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - KAIRAVPARAMA</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        brand: '#2563EB',
                        dark: '#101828'
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-white font-sans text-slate-800">

    <!-- NAVBAR -->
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


    <!-- HERO -->
    <section class="relative overflow-hidden bg-slate-50">

        <div class="absolute -top-32 -right-20 w-96 h-96 bg-blue-100 rounded-full blur-3xl opacity-70"></div>
        <div class="absolute bottom-0 left-0 w-72 h-72 bg-indigo-100 rounded-full blur-3xl opacity-50"></div>

        <div class="relative max-w-7xl mx-auto px-6 lg:px-10 py-24 lg:py-28 text-center">

            <div class="inline-flex items-center gap-2 bg-blue-50 border border-blue-100 text-blue-700 px-4 py-2 rounded-full text-xs font-semibold mb-7">
                <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                CUSTOMER SUPPORT
            </div>

            <h1 class="text-4xl md:text-6xl font-bold tracking-tight text-slate-900 leading-tight">
                Ada yang bisa kami
                <span class="text-blue-600">bantu?</span>
            </h1>

            <p class="mt-6 text-slate-500 text-base md:text-lg max-w-2xl mx-auto leading-relaxed">
                Kami siap membantu kebutuhan teknologi Anda.
                Sampaikan pertanyaan atau kendala Anda, dan tim kami
                akan membantu menemukan solusi terbaik.
            </p>

        </div>
    </section>


    <!-- CONTACT CONTENT -->
    <section class="max-w-7xl mx-auto px-6 lg:px-10 py-20">

        <div class="grid lg:grid-cols-5 gap-12 lg:gap-16">

            <!-- LEFT INFO -->
            <div class="lg:col-span-2">

                <p class="text-blue-600 text-sm font-bold tracking-widest uppercase">
                    Get In Touch
                </p>

                <h2 class="text-3xl font-bold text-slate-900 mt-4 leading-snug">
                    Mari diskusikan kebutuhan teknologi Anda.
                </h2>

                <p class="text-slate-500 mt-5 leading-relaxed">
                    Punya pertanyaan seputar produk, layanan, atau membutuhkan
                    bantuan teknis? Jangan ragu untuk menghubungi tim kami.
                </p>


                <div class="mt-10 space-y-7">

                    <!-- EMAIL -->
                    <div class="flex gap-5 items-start">

                        <div class="w-12 h-12 flex-shrink-0 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 7l9 6 9-6M5 5h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z"/>
                            </svg>
                        </div>

                        <div>
                            <h3 class="font-semibold text-slate-900">Email Support</h3>
                            <p class="text-sm text-slate-500 mt-1">
                                support@kairavparama.com
                            </p>
                        </div>

                    </div>


                    <!-- PHONE -->
                    <div class="flex gap-5 items-start">

                        <div class="w-12 h-12 flex-shrink-0 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 5a2 2 0 012-2h3l2 5-3 2a15 15 0 007 7l2-3 5 2v3a2 2 0 01-2 2C10 21 3 14 3 5z"/>
                            </svg>
                        </div>

                        <div>
                            <h3 class="font-semibold text-slate-900">Telepon / WhatsApp</h3>
                            <p class="text-sm text-slate-500 mt-1">
                                +62 812-3456-7890
                            </p>
                        </div>

                    </div>


                    <!-- ADDRESS -->
                    <div class="flex gap-5 items-start">

                        <div class="w-12 h-12 flex-shrink-0 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 21s8-5.5 8-12a8 8 0 10-16 0c0 6.5 8 12 8 12z"/>
                                <circle cx="12" cy="9" r="2.5" stroke-width="1.8"/>
                            </svg>
                        </div>

                        <div>
                            <h3 class="font-semibold text-slate-900">Lokasi Kantor</h3>
                            <p class="text-sm text-slate-500 mt-1">
                                Alamat perusahaan Anda
                            </p>
                        </div>

                    </div>

                </div>


                <!-- WHATSAPP CARD -->
                <div class="mt-12 p-6 rounded-2xl bg-slate-900 text-white relative overflow-hidden">

                    <div class="absolute -right-10 -top-10 w-40 h-40 rounded-full bg-blue-500 opacity-20 blur-2xl"></div>

                    <div class="relative">

                        <p class="text-blue-300 text-xs font-semibold tracking-widest">
                            NEED QUICK HELP?
                        </p>

                        <h3 class="text-xl font-bold mt-3">
                            Butuh bantuan segera?
                        </h3>

                        <p class="text-slate-400 text-sm mt-2 leading-relaxed">
                            Hubungi customer service kami melalui WhatsApp.
                        </p>

                        <a href="https://wa.me/6281234567890"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex mt-6 bg-white text-slate-900 px-5 py-3 rounded-lg text-sm font-semibold hover:bg-blue-50 transition">
                            Chat WhatsApp →
                        </a>

                    </div>
                </div>

            </div>


            <!-- RIGHT FORM -->
            <div class="lg:col-span-3">

                <div class="bg-white border border-slate-200 rounded-2xl p-7 md:p-10 shadow-sm">

                    <div class="mb-8">

                        <h2 class="text-2xl font-bold text-slate-900">
                            Kirim Pesan
                        </h2>

                        <p class="text-sm text-slate-500 mt-2">
                            Isi formulir berikut dan tim kami akan segera menghubungi Anda.
                        </p>

                    </div>


                    <!-- FORM WHATSAPP -->
                    <form id="contactForm" class="space-y-6">

                        <!-- NAME & EMAIL -->
                        <div class="grid md:grid-cols-2 gap-5">

                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Nama Lengkap
                                </label>

                                <input type="text" id="name" required
                                    placeholder="Masukkan nama Anda"
                                    class="w-full px-4 py-3.5 border border-slate-200 rounded-lg text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-50 transition">
                            </div>


                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-2">
                                    Email
                                </label>

                                <input type="email" id="email" required
                                    placeholder="nama@email.com"
                                    class="w-full px-4 py-3.5 border border-slate-200 rounded-lg text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-50 transition">
                            </div>

                        </div>


                        <!-- PHONE -->
                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Nomor WhatsApp
                            </label>

                            <input type="tel" id="phone" required
                                placeholder="+62 812 xxxx xxxx"
                                class="w-full px-4 py-3.5 border border-slate-200 rounded-lg text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-50 transition">

                        </div>


                        <!-- SUBJECT -->
                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Subjek Pesan
                            </label>

                            <select id="subject" required
                                class="w-full px-4 py-3.5 border border-slate-200 rounded-lg text-sm text-slate-500 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-50 transition">

                                <option value="">Pilih kategori pesan</option>
                                <option value="Konsultasi Produk">Konsultasi Produk</option>
                                <option value="Bantuan Teknis">Bantuan Teknis</option>
                                <option value="Informasi Layanan">Informasi Layanan</option>
                                <option value="Kerja Sama">Kerja Sama</option>
                                <option value="Lainnya">Lainnya</option>

                            </select>

                        </div>


                        <!-- MESSAGE -->
                        <div>

                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Pesan Anda
                            </label>

                            <textarea id="message" rows="5" required
                                placeholder="Ceritakan kebutuhan atau kendala Anda..."
                                class="w-full px-4 py-3.5 border border-slate-200 rounded-lg text-sm outline-none resize-none focus:border-blue-500 focus:ring-4 focus:ring-blue-50 transition"></textarea>

                        </div>


                        <!-- SUBMIT BUTTON -->
                        <button type="submit"
                            class="w-full bg-blue-600 text-white py-4 rounded-lg font-semibold text-sm hover:bg-blue-700 transition shadow-lg shadow-blue-100">

                            Kirim Pesan Sekarang →

                        </button>


                        <p class="text-center text-xs text-slate-400">
                            Informasi Anda akan kami jaga kerahasiaannya.
                        </p>

                    </form>

                </div>

            </div>

        </div>

    </section>


    <!-- FOOTER -->
    <footer class="border-t border-slate-100">

        <div class="max-w-7xl mx-auto px-6 lg:px-10 py-8 flex flex-col md:flex-row justify-between items-center gap-4">

            <p class="text-xl font-extrabold text-slate-900">
                KAIRAVPARAMA<span class="text-blue-600">.</span>
            </p>

            <p class="text-xs text-slate-400">
                © 2026 KAIRAVPARAMA. All rights reserved.
            </p>

            <p class="text-xs text-slate-400">
                Technology for a Better Future.
            </p>

        </div>

    </footer>


    <!-- WHATSAPP JAVASCRIPT -->
    <script>

        document.getElementById('contactForm').addEventListener('submit', function(e) {

            e.preventDefault();

            // NOMOR WHATSAPP CUSTOMER SERVICE
            // Ganti dengan nomor WhatsApp perusahaan
            const whatsappNumber = '6281234567890';


            // AMBIL DATA FORM
            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const phone = document.getElementById('phone').value.trim();
            const subject = document.getElementById('subject').value;
            const message = document.getElementById('message').value.trim();


            // FORMAT PESAN WHATSAPP
            const whatsappMessage = `
Halo KAIRAVPARAMA, saya ingin menghubungi Customer Service.

*DATA PENGIRIM*
Nama: ${name}
Email: ${email}
Nomor WhatsApp: ${phone}

*DETAIL PESAN*
Kategori: ${subject}

Pesan:
${message}

Terima kasih.
            `;


            // ENCODE PESAN
            const encodedMessage = encodeURIComponent(whatsappMessage);


            // URL WHATSAPP
            const whatsappURL = `https://wa.me/${whatsappNumber}?text=${encodedMessage}`;


            // BUKA WHATSAPP
            window.open(whatsappURL, '_blank');

        });

    </script>

</body>
</html>
