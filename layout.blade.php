<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RFV Gasoline Station</title>

    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @endif

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">

   
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>
<body data-server-ts="{{ now()->timestamp }}">
    <a href="#main-content" class="skip-link">Skip to main content</a>

    <div x-data="{ sidebarOpen:false }" class="min-h-screen flex">

        {{-- Sidebar for authenticated users --}}
        @auth
            <div class="hidden md:block">
                @include('components.sidebar')
            </div>

            
            <div x-show="sidebarOpen" class="md:hidden fixed inset-0 z-40 bg-black bg-opacity-50" @click="sidebarOpen=false" aria-hidden="true"></div>

            <div x-show="sidebarOpen" 
                 class="md:hidden fixed z-50 left-0 top-0 bottom-0 w-64 bg-emerald-900 text-white shadow-lg p-4"
                 @keydown.escape.window="sidebarOpen=false"
                 x-trap.noscroll="sidebarOpen">
                @include('components.sidebar')
            </div>
        @endauth

        <div class="flex-1 flex flex-col">
           
                <header class="bg-emerald-800 text-white shadow-md flex items-center justify-between px-4 py-2">
                    <div class="flex items-center space-x-4">
                        <button @click="sidebarOpen = !sidebarOpen" class="md:hidden p-2 rounded-md hover:bg-emerald-700 transition">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path :class="{'hidden': sidebarOpen, 'inline-flex': !sidebarOpen}" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                                <path :class="{'hidden': !sidebarOpen, 'inline-flex': sidebarOpen}" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>

                        <span class="font-bold text-lg">RFV Gasoline</span>
                    </div>

                    {{-- User info removed per request --}}
                </header>

            {{-- Main content --}}
            <main id="main-content" class="flex-1 p-6" tabindex="-1">
                @yield('content')
            </main>
        </div>
    </div>

    {{-- JS --}}
    @if (!file_exists(public_path('build/manifest.json')))
        <script src="{{ asset('js/script.js') }}"></script>
    @endif

    {{-- Clock script --}}
    <script>
      (function(){
        const body = document.body;
        const tsAttr = body.getAttribute('data-server-ts');
        const ts = tsAttr ? parseInt(tsAttr,10) * 1000 : null;
        const el = document.getElementById('rfv-clock');
        if(!ts || !el) return;
        let now = ts;
        function pad(n){return n.toString().padStart(2,'0')}
        function update(){
          const d = new Date(now);
          el.textContent = `${pad(d.getHours())}:${pad(d.getMinutes())}:${pad(d.getSeconds())}`;
          now += 1000;
        }
        update();
        setInterval(update,1000);
      })();
    </script>
</body>
</html>