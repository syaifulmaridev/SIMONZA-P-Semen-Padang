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
    <script src="//unpkg.com/alpinejs" defer></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
  <div
    x-data="chatbotWidget()"
    class="fixed bottom-6 right-6 z-50"
>
    <button
        @click="toggleChat()"
        class="w-16 h-16 rounded-full
               bg-gradient-to-br from-emerald-500 to-emerald-700
               hover:scale-110
               transition-all duration-300
               shadow-2xl shadow-emerald-700/30
               flex items-center justify-center
               text-white text-2xl"
    >
        <i class="fa-solid fa-comments"></i>
    </button>

    <div
        x-show="openChat"
        x-transition
        @click.outside="openChat = false"
        class="absolute bottom-20 right-0
               w-[360px] h-[500px]
               bg-white rounded-3xl
               shadow-2xl border border-slate-200
               overflow-hidden flex flex-col"
        style="display: none;"
    >
        <div class="bg-gradient-to-r from-[#1f4a44] to-[#17423c] text-white p-5">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-lg">UPZ Assistant</h3>
                    <p class="text-sm text-white/70">
                        Siap membantu informasi pembinaan
                    </p>
                </div>

                <button
                    @click="openChat = false"
                    class="text-white/70 hover:text-white"
                >
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>
        </div>

        <div
            x-ref="chatBody"
            class="flex-1 overflow-y-auto p-5 space-y-4 bg-slate-50"
        >
            <template x-for="(message, index) in messages" :key="index">
                <div
                    class="flex gap-3"
                    :class="message.type === 'user' ? 'justify-end' : 'justify-start'"
                >
                    <template x-if="message.type === 'bot'">
                        <div
                            class="w-10 h-10 rounded-full
                                   bg-emerald-600 text-white
                                   flex items-center justify-center
                                   flex-shrink-0"
                        >
                            <i class="fa-solid fa-robot"></i>
                        </div>
                    </template>

                    <div
                        class="p-4 rounded-2xl shadow-sm max-w-[240px] text-sm whitespace-pre-line"
                        :class="message.type === 'user'
                            ? 'bg-emerald-600 text-white'
                            : 'bg-white text-slate-700'"
                        x-text="message.text"
                    ></div>
                </div>
            </template>

            <div x-show="loading" class="flex items-start gap-3">
                <div
                    class="w-10 h-10 rounded-full
                           bg-emerald-600 text-white
                           flex items-center justify-center"
                >
                    <i class="fa-solid fa-robot"></i>
                </div>

                <div class="bg-white p-4 rounded-2xl shadow-sm">
                    <span class="text-sm text-slate-500">
                        Sedang mengetik...
                    </span>
                </div>
            </div>
        </div>

        <form @submit.prevent="sendMessage()" class="flex items-center gap-2 p-4 bg-white border-t border-slate-100">
            <input
                type="text"
                x-model="inputMessage"
                placeholder="Tulis pesan..."
                class="flex-1 border border-slate-200
                       rounded-xl px-4 py-3 text-sm
                       focus:outline-none focus:ring-2
                       focus:ring-emerald-500"
            >

            <button
                type="submit"
                :disabled="loading || !inputMessage.trim()"
                class="w-12 h-12 rounded-xl
                       bg-emerald-600 hover:bg-emerald-700
                       disabled:opacity-50
                       text-white transition flex items-center justify-center"
            >
                <i class="fa-solid fa-paper-plane"></i>
            </button>
        </form>
    </div>
</div>

