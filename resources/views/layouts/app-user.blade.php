<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>

    @vite(['resources/css/app.css','resources/js/app.js'])

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        /* Hilangkan sidebar sebelum Alpine aktif */
        [x-cloak] {
            display: none !important;
        }
    </style>
</head>
<!-- ================= CHATBOT FLOATING LEVEL 1 ================= -->
<div x-data="{ openChat: false }"
     class="fixed bottom-6 right-6 z-50">

    <!-- BUTTON -->
    <button
        @click="openChat = !openChat"
        class="w-16 h-16 rounded-full
               bg-gradient-to-br from-emerald-500 to-emerald-700
               hover:scale-110
               transition-all duration-300
               shadow-2xl shadow-emerald-700/30
               flex items-center justify-center
               text-white text-2xl">

        <i class="fa-solid fa-comments"></i>

    </button>

    <!-- CHAT PANEL -->
    <div x-show="openChat"
         x-transition
         @click.outside="openChat = false"
         class="absolute bottom-20 right-0
                w-[360px] h-[550px]
                bg-white rounded-3xl
                shadow-2xl border border-slate-200
                overflow-hidden flex flex-col">

        <!-- HEADER -->
        <div class="bg-gradient-to-r from-[#1f4a44] to-[#17423c]
                    text-white p-5">

            <div class="flex items-center justify-between">

                <div>
                    <h3 class="font-bold text-lg">
                        UPZ Assistant
                    </h3>

                    <p class="text-sm text-white/70">
                        Siap membantu informasi pembinaan
                    </p>
                </div>

                <button @click="openChat = false"
                        class="text-white/70 hover:text-white">

                    <i class="fa-solid fa-xmark text-xl"></i>

                </button>

            </div>

        </div>

        <!-- CHAT BODY -->
        <div id="chatBody"
             class="flex-1 overflow-y-auto p-5 space-y-4 bg-slate-50">

            <!-- BOT MESSAGE -->
            <div class="flex items-start gap-3">

                <div class="w-10 h-10 rounded-full
                            bg-emerald-600 text-white
                            flex items-center justify-center shadow">

                    <i class="fa-solid fa-robot"></i>

                </div>

                <div class="bg-white px-4 py-3 rounded-2xl
                            shadow-sm border border-slate-100
                            max-w-[240px]">

                    <p class="text-sm text-slate-700 leading-relaxed">
                        Assalamu’alaikum 👋
                        Ada yang ingin Anda tanyakan mengenai
                        pembinaan atau setoran hafalan?
                    </p>

                    <p class="text-[10px] text-slate-400 mt-2">
                        {{ now()->format('H:i') }}
                    </p>

                </div>

            </div>

        </div>

        <!-- QUICK ACTION -->
        <div class="p-4 border-t border-slate-100 bg-white">

            <div class="grid grid-cols-2 gap-2 mb-3">

                <button class="quick-btn text-xs bg-slate-100 hover:bg-emerald-50
                               px-3 py-2 rounded-xl transition">
                    Status Saya
                </button>

                <button class="quick-btn text-xs bg-slate-100 hover:bg-emerald-50
                               px-3 py-2 rounded-xl transition">
                    Pembimbing
                </button>

                <button class="quick-btn text-xs bg-slate-100 hover:bg-emerald-50
                               px-3 py-2 rounded-xl transition">
                    Hafalan
                </button>

                <button class="quick-btn text-xs bg-slate-100 hover:bg-emerald-50
                               px-3 py-2 rounded-xl transition">
                    Jadwal
                </button>

            </div>

            <!-- INPUT -->
            <div class="flex items-center gap-2">

                <input type="text"
                       id="chatInput"
                       placeholder="Tulis pesan..."
                       class="flex-1 border border-slate-200
                              rounded-xl px-4 py-3 text-sm
                              focus:outline-none focus:ring-2
                              focus:ring-emerald-500">

                <button
                    id="sendBtn"
                    class="w-12 h-12 rounded-xl
                           bg-emerald-600 hover:bg-emerald-700
                           text-white transition">

                    <i class="fa-solid fa-paper-plane"></i>

                </button>

            </div>

        </div>

    </div>

</div>

