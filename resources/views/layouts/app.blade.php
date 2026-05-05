<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nazwatuzhakiya Latansha | Data & System Analyst</title>
    <meta name="description" content="Portofolio Nazwatuzhakiya Latansha - Data & System Analyst, Mahasiswa D3 Sistem Informasi">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&display=swap" rel="stylesheet">
    
    <!-- AOS CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- Tailwind CSS (CDN) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        heading: ['Playfair Display', 'serif'],
                    },
                    colors: {
                        theme: {
                            bg: '#fdfbf7',       // Light Cream
                            surface: '#fdf4f6',  // Soft Rose Quartz
                            surface2: '#f4f0f7', // Very Light Lavender
                            text: '#2d3748',     // Dark Charcoal
                            muted: '#718096',    // Gray
                            border: '#e2e8f0',
                        },
                        accent: {
                            DEFAULT: '#d9a3a9',  // Dusty Rose
                            hover: '#c88c93',
                            mauve: '#b08d9b',    // Mauve
                            gold: '#d4af37',     // Champagne Gold
                        }
                    },
                    animation: {
                        'gradient-x': 'gradient-x 15s ease infinite',
                        'float': 'float 3s ease-in-out infinite',
                    },
                    keyframes: {
                        'gradient-x': {
                            '0%, 100%': {
                                'background-size': '200% 200%',
                                'background-position': 'left center'
                            },
                            '50%': {
                                'background-size': '200% 200%',
                                'background-position': 'right center'
                            },
                        },
                        'float': {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-10px)' },
                        }
                    }
                }
            }
        }
    </script>
    <style type="text/tailwindcss">
        @layer utilities {
            .text-gradient {
                @apply bg-clip-text text-transparent bg-gradient-to-r from-accent to-accent-mauve animate-gradient-x;
            }
            .nav-link {
                @apply text-theme-text hover:text-accent transition-colors duration-300 font-medium text-sm tracking-wide;
            }
        }
        body {
            @apply bg-theme-bg text-theme-text antialiased selection:bg-accent selection:text-white;
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            @apply bg-theme-surface2;
        }
        ::-webkit-scrollbar-thumb {
            @apply bg-accent/50 rounded-full;
        }
        ::-webkit-scrollbar-thumb:hover {
            @apply bg-accent;
        }
    </style>
</head>
<body class="overflow-x-hidden">

    <!-- Navbar -->
    <nav class="fixed w-full z-50 bg-theme-bg/80 backdrop-blur-md border-b border-theme-border/50 transition-all duration-300" id="navbar">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex-shrink-0 flex items-center">
                    <a href="#" class="font-heading font-bold text-2xl tracking-tighter text-theme-text">
                        Nazwa<span class="text-accent">.</span>
                    </a>
                </div>
                
                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#home" class="nav-link">Home</a>
                    <a href="#about" class="nav-link">About</a>
                    <a href="#skills" class="nav-link">Skills</a>
                    <a href="#experience" class="nav-link">Experience</a>
                    <a href="#projects" class="nav-link">Projects</a>
                    <a href="#contact" class="px-5 py-2.5 rounded-full bg-accent text-white hover:bg-accent-hover shadow-md transition-all duration-300 font-medium text-sm">
                        Contact Me
                    </a>
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden flex items-center">
                    <button id="mobile-menu-btn" class="text-theme-text hover:text-accent focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-theme-surface border-b border-theme-border absolute w-full shadow-lg">
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                <a href="#home" class="block px-3 py-2 text-base font-medium text-theme-text hover:text-accent hover:bg-theme-surface2 rounded-md">Home</a>
                <a href="#about" class="block px-3 py-2 text-base font-medium text-theme-text hover:text-accent hover:bg-theme-surface2 rounded-md">About</a>
                <a href="#skills" class="block px-3 py-2 text-base font-medium text-theme-text hover:text-accent hover:bg-theme-surface2 rounded-md">Skills</a>
                <a href="#experience" class="block px-3 py-2 text-base font-medium text-theme-text hover:text-accent hover:bg-theme-surface2 rounded-md">Experience</a>
                <a href="#projects" class="block px-3 py-2 text-base font-medium text-theme-text hover:text-accent hover:bg-theme-surface2 rounded-md">Projects</a>
                <a href="#contact" class="block px-3 py-2 text-base font-medium text-white bg-accent hover:bg-accent-hover rounded-md transition-colors">Contact</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-theme-surface py-10 border-t border-theme-border">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center">
            <div class="mb-4 md:mb-0 text-center md:text-left">
                <p class="font-heading font-bold text-xl text-theme-text mb-1">Nazwatuzhakiya Latansha</p>
                <p class="text-theme-muted text-sm">&copy; {{ date('Y') }}. All rights reserved.</p>
            </div>
            <div class="flex space-x-6 text-theme-muted">
                <a href="https://github.com/nazwatuzhakiya" target="_blank" class="hover:text-accent transition-colors" title="GitHub">
                    <span class="sr-only">GitHub</span>
                    <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z" clip-rule="evenodd"/></svg>
                </a>
                <a href="https://linkedin.com/in/nazwatuzhakiya-latansha" target="_blank" class="hover:text-accent transition-colors" title="LinkedIn">
                    <span class="sr-only">LinkedIn</span>
                    <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z" clip-rule="evenodd"/></svg>
                </a>
                <a href="mailto:nazwatuzhakiya@gmail.com" class="hover:text-accent transition-colors" title="Email">
                    <span class="sr-only">Email</span>
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                </a>
            </div>
        </div>
    </footer>

    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Initialize AOS
        AOS.init({
            once: true,
            offset: 50,
            duration: 800,
            easing: 'ease-out-cubic',
        });

        // Mobile Menu Toggle
        const btn = document.getElementById('mobile-menu-btn');
        const menu = document.getElementById('mobile-menu');
        btn.addEventListener('click', () => {
            menu.classList.toggle('hidden');
        });

        // Close mobile menu on link click
        document.querySelectorAll('#mobile-menu a').forEach(link => {
            link.addEventListener('click', () => {
                menu.classList.add('hidden');
            });
        });

        // Navbar scroll effect
        window.addEventListener('scroll', () => {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 20) {
                navbar.classList.add('shadow-md');
                navbar.classList.replace('bg-theme-bg/80', 'bg-theme-bg/95');
            } else {
                navbar.classList.remove('shadow-md');
                navbar.classList.replace('bg-theme-bg/95', 'bg-theme-bg/80');
            }
        });
    </script>
</body>
</html>
