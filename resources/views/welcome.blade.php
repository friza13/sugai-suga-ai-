<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="SUGAI - AI Assistant Platform untuk berbagai provider AI seperti ChatGPT, DeepSeek, dan Gemini">
        <meta name="keywords" content="AI, assistant, chatbot, ChatGPT, DeepSeek, Gemini, artificial intelligence">
        <meta name="author" content="SUGAI">

        <title>SUGAI - Suga AI Platform</title>

        <!-- Favicon and App Icons -->
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon.png') }}">
        <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon.png') }}">
        <link rel="shortcut icon" href="{{ asset('favicon.png') }}" type="image/x-icon">
        <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">
        <meta name="theme-color" content="#4F46E5">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
            @vite(['resources/css/app.css', 'resources/js/app.js'])
    
            <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .feature-card {
            transition: all 0.3s ease;
        }
        
        .feature-card:hover {
            transform: translateY(-8px);
        }
        
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        .animate-fade-in-up {
            opacity: 0;
            transform: translateY(30px);
            animation: fadeInUp 0.8s ease forwards;
        }
        
        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .stagger-1 { animation-delay: 0.1s; }
        .stagger-2 { animation-delay: 0.2s; }
        .stagger-3 { animation-delay: 0.3s; }
        .stagger-4 { animation-delay: 0.4s; }
        .stagger-5 { animation-delay: 0.5s; }
        .stagger-6 { animation-delay: 0.6s; }
            </style>
    </head>

