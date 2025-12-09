<style>
    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes glow {
        0%, 100% {
            box-shadow: 0 0 20px rgba(34, 197, 94, 0.3);
        }
        50% {
            box-shadow: 0 0 30px rgba(34, 197, 94, 0.5);
        }
    }

    .nav-glass {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border-bottom: 1px solid rgba(255, 255, 255, 0.3);
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.08);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .nav-glass.scrolled {
        background: rgba(255, 255, 255, 0.95);
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.12);
    }

    .nav-link {
        position: relative;
        transition: all 0.3s ease;
    }

    .nav-link::before {
        content: '';
        position: absolute;
        bottom: -4px;
        left: 50%;
        width: 0;
        height: 2px;
        background: linear-gradient(90deg, #22c55e, #16a34a);
        transform: translateX(-50%);
        transition: width 0.3s ease;
    }

    .nav-link:hover::before,
    .nav-link.active::before {
        width: 100%;
    }

    .nav-link:hover {
        color: #16a34a;
        transform: translateY(-2px);
    }

    .logo-container {
        transition: transform 0.3s ease;
    }

    .logo-container:hover {
        transform: scale(1.05);
    }

    .mobile-menu-enter {
        animation: slideDown 0.3s ease-out;
    }

    .cta-button {
        background: linear-gradient(135deg, #22c55e, #16a34a);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .cta-button::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.3);
        transform: translate(-50%, -50%);
        transition: width 0.5s, height 0.5s;
    }

    .cta-button:hover::before {
        width: 300px;
        height: 300px;
    }

    .cta-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(34, 197, 94, 0.4);
    }

    .hamburger-line {
        transition: all 0.3s ease;
        transform-origin: center;
    }

    .mobile-nav-link {
        transition: all 0.3s ease;
        padding-left: 1rem;
        border-left: 3px solid transparent;
    }

    .mobile-nav-link:hover {
        padding-left: 1.5rem;
        border-left-color: #22c55e;
        background: rgba(34, 197, 94, 0.05);
    }

    @media (max-width: 768px) {
        .nav-glass {
            backdrop-filter: blur(15px);
        }
    }
</style>

<nav class="nav-glass fixed top-0 left-0 right-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            <!-- Left: Logo -->
            <div class="flex items-center">
                <a href="{{ url('/') }}" class="logo-container flex items-center gap-3">
                    <img src="{{ url('front_assets') }}/img/DS_logo.png" alt="Digital Snan Logo" class="h-20 w-auto object-contain">
                </a>
            </div>

            <!-- Center: Desktop Navigation -->
            <div class="hidden md:flex md:items-center md:space-x-1">
                <a href="{{ url('/') }}" class="nav-link px-4 py-2 text-gray-700 font-medium rounded-lg">
                    Home
                </a>
                <a href="{{ url('/booking') }}" class="nav-link px-4 py-2 text-gray-700 font-medium rounded-lg">
                    Book Digital Snan
                </a>
                @if(Request::is('/'))  <!-- Check if we are on the home page -->
                    <a href="#price" class="nav-link px-4 py-2 text-gray-700 font-medium rounded-lg">
                        Pricing
                    </a>
                @endif
            </div>

            <!-- Right: CTA & Mobile Toggle -->
            <div class="flex items-center gap-4">
                <!-- CTA Button (hidden on mobile) -->
                <a href="{{ url('/booking') }}" class="hidden md:inline-flex cta-button relative px-6 py-2.5 text-white font-semibold rounded-full shadow-lg">
                    <span class="relative z-10">Get Started</span>
                </a>

                <!-- Mobile Hamburger -->
                <button id="navToggle" aria-expanded="false" aria-controls="mobileMenu"
                        class="inline-flex items-center justify-center p-2.5 rounded-xl text-gray-700 hover:bg-gray-100 md:hidden focus:outline-none focus:ring-2 focus:ring-green-500 transition-all">
                    <svg id="hamburgerIcon" class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor">
                        <path class="hamburger-line" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                              d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobileMenu" class="md:hidden hidden border-t border-gray-200 bg-white/95 backdrop-blur-xl">
        <div class="px-4 py-6 space-y-2">
            <a href="{{ url('/') }}" class="mobile-nav-link block py-3 text-gray-800 font-medium rounded-lg">
                <span class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    Home
                </span>
            </a>
            <a href="{{ url('/booking') }}" class="mobile-nav-link block py-3 text-gray-800 font-medium rounded-lg">
                <span class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    Book Digital Snan
                </span>
            </a>
            <a href="#price" class="mobile-nav-link block py-3 text-gray-800 font-medium rounded-lg">
                <span class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Pricing
                </span>
            </a>
            
            <!-- Mobile CTA -->
            <div class="pt-4 mt-4 border-t border-gray-200">
                <a href="{{ url('/booking') }}" class="cta-button relative flex items-center justify-center w-full px-6 py-3 text-white font-semibold rounded-xl shadow-lg">
                    <span class="relative z-10">Get Started Now</span>
                </a>
            </div>
        </div>
    </div>
</nav>

<script>
    (function () {
        const toggle = document.getElementById('navToggle');
        const menu = document.getElementById('mobileMenu');
        const hamburger = document.getElementById('hamburgerIcon');
        const nav = document.querySelector('.nav-glass');

        // Mobile menu toggle
        toggle.addEventListener('click', function () {
            const isHidden = menu.classList.contains('hidden');
            menu.classList.toggle('hidden');
            
            if (isHidden) {
                menu.classList.add('mobile-menu-enter');
            }
            
            toggle.setAttribute('aria-expanded', isHidden ? 'true' : 'false');

            // Animated hamburger to X
            if (isHidden) {
                hamburger.innerHTML = '<path class="hamburger-line" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>';
            } else {
                hamburger.innerHTML = '<path class="hamburger-line" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"/>';
            }
        });

        // Scroll effect
        let lastScroll = 0;
        window.addEventListener('scroll', function () {
            const currentScroll = window.pageYOffset;
            
            if (currentScroll > 50) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
            
            lastScroll = currentScroll;
        });

        // Active link highlighting
        const currentPath = window.location.pathname;
        document.querySelectorAll('.nav-link').forEach(link => {
            if (link.getAttribute('href') === currentPath) {
                link.classList.add('active');
            }
        });

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const isClickInside = toggle.contains(event.target) || menu.contains(event.target);
            if (!isClickInside && !menu.classList.contains('hidden')) {
                menu.classList.add('hidden');
                toggle.setAttribute('aria-expanded', 'false');
                hamburger.innerHTML = '<path class="hamburger-line" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"/>';
            }
        });
    })();
</script>