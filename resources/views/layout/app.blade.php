<!DOCTYPE html>
<html class="dark" lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SKENA-MART | @yield('title', 'Cyber-Pasar Thrifting')</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=Hanken+Grotesk:wght@400;600&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
<style>
@keyframes grain {
    0%, 100% { transform: translate(0, 0) }
    10% { transform: translate(-5%, -10%) }
    20% { transform: translate(-15%, 5%) }
    30% { transform: translate(7%, -25%) }
    40% { transform: translate(-5%, 25%) }
    50% { transform: translate(-15%, 10%) }
    60% { transform: translate(15%, 0%) }
    70% { transform: translate(0%, 15%) }
    80% { transform: translate(3%, 35%) }
    90% { transform: translate(-10%, 10%) }
}
.grainy-bg::after {
    content: "";
    position: absolute;
    top: -100%;
    left: -100%;
    width: 300%;
    height: 300%;
    background-image: url(https://lh3.googleusercontent.com/aida-public/AB6AXuDRhumkE4s9sNc99eJ2XvVNbLZk6ZmayPazmcRCfE8gi-oEgRMDUalVMkvtWmwCQUgKHKjnVP6i4Mzn9SIo4lGGTksFwEzqpYohpPYXBO0lgpS0SnNZdkZx9MFZ4I50CBVNHvKbuuyrH4y81hiY7kbtiEIEiDIkOgCIQvPw81aizYBkGa6uH5G9mFNp5CDq9C0OfBxAL1OSv5eLctmmZwVksLVp32M7TkAoHk-E5ho3LwTGz4nAlg6xzYAB1mV0919GbXu3Zt8Rlg);
    opacity: 0.08;
    pointer-events: none;
    animation: grain 8s steps(10) infinite;
}
.sticker-rotate-1 { transform: rotate(-1.5deg); }
.sticker-rotate-2 { transform: rotate(2deg); }
.glass-card {
    background: rgba(31, 31, 34, 0.8);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(132, 149, 129, 0.2);
}
.material-symbols-outlined {
    font-variation-settings: "FILL" 0, "wght" 400, "GRAD" 0, "opsz" 24;
}
</style>
<script id="tailwind-config">
  tailwind.config = {
    darkMode: "class",
    theme: {
      extend: {
        colors: {
          "surface-container-lowest": "#0e0e11",
          "surface-container": "#1f1f22",
          "on-surface": "#e4e1e6",
          "on-background": "#e4e1e6",
          "tertiary": "#fbf9ff",
          "on-primary-container": "#007128",
          "surface-container-low": "#1b1b1e",
          "error": "#ffb4ab",
          "secondary-fixed-dim": "#ffb1c3",
          "on-secondary-fixed-variant": "#8f0041",
          "on-secondary-container": "#590026",
          "on-error": "#690005",
          "background": "#131316",
          "primary-fixed-dim": "#00e55b",
          "on-error-container": "#ffdad6",
          "surface-dim": "#131316",
          "on-tertiary-fixed": "#001356",
          "on-secondary": "#66002c",
          "on-primary-fixed": "#002107",
          "on-tertiary": "#002388",
          "tertiary-container": "#d6dbff",
          "surface-tint": "#00e55b",
          "tertiary-fixed-dim": "#b8c3ff",
          "on-tertiary-container": "#184df3",
          "surface-container-high": "#2a2a2d",
          "inverse-surface": "#e4e1e6",
          "outline": "#849581",
          "primary-fixed": "#6bff83",
          "tertiary-fixed": "#dde1ff",
          "surface": "#131316",
          "error-container": "#93000a",
          "surface-variant": "#353438",
          "surface-bright": "#39393c",
          "primary-container": "#00ff66",
          "on-primary": "#003911",
          "surface-container-highest": "#353438",
          "on-secondary-fixed": "#3f0019",
          "outline-variant": "#3b4b3a",
          "on-primary-fixed-variant": "#00531b",
          "on-tertiary-fixed-variant": "#0035be",
          "on-surface-variant": "#b9ccb5",
          "secondary-fixed": "#ffd9e0",
          "secondary-container": "#ff4b89",
          "inverse-primary": "#006e27",
          "secondary": "#ffb1c3",
          "primary": "#edffe8",
          "inverse-on-surface": "#303033"
        },
        borderRadius: {
          DEFAULT: "0.125rem",
          lg: "0.25rem",
          xl: "0.5rem",
          full: "0.75rem"
        },
        spacing: {
          "stack-gap": "12px",
          "margin-desktop": "64px",
          "unit": "4px",
          "margin-mobile": "20px",
          "gutter": "16px"
        },
        fontFamily: {
          "label-sm": ["Space Mono"],
          "headline-lg": ["Syne"],
          "headline-xl": ["Syne"],
          "body-md": ["Hanken Grotesk"],
          "headline-lg-mobile": ["Syne"]
        },
        fontSize: {
          "label-sm": ["12px", { lineHeight: "1", fontWeight: "700" }],
          "headline-lg": ["32px", { lineHeight: "1.2", fontWeight: "800" }],
          "headline-xl": ["48px", { lineHeight: "1.1", letterSpacing: "-0.02em", fontWeight: "800" }],
          "body-md": ["16px", { lineHeight: "1.6", fontWeight: "400" }],
          "headline-lg-mobile": ["28px", { lineHeight: "1.2", fontWeight: "800" }]
        }
      }
    }
  }
</script>
<style>
  body { min-height: max(884px, 100dvh); }
</style>
</head>
<body class="bg-background text-on-background min-h-screen selection:bg-primary-container selection:text-on-primary-container">

@include('layout.navbar')

<main class="pb-24 overflow-x-hidden">
    @yield('content')
</main>

@include('layout.main')

<script>
    const searchBar = document.querySelector('input');
    if (searchBar) {
        searchBar.addEventListener('focus', () => {
            searchBar.parentElement.classList.add('scale-[1.02]');
        });
        searchBar.addEventListener('blur', () => {
            searchBar.parentElement.classList.remove('scale-[1.02]');
        });
    }

    document.querySelectorAll('.sticker-rotate-1, .sticker-rotate-2').forEach(sticker => {
        const randomRot = (Math.random() * 6 - 3).toFixed(1);
        sticker.style.transform = `rotate(${randomRot}deg)`;
    });

    .sticker-shadow {
    box-shadow: 4px 4px 0px 0px rgba(0, 0, 0, 1);
}
.y2k-glow {
    text-shadow: 0 0 10px rgba(0, 229, 91, 0.5);
}
.retro-border {
    border: 2px solid #3b4b3a;
}
</script>
</body>
</html>