<body class="antialiased bg-white">
    <!-- Header -->
    <header class="fixed w-full top-0 z-50 bg-white/95 backdrop-blur-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <!-- Logo -->
                <div class="flex items-center">
                    <img src="{{ asset('images/logo_SUGAI.png') }}" alt="SUGAI Logo" class="h-10 w-10">
                    <span class="ml-3 text-xl font-bold">SUGAI</span>
                </div>

                <!-- Desktop Navigation -->
                <nav class="hidden md:flex items-center space-x-8">
                    <a href="#home" class="text-gray-600 hover:text-blue-600 transition-colors">Beranda</a>
                    <a href="#features" class="text-gray-600 hover:text-blue-600 transition-colors">Fitur</a>
                    <a href="#tech" class="text-gray-600 hover:text-blue-600 transition-colors">Teknologi</a>
                    <a href="#about" class="text-gray-600 hover:text-blue-600 transition-colors">Tentang</a>
                </nav>

                <!-- Auth Buttons -->
                <div class="flex items-center space-x-4">
            @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="text-gray-600 hover:text-blue-600 transition-colors">
                                Login
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                                    Register
                                </a>
                            @endif
                        @endauth
                    @endif

                    <!-- Mobile Menu Button -->
                    <button class="md:hidden text-gray-600" onclick="toggleMobileMenu()">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div id="mobile-menu" class="hidden md:hidden pb-4">
                <div class="flex flex-col space-y-3">
                    <a href="#home" class="text-gray-600 hover:text-blue-600 transition-colors">Beranda</a>
                    <a href="#features" class="text-gray-600 hover:text-blue-600 transition-colors">Fitur</a>
                    <a href="#tech" class="text-gray-600 hover:text-blue-600 transition-colors">Teknologi</a>
                    <a href="#about" class="text-gray-600 hover:text-blue-600 transition-colors">Tentang</a>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section id="home" class="pt-20 gradient-bg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="text-center">
                <h1 class="text-5xl md:text-6xl font-bold text-white mb-6 animate-fade-in-up">
                    Selamat datang di
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-400 to-orange-500">
                        SUGAI
                    </span>
                </h1>
                <p class="text-xl text-gray-100 mb-4 max-w-3xl mx-auto animate-fade-in-up stagger-1">
                    <span class="font-semibold">SUGAI (Suga AI)</span> - Platform chat AI terdepan yang memungkinkan Anda berinteraksi dengan berbagai provider AI terbaik dunia.
                </p>
                <p class="text-lg text-gray-200 mb-8 max-w-3xl mx-auto animate-fade-in-up stagger-1">
                    Pilih dari ChatGPT, DeepSeek, Gemini, dan nikmati pengalaman chat yang tak terbatas.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center animate-fade-in-up stagger-2">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="bg-white text-blue-600 px-8 py-4 rounded-lg font-semibold hover:bg-gray-100 transition-all transform hover:scale-105">
                            Buka Dashboard
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="bg-white text-blue-600 px-8 py-4 rounded-lg font-semibold hover:bg-gray-100 transition-all transform hover:scale-105">
                            Mulai Sekarang
                        </a>
                        <a href="{{ route('login') }}" class="border-2 border-white text-white px-8 py-4 rounded-lg font-semibold hover:bg-white hover:text-blue-600 transition-all">
                            Login
                        </a>
                    @endauth
                </div>
            </div>
            
            <!-- Floating AI Icons -->
            <div class="relative mt-16">
                <div class="flex justify-center items-center space-x-8">
                    <div class="animate-float">
                        <div class="bg-white/20 backdrop-blur-sm p-4 rounded-full">
                            <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="animate-float" style="animation-delay: 2s;">
                        <div class="bg-white/20 backdrop-blur-sm p-4 rounded-full">
                            <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M9 11H7v2h2v-2zm4 0h-2v2h2v-2zm4 0h-2v2h2v-2zm2-7h-1V2h-2v2H8V2H6v2H5c-1.1 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V9h14v11z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="animate-float" style="animation-delay: 4s;">
                        <div class="bg-white/20 backdrop-blur-sm p-4 rounded-full">
                            <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Fitur Unggulan SUGAI</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Nikmati berbagai fitur canggih yang memudahkan interaksi Anda dengan AI
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="feature-card bg-white rounded-xl p-8 shadow-lg">
                    <div class="bg-blue-100 w-16 h-16 rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Multi-Provider AI</h3>
                    <p class="text-gray-600">Akses berbagai provider AI terbaik seperti ChatGPT, DeepSeek, dan Gemini dalam satu platform.</p>
                </div>

                <!-- Feature 2 -->
                <div class="feature-card bg-white rounded-xl p-8 shadow-lg">
                    <div class="bg-green-100 w-16 h-16 rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Riwayat Chat</h3>
                    <p class="text-gray-600">Simpan dan akses kembali semua percakapan Anda dengan AI untuk referensi di masa depan.</p>
                </div>

                <!-- Feature 3 -->
                <div class="feature-card bg-white rounded-xl p-8 shadow-lg">
                    <div class="bg-purple-100 w-16 h-16 rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Upload File</h3>
                    <p class="text-gray-600">Upload dokumen, gambar, dan file multimedia untuk analisis dan diskusi dengan AI.</p>
                </div>

                <!-- Feature 4 -->
                <div class="feature-card bg-white rounded-xl p-8 shadow-lg">
                    <div class="bg-yellow-100 w-16 h-16 rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1721 9z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">API Key Management</h3>
                    <p class="text-gray-600">Kelola API key untuk berbagai provider AI dengan mudah dan aman dalam satu dashboard.</p>
                </div>

                <!-- Feature 5 -->
                <div class="feature-card bg-white rounded-xl p-8 shadow-lg">
                    <div class="bg-red-100 w-16 h-16 rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Model Preferences</h3>
                    <p class="text-gray-600">Atur preferensi model AI untuk setiap provider sesuai kebutuhan dan use case Anda.</p>
                </div>

                <!-- Feature 6 -->
                <div class="feature-card bg-white rounded-xl p-8 shadow-lg">
                    <div class="bg-indigo-100 w-16 h-16 rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-4">Keamanan Terjamin</h3>
                    <p class="text-gray-600">Data dan API key Anda tersimpan dengan enkripsi tingkat enterprise untuk keamanan maksimal.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Technology Section -->
    <section id="tech" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Teknologi Modern</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Dibangun dengan teknologi terdepan untuk performa dan keandalan maksimal
                </p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="bg-red-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10 text-red-600" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M23.642 5.43a.364.364 0 01.014.1v5.149c0 .135-.073.26-.189.326l-4.323 2.49v4.934a.378.378 0 01-.188.326L9.93 23.949a.316.316 0 01-.066.027c-.008.002-.016.008-.024.01a.348.348 0 01-.192 0c-.011-.002-.02-.008-.03-.012-.02-.008-.042-.014-.062-.025L.533 18.755a.376.376 0 01-.189-.326V2.974c0-.033.005-.066.014-.098.003-.012.01-.02.014-.032a.369.369 0 01.023-.058c.004-.013.015-.022.023-.033l.033-.045c.012-.01.025-.018.037-.027.014-.012.027-.024.041-.034H.53L5.043.05a.375.375 0 01.375 0L9.93 2.647h.002c.015.01.027.021.04.033.012.009.025.018.037.027.013.014.02.03.033.045.008.011.02.021.025.033.01.02.017.038.024.058.003.011.01.021.013.032.01.031.014.064.014.098v9.652l3.76-2.164V5.527c0-.033.004-.066.013-.098.003-.01.01-.02.013-.032a.487.487 0 01.024-.059c.007-.012.018-.02.025-.033.012-.015.021-.03.033-.043.012-.012.025-.02.037-.028.014-.011.026-.023.041-.032h.001l4.513-2.598a.375.375 0 01.375 0l4.513 2.598c.016.01.027.021.042.031.012.01.025.018.036.028.013.014.022.03.034.044.008.012.018.02.025.033.01.02.017.038.024.058.003.011.01.021.013.032.009.032.013.065.013.098zm-1.227 4.79l-1.679.967.652.378-.652.377 1.679.968zm-2.203-1.278l-1.828-1.055 2.49-1.433-.662-.383-2.49 1.433V4.081L12.04 6.846zm0 2.554l1.828 1.056 2.49 1.433.662-.383-2.49-1.433v-3.389l-6.682 3.85zm-8.64-.367l-1.679-.968.652-.377-.652-.378-1.679.967zm-2.204 1.278l-1.828 1.055-2.49 1.433.662.383 2.49-1.433v3.389l6.682-3.85zm0-2.554L7.54 6.846l-2.49-1.433-.662.383 2.49 1.433v3.389L0.196 13.468z"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-900">Laravel</h3>
                    <p class="text-sm text-gray-600">PHP Framework</p>
                </div>

                <div class="text-center">
                    <div class="bg-blue-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M1.5 0h21l-1.91 21.563L11.977 24l-8.565-2.438L1.5 0zm7.031 9.75l-.232-2.718 10.059.003.23-2.622L5.412 4.41l.698 8.01h9.126l-.326 3.426-2.91.804-2.955-.81-.188-2.11H6.248l.33 4.171L12 19.351l5.379-1.443.744-8.157H8.531z"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-900">Tailwind CSS</h3>
                    <p class="text-sm text-gray-600">UI Framework</p>
                </div>

                <div class="text-center">
                    <div class="bg-yellow-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10 text-yellow-600" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M0 0h24v24H0V0zm22.034 18.276c-.175-1.095-.888-2.015-3.003-2.873-.736-.345-1.554-.585-1.797-1.14-.091-.33-.105-.51-.046-.705.15-.646.915-.84 1.515-.66.39.12.75.42.976.9 1.034-.676 1.034-.676 1.755-1.125-.27-.42-.404-.601-.586-.78-.63-.705-1.469-1.065-2.834-1.034l-.705.089c-.676.165-1.32.525-1.71 1.005-1.14 1.291-.811 3.541.569 4.471 1.365 1.02 3.361 1.244 3.616 2.205.24 1.17-.87 1.545-1.966 1.41-.811-.18-1.26-.586-1.755-1.336l-1.83 1.051c.21.48.45.689.81 1.109 1.74 1.756 6.09 1.666 6.871-1.004.029-.09.24-.705.074-1.65l.046.067zm-8.983-7.245h-2.248c0 1.938-.009 3.864-.009 5.805 0 1.232.063 2.363-.138 2.711-.33.689-1.18.601-1.566.48-.396-.196-.597-.466-.83-.855-.063-.105-.11-.196-.127-.196l-1.825 1.125c.305.63.75 1.172 1.324 1.517.855.51 2.004.675 3.207.405.783-.226 1.458-.691 1.811-1.411.51-.93.402-2.07.397-3.346.012-2.054 0-4.109 0-6.179l.004-.056z"/>
                                    </svg>
                    </div>
                    <h3 class="font-semibold text-gray-900">JavaScript</h3>
                    <p class="text-sm text-gray-600">Interactive UI</p>
                </div>

                <div class="text-center">
                    <div class="bg-green-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M5.615 20.556L10.926 23.4c.776.416 1.738.416 2.516 0l5.311-2.844c.777-.416 1.257-1.252 1.257-2.192V5.636c0-.94-.48-1.776-1.257-2.192L13.442.6C12.665.184 11.703.184 10.926.6L5.615 3.444C4.838 3.86 4.358 4.696 4.358 5.636v12.728c0 .94.48 1.776 1.257 2.192z"/>
                                    </svg>
                    </div>
                    <h3 class="font-semibold text-gray-900">MySQL</h3>
                    <p class="text-sm text-gray-600">Database</p>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h2 class="text-4xl font-bold text-gray-900 mb-8">Tentang SUGAI</h2>
                <div class="max-w-4xl mx-auto">
                    <p class="text-lg text-gray-600 mb-6">
                        <span class="font-semibold">SUGAI (Suga AI)</span> adalah solusi terdepan untuk berinteraksi dengan berbagai model AI dalam satu tempat. 
                        Kami memahami bahwa setiap AI memiliki kekuatan unik, dan platform kami memungkinkan Anda 
                        memanfaatkan yang terbaik dari setiap provider.
                    </p>
                    <p class="text-lg text-gray-600 mb-8">
                        Dengan antarmuka yang intuitif dan fitur-fitur canggih, SUGAI membuat teknologi AI menjadi 
                        lebih mudah diakses dan digunakan oleh semua orang, dari pengembang hingga pengguna bisnis.
                    </p>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-12">
                        <div class="text-center">
                            <div class="text-3xl font-bold text-blue-600 mb-2">3+</div>
                            <div class="text-gray-600">AI Providers</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-blue-600 mb-2">∞</div>
                            <div class="text-gray-600">Chat Unlimited</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-blue-600 mb-2">24/7</div>
                            <div class="text-gray-600">Available</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Logo & Description -->
                <div class="md:col-span-2">
                    <div class="flex items-center mb-4">
                        <img src="{{ asset('images/logo_SUGAI.png') }}" alt="SUGAI Logo" class="h-10 w-10">
                        <span class="ml-3 text-xl font-bold">SUGAI</span>
                    </div>
                    <p class="text-gray-400 mb-4">
                        <span class="font-semibold">SUGAI (Suga AI)</span> - Platform terdepan untuk berinteraksi dengan berbagai AI dalam satu tempat. 
                        Mudah, aman, dan powerful.
                    </p>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">Quick Links</h3>
                    <ul class="space-y-2">
                        <li><a href="#features" class="text-gray-400 hover:text-white transition-colors">Fitur</a></li>
                        <li><a href="#tech" class="text-gray-400 hover:text-white transition-colors">Teknologi</a></li>
                        <li><a href="#about" class="text-gray-400 hover:text-white transition-colors">Tentang</a></li>
                        @auth
                            <li><a href="{{ url('/dashboard') }}" class="text-gray-400 hover:text-white transition-colors">Dashboard</a></li>
                        @else
                            <li><a href="{{ route('register') }}" class="text-gray-400 hover:text-white transition-colors">Daftar</a></li>
                        @endauth
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h3 class="text-lg font-semibold mb-4">AI Providers</h3>
                    <ul class="space-y-2">
                        <li class="text-gray-400">ChatGPT</li>
                        <li class="text-gray-400">DeepSeek</li>
                        <li class="text-gray-400">Google Gemini</li>
                        <li class="text-gray-400">Dan lainnya...</li>
                    </ul>
                </div>
            </div>

            <!-- Bottom Footer -->
            <div class="border-t border-gray-800 mt-12 pt-8 text-center">
                <p class="text-gray-400">
                    © {{ date('Y') }} SUGAI (Suga AI). Dikembangkan dengan ❤️ menggunakan Laravel.
                    <br>
                    <span class="text-sm">Tim Developer: Sugai Project</span>
                </p>
                </div>
        </div>
    </footer>

    <!-- JavaScript for Mobile Menu -->
    <script>
        function toggleMobileMenu() {
            const mobileMenu = document.getElementById('mobile-menu');
            mobileMenu.classList.toggle('hidden');
        }

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Close mobile menu when clicking on a link
        document.querySelectorAll('#mobile-menu a').forEach(link => {
            link.addEventListener('click', () => {
                document.getElementById('mobile-menu').classList.add('hidden');
            });
        });
    </script>
    </body>
</html>
