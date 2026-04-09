<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>B-erl Helpdesk Center</title>

    <linkpreconnect href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <meta name="csrf-token" content="{{ csrf_token() }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased">

    <div class="bg-blue-700 pb-32"> <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <div class="flex items-center gap-2">
                    <div class="bg-white p-1 rounded">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                        </svg>
                    </div>
                    <span class="text-white font-bold text-xl tracking-wide">B-ERL | Helpdesk</span>
                </div>

                <div class="flex gap-4">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="text-white font-semibold hover:text-blue-200 transition">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="text-white font-semibold hover:text-blue-200 transition">Log in</a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="bg-blue-5000 hover:bg-blue-600 text-white px-4 py-2 rounded-full font-semibold transition shadow-lg">Register</a>
                            @endif
                        @endauth
                    @endif
                </div>
            </div>
        </nav>

        <div class="max-w-4xl mx-auto text-center mt-12 px-4">
            <h1 class="text-3xl md:text-5xl font-bold text-white mb-6">
                Ada kendala IT? Kami siap bantu.
            </h1>
            
            <div class="relative max-w-2xl mx-auto">
                <input type="text" placeholder="Cari masalah (contoh: printer macet, wifi error)..." 
                    class="w-full py-4 pl-12 pr-4 rounded-full shadow-xl focus:outline-none focus:ring-4 focus:ring-blue-400 text-gray-700 placeholder-gray-400">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>
            <p class="text-blue-200 mt-4 text-sm md:text-base">Cari solusi cepat atau ajukan tiket jika masalah berlanjut.</p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-24 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            
            <a href="{{ route('tickets.create') }}" class="bg-white p-8 rounded-xl shadow-lg hover:shadow-2xl hover:-translate-y-1 transition duration-300 flex flex-col items-center text-center group">
                <div class="bg-blue-100 p-4 rounded-full mb-4 group-hover:bg-blue-600 transition duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-600 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                </div>
                <h3 class="font-bold text-lg text-gray-800 mb-2">Buat Tiket Baru</h3>
                <p class="text-sm text-gray-500">Laporkan kendala perangkat atau jaringan Anda di sini.</p>
            </a>

            <a href="{{ route('dashboard') }}" class="bg-white p-8 rounded-xl shadow-lg hover:shadow-2xl hover:-translate-y-1 transition duration-300 flex flex-col items-center text-center group">
                <div class="bg-green-100 p-4 rounded-full mb-4 group-hover:bg-green-600 transition duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-green-600 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="font-bold text-lg text-gray-800 mb-2">Cek Status Tiket</h3>
                <p class="text-sm text-gray-500">Pantau progres perbaikan laporan yang sudah Anda kirim.</p>
            </a>

            <a href="#" class="bg-white p-8 rounded-xl shadow-lg hover:shadow-2xl hover:-translate-y-1 transition duration-300 flex flex-col items-center text-center group">
                <div class="bg-purple-100 p-4 rounded-full mb-4 group-hover:bg-purple-600 transition duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-purple-600 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <h3 class="font-bold text-lg text-gray-800 mb-2">Panduan & FAQ</h3>
                <p class="text-sm text-gray-500">Cara memperbaiki masalah ringan secara mandiri.</p>
            </a>

            <a href="#" class="bg-white p-8 rounded-xl shadow-lg hover:shadow-2xl hover:-translate-y-1 transition duration-300 flex flex-col items-center text-center group">
                <div class="bg-orange-100 p-4 rounded-full mb-4 group-hover:bg-orange-600 transition duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-orange-600 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                </div>
                <h3 class="font-bold text-lg text-gray-800 mb-2">Kontak Darurat</h3>
                <p class="text-sm text-gray-500">Hubungi tim IT langsung jika sistem down total.</p>
            </a>

        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <h2 class="text-2xl font-bold text-gray-800 mb-8">Masalah yang Sering Terjadi</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-4">
            <div class="flex flex-col space-y-3">
                <a href="#" class="flex items-center text-gray-600 hover:text-blue-600 transition group">
                    <span class="bg-gray-100 p-2 rounded mr-3 group-hover:bg-blue-100">📄</span>
                    <span>Cara mengatasi Printer error "Paper Jam"</span>
                </a>
                <a href="#" class="flex items-center text-gray-600 hover:text-blue-600 transition group">
                    <span class="bg-gray-100 p-2 rounded mr-3 group-hover:bg-blue-100">📄</span>
                    <span>WiFi tersambung tapi "No Internet"</span>
                </a>
                <a href="#" class="flex items-center text-gray-600 hover:text-blue-600 transition group">
                    <span class="bg-gray-100 p-2 rounded mr-3 group-hover:bg-blue-100">📄</span>
                    <span>Lupa password login komputer</span>
                </a>
            </div>

            <div class="flex flex-col space-y-3">
                <a href="#" class="flex items-center text-gray-600 hover:text-blue-600 transition group">
                    <span class="bg-gray-100 p-2 rounded mr-3 group-hover:bg-blue-100">📄</span>
                    <span>Monitor tidak menyala (No Signal)</span>
                </a>
                <a href="#" class="flex items-center text-gray-600 hover:text-blue-600 transition group">
                    <span class="bg-gray-100 p-2 rounded mr-3 group-hover:bg-blue-100">📄</span>
                    <span>Permintaan instalasi software baru</span>
                </a>
                <a href="#" class="flex items-center text-gray-600 hover:text-blue-600 transition group">
                    <span class="bg-gray-100 p-2 rounded mr-3 group-hover:bg-blue-100">📄</span>
                    <span>Cara akses file server dari luar kantor</span>
                </a>
            </div>
        </div>
    </div>

    <div class="bg-gray-100 py-16 border-t border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-xl font-bold text-gray-800 mb-8">Informasi Lainnya</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-teal-400 rounded-xl p-6 text-white shadow-lg relative overflow-hidden group cursor-pointer hover:bg-teal-500 transition">
                    <div class="relative z-10">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mb-4 bg-white/20 p-1 rounded" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <h3 class="font-bold text-lg">System Status</h3>
                        <p class="text-teal-100 text-sm mt-1">Cek status server & jaringan kantor secara realtime.</p>
                    </div>
                </div>

                <div class="bg-yellow-400 rounded-xl p-6 text-white shadow-lg relative overflow-hidden group cursor-pointer hover:bg-yellow-500 transition">
                    <div class="relative z-10">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mb-4 bg-white/20 p-1 rounded" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                        <h3 class="font-bold text-lg">Fitur Baru</h3>
                        <p class="text-yellow-100 text-sm mt-1">Update sistem Helpdesk versi 2.0 (Feb 2026).</p>
                    </div>
                </div>

                <div class="bg-indigo-500 rounded-xl p-6 text-white shadow-lg relative overflow-hidden group cursor-pointer hover:bg-indigo-600 transition">
                    <div class="relative z-10">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mb-4 bg-white/20 p-1 rounded" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                        </svg>
                        <h3 class="font-bold text-lg">Untuk Developer</h3>
                        <p class="text-indigo-200 text-sm mt-1">Dokumentasi API untuk integrasi sistem.</p>
                    </div>
                </div>
            </div>

            <div class="mt-16 border-t border-gray-300 pt-8 flex flex-col md:flex-row justify-between items-center text-sm text-gray-500">
                <p>&copy; 2026 B-erl Cosmetics Helpdesk. All rights reserved.</p>
                <div class="flex space-x-6 mt-4 md:mt-0">
                    <a href="#" class="hover:text-blue-600">Privacy Policy</a>
                    <a href="#" class="hover:text-blue-600">Terms of Service</a>
                </div>
            </div>
        </div>
    </div>

    <div x-data="{
        open: false,
        message: '',
        isLoading: false,
        chats: [
            { sender: 'bot', text: 'Halo! Saya Asisten IT B-Erl. Ada kendala jaringan, printer, atau sistem yang bisa dibantu?' }
        ],
        sendMessage() {
            if(this.message.trim() === '') return;
            
            // Masukin chat user ke layar
            this.chats.push({ sender: 'user', text: this.message });
            let tempMsg = this.message;
            this.message = '';
            this.isLoading = true;
            this.scrollToBottom();

            // Tembak ke Controller Laravel yang udah kita bikin
            fetch('/chatbot/send', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=\'csrf-token\']').getAttribute('content')
                },
                body: JSON.stringify({ message: tempMsg })
            })
            .then(res => res.json())
            .then(data => {
                this.chats.push({ sender: 'bot', text: data.reply });
                this.isLoading = false;
                this.scrollToBottom();
            })
            .catch(err => {
                this.chats.push({ sender: 'bot', text: 'Waduh, koneksi ke server IT lagi gangguan nih!' });
                this.isLoading = false;
                this.scrollToBottom();
            });
        },
        scrollToBottom() {
            this.$nextTick(() => { 
                if(this.$refs.chatbox) {
                    this.$refs.chatbox.scrollTop = this.$refs.chatbox.scrollHeight; 
                }
            });
        }
    }" 
    class="fixed bottom-0 right-4 sm:right-8 z-50 font-sans w-80">

    <div x-show="!open" x-transition class="bg-white text-gray-700 p-3 rounded-lg shadow-lg border border-gray-200 mb-3 text-sm relative">
        <p class="font-bold text-gray-800">Tanya IT Support!</p>
        <p>Bantuan cepat seputar error IT.</p>
        <div class="absolute -bottom-2 right-6 w-4 h-4 bg-white border-b border-r border-gray-200 transform rotate-45"></div>
    </div>

    <div x-show="open" x-transition.opacity class="bg-slate-50 shadow-2xl rounded-t-xl border border-blue-600 flex flex-col h-[400px] w-full relative">
        
        <div class="bg-[#1d4ed8] text-white p-3 rounded-t-xl flex justify-between items-center shadow-md">
            <div class="flex items-center gap-2">
                <div class="bg-white rounded-full p-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <span class="font-bold tracking-wide">IT Assistant</span>
            </div>
            <button @click="open = false" class="hover:bg-blue-600 p-1 rounded transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                </svg>
            </button>
        </div>

        <div x-ref="chatbox" class="flex-1 p-4 overflow-y-auto flex flex-col gap-3">
            <template x-for="(chat, index) in chats" :key="index">
                <div :class="chat.sender === 'user' ? 'self-end' : 'self-start'" class="max-w-[85%]">
                    <div :class="chat.sender === 'user' ? 'bg-[#1d4ed8] text-white rounded-l-xl rounded-tr-xl' : 'bg-white text-gray-700 rounded-r-xl rounded-tl-xl border border-gray-200'" class="p-3 shadow-sm text-sm">
                        <p x-text="chat.text"></p>
                    </div>
                </div>
            </template>
            
            <div x-show="isLoading" class="self-start bg-white text-gray-500 rounded-r-xl rounded-tl-xl border border-gray-200 p-3 shadow-sm text-sm flex gap-1 items-center">
                <span class="w-2 h-2 bg-gray-400 rounded-full animate-bounce"></span>
                <span class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.2s"></span>
                <span class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.4s"></span>
            </div>
        </div>

        <div class="bg-white p-3 border-t border-gray-200 flex items-center gap-2">
            <input @keyup.enter="sendMessage()" x-model="message" type="text" placeholder="Tanya sesuatu..." class="flex-1 bg-slate-100 border-none rounded-full px-4 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
            <button @click="sendMessage()" :disabled="isLoading" class="bg-[#1d4ed8] text-white p-2 rounded-full hover:bg-blue-800 transition disabled:opacity-50">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z" />
                </svg>
            </button>
        </div>
    </div>

    <div x-show="!open" @click="open = true" class="bg-[#1d4ed8] hover:bg-blue-800 text-white p-3 rounded-t-xl cursor-pointer flex items-center gap-3 shadow-xl transition-all h-12">
        <div class="bg-white rounded-full p-0.5">
             <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
            </svg>
        </div>
        <span class="font-bold">IT Virtual Assistant</span>
    </div>

</div>

</body>
</html>