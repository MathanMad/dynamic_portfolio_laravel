<!DOCTYPE html>

<html class="light" lang="en">

<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1.0" name="viewport" />
  <title>Portfolio admin</title>
  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect" />
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
  <link
    href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&amp;family=Manrope:wght@600;700;800&amp;display=swap"
    rel="stylesheet" />
  <!-- Icons -->
  <link
    href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
    rel="stylesheet" />
  <link
    href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
    rel="stylesheet" />
  <!-- Tailwind -->
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
            "secondary-fixed-dim": "#b9c7df",
            "secondary": "#515f74",
            "inverse-surface": "#2d3133",
            "surface-bright": "#f7f9fb",
            "outline": "#74777f",
            "on-background": "#191c1e",
            "surface-tint": "#455f88",
            "on-secondary-fixed": "#0d1c2e",
            "surface-variant": "#e0e3e5",
            "inverse-on-surface": "#eff1f3",
            "secondary-fixed": "#d5e3fc",
            "primary": "#002045",
            "surface-container-highest": "#e0e3e5",
            "primary-container": "#1a365d",
            "on-primary-fixed-variant": "#2d476f",
            "on-error": "#ffffff",
            "on-surface-variant": "#43474e",
            "on-surface": "#191c1e",
            "on-primary-fixed": "#001b3c",
            "on-error-container": "#93000a",
            "on-primary-container": "#86a0cd",
            "surface-container-lowest": "#ffffff",
            "surface-container-low": "#f2f4f6",
            "on-tertiary-fixed": "#2b1700",
            "surface-dim": "#d8dadc",
            "on-secondary-container": "#57657a",
            "background": "#f7f9fb",
            "primary-fixed": "#d6e3ff",
            "outline-variant": "#c4c6cf",
            "tertiary-fixed": "#ffddba",
            "on-tertiary-container": "#c6955e",
            "on-primary": "#ffffff",
            "on-secondary": "#ffffff",
            "inverse-primary": "#adc7f7",
            "surface-container-high": "#e6e8ea",
            "surface": "#f7f9fb",
            "primary-fixed-dim": "#adc7f7",
            "surface-container": "#eceef0",
            "on-tertiary-fixed-variant": "#633f0f",
            "on-tertiary": "#ffffff",
            "tertiary-container": "#4f2e00",
            "tertiary": "#321b00",
            "tertiary-fixed-dim": "#f2bc82",
            "secondary-container": "#d5e3fc",
            "error-container": "#ffdad6",
            "error": "#ba1a1a",
            "on-secondary-fixed-variant": "#3a485b"
          },
          fontFamily: {
            "headline": ["Manrope"],
            "body": ["Inter"],
            "label": ["Inter"]
          },
          borderRadius: { "DEFAULT": "0.125rem", "lg": "0.25rem", "xl": "0.5rem", "full": "0.75rem" },
        },
      },
    }
  </script>
  <style>
    .material-symbols-outlined {
      font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
    }

    .bg-institutional-gradient {
      background: radial-gradient(circle at top left, #f7f9fb 0%, #eceef0 100%);
    }

    .glass-panel {
      backdrop-filter: blur(12px);
      background-color: rgba(255, 255, 255, 0.85);
    }

    .text-glow {
      text-shadow: 0 0 20px rgba(0, 32, 69, 0.1);
    }
  </style>
</head>

<body
  class="bg-background font-body text-on-background min-h-screen flex flex-col selection:bg-primary-container selection:text-on-primary-container">
  <!-- Background Pattern/Texture -->
  <div class="fixed inset-0 z-0 overflow-hidden pointer-events-none opacity-20">
    <svg class="absolute w-full h-full" height="100%" width="100%" xmlns="http://www.w3.org/2000/svg">
      <defs>
        <pattern height="60" id="grid" patternunits="userSpaceOnUse" width="60">
          <path d="M 60 0 L 0 0 0 60" fill="none" stroke="#002045" stroke-width="0.5"></path>
        </pattern>
      </defs>
      <rect fill="url(#grid)" height="100%" width="100%"></rect>
    </svg>
  </div>
  <!-- Main Auth Canvas -->
  <main class="relative z-10 flex-grow flex items-center justify-center px-6 py-10">
    <div class="w-full max-w-[440px] flex flex-col gap-10">
      <!-- Branding Header -->
      <div class="flex flex-col items-center text-center space-y-4">
        <div class="w-12 h-12 bg-primary flex items-center justify-center rounded-lg shadow-xl shadow-primary/10">
          <span class="material-symbols-outlined text-on-primary text-3xl"
            data-icon="account_balance">account_balance</span>
        </div>
        <div>
          <h2 class="font-headline text-xl font-extrabold tracking-tight text-primary uppercase">Portfolio admin panel login</h2>
        </div>
      </div>
      <!-- Auth Card -->
      <div
        class="surface-container-lowest glass-panel rounded-xl shadow-[0_20px_40px_rgba(25,28,30,0.06)] overflow-hidden">
        <div class="p-10 space-y-8">
          <!-- Login Form -->
          <form class="space-y-6" method="POST" action="{{ route('login.post') }}">
            @csrf
            <!-- Email Input -->
            <div class="space-y-2">
              <div class="flex items-center gap-1">
                <span class="material-symbols-outlined text-[14px] text-on-surface-variant" data-icon="mail">mail</span>
                <label class="font-label text-xs font-semibold tracking-wider text-on-surface-variant uppercase"
                  for="email">Email Address</label>
              </div>
              <div class="relative">
                <input
                  class="w-full bg-surface-container-low border-b-2 px-3 border-outline-variant focus:border-primary focus:ring-0 transition-all duration-200 px-0 py-3 text-on-surface font-medium placeholder:text-outline-variant/60 outline-none"
                  id="email" name="email" placeholder="architect@sovereign.ledger" type="email" />
              </div>
            </div>
            <!-- Password Input -->
            <div class="space-y-2">
              <div class="flex justify-between items-end">
                <div class="flex items-center gap-1">
                  <span class="material-symbols-outlined text-[14px] text-on-surface-variant"
                    data-icon="lock">lock</span>
                  <label class="font-label text-xs font-semibold tracking-wider text-on-surface-variant uppercase"
                    for="password">Secure Password</label>
                </div>
              </div>
              <div class="relative">
                <input
                  class="w-full bg-surface-container-low px-3 border-b-2 border-outline-variant focus:border-primary focus:ring-0 transition-all duration-200 px-0 py-3 text-on-surface font-medium placeholder:text-outline-variant/60 outline-none"
                  id="password" name="password" placeholder="••••••••••••" type="password" />
              </div>
            </div>
            <!-- Security PIN Input -->
            <div class="space-y-2">
              <div class="flex justify-between items-end">
                <div class="flex items-center gap-1">
                  <span class="material-symbols-outlined text-[14px] text-on-surface-variant" data-icon="pin">pin</span>
                  <label class="font-label text-xs font-semibold tracking-wider text-on-surface-variant uppercase"
                    for="pin">Security PIN</label>
                </div>
              </div>
              <div class="relative">
                <input
                  class="w-full bg-surface-container-low px-3 border-b-2 border-outline-variant focus:border-primary focus:ring-0 transition-all duration-200 px-0 py-3 text-on-surface font-medium placeholder:text-outline-variant/60 outline-none"
                  id="pin" maxlength="4" name="pin" placeholder="••••" type="password" />
              </div>
            </div>
            <!-- Remember Device -->
            <div class="flex items-center space-x-3 group cursor-pointer pt-2">
              <input
                class="w-4 h-4 rounded-sm border-outline-variant text-primary focus:ring-primary focus:ring-offset-0 transition-all"
                id="remember" type="checkbox" />
              <label
                class="text-sm font-medium text-on-surface-variant cursor-pointer group-hover:text-on-surface transition-colors"
                for="remember">Remember Device</label>
            </div>
            <!-- Error Message -->
            @if(session('error'))
                <p style="color:red;">{{ session('error') }}</p>
            @endif
            <!-- CTA -->
            <div class="pt-4">
              <button
                class="w-full py-4 bg-gradient-to-br from-primary to-primary-container text-on-primary font-label text-sm font-bold tracking-widest uppercase rounded-lg shadow-lg shadow-primary/20 hover:scale-[0.98] transition-all duration-200 flex items-center justify-center gap-3"
                type="submit">
                Authorize Access
                <span class="material-symbols-outlined text-lg" data-icon="lock">lock</span>
              </button>
            </div>
          </form>
        </div>
    </div>
  </main>
</body>

</html>

</html>