<!-- ================= CHATBOT SCRIPT ================= -->
<script>
document.addEventListener("DOMContentLoaded", function () {

    const input = document.getElementById('chatInput');
    const button = document.getElementById('sendBtn');
    const chatBody = document.getElementById('chatBody');
    const quickButtons = document.querySelectorAll('.quick-btn');

    // load history
    chatBody.innerHTML = localStorage.getItem('chat_history') || chatBody.innerHTML;

    async function sendMessage(customMessage = null) {

        let message = customMessage || input.value.trim();

        if (!message) return;

        const time = new Date().toLocaleTimeString([], {
            hour: '2-digit',
            minute: '2-digit'
        });

        // USER MESSAGE
        chatBody.innerHTML += `
            <div class="flex justify-end">
                <div class="bg-emerald-600 text-white
                            px-4 py-3 rounded-2xl
                            shadow-md max-w-[240px]">

                    <p class="text-sm">${message}</p>

                    <p class="text-[10px] text-emerald-100 mt-2">
                        ${time}
                    </p>

                </div>
            </div>
        `;

        input.value = "";

        // AUTO SCROLL
        chatBody.scrollTop = chatBody.scrollHeight;

        // TYPING
        chatBody.innerHTML += `
            <div id="typing" class="flex items-start gap-3">

                <div class="w-10 h-10 rounded-full
                            bg-emerald-600 text-white
                            flex items-center justify-center">

                    <i class="fa-solid fa-robot"></i>

                </div>

                <div class="bg-white px-4 py-3 rounded-2xl shadow-sm">
                    <p class="text-sm text-slate-500 animate-pulse">
                        Sedang mengetik...
                    </p>
                </div>

            </div>
        `;

        chatBody.scrollTop = chatBody.scrollHeight;

        try {

            let response = await fetch('/user/chatbot', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    message: message
                })
            });

            let data = await response.json();

            // HAPUS TYPING
            document.getElementById('typing')?.remove();

            // BOT MESSAGE
            chatBody.innerHTML += `
                <div class="flex items-start gap-3">

                    <div class="w-10 h-10 rounded-full
                                bg-emerald-600 text-white
                                flex items-center justify-center shadow">

                        <i class="fa-solid fa-robot"></i>

                    </div>

                    <div class="bg-white px-4 py-3 rounded-2xl
                                shadow-sm border border-slate-100
                                max-w-[240px]">

                        <p class="text-sm text-slate-700 leading-relaxed">
                            ${data.reply}
                        </p>

                        <p class="text-[10px] text-slate-400 mt-2">
                            ${time}
                        </p>

                    </div>

                </div>
            `;

            // SAVE HISTORY
            localStorage.setItem('chat_history', chatBody.innerHTML);

            // AUTO SCROLL
            chatBody.scrollTop = chatBody.scrollHeight;

        } catch (error) {

            document.getElementById('typing')?.remove();

            chatBody.innerHTML += `
                <div class="text-red-500 text-sm">
                    Gagal terhubung ke server 😢
                </div>
            `;

            console.error(error);
        }
    }

    // BUTTON SEND
    button.addEventListener('click', () => sendMessage());

    // ENTER SEND
    input.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            sendMessage();
        }
    });

    // QUICK BUTTON
    quickButtons.forEach(btn => {

        btn.addEventListener('click', function () {

            let text = this.innerText.trim().toLowerCase();

            sendMessage(text);

        });

    });

});
</script>

<body x-data="{ sidebarOpen: false }" class="bg-gray-100">

<div class="min-h-screen">

    <!-- ================= SIDEBAR ================= -->
    <aside
        x-cloak
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        class="fixed top-0 left-0 h-screen w-72
               bg-gradient-to-b from-[#1f4a44] to-[#17423c]
               text-white shadow-xl flex flex-col
               transition-transform duration-300 ease-in-out
               md:translate-x-0
               z-50 overflow-y-auto">

        @include('layouts.sidebar-user')

    </aside>

    <!-- ================= OVERLAY MOBILE ================= -->
    <div
        x-show="sidebarOpen"
        x-transition.opacity
        @click="sidebarOpen = false"
        class="fixed inset-0 bg-black/40 z-40 md:hidden">
    </div>

    <!-- ================= RIGHT SIDE ================= -->
    <div class="md:ml-72 min-h-screen flex flex-col">

        <!-- ================= HEADER ================= -->
        <header
            x-data="{ scrolled: false }"
            x-init="
                window.addEventListener('scroll', () => {
                    scrolled = window.scrollY > 10;
                });
            "
            :class="scrolled
                ? 'bg-[#1f4a44]/70 backdrop-blur-xl shadow-lg'
                : 'bg-[#1f4a44]'"
            class="fixed top-0 left-0 md:left-72 right-0 z-40
                   text-white transition-all duration-300">

            <div class="h-[88px] flex items-center justify-between px-4 md:px-8">

                <!-- HAMBURGER -->
                <button
                    @click="sidebarOpen = true"
                    class="md:hidden text-2xl text-white">

                    <i class="fa-solid fa-bars"></i>

                </button>

                <div class="hidden md:block"></div>

                <!-- PROFILE -->
                <div x-data="{ open: false }" class="relative">

                    <button
                        @click="open = !open"
                        class="flex items-center gap-3 bg-white/10 px-5 py-2 rounded-xl hover:bg-white/20 transition">

                        @php
                            $nama = Auth::user()->name ?? 'User';
                        @endphp

                        <!-- AVATAR -->
                        <div class="w-9 h-9 bg-white text-[#1f4a44]
                                    rounded-full flex items-center
                                    justify-center font-bold">

                            {{ strtoupper(substr($nama, 0, 1)) }}

                        </div>

                        <!-- NAMA -->
                        <span class="text-sm font-medium">
                            {{ $nama }}
                        </span>

                    </button>

                </div>

            </div>

            <!-- GARIS BAWAH -->
            <div class="h-[4px] bg-yellow-400"></div>

        </header>

        <!-- ================= CONTENT ================= -->
        <main class="flex-1 pt-[110px] p-4 md:p-10">

            @yield('content')

        </main>

    </div>

</div>

</body>
</html>