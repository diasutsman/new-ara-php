<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APP_NAME; ?> — Assessment, Training & Consulting</title>
    <meta name="description" content="PT ARA Indonesia — Berpengalaman di bidang Assessment, kami membantu perusahaan dan organisasi untuk menjalankan talent management secara komprehensif.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Favicon -->
    <link href="<?php echo base_url(); ?>dist/img/logo_icon.png" rel="shortcut icon" />

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        ara: {
                            50: '#eff9ff',
                            100: '#dbf2fd',
                            200: '#bfe7fc',
                            300: '#93d7fa',
                            400: '#5ebff7',
                            500: '#00AEF0',
                            600: '#0090c9',
                            700: '#0074a6',
                            800: '#006089',
                            900: '#004f72',
                            950: '#00324d',
                        }
                    }
                }
            }
        }
    </script>

    <style>
        [x-cloak] {
            display: none !important;
        }

        .gradient-btn {
            background: linear-gradient(90deg, #4FCEFE 0%, #08AAE8 100%);
        }

        .gradient-btn:hover {
            background: linear-gradient(90deg, #3BC4F5 0%, #0799D2 100%);
            box-shadow: 0 8px 30px -6px rgba(0, 174, 240, 0.45);
        }

        .glass-card {
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
        }

        .hero-bg {
            background: linear-gradient(100deg, rgba(255, 255, 255, 0.95) 0%, rgba(255, 255, 255, 0.7) 35%, rgba(0, 174, 240, 0.45) 70%, rgba(0, 174, 240, 0.75) 100%);
        }

        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }

        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .service-card {
            transition: all 0.45s cubic-bezier(0.4, 0, 0.2, 1);
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-12px);
            }
        }

        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
    </style>

    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/intersect@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="font-sans antialiased text-gray-800 bg-white overflow-x-hidden" x-data="app()">

    <!-- HEADER / NAVIGATION -->
    <header class="fixed top-0 left-0 right-0 z-50 transition-all duration-500"
        :class="scrolled ? 'bg-white/90 glass-card shadow-lg shadow-black/5 py-3' : 'bg-transparent py-5'">
        <div class="max-w-[1440px] mx-auto px-6 lg:px-20 flex items-center justify-between">
            <!-- Logo -->
            <a href="<?php echo base_url(); ?>" class="flex items-center gap-3 group" aria-label="ARA Indonesia Home">
                <img src="<?php echo base_url(); ?>dist/img/logo.png" alt="ARA Indonesia" class="w-auto object-contain" style="width: 182px;">
            </a>

            <!-- Desktop Nav -->
            <!-- <nav class="hidden lg:flex items-center gap-8" aria-label="Main navigation">
                <a href="#explore" class="text-sm font-medium text-gray-600 hover:text-ara-500 transition-colors duration-200">Layanan</a>
                <a href="#assessment" class="text-sm font-medium text-gray-600 hover:text-ara-500 transition-colors duration-200">Assessment</a>
                <a href="#training" class="text-sm font-medium text-gray-600 hover:text-ara-500 transition-colors duration-200">Pelatihan</a>
                <a href="#consulting" class="text-sm font-medium text-gray-600 hover:text-ara-500 transition-colors duration-200">Konsultasi</a>
                <a href="<?php echo base_url(); ?>login/register" class="gradient-btn text-white text-sm font-semibold px-6 py-2.5 rounded-xl hover:scale-105 transition-all duration-300">Daftar</a>
            </nav> -->

            <!-- Mobile Menu Toggle -->
            <!-- <button @click="mobileMenu = !mobileMenu" class="lg:hidden p-2 rounded-lg hover:bg-gray-100 transition-colors" aria-label="Toggle menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="!mobileMenu" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    <path x-show="mobileMenu" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button> -->
        </div>

        <!-- Mobile Menu Panel -->
        <div x-show="mobileMenu" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-4" x-cloak class="lg:hidden bg-white border-t border-gray-100 shadow-xl">
            <nav class="max-w-[1440px] mx-auto px-6 py-6 flex flex-col gap-4">
                <a @click="mobileMenu = false" href="#explore" class="text-gray-700 font-medium py-2 hover:text-ara-500 transition-colors">Layanan</a>
                <a @click="mobileMenu = false" href="#assessment" class="text-gray-700 font-medium py-2 hover:text-ara-500 transition-colors">Assessment</a>
                <a @click="mobileMenu = false" href="#training" class="text-gray-700 font-medium py-2 hover:text-ara-500 transition-colors">Pelatihan</a>
                <a @click="mobileMenu = false" href="#consulting" class="text-gray-700 font-medium py-2 hover:text-ara-500 transition-colors">Konsultasi</a>
                <a @click="mobileMenu = false" href="<?php echo base_url(); ?>login/register" class="gradient-btn text-white text-center font-semibold px-6 py-3 rounded-xl mt-2">Daftar Sekarang</a>
            </nav>
        </div>
    </header>

    <main>
        <!-- HERO SECTION -->
        <section class="relative min-h-screen flex items-center overflow-hidden bg-cover bg-center bg-no-repeat"
            style="background-image: url('<?php echo base_url(); ?>dist/img/hero-image.png');"
            aria-label="Hero">

            <!-- Hero Content -->
            <div class="relative z-10 max-w-[1440px] mx-auto px-6 lg:px-20 w-full pt-24 pb-16">
                <div class="max-w-2xl">
                    <!-- Logo -->
                    <div :class="loaded ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'"
                        class="transition-all duration-700 ease-out mb-8">
                        <a href="<?php echo base_url() ?>">
                            <img src="<?php echo base_url(); ?>dist/img/logo.png"
                                alt="PT ARA Indonesia"
                                class="h-12 lg:h-16 w-auto object-contain">
                        </a>
                    </div>

                    <!-- Description -->
                    <div :class="loaded ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'"
                        class="transition-all duration-700 delay-150 ease-out mb-10">
                        <p class="text-gray-600 text-sm lg:text-base leading-relaxed lg:leading-loose max-w-xl">
                            Berpengalaman di bidang Assessment, kami membantu berbagai perusahaan dan organisasi pemerintahan,
                            BUMN, maupun swasta untuk menjalankan talent management. Seri komprehensif evaluasi kami mengukur
                            kemampuan kandidat dan memperkirakan <em class="not-italic font-semibold text-gray-700">"job person match"</em>
                            atau tingkat sukses menjalankan pekerjaan pada posisi yang dituju melalui evaluasi berbasis kompetensi.
                        </p>
                    </div>

                    <!-- CTA Buttons -->
                    <div :class="loaded ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'"
                        class="transition-all duration-700 delay-300 ease-out flex flex-wrap gap-4">
                        <a href="<?php echo base_url(); ?>Login" class="gradient-btn 
                        text-white text-center font-bold text-sm px-8 py-3.5 rounded-xl hover:scale-105 active:scale-100 transition-all duration-300 shadow-lg shadow-ara-500/25 hover:shadow-ara-500/40
                        " style="width: 228px;height: 48px;">
                            LOGIN
                        </a>
                        <a href="<?php echo base_url(); ?>login/register"
                            class="gradient-btn text-white text-center font-bold text-sm px-8 py-3.5 rounded-xl hover:scale-105 active:scale-100 transition-all duration-300 shadow-lg shadow-ara-500/25 hover:shadow-ara-500/40"
                            style="width: 228px;height: 48px;">
                            REGISTER
                        </a>
                    </div>
                </div>

            </div>
            </div>
        </section>

        <!-- EXPLORE SECTION -->
        <section id="explore" class="py-20 lg:py-28 relative overflow-hidden" aria-label="Explore career path">
            <div class="absolute right-0 top-0 w-[400px] h-[400px] rounded-full bg-ara-500 opacity-[0.03]" aria-hidden="true"></div>

            <div class="max-w-[1440px] mx-auto px-6 lg:px-20" x-data="{ shown: false }" x-intersect:enter="shown = true">
                <div :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-10'" class="transition-all duration-700 ease-out">
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-ara-500 leading-tight mb-6">
                        Explore Your Career Path<br class="hidden sm:block"> And Discover Opportunities
                    </h1>
                    <p class="text-gray-500 text-sm lg:text-base leading-relaxed lg:leading-loose max-w-3xl">
                        Kami menyediakan jasa dan layanan dengan tim yang ahli. Tim kami terdiri dari para psikolog industri dan organisasi, praktisi manajemen
                        dan pendidikan, konselor, desainer teknologi informasi, peneliti, dan para profesional yang bekerja sama untuk memberi layanan terpadu
                        di bidang pengembangan sumber daya manusia.
                    </p>
                </div>
            </div>
        </section>

        <!-- SERVICE CARDS -->
        <section class="pb-20 lg:pb-28 relative" aria-label="Layanan kami"
            x-data="{ activeService: 0 }">
            <div class="max-w-[1440px] mx-auto px-6 lg:px-20">
                <div class="flex gap-5 overflow-x-auto pb-4 snap-x snap-mandatory"
                    style="scrollbar-width: none; -ms-overflow-style: none;">

                    <!-- Assessment Card -->
                    <div @click="activeService = 0"
                        :class="activeService === 0
                            ? 'bg-sky-500 text-white'
                            : 'bg-white text-stone-300 border-2 border-zinc-500 hover:border-sky-300'"
                        class="w-[384px] h-[240px] flex-shrink-0 rounded-3xl p-7 cursor-pointer transition-all duration-300 relative"
                        role="button" tabindex="0">
                        <svg class="w-20 h-20 mb-4" viewBox="0 0 57 57" fill="none">
                            <path d="M50 0H6.25C2.8125 0 0 2.8125 0 6.25V50C0 53.4375 2.8125 56.25 6.25 56.25H50C53.4375 56.25 56.25 53.4375 56.25 50V6.25C56.25 2.8125 53.4375 0 50 0ZM18.75 43.75H12.5V21.875H18.75V43.75ZM31.25 43.75H25V12.5H31.25V43.75ZM43.75 43.75H37.5V31.25H43.75V43.75Z" :fill="activeService === 0 ? 'white' : '#BCBEC0'" />
                        </svg>
                        <h3 class="text-3xl font-bold font-['Arial']">Assessment</h3>
                        <p class="text-xs font-['Arial'] mt-2 leading-relaxed"
                            :class="activeService === 0 ? 'text-white' : 'text-stone-300'">Assessment atau evaluasi yang kami lakukan <br />menggunakan pendekatan terintegrasi untuk...</p>
                        <div class="absolute bottom-7 right-7 flex items-center gap-2">
                            <svg width="42" height="26" viewBox="0 0 42 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M38.6497 10.9898C38.9585 10.9899 39.2643 11.0288 39.5496 11.1043C39.8348 11.1798 40.094 11.2903 40.3123 11.4297C40.5305 11.569 40.7036 11.7344 40.8216 11.9164C40.9396 12.0983 41.0002 12.2934 41 12.4903C40.9998 12.6872 40.9388 12.8822 40.8204 13.064C40.702 13.2459 40.5286 13.4111 40.31 13.5503C40.0915 13.6894 39.8321 13.7998 39.5467 13.875C39.2613 13.9502 38.9554 13.9889 38.6465 13.9888L38.6497 10.9898ZM35.1046 12.4883L35.1046 10.9888L35.1061 10.9888L35.1046 12.4883ZM19.3672 13.9878C18.7434 13.9878 18.1452 13.8298 17.7041 13.5486C17.263 13.2674 17.0153 12.886 17.0153 12.4883C17.0153 12.0906 17.263 11.7092 17.7041 11.428C18.1452 11.1468 18.7434 10.9888 19.3672 10.9888L19.3672 13.9878ZM19.3382 10.9888C19.9619 10.9888 20.5601 11.1468 21.0012 11.428C21.4423 11.7092 21.6901 12.0906 21.6901 12.4883C21.6901 12.886 21.4423 13.2674 21.0012 13.5486C20.5601 13.8298 19.9619 13.9878 19.3382 13.9878L19.3382 10.9888ZM2.35191 13.9878C1.72814 13.9878 1.12992 13.8298 0.688855 13.5486C0.247788 13.2674 9.00087e-07 12.886 9.1747e-07 12.4883C9.34854e-07 12.0906 0.247788 11.7092 0.688855 11.428C1.12992 11.1467 1.72814 10.9888 2.35191 10.9888L2.35191 13.9878ZM38.6465 13.9888L38.5877 13.9888L38.5901 10.9898L38.6497 10.9898L38.6465 13.9888ZM38.5877 13.9888L37.89 13.9888L37.8939 10.9898L38.5901 10.9898L38.5877 13.9888ZM37.89 13.9888L37.1938 13.9888L37.197 10.9898L37.8939 10.9898L37.89 13.9888ZM37.1938 13.9888L36.4961 13.9883L36.5 10.9893L37.197 10.9898L37.1938 13.9888ZM36.4961 13.9883L35.7999 13.9878L35.8031 10.9888L36.5 10.9893L36.4961 13.9883ZM35.7999 13.9878L35.103 13.9878L35.1061 10.9888L35.8031 10.9888L35.7999 13.9878ZM35.1046 13.9878L19.3672 13.9878L19.3672 10.9888L35.1046 10.9888L35.1046 13.9878ZM19.3382 13.9878L2.35191 13.9878L2.35191 10.9888L19.3382 10.9888L19.3382 13.9878Z" :fill="activeService === 0 ? 'white' : '#BCBEC0'" />
                                <path d="M29.5339 1.5L39.3342 11.0674C39.5598 11.2876 39.7388 11.5491 39.8609 11.8369C39.983 12.1247 40.0459 12.4331 40.0459 12.7446C40.0459 13.0561 39.983 13.3646 39.8609 13.6523C39.7388 13.9401 39.5598 14.2016 39.3342 14.4219L29.5334 23.9888" :stroke="activeService === 0 ? 'white' : '#BCBEC0'" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                    </div>

                    <!-- Pelatihan Card -->
                    <div @click="activeService = 1"
                        :class="activeService === 1
                            ? 'bg-sky-500 text-white'
                            : 'bg-white text-stone-300 border-2 border-zinc-500 hover:border-sky-300'"
                        class="w-[384px] h-[240px] flex-shrink-0 rounded-3xl p-7 cursor-pointer transition-all duration-300 relative"
                        role="button" tabindex="0">
                        <svg class="w-16 h-16 mb-6" viewBox="0 0 65 72" fill="none">
                            <path d="M64.5 25.08H43V71.67H35.83V50.17H28.67V71.67H21.5V25.08H0V17.92H64.5M32.25 0C34.15 0 35.97 0.76 37.32 2.1C38.66 3.44 39.42 5.27 39.42 7.17C39.42 9.07 38.66 10.89 37.32 12.23C35.97 13.58 34.15 14.33 32.25 14.33C30.35 14.33 28.53 13.58 27.18 12.23C25.84 10.89 25.08 9.07 25.08 7.17C25.08 3.19 28.27 0 32.25 0Z" :fill="activeService === 1 ? 'white' : '#BCBEC0'" />
                        </svg>
                        <h3 class="text-3xl font-bold font-['Arial']">Pelatihan</h3>
                        <p class="text-xs font-['Arial'] mt-2 leading-relaxed"
                            :class="activeService === 1 ? 'text-white' : 'text-stone-300'">Tujuan utama program pelatihan dan <br />pengembangan yang kami rancang adalah...</p>
                        <div class="absolute bottom-7 right-7 flex items-center gap-2">
                            <svg width="42" height="26" viewBox="0 0 42 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path :fill="activeService === 1 ? 'white' : '#BCBEC0'" d="M38.6497 10.9898C38.9585 10.9899 39.2643 11.0288 39.5496 11.1043C39.8348 11.1798 40.094 11.2903 40.3123 11.4297C40.5305 11.569 40.7036 11.7344 40.8216 11.9164C40.9396 12.0983 41.0002 12.2934 41 12.4903C40.9998 12.6872 40.9388 12.8822 40.8204 13.064C40.702 13.2459 40.5286 13.4111 40.31 13.5503C40.0915 13.6894 39.8321 13.7998 39.5467 13.875C39.2613 13.9502 38.9554 13.9889 38.6465 13.9888L38.6497 10.9898ZM35.1046 12.4883L35.1046 10.9888L35.1061 10.9888L35.1046 12.4883ZM19.3672 13.9878C18.7434 13.9878 18.1452 13.8298 17.7041 13.5486C17.263 13.2674 17.0153 12.886 17.0153 12.4883C17.0153 12.0906 17.263 11.7092 17.7041 11.428C18.1452 11.1468 18.7434 10.9888 19.3672 10.9888L19.3672 13.9878ZM19.3382 10.9888C19.9619 10.9888 20.5601 11.1468 21.0012 11.428C21.4423 11.7092 21.6901 12.0906 21.6901 12.4883C21.6901 12.886 21.4423 13.2674 21.0012 13.5486C20.5601 13.8298 19.9619 13.9878 19.3382 13.9878L19.3382 10.9888ZM2.35191 13.9878C1.72814 13.9878 1.12992 13.8298 0.688855 13.5486C0.247788 13.2674 9.00087e-07 12.886 9.1747e-07 12.4883C9.34854e-07 12.0906 0.247788 11.7092 0.688855 11.428C1.12992 11.1467 1.72814 10.9888 2.35191 10.9888L2.35191 13.9878ZM38.6465 13.9888L38.5877 13.9888L38.5901 10.9898L38.6497 10.9898L38.6465 13.9888ZM38.5877 13.9888L37.89 13.9888L37.8939 10.9898L38.5901 10.9898L38.5877 13.9888ZM37.89 13.9888L37.1938 13.9888L37.197 10.9898L37.8939 10.9898L37.89 13.9888ZM37.1938 13.9888L36.4961 13.9883L36.5 10.9893L37.197 10.9898L37.1938 13.9888ZM36.4961 13.9883L35.7999 13.9878L35.8031 10.9888L36.5 10.9893L36.4961 13.9883ZM35.7999 13.9878L35.103 13.9878L35.1061 10.9888L35.8031 10.9888L35.7999 13.9878ZM35.1046 13.9878L19.3672 13.9878L19.3672 10.9888L35.1046 10.9888L35.1046 13.9878ZM19.3382 13.9878L2.35191 13.9878L2.35191 10.9888L19.3382 10.9888L19.3382 13.9878Z" />
                                <path :stroke="activeService === 1 ? 'white' : '#BCBEC0'" d="M29.5339 1.5L39.3342 11.0674C39.5598 11.2876 39.7388 11.5491 39.8609 11.8369C39.983 12.1247 40.0459 12.4331 40.0459 12.7446C40.0459 13.0561 39.983 13.3646 39.8609 13.6523C39.7388 13.9401 39.5598 14.2016 39.3342 14.4219L29.5334 23.9888" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                    </div>

                    <!-- Konsultasi Card -->
                    <div @click="activeService = 2"
                        :class="activeService === 2
                            ? 'bg-sky-500 text-white'
                            : 'bg-white text-stone-300 border-2 border-zinc-500 hover:border-sky-300'"
                        class="w-[384px] h-[240px] flex-shrink-0 rounded-3xl p-7 cursor-pointer transition-all duration-300 relative"
                        role="button" tabindex="0">
                        <svg class="w-16 h-16 mb-6" viewBox="0 0 61 38" fill="none">
                            <path d="M59.31 3.92C59.53 3.71 59.71 3.47 59.84 3.2C59.97 2.92 60.04 2.63 60.05 2.33C60.06 2.03 60.01 1.73 59.9 1.44C59.79 1.16 59.63 0.91 59.42 0.69C59.21 0.47 58.96 0.3 58.68 0.18C58.41 0.06 58.11 0 57.81 0C57.51 0 57.21 0.06 56.93 0.17C56.65 0.29 56.4 0.46 56.19 0.68L35.94 20.18C35.72 20.38 35.54 20.62 35.41 20.9C35.28 21.17 35.21 21.47 35.2 21.77C35.19 22.07 35.24 22.37 35.35 22.65C35.46 22.93 35.62 23.19 35.83 23.4C36.04 23.62 36.29 23.79 36.57 23.91C36.84 24.03 37.14 24.09 37.44 24.09C37.74 24.09 38.04 24.04 38.32 23.92C38.6 23.8 38.85 23.63 39.06 23.42L59.31 3.92ZM50.96 1.55H7.65C5.62 1.55 3.68 2.35 2.24 3.79C0.81 5.22 0 7.17 0 9.2V29.9C0 30.9 0.2 31.9 0.58 32.82C0.97 33.75 1.53 34.6 2.24 35.31C2.95 36.02 3.79 36.58 4.72 36.96C5.65 37.35 6.65 37.55 7.65 37.55H52.35C53.35 37.55 54.35 37.35 55.28 36.96C56.21 36.58 57.05 36.02 57.76 35.31C58.47 34.6 59.03 33.75 59.42 32.82C59.8 31.9 60 30.9 60 29.9V9.2C60 8.64 59.94 8.1 59.83 7.58L41.14 25.58C40.14 26.55 38.79 27.07 37.4 27.05C36.01 27.02 34.68 26.44 33.72 25.44C32.75 24.43 32.22 23.09 32.25 21.7C32.28 20.3 32.85 18.98 33.86 18.01L50.96 1.55ZM7.5 14.3C7.5 13.7 7.74 13.13 8.16 12.71C8.58 12.28 9.15 12.05 9.75 12.05H15.75C16.35 12.05 16.92 12.28 17.34 12.71C17.76 13.13 18 13.7 18 14.3C18 14.89 17.76 15.47 17.34 15.89C16.92 16.31 16.35 16.55 15.75 16.55H9.75C9.15 16.55 8.58 16.31 8.16 15.89C7.74 15.47 7.5 14.89 7.5 14.3ZM7.5 24.8C7.5 24.2 7.74 23.63 8.16 23.21C8.58 22.78 9.15 22.55 9.75 22.55H24.75C25.35 22.55 25.92 22.78 26.34 23.21C26.76 23.63 27 24.2 27 24.8C27 25.39 26.76 25.97 26.34 26.39C25.92 26.81 25.35 27.05 24.75 27.05H9.75C9.15 27.05 8.58 26.81 8.16 26.39C7.74 25.97 7.5 25.39 7.5 24.8Z" :fill="activeService === 2 ? 'white' : '#BCBEC0'" />
                        </svg>
                        <h3 class="text-3xl font-bold font-['Arial']">Konsultasi</h3>
                        <p class="text-xs font-['Arial'] mt-2 leading-relaxed"
                            :class="activeService === 2 ? 'text-white' : 'text-stone-300'">Kami menyediakan layanan konsultasi <br />untuk area-area</p>
                        <div class="absolute bottom-7 right-7 flex items-center gap-2">
                            <svg width="42" height="26" viewBox="0 0 42 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path :fill="activeService === 2 ? 'white' : '#BCBEC0'" d="M38.6497 10.9898C38.9585 10.9899 39.2643 11.0288 39.5496 11.1043C39.8348 11.1798 40.094 11.2903 40.3123 11.4297C40.5305 11.569 40.7036 11.7344 40.8216 11.9164C40.9396 12.0983 41.0002 12.2934 41 12.4903C40.9998 12.6872 40.9388 12.8822 40.8204 13.064C40.702 13.2459 40.5286 13.4111 40.31 13.5503C40.0915 13.6894 39.8321 13.7998 39.5467 13.875C39.2613 13.9502 38.9554 13.9889 38.6465 13.9888L38.6497 10.9898ZM35.1046 12.4883L35.1046 10.9888L35.1061 10.9888L35.1046 12.4883ZM19.3672 13.9878C18.7434 13.9878 18.1452 13.8298 17.7041 13.5486C17.263 13.2674 17.0153 12.886 17.0153 12.4883C17.0153 12.0906 17.263 11.7092 17.7041 11.428C18.1452 11.1468 18.7434 10.9888 19.3672 10.9888L19.3672 13.9878ZM19.3382 10.9888C19.9619 10.9888 20.5601 11.1468 21.0012 11.428C21.4423 11.7092 21.6901 12.0906 21.6901 12.4883C21.6901 12.886 21.4423 13.2674 21.0012 13.5486C20.5601 13.8298 19.9619 13.9878 19.3382 13.9878L19.3382 10.9888ZM2.35191 13.9878C1.72814 13.9878 1.12992 13.8298 0.688855 13.5486C0.247788 13.2674 9.00087e-07 12.886 9.1747e-07 12.4883C9.34854e-07 12.0906 0.247788 11.7092 0.688855 11.428C1.12992 11.1467 1.72814 10.9888 2.35191 10.9888L2.35191 13.9878ZM38.6465 13.9888L38.5877 13.9888L38.5901 10.9898L38.6497 10.9898L38.6465 13.9888ZM38.5877 13.9888L37.89 13.9888L37.8939 10.9898L38.5901 10.9898L38.5877 13.9888ZM37.89 13.9888L37.1938 13.9888L37.197 10.9898L37.8939 10.9898L37.89 13.9888ZM37.1938 13.9888L36.4961 13.9883L36.5 10.9893L37.197 10.9898L37.1938 13.9888ZM36.4961 13.9883L35.7999 13.9878L35.8031 10.9888L36.5 10.9893L36.4961 13.9883ZM35.7999 13.9878L35.103 13.9878L35.1061 10.9888L35.8031 10.9888L35.7999 13.9878ZM35.1046 13.9878L19.3672 13.9878L19.3672 10.9888L35.1046 10.9888L35.1046 13.9878ZM19.3382 13.9878L2.35191 13.9878L2.35191 10.9888L19.3382 10.9888L19.3382 13.9878Z" />
                                <path :stroke="activeService === 2 ? 'white' : '#BCBEC0'" d="M29.5339 1.5L39.3342 11.0674C39.5598 11.2876 39.7388 11.5491 39.8609 11.8369C39.983 12.1247 40.0459 12.4331 40.0459 12.7446C40.0459 13.0561 39.983 13.3646 39.8609 13.6523C39.7388 13.9401 39.5598 14.2016 39.3342 14.4219L29.5334 23.9888" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                    </div>

                    <!-- Community Outreach Card -->
                    <div @click="activeService = 3"
                        :class="activeService === 3
                            ? 'bg-sky-500 text-white'
                            : 'bg-white text-stone-300 border-2 border-zinc-500 hover:border-sky-300'"
                        class="w-[384px] h-[240px] flex-shrink-0 rounded-3xl p-7 cursor-pointer transition-all duration-300 relative"
                        role="button" tabindex="0">
                        <svg class="w-20 h-20 mb-4" viewBox="0 0 65 45" fill="none">
                            <path d="M32.08 0C29.53 0 27.08 1.01 25.28 2.82C23.47 4.62 22.46 7.07 22.46 9.63C22.46 12.18 23.47 14.63 25.28 16.43C27.08 18.24 29.53 19.25 32.08 19.25C34.64 19.25 37.08 18.24 38.89 16.43C40.69 14.63 41.71 12.18 41.71 9.63C41.71 7.07 40.69 4.62 38.89 2.82C37.08 1.01 34.64 0 32.08 0ZM35.29 22.46H28.88C20.02 22.46 12.83 29.65 12.83 38.5V40.1C12.83 42.77 14.98 44.92 17.65 44.92H46.52C49.18 44.92 51.33 42.77 51.33 40.1V38.5C51.33 29.65 44.15 22.46 35.29 22.46ZM14.44 19.25C15.95 19.25 17.33 18.87 18.51 18.19C17.17 16.05 16.34 13.62 16.11 11.1C15.88 8.58 16.24 6.04 17.16 3.69C16.33 3.4 15.4 3.21 14.44 3.21C9.82 3.21 6.42 6.61 6.42 11.23C6.42 15.85 9.82 19.25 14.44 19.25ZM13.19 22.46H11.23C5.04 22.46 0 27.5 0 33.69V36.9C0 37.79 0.71 38.5 1.6 38.5H6.42C6.42 32.21 9.02 26.53 13.19 22.46ZM49.73 19.25C54.35 19.25 57.75 15.85 57.75 11.23C57.75 6.61 54.35 3.21 49.73 3.21C48.73 3.21 47.84 3.4 47 3.69C47.93 6.04 48.29 8.58 48.06 11.1C47.82 13.62 47 16.05 45.65 18.19C46.84 18.87 48.19 19.25 49.73 19.25ZM52.94 22.46H50.98C53.12 24.54 54.83 27.04 55.99 29.79C57.15 32.55 57.75 35.51 57.75 38.5H62.56C63.46 38.5 64.17 37.79 64.17 36.9V33.69C64.17 27.5 59.13 22.46 52.94 22.46Z" :fill="activeService === 3 ? 'white' : '#BCBEC0'" />
                        </svg>
                        <h3 class="text-3xl font-bold font-['Arial']">Community Outreach</h3>
                        <p class="text-xs font-['Arial'] mt-2 leading-relaxed"
                            :class="activeService === 3 ? 'text-white' : 'text-stone-300'">Pembangunan Indonesia yang makmur <br />dan sejahtera memerlukan peran...</p>
                        <div class="absolute bottom-7 right-7 flex items-center gap-2">
                            <svg width="42" height="26" viewBox="0 0 42 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path :fill="activeService === 3 ? 'white' : '#BCBEC0'" d="M38.6497 10.9898C38.9585 10.9899 39.2643 11.0288 39.5496 11.1043C39.8348 11.1798 40.094 11.2903 40.3123 11.4297C40.5305 11.569 40.7036 11.7344 40.8216 11.9164C40.9396 12.0983 41.0002 12.2934 41 12.4903C40.9998 12.6872 40.9388 12.8822 40.8204 13.064C40.702 13.2459 40.5286 13.4111 40.31 13.5503C40.0915 13.6894 39.8321 13.7998 39.5467 13.875C39.2613 13.9502 38.9554 13.9889 38.6465 13.9888L38.6497 10.9898ZM35.1046 12.4883L35.1046 10.9888L35.1061 10.9888L35.1046 12.4883ZM19.3672 13.9878C18.7434 13.9878 18.1452 13.8298 17.7041 13.5486C17.263 13.2674 17.0153 12.886 17.0153 12.4883C17.0153 12.0906 17.263 11.7092 17.7041 11.428C18.1452 11.1468 18.7434 10.9888 19.3672 10.9888L19.3672 13.9878ZM19.3382 10.9888C19.9619 10.9888 20.5601 11.1468 21.0012 11.428C21.4423 11.7092 21.6901 12.0906 21.6901 12.4883C21.6901 12.886 21.4423 13.2674 21.0012 13.5486C20.5601 13.8298 19.9619 13.9878 19.3382 13.9878L19.3382 10.9888ZM2.35191 13.9878C1.72814 13.9878 1.12992 13.8298 0.688855 13.5486C0.247788 13.2674 9.00087e-07 12.886 9.1747e-07 12.4883C9.34854e-07 12.0906 0.247788 11.7092 0.688855 11.428C1.12992 11.1467 1.72814 10.9888 2.35191 10.9888L2.35191 13.9878ZM38.6465 13.9888L38.5877 13.9888L38.5901 10.9898L38.6497 10.9898L38.6465 13.9888ZM38.5877 13.9888L37.89 13.9888L37.8939 10.9898L38.5901 10.9898L38.5877 13.9888ZM37.89 13.9888L37.1938 13.9888L37.197 10.9898L37.8939 10.9898L37.89 13.9888ZM37.1938 13.9888L36.4961 13.9883L36.5 10.9893L37.197 10.9898L37.1938 13.9888ZM36.4961 13.9883L35.7999 13.9878L35.8031 10.9888L36.5 10.9893L36.4961 13.9883ZM35.7999 13.9878L35.103 13.9878L35.1061 10.9888L35.8031 10.9888L35.7999 13.9878ZM35.1046 13.9878L19.3672 13.9878L19.3672 10.9888L35.1046 10.9888L35.1046 13.9878ZM19.3382 13.9878L2.35191 13.9878L2.35191 10.9888L19.3382 10.9888L19.3382 13.9878Z" />
                                <path :stroke="activeService === 3 ? 'white' : '#BCBEC0'" d="M29.5339 1.5L39.3342 11.0674C39.5598 11.2876 39.7388 11.5491 39.8609 11.8369C39.983 12.1247 40.0459 12.4331 40.0459 12.7446C40.0459 13.0561 39.983 13.3646 39.8609 13.6523C39.7388 13.9401 39.5598 14.2016 39.3342 14.4219L29.5334 23.9888" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                    </div>

                    <!-- Team Building Card -->
                    <div @click="activeService = 4"
                        :class="activeService === 4
                            ? 'bg-sky-500 text-white'
                            : 'bg-white text-stone-300 border-2 border-zinc-500 hover:border-sky-300'"
                        class="w-[384px] h-[240px] flex-shrink-0 rounded-3xl p-7 cursor-pointer transition-all duration-300 relative"
                        role="button" tabindex="0">
                        <svg class="w-16 h-16 mb-6" viewBox="0 0 62 62" fill="none">
                            <path d="M37.8 9C37.8 11.39 36.85 13.68 35.16 15.36C33.48 17.05 31.19 18 28.8 18C26.41 18 24.12 17.05 22.44 15.36C20.75 13.68 19.8 11.39 19.8 9C19.8 6.61 20.75 4.32 22.44 2.64C24.12 0.95 26.41 0 28.8 0C31.19 0 33.48 0.95 35.16 2.64C36.85 4.32 37.8 6.61 37.8 9ZM55.8 10.8C55.8 12.71 55.04 14.54 53.69 15.89C52.34 17.24 50.51 18 48.6 18C46.69 18 44.86 17.24 43.51 15.89C42.16 14.54 41.4 12.71 41.4 10.8C41.4 8.89 42.16 7.06 43.51 5.71C44.86 4.36 46.69 3.6 48.6 3.6C50.51 3.6 52.34 4.36 53.69 5.71C55.04 7.06 55.8 8.89 55.8 10.8ZM9 18C10.91 18 12.74 17.24 14.09 15.89C15.44 14.54 16.2 12.71 16.2 10.8C16.2 8.89 15.44 7.06 14.09 5.71C12.74 4.36 10.91 3.6 9 3.6C7.09 3.6 5.26 4.36 3.91 5.71C2.56 7.06 1.8 8.89 1.8 10.8C1.8 12.71 2.56 14.54 3.91 15.89C5.26 17.24 7.09 18 9 18ZM14.4 26.1C14.4 23.62 16.42 21.6 18.9 21.6H38.7C39.75 21.6 40.77 21.97 41.58 22.64C42.39 23.32 42.94 24.25 43.13 25.29C39.55 25.63 36.13 26.93 33.24 29.06C30.35 31.2 28.09 34.08 26.71 37.39C25.33 40.71 24.88 44.34 25.41 47.9C25.94 51.45 27.42 54.8 29.7 57.57C27.74 57.69 25.77 57.41 23.92 56.75C22.07 56.08 20.37 55.04 18.94 53.7C17.51 52.35 16.37 50.72 15.58 48.92C14.8 47.11 14.4 45.17 14.4 43.2V26.1ZM46.76 25.28C50.86 25.64 54.6 27.25 57.6 29.73V26.1C57.6 23.62 55.58 21.6 53.1 21.6H45.44C46.16 22.67 46.62 23.93 46.76 25.28ZM10.8 26.1C10.8 24.43 11.3 22.89 12.16 21.6H4.5C2.02 21.6 0 23.62 0 26.1V39.6C0 41.14 0.33 42.66 0.97 44.07C1.6 45.47 2.53 46.72 3.7 47.74C4.86 48.75 6.22 49.5 7.7 49.95C9.17 50.39 10.73 50.51 12.25 50.3C11.29 48.06 10.8 45.64 10.8 43.2V26.1ZM61.2 45C61.2 49.3 59.49 53.42 56.46 56.46C53.42 59.49 49.3 61.2 45 61.2C40.7 61.2 36.58 59.49 33.54 56.46C30.51 53.42 28.8 49.3 28.8 45C28.8 40.7 30.51 36.58 33.54 33.54C36.58 30.51 40.7 28.8 45 28.8C49.3 28.8 53.42 30.51 56.46 33.54C59.49 36.58 61.2 40.7 61.2 45ZM46.8 37.8C46.8 37.32 46.61 36.86 46.27 36.53C45.94 36.19 45.48 36 45 36C44.52 36 44.06 36.19 43.73 36.53C43.39 36.86 43.2 37.32 43.2 37.8V43.2H37.8C37.32 43.2 36.86 43.39 36.53 43.73C36.19 44.06 36 44.52 36 45C36 45.48 36.19 45.94 36.53 46.27C36.86 46.61 37.32 46.8 37.8 46.8H43.2V52.2C43.2 52.68 43.39 53.14 43.73 53.47C44.06 53.81 44.52 54 45 54C45.48 54 45.94 53.81 46.27 53.47C46.61 53.14 46.8 52.68 46.8 52.2V46.8H52.2C52.68 46.8 53.14 46.61 53.47 46.27C53.81 45.94 54 45.48 54 45C54 44.52 53.81 44.06 53.47 43.73C53.14 43.39 52.68 43.2 52.2 43.2H46.8V37.8Z" :fill="activeService === 4 ? 'white' : '#BCBEC0'" />
                        </svg>
                        <h3 class="text-3xl font-bold font-['Arial']">Team Building</h3>
                        <p class="text-xs font-['Arial'] mt-2 leading-relaxed"
                            :class="activeService === 4 ? 'text-white' : 'text-stone-300'">Kekompakan selalu dimulai dari bagaimana <br />suatu kelompok mampu untuk...</p>
                        <div class="absolute bottom-7 right-7 flex items-center gap-2">
                            <svg width="42" height="26" viewBox="0 0 42 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path :fill="activeService === 4 ? 'white' : '#BCBEC0'" d="M38.6497 10.9898C38.9585 10.9899 39.2643 11.0288 39.5496 11.1043C39.8348 11.1798 40.094 11.2903 40.3123 11.4297C40.5305 11.569 40.7036 11.7344 40.8216 11.9164C40.9396 12.0983 41.0002 12.2934 41 12.4903C40.9998 12.6872 40.9388 12.8822 40.8204 13.064C40.702 13.2459 40.5286 13.4111 40.31 13.5503C40.0915 13.6894 39.8321 13.7998 39.5467 13.875C39.2613 13.9502 38.9554 13.9889 38.6465 13.9888L38.6497 10.9898ZM35.1046 12.4883L35.1046 10.9888L35.1061 10.9888L35.1046 12.4883ZM19.3672 13.9878C18.7434 13.9878 18.1452 13.8298 17.7041 13.5486C17.263 13.2674 17.0153 12.886 17.0153 12.4883C17.0153 12.0906 17.263 11.7092 17.7041 11.428C18.1452 11.1468 18.7434 10.9888 19.3672 10.9888L19.3672 13.9878ZM19.3382 10.9888C19.9619 10.9888 20.5601 11.1468 21.0012 11.428C21.4423 11.7092 21.6901 12.0906 21.6901 12.4883C21.6901 12.886 21.4423 13.2674 21.0012 13.5486C20.5601 13.8298 19.9619 13.9878 19.3382 13.9878L19.3382 10.9888ZM2.35191 13.9878C1.72814 13.9878 1.12992 13.8298 0.688855 13.5486C0.247788 13.2674 9.00087e-07 12.886 9.1747e-07 12.4883C9.34854e-07 12.0906 0.247788 11.7092 0.688855 11.428C1.12992 11.1467 1.72814 10.9888 2.35191 10.9888L2.35191 13.9878ZM38.6465 13.9888L38.5877 13.9888L38.5901 10.9898L38.6497 10.9898L38.6465 13.9888ZM38.5877 13.9888L37.89 13.9888L37.8939 10.9898L38.5901 10.9898L38.5877 13.9888ZM37.89 13.9888L37.1938 13.9888L37.197 10.9898L37.8939 10.9898L37.89 13.9888ZM37.1938 13.9888L36.4961 13.9883L36.5 10.9893L37.197 10.9898L37.1938 13.9888ZM36.4961 13.9883L35.7999 13.9878L35.8031 10.9888L36.5 10.9893L36.4961 13.9883ZM35.7999 13.9878L35.103 13.9878L35.1061 10.9888L35.8031 10.9888L35.7999 13.9878ZM35.1046 13.9878L19.3672 13.9878L19.3672 10.9888L35.1046 10.9888L35.1046 13.9878ZM19.3382 13.9878L2.35191 13.9878L2.35191 10.9888L19.3382 10.9888L19.3382 13.9878Z" />
                                <path :stroke="activeService === 4 ? 'white' : '#BCBEC0'" d="M29.5339 1.5L39.3342 11.0674C39.5598 11.2876 39.7388 11.5491 39.8609 11.8369C39.983 12.1247 40.0459 12.4331 40.0459 12.7446C40.0459 13.0561 39.983 13.3646 39.8609 13.6523C39.7388 13.9401 39.5598 14.2016 39.3342 14.4219L29.5334 23.9888" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- TRUSTED COMPANIES -->
        <section class="relative overflow-hidden" aria-label="Trusted companies" style="min-height: 500px;">
            <!-- Background image with diagonal overlay -->
            <div class="absolute inset-0">
                <img src="<?php echo base_url(); ?>dist/img/companies-bg.png"
                    alt="" class="w-full h-full object-cover object-top"
                    aria-hidden="true">
            </div>

            <!-- Content -->
            <div class="relative z-10 max-w-[1800px] mx-auto px-6 lg:px-20 py-16 lg:py-24">
                <h2 class="text-center text-white text-lg lg:text-xl font-bold mb-10 lg:mb-14"
                    style="color: #01AEF0;"

                    class="transition-all duration-700 ease-out">Trusted by the best companies</h2>

                <!-- Row 1: 7 logos -->
                <div class="flex flex-wrap justify-center gap-4 lg:gap-6 mb-4 lg:mb-6">
                    <div class=" rounded-xl backdrop-blur-sm flex items-center justify-center p-3 hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                        <img src="<?php echo base_url(); ?>dist/img/companies/image 2.png" alt="Company" class="max-w-full max-h-full object-contain">
                    </div>
                    <div class=" rounded-xl backdrop-blur-sm flex items-center justify-center p-3 hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                        <img src="<?php echo base_url(); ?>dist/img/companies/image 3.png" alt="Company" class="max-w-full max-h-full object-contain">
                    </div>
                    <div class=" rounded-xl backdrop-blur-sm flex items-center justify-center p-3 hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                        <img src="<?php echo base_url(); ?>dist/img/companies/image 4.png" alt="Company" class="max-w-full max-h-full object-contain">
                    </div>
                    <div class=" rounded-xl backdrop-blur-sm flex items-center justify-center p-3 hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                        <img src="<?php echo base_url(); ?>dist/img/companies/image 5.png" alt="Company" class="max-w-full max-h-full object-contain">
                    </div>
                    <div class=" rounded-xl backdrop-blur-sm flex items-center justify-center p-3 hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                        <img src="<?php echo base_url(); ?>dist/img/companies/image 6.png" alt="Company" class="max-w-full max-h-full object-contain">
                    </div>
                    <div class=" rounded-xl backdrop-blur-sm flex items-center justify-center p-3 hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                        <img src="<?php echo base_url(); ?>dist/img/companies/image 7.png" alt="Company" class="max-w-full max-h-full object-contain">
                    </div>
                    <div class="rounded-xl backdrop-blur-sm flex items-center justify-center p-3 hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                        <img src="<?php echo base_url(); ?>dist/img/companies/image 8.png" alt="Company" class="max-w-full max-h-full object-contain">
                    </div>
                </div>

                <!-- Row 2: 6 logos -->
                <div class="flex flex-wrap justify-center gap-4 lg:gap-6">
                    <div class=" rounded-xl backdrop-blur-sm flex items-center justify-center p-3 hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                        <img src="<?php echo base_url(); ?>dist/img/companies/image 9.png" alt="Company" class="max-w-full max-h-full object-contain">
                    </div>
                    <div class=" rounded-xl backdrop-blur-sm flex items-center justify-center p-3 hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                        <img src="<?php echo base_url(); ?>dist/img/companies/image 10.png" alt="Company" class="max-w-full max-h-full object-contain">
                    </div>
                    <div class=" rounded-xl backdrop-blur-sm flex items-center justify-center p-3 hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                        <img src="<?php echo base_url(); ?>dist/img/companies/image 11.png" alt="Company" class="max-w-full max-h-full object-contain">
                    </div>
                    <div class=" rounded-xl backdrop-blur-sm flex items-center justify-center p-3 hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                        <img src="<?php echo base_url(); ?>dist/img/companies/image 12.png" alt="Company" class="max-w-full max-h-full object-contain">
                    </div>
                    <div class=" rounded-xl backdrop-blur-sm flex items-center justify-center p-3 hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                        <img src="<?php echo base_url(); ?>dist/img/companies/image 13.png" alt="Company" class="max-w-full max-h-full object-contain">
                    </div>
                    <div class=" rounded-xl backdrop-blur-sm flex items-center justify-center p-3 hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                        <img src="<?php echo base_url(); ?>dist/img/companies/image 14.png" alt="Company" class="max-w-full max-h-full object-contain">
                    </div>
                </div>
            </div>

            <!-- Bottom diagonal shape -->
            <div class="absolute bottom-0 left-0 right-0" aria-hidden="true">
                <svg viewBox="0 0 1728 198" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-auto">
                    <path d="M84 0H1728V198H0L84 0Z" fill="#DFDFDF" />
                </svg>
            </div>
        </section>


        <!-- ASSESSMENT SECTION -->
        <section id="assessment" class="pt-20 lg:pt-28 relative overflow-hidden" aria-label="Assessment">
            <div class="absolute -left-20 top-1/3 w-[400px] h-[400px] rounded-full bg-ara-500 opacity-[0.03]" aria-hidden="true"></div>
            <div class="max-w-[1440px] mx-auto px-6 lg:px-20" x-data="{ shown: false }" x-intersect:enter="shown = true">
                <div :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-10'" class="transition-all duration-700 ease-out">
                    <h2 class="text-3xl lg:text-5xl font-extrabold text-ara-500 mb-8">ASSESSMENT</h2>
                    <p class="text-gray-500 text-sm lg:text-base leading-relaxed lg:leading-loose max-w-4xl">
                        Berpengalaman di bidang Assessment, kami membantu berbagai perusahaan dan organisasi pemerintahan, BUMN, maupun swasta untuk menjalankan talent management.
                        Seri komprehensif evaluasi kami mengukur kemampuan kandidat dan memperkirakan <em class="not-italic font-semibold text-gray-700">"job person match"</em>
                        atau tingkat sukses menjalankan pekerjaan pada posisi yang dituju melalui evaluasi berbasis kompetensi.
                    </p>
                </div>
            </div>
        </section>

        <!-- TRAINING SECTION -->
        <section id="training" class="pt-20 lg:pt-28 relative overflow-hidden" aria-label="Pelatihan dan pengembangan kompetensi">
            <div class="max-w-[1440px] mx-auto px-6 lg:px-20" x-data="{ shown: false }" x-intersect:enter="shown = true">
                <div :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-10'" class="transition-all duration-700 ease-out">
                    <h2 class="text-3xl lg:text-5xl font-extrabold text-ara-500 mb-8">PELATIHAN &amp; PENGEMBANGAN KOMPETENSI</h2>
                    <p class="text-gray-500 text-sm lg:text-base leading-relaxed lg:leading-loose max-w-4xl mb-6">
                        Sejalan dengan fokus utama kami untuk membantu karyawan atau pegawai mengembangkan diri dan karir mereka dan untuk menggunakan potensi maksimum dalam dunia kerja,
                        kami menyelenggarakan berbagai program pelatihan dan pengembangan diri, dan kompetensi meliputi:
                    </p>
                    <ul class="text-gray-500 text-sm lg:text-base leading-loose max-w-4xl space-y-1.5 list-disc pl-6">
                        <li>Leading Self</li>
                        <li>Leading People</li>
                        <li>Leading Leaders</li>
                        <li>Selling Skills Program dalam berbagai jenjang</li>
                        <li>Customer Service Program dalam berbagai jenjang</li>
                        <li>Business Acumen: Corporate Governance, Risk Management, Human Capital Management, F&amp;I Management, Operation Management, Partnership Management</li>
                        <li>Pelatihan secara customized di bidang pengembangan diri dan kesehatan mental</li>
                        <li>Akreditasi Lembaga Administrasi Negara RI di bidang kepemimpinan ASN, Kompetensi Sumber</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- CONSULTING SECTION -->
        <section id="consulting" class="py-20 lg:py-28 relative overflow-hidden" aria-label="Riset, kajian, dan konsultasi">
            <div class="absolute right-0 bottom-0 w-[500px] h-[500px] rounded-full bg-gray-400 opacity-[0.04]" aria-hidden="true"></div>
            <div class="max-w-[1440px] mx-auto px-6 lg:px-20" x-data="{ shown: false }" x-intersect:enter="shown = true">
                <div :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-10'" class="transition-all duration-700 ease-out">
                    <h2 class="text-3xl lg:text-5xl font-extrabold text-ara-500 mb-8">RISET, KAJIAN, KONSULTASI</h2>
                    <p class="text-gray-500 text-sm lg:text-base leading-relaxed lg:leading-loose max-w-4xl mb-6">
                        PT ARA Indonesia telah menyediakan jasa pelayanan konsultasi bagi berbagai perusahaan dan organisasi baik pemerintah, BUMN, maupun swasta di Indonesia.
                        Jasa pelayanan konsultasi yang kami tawarkan meliputi:
                    </p>
                    <ul class="text-gray-500 text-sm lg:text-base leading-loose max-w-4xl space-y-1.5 list-disc pl-6">
                        <li>Assessment Center</li>
                        <li>Konsultasi Psikologi untuk Karyawan (Employee Assistance Program)</li>
                        <li>Penyusunan Uraian Jabatan</li>
                        <li>Analisis Beban Kerja</li>
                        <li>Penyusunan Standar Kompetensi Jabatan</li>
                        <li>Penyusunan Sistem Evaluasi Kinerja, Penyusunan Sistem Remunerasi (Kajian Kesejahteraan SDM)</li>
                        <li>Penyusunan Grand Design Strategi Manajemen SDM</li>
                        <li>Penyusunan Sistem Pengembangan Pegawai (Individual Development Plan)</li>
                        <li>Budaya Kerja</li>
                        <li>Competency Based Human Resource Management</li>
                        <li>Talent Management</li>
                        <li>Program "Golden Hand Shakes" (Pensiun Dini dengan Kemudahan Tertentu)</li>
                        <li>Konsultasi lain yang sejenis dengan kebutuhan klien</li>
                    </ul>
                </div>
            </div>
        </section>
    </main>

    <!-- FOOTER -->
    <footer class="bg-ara-500 py-6" role="contentinfo">
        <div class="max-w-[1440px] mx-auto px-6 lg:px-20">
            <p class="text-white text-xs font-semibold text-center lg:text-left">
                Copyright &copy; 2026 <span class="underline">PT ARA Indonesia</span>. All rights reserved.
            </p>
        </div>
    </footer>

    <!-- ALPINE.JS APP -->
    <script>
        function app() {
            return {
                loaded: false,
                scrolled: false,
                mobileMenu: false,
                activeService: 0,

                init() {
                    setTimeout(() => {
                        this.loaded = true;
                    }, 150);
                    window.addEventListener('scroll', () => {
                        this.scrolled = window.scrollY > 60;
                    }, {
                        passive: true
                    });
                }
            }
        }
    </script>

</body>

</html>