<script>
function chatbotWidget() {
    return {
        openChat: false,
        loading: false,
        inputMessage: '',
        // PERBAIKAN: Menambahkan inisialisasi array pesan agar tidak error
        messages: [
            {
                type: 'bot',
                text: 'Halo! Ada yang bisa saya bantu mengenai informasi pembinaan?'
            }
        ],

        toggleChat() {
            this.openChat = !this.openChat;

            this.$nextTick(() => {
                this.scrollToBottom();
            });
        },

        sendQuick(text) {
            this.inputMessage = text;
            this.sendMessage();
        },

        async sendMessage() {
            const message = this.inputMessage.trim();

            if (!message || this.loading) return;

            // Tampilkan pesan user
            this.messages.push({
                type: 'user',
                text: message
            });

            this.inputMessage = '';
            this.loading = true;

            this.scrollToBottom();

            try {
                const response = await fetch("{{ route('admin.chatbot.send') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        message: message
                    })
                });

                if (!response.ok) {
                    throw new Error('Gagal menghubungi server.');
                }

                const data = await response.json();
                console.log(data);

                if (data.url) {
                    window.open(data.url, '_blank');
                } else {
                    this.messages.push({
                        type: 'bot',
                        text: data.reply || data.message || 'Tidak ada respon'
                    });
                }

            } catch (error) {
                console.error(error);
                this.messages.push({
                    type: 'bot',
                    text: 'Maaf, terjadi kesalahan pada sistem. Silakan coba lagi nanti.'
                });
            } finally {
                this.loading = false;
                this.scrollToBottom();
            }
        },

        scrollToBottom() {
            this.$nextTick(() => {
                if (this.$refs.chatBody) {
                    this.$refs.chatBody.scrollTop = this.$refs.chatBody.scrollHeight;
                }
            });
        }
    }
}
</script>
</head>

<body x-data="{ sidebarOpen: false }" class="bg-gray-100 overflow-hidden">

<div class="flex h-screen">

    <!-- ================= SIDEBAR ================= -->
    <aside 
        class="fixed md:relative inset-y-0 left-0
               w-72
               bg-gradient-to-b from-[#1f4a44] to-[#17423c]
               text-white shadow-xl flex flex-col
               transform -translate-x-full md:translate-x-0
               transition-transform duration-300 ease-in-out
               z-50"
        :class="sidebarOpen ? 'translate-x-0' : ''">

        @include('layouts.sidebar')

    </aside>

    <!-- ================= OVERLAY (MOBILE) ================= -->
    <div 
        x-show="sidebarOpen"
        x-transition.opacity
        @click="sidebarOpen = false"
        class="fixed inset-0 bg-black/40 z-40 md:hidden">
    </div>

    <!-- ================= RIGHT SIDE ================= -->
    <div class="flex-1 flex flex-col overflow-hidden relative">

        <!-- ================= HEADER ================= -->
        <header 
            x-data="{ scrolled: false }"
            x-init="
                const main = document.getElementById('main-content');
                main.addEventListener('scroll', () => {
                    scrolled = main.scrollTop > 10;
                });
            "
            :class="scrolled 
                ? 'bg-[#1f4a44]/60 backdrop-blur-xl shadow-lg' 
                : 'bg-[#1f4a44]'"
            class="absolute top-0 left-0 right-0 z-50 text-white transition-all duration-300">

            <div class="h-[88px] flex items-center justify-between px-8">

                <!-- HAMBURGER -->
                <button 
                    @click="sidebarOpen = true"
                    class="md:hidden text-2xl text-white">
                    <i class="fa-solid fa-bars"></i>
                </button>

                <div class="hidden md:block"></div>

                <!-- PROFILE -->
                <div x-data="{ open: false }" class="relative">


                        @php
    $nama = Auth::user()->name ?? 'Admin';
@endphp

<div class="flex items-center gap-3 bg-white/10 px-5 py-2 rounded-xl">

    <div class="w-9 h-9 bg-white text-[#1f4a44] rounded-full flex items-center justify-center font-bold">
        {{ strtoupper(substr($nama, 0, 1)) }}
    </div>

    <span class="text-sm font-medium">
        {{ $nama }}
    </span>

</div>

                        
                    </button>

                </div>

            </div>

            <div class="h-[4px] bg-yellow-400"></div>
        </header>

        <!-- ================= CONTENT ================= -->
        <main 
            id="main-content"
            class="flex-1 overflow-y-auto pt-[100px] p-10">

            @yield('content')

        </main>

    </div>

</div>

<script src="//unpkg.com/alpinejs" defer></script>

</body>
</html>