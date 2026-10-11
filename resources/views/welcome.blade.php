<!DOCTYPE html>
<html lang="ar" dir="rtl" class="dark scroll-smooth">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>سارة آرت | Sarah Art — تحف وفنون يدوية فاخرة</title>
        <meta name="description" content="قطع فنية يدوية فريدة، تيجان تخرج مطرزة ومرسومة يدوياً، ولوحات فنية راقية بلمسات Sarah الذهبية. اطلب تصميمك الخاص الآن.">
        <meta name="theme-color" content="#0B0E11">

        <!-- Favicon -->
        <link rel="icon" type="image/jpeg" href="/images/sarah-logo.jpg">
        <link rel="apple-touch-icon" href="/images/sarah-logo.jpg">

        <!-- Google Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=El+Messiri:wght@400;500;600;700&family=Reem+Kufi:wght@400;500;600;700&family=Tajawal:wght@300;400;500;700;800&display=swap"
            rel="stylesheet">

        <!-- Styles / Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Alpine.js & Sarah Art Application Logic -->
        <script>
            function sarahApp(serverCategories = [], serverArtworks = []) {
                return {
                    mobileMenuOpen: false,
                    cartOpen: false,
                    modalOpen: false,
                    selectedCategory: 'all',
                    activeArtwork: null,
                    modalCustom: {
                        text: '',
                        colors: ''
                    },
                    contactForm: {
                        name: '',
                        contact: '',
                        type: 'تاج تخرج خاص',
                        message: ''
                    },
                    cartItems: [],

                    categories: serverCategories,
                    artworks: serverArtworks,

                    get filteredArtworks() {
                        if (this.selectedCategory === 'all') return this.artworks;
                        return this.artworks.filter(a => a.catId === this.selectedCategory);
                    },

                    get cartTotalCount() {
                        return this.cartItems.reduce((sum, item) => sum + item.qty, 0);
                    },

                    get cartTotalPrice() {
                        return this.cartItems.reduce((sum, item) => sum + (item.price * item.qty), 0);
                    },

                    selectCategoryAndScroll(catId) {
                        this.selectedCategory = catId;
                        const archiveEl = document.getElementById('archive');
                        if (archiveEl) {
                            archiveEl.scrollIntoView({
                                behavior: 'smooth'
                            });
                        }
                    },

                    openModal(art) {
                        this.activeArtwork = art;
                        this.modalCustom = {
                            text: '',
                            colors: ''
                        };
                        this.modalOpen = true;
                    },

                    addToCart(art, custom = null) {
                        const existing = this.cartItems.find(i => i.id === art.id && JSON.stringify(i.custom) === JSON.stringify(custom));
                        if (existing) {
                            existing.qty++;
                        } else {
                            this.cartItems.push({
                                ...art,
                                qty: 1,
                                custom: custom ? {
                                    ...custom
                                } : null
                            });
                        }
                        this.cartOpen = true;
                    },

                    addModalToCart() {
                        if (!this.activeArtwork) return;
                        this.addToCart(this.activeArtwork, this.modalCustom);
                        this.modalOpen = false;
                    },

                    increaseQty(idx) {
                        this.cartItems[idx].qty++;
                    },

                    decreaseQty(idx) {
                        if (this.cartItems[idx].qty > 1) {
                            this.cartItems[idx].qty--;
                        } else {
                            this.removeItem(idx);
                        }
                    },

                    removeItem(idx) {
                        this.cartItems.splice(idx, 1);
                    },

                    orderSingleWhatsApp() {
                        if (!this.activeArtwork) return;
                        const lines = [
                            '*طلب فني من سارة آرت*',
                            '──────────────────',
                            `• القطعة: ${this.activeArtwork.name}`,
                            `• السعر: ${this.activeArtwork.price} ر.س`,
                        ];
                        if (this.modalCustom.text) lines.push(`• الاسم / النص المطلوب: ${this.modalCustom.text}`);
                        if (this.modalCustom.colors) lines.push(`• تفضيل الألوان: ${this.modalCustom.colors}`);
                        lines.push('──────────────────', 'أرجو التكرم بتأكيد الطلب وتحديد موعد التسليم ✨');

                        const url = `https://wa.me/966531933560?text=${encodeURIComponent(lines.join('\n'))}`;
                        window.open(url, '_blank');
                    },

                    checkoutWhatsApp() {
                        if (this.cartItems.length === 0) return;
                        const lines = [
                            '*طلب مقتنيات فنية من سارة آرت*',
                            '──────────────────',
                            ...this.cartItems.map((item, idx) => {
                                let text = `${idx + 1}. ${item.name} (عدد ${item.qty}) - ${item.price * item.qty} ر.س`;
                                if (item.custom?.text) text += `\n   ↳ النص المطلوب: ${item.custom.text}`;
                                if (item.custom?.colors) text += `\n   ↳ الألوان: ${item.custom.colors}`;
                                return text;
                            }),
                            '──────────────────',
                            `المجموع الكلي: *${this.cartTotalPrice} ر.س*`,
                            '',
                            'أرجو تجهيز هذه الأعمال الفنية الجميلة لي'
                        ];

                        const url = `https://wa.me/966531933560?text=${encodeURIComponent(lines.join('\n'))}`;
                        window.open(url, '_blank');
                    },

                    submitContactForm() {
                        const lines = [
                            '*طلب تفصيل خاص من موقع سارة آرت*',
                            '──────────────────',
                            `• الاسم: ${this.contactForm.name}`,
                            `• وسيلة التواصل: ${this.contactForm.contact}`,
                            `• نوع الطلب: ${this.contactForm.type}`,
                            `• تفاصيل الفكرة: ${this.contactForm.message}`,
                            '──────────────────'
                        ];

                        const url = `https://wa.me/966531933560?text=${encodeURIComponent(lines.join('\n'))}`;
                        window.open(url, '_blank');
                    }
                };
            }
            window.sarahApp = sarahApp;
            document.addEventListener('alpine:init', () => {
                if (window.Alpine) {
                    window.Alpine.data('sarahApp', sarahApp);
                }
            });
        </script>
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    </head>

    <body class="relative min-h-screen bg-[#0B0E11] font-sans text-[#F5F3EF] antialiased selection:bg-[#E8B4B8] selection:text-[#0B0E11]" x-data="sarahApp(@js($categories ?? []), @js($artworks ?? []))">

        <!-- 1. Luxury Dark Flower Background Overlay (Requested by user) -->
        <div class="flower-bg-layer pointer-events-none fixed inset-0 z-0"></div>

        <!-- 2. Dynamic Celestial Stars Canvas (Twinkling Stardust & 4-Point Sparkles) -->
        <canvas id="celestial-stars-canvas" class="pointer-events-none fixed inset-0 z-0 h-full w-full opacity-95"></canvas>

        <!-- 3. Handcrafted 4-Point Sparkle Stars & Shooting Star Effects (Matching Logo Stars) -->
        <div class="pointer-events-none fixed inset-0 z-0 overflow-hidden">
            <!-- Floating 4-Point Sparkle Stars -->
            <svg class="star-sparkle right-[12%] top-[15%] h-6 w-6 text-[#E8B4B8]" style="--twinkle-dur: 4.2s; --twinkle-delay: 0.3s;" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 0C12 7.5 16.5 12 24 12C16.5 12 12 16.5 12 24C12 16.5 7.5 12 0 12C7.5 12 12 7.5 12 0Z" />
            </svg>
            <svg class="star-sparkle left-[10%] top-[28%] h-5 w-5 text-[#7FB8B8]" style="--twinkle-dur: 5.1s; --twinkle-delay: 1.8s;" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 0C12 7.5 16.5 12 24 12C16.5 12 12 16.5 12 24C12 16.5 7.5 12 0 12C7.5 12 12 7.5 12 0Z" />
            </svg>
            <svg class="star-sparkle right-[8%] top-[48%] h-7 w-7 text-[#F5F3EF]" style="--twinkle-dur: 3.8s; --twinkle-delay: 2.5s;" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 0C12 7.5 16.5 12 24 12C16.5 12 12 16.5 12 24C12 16.5 7.5 12 0 12C7.5 12 12 7.5 12 0Z" />
            </svg>
            <svg class="star-sparkle left-[14%] top-[65%] h-4 w-4 text-[#E8B4B8]" style="--twinkle-dur: 4.7s; --twinkle-delay: 0.9s;" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 0C12 7.5 16.5 12 24 12C16.5 12 12 16.5 12 24C12 16.5 7.5 12 0 12C7.5 12 12 7.5 12 0Z" />
            </svg>
            <svg class="star-sparkle right-[18%] top-[82%] h-6 w-6 text-[#7FB8B8]" style="--twinkle-dur: 5.5s; --twinkle-delay: 3.2s;" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 0C12 7.5 16.5 12 24 12C16.5 12 12 16.5 12 24C12 16.5 7.5 12 0 12C7.5 12 12 7.5 12 0Z" />
            </svg>
            <svg class="star-sparkle left-[25%] top-[92%] h-5 w-5 text-[#F5F3EF]" style="--twinkle-dur: 4.1s; --twinkle-delay: 1.2s;" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 0C12 7.5 16.5 12 24 12C16.5 12 12 16.5 12 24C12 16.5 7.5 12 0 12C7.5 12 12 7.5 12 0Z" />
            </svg>

            <!-- Ambient Shooting Stars -->
            <div class="shooting-star-line" style="top: 14%; right: 15%; width: 140px; animation-delay: 2s;"></div>
            <div class="shooting-star-line" style="top: 42%; right: 40%; width: 120px; animation-delay: 7.5s;"></div>
            <div class="shooting-star-line" style="top: 70%; right: 22%; width: 160px; animation-delay: 13s;"></div>
        </div>

        <!-- 4. Ambient Colored Luxury Vignettes -->
        <div class="ambient-glow-tl pointer-events-none fixed right-0 top-0 z-0 h-[500px] w-[500px] opacity-70"></div>
        <div class="ambient-glow-br pointer-events-none fixed bottom-0 left-0 z-0 h-[600px] w-[600px] opacity-60"></div>

        <!-- Main Content Wrapper -->
        <div class="relative z-10 flex min-h-screen flex-col">

            <!-- Top Navigation Bar -->
            <header class="sticky top-0 z-40 border-b border-white/5 bg-[#0B0E11]/80 backdrop-blur-xl transition-all duration-300">
                <div class="mx-auto flex h-20 max-w-7xl items-center justify-between px-5 sm:px-8">

                    <!-- Brand Logo (Right in RTL) -->
                    <a href="#top" class="group flex items-center gap-3.5">
                        <div
                            class="relative h-11 w-11 rounded-full bg-gradient-to-tr from-[#E8B4B8] via-[#7FB8B8] to-white/40 p-[1.5px] shadow-lg transition-transform duration-300 group-hover:scale-105">
                            <img src="/images/sarah-logo.jpg" alt="سارة آرت" class="h-full w-full rounded-full object-cover">
                        </div>
                        <div class="leading-tight">
                            <span class="block font-['Reem_Kufi'] text-xl font-bold tracking-wide text-[#F5F3EF] transition-colors group-hover:text-[#E8B4B8] sm:text-2xl">
                                سارة <span class="text-[#E8B4B8]">آرت</span>
                            </span>
                            <span class="block font-sans text-[10px] uppercase tracking-[0.25em] text-[#F5F3EF]/50">SARAH ART STUDIO</span>
                        </div>
                    </a>

                    <!-- Desktop Nav Links (Center) -->
                    <nav class="hidden items-center gap-7 text-sm font-medium text-[#F5F3EF]/80 lg:flex">
                        <a href="#about"
                            class="relative py-1 transition-colors after:absolute after:bottom-0 after:right-0 after:h-[2px] after:w-0 after:bg-[#E8B4B8] after:transition-all hover:text-[#E8B4B8] hover:after:w-full">عن
                            سارة</a>
                        <a href="#collections"
                            class="relative py-1 transition-colors after:absolute after:bottom-0 after:right-0 after:h-[2px] after:w-0 after:bg-[#E8B4B8] after:transition-all hover:text-[#E8B4B8] hover:after:w-full">المجموعات</a>
                        <a href="#archive"
                            class="relative py-1 transition-colors after:absolute after:bottom-0 after:right-0 after:h-[2px] after:w-0 after:bg-[#E8B4B8] after:transition-all hover:text-[#E8B4B8] hover:after:w-full">المقتنيات
                            المتاحة</a>
                        <a href="#values"
                            class="relative py-1 transition-colors after:absolute after:bottom-0 after:right-0 after:h-[2px] after:w-0 after:bg-[#E8B4B8] after:transition-all hover:text-[#E8B4B8] hover:after:w-full">القيم</a>
                        <a href="#custom"
                            class="relative py-1 transition-colors after:absolute after:bottom-0 after:right-0 after:h-[2px] after:w-0 after:bg-[#E8B4B8] after:transition-all hover:text-[#E8B4B8] hover:after:w-full">التفصيل
                            الخاص</a>
                        <a href="#contact"
                            class="relative py-1 transition-colors after:absolute after:bottom-0 after:right-0 after:h-[2px] after:w-0 after:bg-[#E8B4B8] after:transition-all hover:text-[#E8B4B8] hover:after:w-full">تواصل</a>
                    </nav>

                    <!-- Actions (Left in RTL) -->
                    <div class="flex items-center gap-3">
                        <!-- Cart Button with Counter -->
                        <button @click="cartOpen = true"
                            class="relative rounded-full border border-white/10 bg-[#13171D] p-2.5 text-[#F5F3EF] shadow-sm transition-all hover:border-[#E8B4B8]/50 hover:text-[#E8B4B8]"
                            aria-label="سلة الطلبات">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                            <span x-show="cartTotalCount > 0" x-text="cartTotalCount"
                                class="absolute -right-1 -top-1 flex h-5 w-5 items-center justify-center rounded-full bg-[#E8B4B8] text-xs font-bold text-[#0B0E11] shadow"></span>
                        </button>

                        <!-- Order CTA Button -->
                        <a href="#contact"
                            class="hidden items-center justify-center rounded-full border border-[#E8B4B8]/50 px-6 py-2.5 text-sm font-semibold text-[#E8B4B8] shadow-sm transition-all duration-300 hover:bg-[#E8B4B8] hover:text-[#0B0E11] hover:shadow-[#E8B4B8]/20 sm:inline-flex">
                            اطلب الآن
                        </a>

                        <!-- Mobile Menu Button -->
                        <button @click="mobileMenuOpen = !mobileMenuOpen" class="rounded-xl border border-white/10 bg-[#13171D] p-2.5 text-[#F5F3EF] lg:hidden" aria-label="القائمة">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                                <path x-show="mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Mobile Navigation Drawer -->
                <div x-show="mobileMenuOpen" x-transition class="space-y-4 border-t border-white/10 bg-[#0B0E11]/95 px-6 py-6 lg:hidden">
                    <a @click="mobileMenuOpen = false" href="#about" class="block text-base font-medium text-[#F5F3EF] hover:text-[#E8B4B8]">عن سارة</a>
                    <a @click="mobileMenuOpen = false" href="#collections" class="block text-base font-medium text-[#F5F3EF] hover:text-[#E8B4B8]">المجموعات</a>
                    <a @click="mobileMenuOpen = false" href="#archive" class="block text-base font-medium text-[#F5F3EF] hover:text-[#E8B4B8]">المقتنيات المتاحة</a>
                    <a @click="mobileMenuOpen = false" href="#values" class="block text-base font-medium text-[#F5F3EF] hover:text-[#E8B4B8]">القيم</a>
                    <a @click="mobileMenuOpen = false" href="#custom" class="block text-base font-medium text-[#F5F3EF] hover:text-[#E8B4B8]">التفصيل الخاص</a>
                    <a @click="mobileMenuOpen = false" href="#contact" class="block text-base font-medium text-[#E8B4B8]">تواصل والطلب المباشر</a>
                </div>
            </header>

            <main id="top" class="flex-1">

                <!-- Hero Section -->
                <section class="relative mx-auto flex max-w-5xl flex-col items-center px-5 pb-24 pt-16 text-center sm:px-8 sm:pb-32 sm:pt-24">

                    <!-- Central Iridescent Emblem Avatar -->
                    <div class="animate-float group relative mb-8 h-36 w-36 rounded-full bg-gradient-to-tr from-[#E8B4B8]/40 via-[#7FB8B8]/30 to-white/20 p-1.5 shadow-2xl sm:h-44 sm:w-44">
                        <div class="relative h-full w-full overflow-hidden rounded-full border border-white/10 bg-[#13171D]">
                            <img src="/images/sarah-logo.jpg" alt="Sarah Logo Emblem" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-110">
                            <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent"></div>
                        </div>
                        <!-- Outer Halo Glow -->
                        <div class="animate-pulse-subtle absolute -inset-2 -z-10 rounded-full bg-gradient-to-r from-[#E8B4B8]/20 to-[#7FB8B8]/20 blur-xl"></div>
                    </div>

                    <!-- Tag Badge Chip -->
                    <div
                        class="mb-8 inline-flex flex-wrap items-center justify-center gap-2 rounded-full border border-white/10 bg-[#13171D]/80 px-4 py-2 text-xs tracking-wider text-[#F5F3EF]/85 shadow-sm backdrop-blur-md sm:gap-3 sm:px-5 sm:text-sm">
                        <span class="inline-flex items-center gap-2 whitespace-nowrap">
                            <span class="h-2 w-2 animate-ping rounded-full bg-[#E8B4B8]"></span>
                            <span>صناعة يدوية بأيدي فنانة</span>
                        </span>
                        <span class="text-white/20">·</span>
                        <a href="https://www.instagram.com/sarah.art.92/" target="_blank"
                            class="inline-flex items-center gap-1.5 whitespace-nowrap text-[#E8B4B8] transition-colors hover:text-[#F2C7CB] hover:underline"
                            title="إنستغرام">
                            <svg width="12" height="12" style="width: 12px; height: 12px;" class="h-3 w-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                            </svg>
                            <span class="whitespace-nowrap">@sarah.art.92</span>
                        </a>
                        <span class="text-white/20">·</span>
                        <a href="https://www.tiktok.com/@sarah.art.92" target="_blank"
                            class="inline-flex items-center gap-1.5 whitespace-nowrap text-[#7FB8B8] transition-colors hover:text-[#a0d4d4] hover:underline"
                            title="تيك توك">
                            <svg width="12" height="12" style="width: 12px; height: 12px;" class="h-3 w-3 shrink-0" viewBox="0 0 24 24" fill="white">
                                <path d="M19.589 6.686a4.793 4.793 0 0 1-3.77-4.245V2h-3.445v13.672a2.896 2.896 0 0 1-5.201 1.743l-.068-.114a2.892 2.892 0 0 1 2.373-4.526c.307 0 .605.048.887.137V9.378a6.335 6.335 0 0 0-.887-.063c-3.528 0-6.388 2.86-6.388 6.388s2.86 6.388 6.388 6.388c3.527 0 6.387-2.86 6.387-6.388V8.718a8.21 8.21 0 0 0 4.724 1.488V6.76a4.83 4.83 0 0 1-1.008-.074z"/>
                            </svg>
                            <span class="whitespace-nowrap">تيك توك</span>
                        </a>
                    </div>

                    <!-- Headline -->
                    <h1 class="mb-6 font-['Reem_Kufi'] text-4xl font-bold leading-[1.25] text-[#F5F3EF] sm:text-6xl lg:text-7xl">
                        صُنع بحب وإتقان..<br>
                        <span class="bg-gradient-to-l from-[#E8B4B8] via-[#F2C7CB] to-[#7FB8B8] bg-clip-text text-transparent">ليلهم مساحتك الخاصة</span>
                    </h1>

                    <!-- Subtitle -->
                    <p class="mb-10 max-w-2xl font-sans text-base leading-relaxed text-[#F5F3EF]/70 sm:text-lg lg:text-xl">
                        قطع فنية ومصنوعات يدوية فريدة، صُممت بكل عناية وتفصيل لتعكس أصالة الفن اليدوي واللمسات التشكيلية المتقنة.
                    </p>

                    <!-- CTA Actions -->
                    <div class="flex flex-wrap items-center justify-center gap-4 sm:gap-5">
                        <a href="#collections"
                            class="rounded-full bg-[#E8B4B8] px-9 py-4 text-base font-semibold text-[#0B0E11] shadow-lg shadow-[#E8B4B8]/20 transition-all duration-300 hover:-translate-y-0.5 hover:bg-[#F5F3EF]">
                            تصفح المجموعات
                        </a>
                        <a href="#custom"
                            class="rounded-full border border-white/20 bg-[#13171D]/40 px-9 py-4 text-base font-semibold text-[#F5F3EF] backdrop-blur-sm transition-all duration-300 hover:border-[#E8B4B8] hover:text-[#E8B4B8]">
                            طلب تصميم خاص
                        </a>
                    </div>
                </section>

                <!-- Quote & About Section (#about) -->
                <section id="about" class="mx-auto max-w-4xl px-5 py-20 text-center sm:px-8 sm:py-28">

                    <!-- Calligraphic Quote -->
                    <blockquote class="mb-12 font-['El_Messiri'] text-2xl font-semibold italic leading-relaxed text-[#E8B4B8] sm:text-3xl lg:text-4xl">
                        "كل قطعة مصنوعة يدويًا تحمل قصة خاصة.. تُشكّل بهدوء دون عجلة، وتُولد من رحم الشغف."
                    </blockquote>

                    <!-- Glassmorphic Bio Card -->
                    <div class="glass-panel relative overflow-hidden rounded-3xl p-8 text-right shadow-2xl sm:p-14">
                        <div class="pointer-events-none absolute right-0 top-0 h-32 w-32 rounded-bl-full bg-[#E8B4B8]/5"></div>
                        <p class="mb-6 text-base leading-relaxed text-[#F5F3EF]/85 sm:text-lg">
                            أهلًا بكم في <strong class="font-bold text-[#E8B4B8]">سارة آرت</strong>. انطلاقًا من شغف حقيقي بالفنون اللمسية والإبداع اليدوي، تُصنع كل قطعة وترسم يدويًا بالكامل من
                            البداية وحتى النهاية.
                        </p>
                        <p class="text-base leading-relaxed text-[#F5F3EF]/70 sm:text-lg">
                            في زمن المنتجات الجاهزة والإنتاج التجاري الضخم، تحتفي الحرف اليدوية بجمال التفاصيل الملموسة والفريدة. سواء كانت قطعًا ديكورية تزيّن منزلك أو أعمالًا فنية مخصصة، هدفنا
                            دائمًا هو إضفاء الدفء والروح والتميز على مساحتكم اليومية.
                        </p>

                        <!-- Sarah Signature Stamp -->
                        <div class="mt-8 flex flex-wrap items-center justify-between gap-4 border-t border-white/10 pt-6">
                            <div class="flex items-center gap-3">
                                <img src="/images/sarah-logo.jpg" alt="Sarah" class="h-10 w-10 rounded-full border border-[#E8B4B8]/30 object-cover">
                                <div>
                                    <span class="block font-['Reem_Kufi'] text-base text-[#F5F3EF]">سارة | Sarah Is Art</span>
                                    <span class="text-xs text-[#7FB8B8]">فنانة تشكيلية وحرفية</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <a href="https://www.instagram.com/sarah.art.92/" target="_blank"
                                    class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full border border-[#E8B4B8]/30 bg-white/5 px-3 py-1.5 text-xs font-medium text-[#E8B4B8] transition-all hover:border-[#E8B4B8] hover:bg-[#E8B4B8]/10 hover:text-[#F2C7CB]">
                                    <svg width="12" height="12" style="width: 12px; height: 12px;" class="h-3 w-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                                        <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                                        <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                                    </svg>
                                    <span>إنستغرام</span>
                                </a>
                                <a href="https://www.tiktok.com/@sarah.art.92" target="_blank"
                                    class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full border border-[#7FB8B8]/30 bg-white/5 px-3 py-1.5 text-xs font-medium text-[#7FB8B8] transition-all hover:border-[#7FB8B8] hover:bg-[#7FB8B8]/10 hover:text-[#a0d4d4]">
                                    <svg width="12" height="12" style="width: 12px; height: 12px;" class="h-3 w-3 shrink-0" viewBox="0 0 24 24" fill="white">
                                        <path d="M19.589 6.686a4.793 4.793 0 0 1-3.77-4.245V2h-3.445v13.672a2.896 2.896 0 0 1-5.201 1.743l-.068-.114a2.892 2.892 0 0 1 2.373-4.526c.307 0 .605.048.887.137V9.378a6.335 6.335 0 0 0-.887-.063c-3.528 0-6.388 2.86-6.388 6.388s2.86 6.388 6.388 6.388c3.527 0 6.387-2.86 6.387-6.388V8.718a8.21 8.21 0 0 0 4.724 1.488V6.76a4.83 4.83 0 0 1-1.008-.074z"/>
                                    </svg>
                                    <span>تيك توك</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Dynamic Spotlight Collections Section (#collections) -->
                <section id="collections" class="mx-auto max-w-7xl px-5 py-20 sm:px-8 sm:py-28">
                    <div class="mb-16 text-center">
                        <span class="mb-2 block text-xs font-semibold uppercase tracking-[0.3em] text-[#E8B4B8]">المجموعات الفنية</span>
                        <h2 class="font-['Reem_Kufi'] text-3xl font-bold text-[#F5F3EF] sm:text-5xl">أقسام المعرض والمقتنيات</h2>
                        <div class="mx-auto mt-4 h-0.5 w-20 rounded-full bg-gradient-to-l from-[#E8B4B8] to-[#7FB8B8]"></div>
                    </div>

                    <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
                        @forelse($categories as $collection)
                            <div class="glass-panel group flex flex-col justify-between overflow-hidden rounded-2xl shadow-xl transition-all duration-500 hover:border-[#E8B4B8]/50">
                                <!-- Category Image -->
                                <div class="relative h-72 cursor-pointer overflow-hidden bg-black/60" @click="selectCategoryAndScroll('{{ $collection['id'] }}')">
                                    <img src="{{ $collection['image'] }}" alt="{{ $collection['name'] }}" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105">
                                    <div class="absolute inset-0 bg-gradient-to-t from-[#13171D] via-transparent to-transparent opacity-85"></div>
                                    @if (!empty($collection['badge']))
                                        <span class="absolute right-4 top-4 rounded-full border border-white/10 bg-black/70 px-3.5 py-1 text-xs font-medium text-[#E8B4B8] shadow backdrop-blur-md">
                                            {{ $collection['badge'] }}
                                        </span>
                                    @endif
                                    @if (!empty($collection['artworksCount']) && $collection['artworksCount'] > 0)
                                        <span
                                            class="absolute bottom-4 left-4 rounded-full border border-white/10 bg-[#13171D]/80 px-2.5 py-1 font-mono text-[11px] text-[#F5F3EF]/70 backdrop-blur-sm">
                                            {{ $collection['artworksCount'] }} قطع
                                        </span>
                                    @endif
                                </div>

                                <!-- Category Content -->
                                <div class="flex flex-1 flex-col justify-between p-7 text-right">
                                    <div>
                                        <div class="mb-2 flex items-center justify-between">
                                            <h3 @click="selectCategoryAndScroll('{{ $collection['id'] }}')"
                                                class="cursor-pointer font-['Reem_Kufi'] text-2xl font-bold text-[#F5F3EF] transition-colors group-hover:text-[#E8B4B8]">
                                                {{ $collection['name'] }}
                                            </h3>
                                            @if (!empty($collection['nameEn']))
                                                <span class="font-mono text-[11px] text-[#F5F3EF]/40">{{ $collection['nameEn'] }}</span>
                                            @endif
                                        </div>
                                        <p class="mb-4 text-sm leading-relaxed text-[#F5F3EF]/65">
                                            {{ $collection['desc'] ?: 'أعمال فنية راقية صُنعت بعناية وإتقان لتضفي لمسة من الفخامة.' }}
                                        </p>
                                    </div>
                                    <div class="flex items-center justify-between border-t border-white/5 pt-4">
                                        <span class="text-xs font-medium text-[#7FB8B8]">
                                            {{ !empty($collection['suitableFor']) ? 'مناسب لـ: ' . $collection['suitableFor'] : 'متاح للطلب والتفصيل' }}
                                        </span>
                                        <button @click="selectCategoryAndScroll('{{ $collection['id'] }}')"
                                            class="group/btn flex items-center gap-1.5 text-xs font-semibold text-[#E8B4B8] transition-colors hover:text-white">
                                            <span>استعراض القطع</span>
                                            <span class="transition-transform group-hover/btn:-translate-x-1">←</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-3 py-12 text-center text-[#F5F3EF]/50">
                                لا توجد مجموعات متاحة حالياً.
                            </div>
                        @endforelse
                    </div>
                </section>

                <!-- Store & Archive Section (#archive) - Dynamic from Database -->
                <section id="archive" class="mx-auto max-w-7xl scroll-mt-20 px-5 py-20 sm:px-8 sm:py-28">
                    <div class="mb-12 text-center">
                        <span class="mb-2 block text-xs font-semibold uppercase tracking-[0.3em] text-[#7FB8B8]">أرشيف البستان</span>
                        <h2 class="font-['Reem_Kufi'] text-3xl font-bold text-[#F5F3EF] sm:text-5xl">المقتنيات والأعمال الفنية</h2>
                        <p class="mx-auto mt-3 max-w-xl text-sm text-[#F5F3EF]/60 sm:text-base">
                            قطع مختارة بعناية فائقة، كل واحدة منها تحفة فريدة تُرسم وترسم يدوياً خصيصاً لك.
                        </p>

                        <!-- Filter Categories -->
                        <div class="mt-8 flex flex-wrap items-center justify-center gap-2.5 sm:gap-3">
                            <!-- All Filter Button -->
                            <button @click="selectedCategory = 'all'"
                                :class="selectedCategory === 'all' ? 'bg-[#E8B4B8] text-[#0B0E11] font-bold shadow-md shadow-[#E8B4B8]/20 ring-2 ring-[#E8B4B8]' :
                                    'bg-[#13171D] text-[#F5F3EF]/75 border border-white/10 hover:border-[#E8B4B8]/40'"
                                class="rounded-full px-5 py-2.5 text-xs transition-all duration-200 sm:text-sm">
                                <span>الكل ({{ count($artworks) }})</span>
                            </button>

                            <!-- Dynamic DB Category Buttons -->
                            @foreach ($categories as $cat)
                                <button @click="selectedCategory = '{{ $cat['id'] }}'"
                                    :class="selectedCategory === '{{ $cat['id'] }}' ? 'bg-[#E8B4B8] text-[#0B0E11] font-bold shadow-md shadow-[#E8B4B8]/20 ring-2 ring-[#E8B4B8]' :
                                        'bg-[#13171D] text-[#F5F3EF]/75 border border-white/10 hover:border-[#E8B4B8]/40'"
                                    class="flex items-center gap-1.5 rounded-full px-5 py-2.5 text-xs transition-all duration-200 sm:text-sm">
                                    <span>{{ $cat['name'] }}</span>
                                    @if (!empty($cat['artworksCount']) && $cat['artworksCount'] > 0)
                                        <span class="font-mono text-[11px] opacity-70">({{ $cat['artworksCount'] }})</span>
                                    @endif
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <!-- Products Grid (SSR Blade from Database + Alpine Filter) -->
                    <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
                        @forelse($artworks as $art)
                            <div x-show="selectedCategory === 'all' || selectedCategory === '{{ $art['catId'] }}'" x-transition:enter="transition ease-out duration-300"
                                x-transition:enter-start="opacity-0 transform scale-95" x-transition:enter-end="opacity-100 transform scale-100"
                                class="glass-panel duration-400 group flex flex-col justify-between overflow-hidden rounded-2xl shadow-lg transition-all hover:border-[#E8B4B8]/50">

                                <!-- Image Container -->
                                <div class="relative h-80 cursor-pointer overflow-hidden bg-black/40" @click="openModal(@js($art))">
                                    <img src="{{ $art['image'] }}" alt="{{ $art['name'] }}" loading="lazy"
                                        class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">

                                    <!-- Sarah Golden Signature Watermark -->
                                    <span class="pointer-events-none absolute bottom-3 right-3 rounded bg-black/40 px-2 py-0.5 font-serif text-xs italic text-white/50 backdrop-blur-sm">
                                        Sarah Is Art
                                    </span>

                                    <!-- Price Badge -->
                                    <span class="absolute left-3 top-3 rounded-full border border-white/10 bg-[#13171D]/90 px-3 py-1 text-xs font-bold text-[#E8B4B8] shadow backdrop-blur-md">
                                        <span>{{ number_format($art['price'], 0) }}</span> ر.س
                                    </span>

                                    <!-- Quick View Overlay Button -->
                                    <div class="absolute inset-0 flex items-center justify-center bg-black/40 p-4 opacity-0 transition-opacity group-hover:opacity-100">
                                        <span class="rounded-full bg-[#F5F3EF] px-4 py-2 text-xs font-semibold text-[#0B0E11] shadow-lg">
                                            عرض التفاصيل والطلب
                                        </span>
                                    </div>
                                </div>

                                <!-- Content Info -->
                                <div class="flex flex-1 flex-col justify-between p-6 text-right">
                                    <div>
                                        <div class="mb-1.5 flex items-center justify-between">
                                            <span class="text-[11px] font-medium text-[#7FB8B8]">{{ $art['category'] }}</span>
                                            @if (!empty($art['nameEn']))
                                                <span class="font-mono text-[10px] text-[#F5F3EF]/40">{{ $art['nameEn'] }}</span>
                                            @endif
                                        </div>
                                        <h3 class="cursor-pointer font-['Reem_Kufi'] text-xl font-bold leading-snug text-[#F5F3EF] transition-colors group-hover:text-[#E8B4B8]"
                                            @click="openModal(@js($art))">
                                            {{ $art['name'] }}
                                        </h3>
                                        <p class="mt-2 line-clamp-2 text-xs leading-relaxed text-[#F5F3EF]/60">
                                            {{ $art['desc'] ?: 'تحفة فنية فريدة مرسومة يدوياً بأجود الألوان والخامات.' }}
                                        </p>
                                    </div>

                                    <!-- Action Buttons -->
                                    <div class="mt-5 flex items-center gap-2 border-t border-white/5 pt-4">
                                        <button @click="addToCart(@js($art))"
                                            class="flex flex-1 items-center justify-center gap-1.5 rounded-xl bg-gradient-to-l from-[#E8B4B8] to-[#7FB8B8] py-2.5 text-xs font-bold text-[#0B0E11] shadow transition-opacity hover:opacity-90">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                            </svg>
                                            <span>إضافة للطلب</span>
                                        </button>
                                        <button @click="openModal(@js($art))"
                                            class="rounded-xl border border-white/10 bg-[#0B0E11] p-2.5 text-[#F5F3EF] transition-colors hover:border-[#E8B4B8]/40" title="تفاصيل القطعة">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-3 py-16 text-center text-[#F5F3EF]/60">
                                لا توجد أعمال فنية معروضة حالياً. يمكنك إضافتها من لوحة التحكم.
                            </div>
                        @endforelse
                    </div>
                </section>

                <!-- Values Section (#values) -->
                <section id="values" class="mx-auto max-w-6xl px-5 py-20 sm:px-8 sm:py-28">
                    <div class="mb-16 text-center">
                        <span class="mb-2 block text-xs font-semibold uppercase tracking-[0.3em] text-[#E8B4B8]">ركائزنا</span>
                        <h2 class="font-['Reem_Kufi'] text-3xl font-bold text-[#F5F3EF] sm:text-5xl">قيم العمل والحرفية</h2>
                        <div class="mx-auto mt-4 h-0.5 w-20 rounded-full bg-gradient-to-l from-[#E8B4B8] to-[#7FB8B8]"></div>
                    </div>

                    <div class="grid grid-cols-1 gap-6 sm:gap-8 md:grid-cols-3">
                        <!-- Value 1 -->
                        <div class="glass-panel rounded-2xl p-8 text-center transition-all duration-300 hover:border-[#E8B4B8]/30 sm:p-10">
                            <span class="mb-4 block font-['Reem_Kufi'] text-5xl font-bold text-[#E8B4B8]">١٠٠٪</span>
                            <h3 class="mb-3 font-['Reem_Kufi'] text-xl font-bold text-[#F5F3EF]">صناعة يدوية ١٠٠٪</h3>
                            <p class="text-sm leading-relaxed text-[#F5F3EF]/65">تُشكّل من المواد الخام مع الاهتمام بأدق تفاصيل الجودة والتناسق الجمالي لتعيش كذكرى دائمة.</p>
                        </div>

                        <!-- Value 2 -->
                        <div class="glass-panel rounded-2xl p-8 text-center transition-all duration-300 hover:border-[#E8B4B8]/30 sm:p-10">
                            <span class="mb-4 block font-['Reem_Kufi'] text-5xl font-bold text-[#E8B4B8]">٠٢</span>
                            <h3 class="mb-3 font-['Reem_Kufi'] text-xl font-bold text-[#F5F3EF]">إنتاج محدود ومستدام</h3>
                            <p class="text-sm leading-relaxed text-[#F5F3EF]/65">نبتعد عن الإنتاج الكمي الضار؛ كل قطعة تُصنع باكتفاء وعناية لتقليل الهدر وضمان المستوى الفني الرفيع.</p>
                        </div>

                        <!-- Value 3 -->
                        <div class="glass-panel rounded-2xl p-8 text-center transition-all duration-300 hover:border-[#E8B4B8]/30 sm:p-10">
                            <span class="mb-4 block font-['Reem_Kufi'] text-5xl font-bold text-[#E8B4B8]">٠٣</span>
                            <h3 class="mb-3 font-['Reem_Kufi'] text-xl font-bold text-[#F5F3EF]">فرادة لا تتكرر</h3>
                            <p class="text-sm leading-relaxed text-[#F5F3EF]/65">العمل اليدوي يجعل كل قطعة فريدة بذاتها، فلا توجد قطعتان متطابقتان تمامًا، لتكون قطعتك حصرية لك.</p>
                        </div>
                    </div>
                </section>

                <!-- Custom Process Section (#custom) -->
                <section id="custom" class="mx-auto max-w-6xl px-5 py-20 sm:px-8 sm:py-28">
                    <div class="mb-16 text-center">
                        <span class="mb-2 block text-xs font-semibold uppercase tracking-[0.3em] text-[#E8B4B8]">التفصيل الخاص</span>
                        <h2 class="font-['Reem_Kufi'] text-3xl font-bold text-[#F5F3EF] sm:text-5xl">مراحل تنفيذ طلبك الخاص</h2>
                        <div class="mx-auto mt-4 h-0.5 w-20 rounded-full bg-gradient-to-l from-[#E8B4B8] to-[#7FB8B8]"></div>
                    </div>

                    <div class="grid grid-cols-1 gap-6 sm:gap-8 md:grid-cols-3">
                        <!-- Step 1 -->
                        <div class="glass-panel group relative rounded-2xl p-8 text-right transition-all hover:border-[#E8B4B8]/40 sm:p-9">
                            <span class="mb-4 block font-['Reem_Kufi'] text-4xl font-bold text-[#F5F3EF]/20 transition-colors group-hover:text-[#E8B4B8]/40">٠١</span>
                            <h3 class="mb-2.5 font-['Reem_Kufi'] text-xl font-bold text-[#F5F3EF]">مشاركة الفكرة</h3>
                            <p class="text-sm leading-relaxed text-[#F5F3EF]/65">تشاركونا رؤيتكم، درجات الألوان المطلوبة، الاسم أو العبارة التذكارية، والمقاس المناسب.</p>
                        </div>

                        <!-- Step 2 -->
                        <div class="glass-panel group relative rounded-2xl p-8 text-right transition-all hover:border-[#E8B4B8]/40 sm:p-9">
                            <span class="mb-4 block font-['Reem_Kufi'] text-4xl font-bold text-[#F5F3EF]/20 transition-colors group-hover:text-[#E8B4B8]/40">٠٢</span>
                            <h3 class="mb-2.5 font-['Reem_Kufi'] text-xl font-bold text-[#F5F3EF]">التصميم والتشكيل</h3>
                            <p class="text-sm leading-relaxed text-[#F5F3EF]/65">بعد الاتفاق على التفاصيل، يتم تجهيز المواد والبدء في الرسم والتطريز اليدوي بخطوات دقيقة وهادئة.</p>
                        </div>

                        <!-- Step 3 -->
                        <div class="glass-panel group relative rounded-2xl p-8 text-right transition-all hover:border-[#E8B4B8]/40 sm:p-9">
                            <span class="mb-4 block font-['Reem_Kufi'] text-4xl font-bold text-[#F5F3EF]/20 transition-colors group-hover:text-[#E8B4B8]/40">٠٣</span>
                            <h3 class="mb-2.5 font-['Reem_Kufi'] text-xl font-bold text-[#F5F3EF]">التشطيب والتغليف الآمن</h3>
                            <p class="text-sm leading-relaxed text-[#F5F3EF]/65">تُفحص القطعة بعناية، وتُختم بختم Sarah الذهبي، ثم تُغلف بطريقة أنيقة وفاخرة للشحن الآمن لباب منزلك.</p>
                        </div>
                    </div>
                </section>

                <!-- Contact Section (#contact) -->
                <section id="contact" class="mx-auto max-w-5xl px-5 py-20 sm:px-8 sm:py-28">
                    <div class="glass-panel-glow relative overflow-hidden rounded-3xl p-8 sm:p-14">
                        <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-2">

                            <!-- Contact Info (Right) -->
                            <div class="text-right">
                                <span class="mb-2 block text-xs font-semibold uppercase tracking-[0.25em] text-[#E8B4B8]">تواصل مباشر</span>
                                <h2 class="mb-4 font-['Reem_Kufi'] text-3xl font-bold text-[#F5F3EF] sm:text-4xl">لِنصنع شيئًا معًا</h2>
                                <p class="mb-8 text-sm leading-relaxed text-[#F5F3EF]/70 sm:text-base">
                                    للتواصل والطلبات الخاصة والاستفسارات، نسعد بمراسلتكم مباشرة عبر واتساب، إنستغرام، تيك توك، أو من خلال إرسال النموذج.
                                </p>

                                <div class="space-y-3.5">
                                    <!-- Instagram Button -->
                                    <a href="https://www.instagram.com/sarah.art.92/" target="_blank"
                                        class="inline-flex w-full items-center justify-between gap-4 rounded-2xl border border-[#E8B4B8]/40 bg-[#13171D]/40 px-6 py-3.5 text-sm font-semibold text-[#E8B4B8] transition-all hover:bg-[#E8B4B8] hover:text-[#0B0E11] sm:w-auto">
                                        <span class="inline-flex items-center gap-2.5">
                                            <svg width="14" height="14" style="width: 14px; height: 14px;" class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                                                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                                                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                                            </svg>
                                            <span>إنستغرام: @sarah.art.92</span>
                                        </span>
                                        <span>إرسال رسالة ←</span>
                                    </a>

                                    <!-- TikTok Button -->
                                    <a href="https://www.tiktok.com/@sarah.art.92" target="_blank"
                                        class="inline-flex w-full items-center justify-between gap-4 rounded-2xl border border-white/20 bg-[#13171D]/40 px-6 py-3.5 text-sm font-semibold text-[#F5F3EF] transition-all hover:border-[#E8B4B8] hover:bg-white/10 hover:text-[#E8B4B8] sm:w-auto">
                                        <span class="inline-flex items-center gap-2.5">
                                            <svg width="14" height="14" style="width: 14px; height: 14px;" class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="white">
                                                <path d="M19.589 6.686a4.793 4.793 0 0 1-3.77-4.245V2h-3.445v13.672a2.896 2.896 0 0 1-5.201 1.743l-.068-.114a2.892 2.892 0 0 1 2.373-4.526c.307 0 .605.048.887.137V9.378a6.335 6.335 0 0 0-.887-.063c-3.528 0-6.388 2.86-6.388 6.388s2.86 6.388 6.388 6.388c3.527 0 6.387-2.86 6.387-6.388V8.718a8.21 8.21 0 0 0 4.724 1.488V6.76a4.83 4.83 0 0 1-1.008-.074z"/>
                                            </svg>
                                            <span>تيك توك: @sarah.art.92</span>
                                        </span>
                                        <span>متابعة الحساب ←</span>
                                    </a>

                                    <!-- WhatsApp Button -->
                                    <a :href="'https://wa.me/966531933560?text=' + encodeURIComponent('مرحباً سارة آرت، أود الاستفسار عن تفصيل قطعة فنية خاصة ✨')" target="_blank"
                                        class="inline-flex w-full items-center justify-between gap-4 rounded-2xl border border-[#7FB8B8]/40 bg-[#13171D]/40 px-6 py-3.5 text-sm font-semibold text-[#7FB8B8] transition-all hover:bg-[#7FB8B8] hover:text-[#0B0E11] sm:w-auto">
                                        <span class="inline-flex items-center gap-2.5">
                                            <svg width="14" height="14" style="width: 14px; height: 14px;" class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="white">
                                                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                                            </svg>
                                            <span>واتساب مباشر: 0531933560 966+</span>
                                        </span>
                                        <span>محادثة فورية ←</span>
                                    </a>
                                </div>
                            </div>

                            <!-- Contact Form (Left) -->
                            <form @submit.prevent="submitContactForm()" class="space-y-4 text-right">
                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                    <div>
                                        <label class="mb-1.5 block text-xs text-[#F5F3EF]/70">الاسم الكريم</label>
                                        <input type="text" x-model="contactForm.name" required placeholder="مثال: منيرة الأحمد"
                                            class="w-full rounded-xl border border-white/10 bg-[#0B0E11]/90 px-4 py-3 text-sm text-[#F5F3EF] transition-colors placeholder:text-[#F5F3EF]/30 focus:border-[#E8B4B8] focus:outline-none">
                                    </div>
                                    <div>
                                        <label class="mb-1.5 block text-xs text-[#F5F3EF]/70">البريد أو رقم التواصل</label>
                                        <input type="text" x-model="contactForm.contact" required placeholder="05xxxxxxxx أو البريد"
                                            class="w-full rounded-xl border border-white/10 bg-[#0B0E11]/90 px-4 py-3 text-sm text-[#F5F3EF] transition-colors placeholder:text-[#F5F3EF]/30 focus:border-[#E8B4B8] focus:outline-none">
                                    </div>
                                </div>

                                <div>
                                    <label class="mb-1.5 block text-xs text-[#F5F3EF]/70">نوع الطلب</label>
                                    <select x-model="contactForm.type"
                                        class="w-full rounded-xl border border-white/10 bg-[#0B0E11]/90 px-4 py-3 text-sm text-[#F5F3EF] transition-colors focus:border-[#E8B4B8] focus:outline-none">
                                        <option value="تاج تخرج خاص">تاج تخرج مطرز ومرسوم</option>
                                        <option value="لوحة فنية وبورتريه">لوحة فنية مخصصة</option>
                                        <option value="هدية فنية وتذكار">هدية خاصة وتذكار</option>
                                        <option value="استفسار عام">استفسار عام</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="mb-1.5 block text-xs text-[#F5F3EF]/70">أخبرنا عن فكرتك ومناسبتك</label>
                                    <textarea x-model="contactForm.message" required rows="4" placeholder="الاسم المطلوب كتابته، درجات الألوان، المقاس، أو موعد المناسبة..."
                                        class="w-full rounded-xl border border-white/10 bg-[#0B0E11]/90 px-4 py-3 text-sm text-[#F5F3EF] transition-colors placeholder:text-[#F5F3EF]/30 focus:border-[#E8B4B8] focus:outline-none"></textarea>
                                </div>

                                <button type="submit"
                                    class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#E8B4B8] px-6 py-3.5 font-bold text-[#0B0E11] shadow-md transition-all duration-300 hover:bg-[#F5F3EF]">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                                    </svg>
                                    <span>إرسال الطلب والتواصل عبر واتساب</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </section>
            </main>

            <!-- Footer -->
            <footer class="relative z-10 border-t border-white/5 bg-[#07090B] px-6 py-10 text-xs text-[#F5F3EF]/50 sm:px-8">
                <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-6 sm:flex-row">
                    <div class="flex items-center gap-3">
                        <img src="/images/sarah-logo.jpg" alt="سارة آرت" class="h-7 w-7 rounded-full object-cover">
                        <span class="font-['Reem_Kufi'] text-sm font-bold text-[#F5F3EF]">سارة آرت | Sarah Art</span>
                        <span class="text-white/20">|</span>
                        <p>© ٢٠٢٦ سارة آرت — جميع الحقوق محفوظة</p>
                    </div>
                    <div class="flex items-center gap-6">
                        <a href="#about" class="transition-colors hover:text-[#E8B4B8]">عن المتجر</a>
                        <a href="#archive" class="transition-colors hover:text-[#E8B4B8]">المقتنيات</a>
                        <a href="https://www.instagram.com/sarah.art.92/" target="_blank" class="inline-flex items-center gap-1.5 whitespace-nowrap transition-colors hover:text-[#E8B4B8]">
                            <svg width="12" height="12" style="width: 12px; height: 12px;" class="h-3 w-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                            </svg>
                            <span>إنستغرام</span>
                        </a>
                        <a href="https://www.tiktok.com/@sarah.art.92" target="_blank" class="inline-flex items-center gap-1.5 whitespace-nowrap transition-colors hover:text-[#7FB8B8]">
                            <svg width="12" height="12" style="width: 12px; height: 12px;" class="h-3 w-3 shrink-0" viewBox="0 0 24 24" fill="white">
                                <path d="M19.589 6.686a4.793 4.793 0 0 1-3.77-4.245V2h-3.445v13.672a2.896 2.896 0 0 1-5.201 1.743l-.068-.114a2.892 2.892 0 0 1 2.373-4.526c.307 0 .605.048.887.137V9.378a6.335 6.335 0 0 0-.887-.063c-3.528 0-6.388 2.86-6.388 6.388s2.86 6.388 6.388 6.388c3.527 0 6.387-2.86 6.387-6.388V8.718a8.21 8.21 0 0 0 4.724 1.488V6.76a4.83 4.83 0 0 1-1.008-.074z"/>
                            </svg>
                            <span>تيك توك</span>
                        </a>
                        <a href="#top" class="flex items-center gap-1 text-[#E8B4B8] transition-colors hover:text-[#E8B4B8]">
                            <span>صُنع بحب وإتقان</span>
                            <span>↑</span>
                        </a>
                    </div>
                </div>
            </footer>

            <!-- 3. Interactive Artwork Customization Modal -->
            <div x-show="modalOpen" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 p-4 backdrop-blur-md sm:p-6" style="display: none;">
                <div @click.away="modalOpen = false" class="glass-panel-glow relative max-h-[90vh] w-full max-w-3xl overflow-y-auto rounded-3xl p-6 sm:p-8">

                    <!-- Close Button -->
                    <button @click="modalOpen = false" class="absolute left-5 top-5 rounded-full bg-white/10 p-2 text-[#F5F3EF] hover:bg-white/20" aria-label="إغلاق">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>

                    <div class="grid grid-cols-1 items-center gap-8 text-right md:grid-cols-2" x-if="activeArtwork">
                        <!-- Artwork Image -->
                        <div class="relative h-80 overflow-hidden rounded-2xl bg-black/40 sm:h-96">
                            <img :src="activeArtwork?.image" :alt="activeArtwork?.name" class="h-full w-full object-cover">
                            <span class="absolute right-3 top-3 rounded-full bg-[#13171D]/90 px-3 py-1 text-xs font-bold text-[#E8B4B8] backdrop-blur" x-text="activeArtwork?.price + ' ر.س'"></span>
                        </div>

                        <!-- Details & Customization -->
                        <div class="space-y-4">
                            <span class="text-xs font-medium text-[#7FB8B8]" x-text="activeArtwork?.category"></span>
                            <h3 class="font-['Reem_Kufi'] text-2xl font-bold text-[#F5F3EF]" x-text="activeArtwork?.name"></h3>
                            <p class="font-mono text-xs text-[#F5F3EF]/50" x-text="activeArtwork?.nameEn"></p>
                            <p class="text-sm leading-relaxed text-[#F5F3EF]/75" x-text="activeArtwork?.desc"></p>

                            <!-- Customization Fields -->
                            <div class="space-y-3 border-t border-white/10 pt-4">
                                <h4 class="text-xs font-bold text-[#E8B4B8]">خيارات التخصيص حسب رغبتك:</h4>
                                <div>
                                    <label class="mb-1 block text-[11px] text-[#F5F3EF]/60">الاسم أو النص المطلوب إضافته:</label>
                                    <input type="text" x-model="modalCustom.text" placeholder="مثال: منيرة 2026 أو عبارة إهداء"
                                        class="w-full rounded-xl border border-white/10 bg-[#0B0E11] px-3.5 py-2 text-xs text-[#F5F3EF] focus:border-[#E8B4B8] focus:outline-none">
                                </div>
                                <div>
                                    <label class="mb-1 block text-[11px] text-[#F5F3EF]/60">تفضيل درجات الألوان:</label>
                                    <input type="text" x-model="modalCustom.colors" placeholder="مثال: نفس المعروض أو ذهبي مع كحلي"
                                        class="w-full rounded-xl border border-white/10 bg-[#0B0E11] px-3.5 py-2 text-xs text-[#F5F3EF] focus:border-[#E8B4B8] focus:outline-none">
                                </div>
                            </div>

                            <!-- Buttons -->
                            <div class="flex flex-col gap-3 pt-2 sm:flex-row">
                                <button @click="addModalToCart()"
                                    class="flex-1 rounded-xl bg-gradient-to-l from-[#E8B4B8] to-[#7FB8B8] py-3 text-xs font-bold text-[#0B0E11] transition-opacity hover:opacity-90">
                                    إضافة للسلة مع التخصيص
                                </button>
                                <button @click="orderSingleWhatsApp()"
                                    class="flex items-center justify-center gap-1.5 rounded-xl border border-[#7FB8B8] px-4 py-3 text-xs font-bold text-[#7FB8B8] transition-colors hover:bg-[#7FB8B8] hover:text-[#0B0E11]">
                                    <span>طلب واتساب فوري</span>
                                    <span>←</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 4. Interactive Slide-over Cart Drawer -->
            <div x-show="cartOpen" x-transition.opacity class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm" style="display: none;">
                <div @click.away="cartOpen = false" class="fixed bottom-0 left-0 top-0 z-50 flex w-full flex-col border-r border-white/10 bg-[#10141A] p-6 text-right shadow-2xl sm:w-[420px]">

                    <!-- Drawer Header -->
                    <div class="flex items-center justify-between border-b border-white/10 pb-5">
                        <div class="flex items-center gap-2.5">
                            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-[#E8B4B8]/20 text-[#E8B4B8]">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-['Reem_Kufi'] text-lg font-bold text-[#F5F3EF]">سلة المقتنيات</h3>
                                <span class="text-xs text-[#F5F3EF]/50" x-text="cartTotalCount + ' قطع مختارة'"></span>
                            </div>
                        </div>
                        <button @click="cartOpen = false" class="rounded-full p-2 text-[#F5F3EF]/50 hover:text-white" aria-label="إغلاق">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <!-- Cart Items List -->
                    <div class="flex-1 space-y-4 overflow-y-auto py-5">
                        <template x-if="cartItems.length === 0">
                            <div class="flex h-full flex-col items-center justify-center space-y-3 text-center text-[#F5F3EF]/40">
                                <div class="flex h-14 w-14 items-center justify-center rounded-full bg-white/5 text-[#E8B4B8]">
                                    <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                    </svg>
                                </div>
                                <p class="text-sm">سلتك فارغة حالياً</p>
                                <a href="#archive" @click="cartOpen = false" class="text-xs text-[#E8B4B8] hover:underline">تصفح القطع المتوفرة</a>
                            </div>
                        </template>

                        <template x-for="(item, index) in cartItems" :key="index">
                            <div class="flex items-center gap-3 rounded-xl border border-white/5 bg-[#14181D] p-3.5">
                                <img :src="item.image" :alt="item.name" class="h-16 w-16 rounded-lg object-cover">
                                <div class="min-w-0 flex-1">
                                    <h4 class="truncate font-['Reem_Kufi'] text-sm font-bold text-[#F5F3EF]" x-text="item.name"></h4>
                                    <span class="text-xs font-semibold text-[#E8B4B8]" x-text="item.price + ' ر.س'"></span>
                                    <template x-if="item.custom?.text">
                                        <p class="truncate text-[11px] text-[#7FB8B8]" x-text="'النص: ' + item.custom.text"></p>
                                    </template>
                                    <div class="mt-2 flex items-center gap-2">
                                        <button @click="decreaseQty(index)" class="flex h-6 w-6 items-center justify-center rounded bg-white/10 text-xs hover:bg-white/20">-</button>
                                        <span class="text-xs font-bold" x-text="item.qty"></span>
                                        <button @click="increaseQty(index)" class="flex h-6 w-6 items-center justify-center rounded bg-white/10 text-xs hover:bg-white/20">+</button>
                                    </div>
                                </div>
                                <button @click="removeItem(index)" class="p-1 text-[#F5F3EF]/30 hover:text-red-400" title="حذف">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>
                        </template>
                    </div>

                    <!-- Drawer Footer & Checkout -->
                    <div class="space-y-4 border-t border-white/10 pt-5" x-show="cartItems.length > 0">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-[#F5F3EF]/70">المجموع الكلي التقديري:</span>
                            <span class="font-['Reem_Kufi'] text-xl font-bold text-[#E8B4B8]" x-text="cartTotalPrice + ' ر.س'"></span>
                        </div>

                        <button @click="checkoutWhatsApp()"
                            class="flex w-full items-center justify-center gap-2 rounded-xl bg-gradient-to-l from-[#E8B4B8] via-[#F2C7CB] to-[#7FB8B8] py-4 text-sm font-bold text-[#0B0E11] shadow-lg transition-opacity hover:opacity-95">
                            <span>إتمام الطلب عبر واتساب ✨</span>
                            <span>←</span>
                        </button>
                        <p class="text-center text-[11px] text-[#F5F3EF]/40">سيتم فتح محادثة مباشرة مع سارة لتأكيد الألوان والتسليم.</p>
                    </div>
                </div>
            </div>

        </div>

        <script>
            // Celestial Starfield Animation (Stardust & 4-Pointed Sparkle Stars)
            (function initCelestialStars() {
                const canvas = document.getElementById('celestial-stars-canvas');
                if (!canvas) return;
                const ctx = canvas.getContext('2d');
                let width = 0,
                    height = 0,
                    dpr = 1;
                let stars = [];
                let sparkles = [];
                let mouse = {
                    x: 0.5,
                    y: 0.5,
                    targetX: 0.5,
                    targetY: 0.5
                };

                function resize() {
                    dpr = Math.min(window.devicePixelRatio || 1, 2);
                    width = window.innerWidth;
                    height = window.innerHeight;
                    canvas.width = Math.floor(width * dpr);
                    canvas.height = Math.floor(height * dpr);
                    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
                    initStars();
                }

                function initStars() {
                    stars = [];
                    sparkles = [];

                    // 1. Tiny Stardust & Pinpoint Twinkling Stars
                    const count = Math.floor((width * height) / 7500);
                    const colors = [
                        'rgba(245, 243, 239, ', // Pearl White
                        'rgba(255, 255, 255, ', // Brilliant White
                        'rgba(232, 180, 184, ', // Blush Rose Gold
                        'rgba(242, 199, 203, ', // Soft Rose
                        'rgba(127, 184, 184, ' // Ethereal Mint / Teal
                    ];

                    for (let i = 0; i < count; i++) {
                        stars.push({
                            x: Math.random() * width,
                            y: Math.random() * height,
                            radius: Math.random() * 1.5 + 0.4,
                            baseAlpha: Math.random() * 0.45 + 0.2,
                            amp: Math.random() * 0.35 + 0.15,
                            speed: Math.random() * 0.0025 + 0.001,
                            phase: Math.random() * Math.PI * 2,
                            colorPrefix: colors[Math.floor(Math.random() * colors.length)],
                            driftX: (Math.random() - 0.5) * 0.06,
                            driftY: (Math.random() - 0.5) * 0.06,
                            depth: Math.random() * 0.6 + 0.4
                        });
                    }

                    // 2. Signature 4-Pointed Sparkle Stars (Matching Sarah Logo Geometry)
                    const sparkleCount = Math.floor((width * height) / 50000) + 14;
                    for (let i = 0; i < sparkleCount; i++) {
                        sparkles.push({
                            x: Math.random() * width,
                            y: Math.random() * height,
                            size: Math.random() * 9 + 6,
                            glowRadius: Math.random() * 20 + 10,
                            speed: Math.random() * 0.003 + 0.0015,
                            phase: Math.random() * Math.PI * 2,
                            rotation: Math.random() * Math.PI,
                            rotSpeed: (Math.random() - 0.5) * 0.0012,
                            color: colors[Math.floor(Math.random() * colors.length)],
                            depth: Math.random() * 0.8 + 0.5
                        });
                    }
                }

                function drawSparkleStar(ctx, x, y, size, rotation, color) {
                    ctx.save();
                    ctx.translate(x, y);
                    ctx.rotate(rotation);

                    // Draw 4-pointed diamond star with concave quadratic flares
                    ctx.beginPath();
                    ctx.moveTo(0, -size);
                    ctx.quadraticCurveTo(0, 0, size, 0);
                    ctx.quadraticCurveTo(0, 0, 0, size);
                    ctx.quadraticCurveTo(0, 0, -size, 0);
                    ctx.quadraticCurveTo(0, 0, 0, -size);
                    ctx.closePath();
                    ctx.fillStyle = color;
                    ctx.fill();

                    // Inner brilliant core
                    const inner = size * 0.42;
                    ctx.beginPath();
                    ctx.moveTo(0, -inner);
                    ctx.lineTo(inner, 0);
                    ctx.lineTo(0, inner);
                    ctx.lineTo(-inner, 0);
                    ctx.closePath();
                    ctx.fillStyle = '#FFFFFF';
                    ctx.fill();

                    ctx.restore();
                }

                function animate(time) {
                    ctx.clearRect(0, 0, width, height);

                    // Ethereal subtle mouse parallax
                    mouse.x += (mouse.targetX - mouse.x) * 0.03;
                    mouse.y += (mouse.targetY - mouse.y) * 0.03;
                    const offsetX = (mouse.x - 0.5) * 22;
                    const offsetY = (mouse.y - 0.5) * 22;

                    // 1. Render Stardust
                    for (let i = 0; i < stars.length; i++) {
                        const s = stars[i];
                        s.x += s.driftX;
                        s.y += s.driftY;
                        if (s.x < 0) s.x = width;
                        if (s.x > width) s.x = 0;
                        if (s.y < 0) s.y = height;
                        if (s.y > height) s.y = 0;

                        const alpha = Math.max(0, Math.min(1, s.baseAlpha + Math.sin(time * s.speed + s.phase) * s.amp));
                        const px = s.x + offsetX * s.depth;
                        const py = s.y + offsetY * s.depth;

                        ctx.beginPath();
                        ctx.arc(px, py, s.radius, 0, Math.PI * 2);
                        ctx.fillStyle = s.colorPrefix + alpha + ')';
                        ctx.fill();
                    }

                    // 2. Render 4-Pointed Sparkle Stars
                    for (let i = 0; i < sparkles.length; i++) {
                        const sp = sparkles[i];
                        sp.rotation += sp.rotSpeed;
                        const alpha = Math.max(0, Math.min(1, 0.35 + Math.sin(time * sp.speed + sp.phase) * 0.55));
                        if (alpha <= 0.03) continue;

                        const px = sp.x + offsetX * sp.depth;
                        const py = sp.y + offsetY * sp.depth;

                        // Radiant ambient glow behind sparkle
                        const glowGrad = ctx.createRadialGradient(px, py, 0, px, py, sp.glowRadius * alpha);
                        glowGrad.addColorStop(0, sp.color + (alpha * 0.4) + ')');
                        glowGrad.addColorStop(0.5, sp.color + (alpha * 0.12) + ')');
                        glowGrad.addColorStop(1, 'transparent');
                        ctx.fillStyle = glowGrad;
                        ctx.beginPath();
                        ctx.arc(px, py, sp.glowRadius * alpha, 0, Math.PI * 2);
                        ctx.fill();

                        // Sharp 4-point star body
                        drawSparkleStar(ctx, px, py, sp.size * (0.65 + alpha * 0.45), sp.rotation, sp.color + alpha + ')');
                    }

                    requestAnimationFrame(animate);
                }

                window.addEventListener('resize', resize);
                window.addEventListener('mousemove', (e) => {
                    mouse.targetX = e.clientX / window.innerWidth;
                    mouse.targetY = e.clientY / window.innerHeight;
                });

                resize();
                requestAnimationFrame(animate);
            })();
        </script>
    </body>

</html>
