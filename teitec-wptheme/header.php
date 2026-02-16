<!doctype html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;500;700&display=swap" rel="stylesheet">
    <?php wp_head(); ?>
</head>

<body <?php body_class('bg-gray-50'); ?>>
    <!-- Header -->
    <header class="bg-white shadow-sm fixed w-full top-0 z-50">
        <div class="container mx-auto px-4 flex justify-between items-center h-20">
            <div class="flex items-center gap-4">
                <div class="flex flex-col">
                    <span class="text-xs text-gray-500 font-bold">太陽光発電ならテイテック</span>
                    <span class="text-2xl font-bold tracking-wider text-gray-800">TEITEC</span>
                </div>
            </div>

            <div class="hidden md:flex items-center gap-6">
                <nav class="flex gap-6 text-sm font-bold text-gray-600 mr-4">
                    <a href="#news" class="hover:text-primary transition-colors">お知らせ</a>
                    <a href="#merit" class="hover:text-primary transition-colors">メリット</a>
                    <a href="#about" class="hover:text-primary transition-colors">私たちについて</a>
                    <a href="#promise" class="hover:text-primary transition-colors">3つの約束</a>
                    <a href="#flow" class="hover:text-primary transition-colors">導入の流れ</a>
                    <a href="#faq" class="hover:text-primary transition-colors">よくあるご質問</a>
                </nav>
                <div class="flex flex-col items-end border-l pl-6 border-gray-200">
                    <span class="text-xs text-gray-500 font-bold">お気軽にご相談ください</span>
                    <span class="text-xl font-bold text-primary font-mono tracking-wider">0120-123-456</span>
                </div>
            </div>
            <!-- Mobile Menu Button -->
            <button id="menu-btn" class="md:hidden text-gray-800 focus:outline-none z-50 relative">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16">
                    </path>
                </svg>
            </button>

            <!-- Mobile Menu Overlay -->
            <div id="mobile-menu"
                class="fixed inset-0 bg-white/95 backdrop-blur-sm z-40 transform translate-x-full transition-transform duration-300 ease-in-out md:hidden flex items-center justify-center">
                <nav class="flex flex-col gap-8 text-center text-xl font-bold text-gray-800">
                    <a href="#news" class="mobile-link hover:text-primary transition-colors">お知らせ</a>
                    <a href="#merit" class="mobile-link hover:text-primary transition-colors">メリット</a>
                    <a href="#about" class="mobile-link hover:text-primary transition-colors">私たちについて</a>
                    <a href="#promise" class="mobile-link hover:text-primary transition-colors">3つの約束</a>
                    <a href="#flow" class="mobile-link hover:text-primary transition-colors">導入の流れ</a>
                    <a href="#faq" class="mobile-link hover:text-primary transition-colors">よくあるご質問</a>
                    <a href="#contact"
                        class="mobile-link bg-primary text-white px-8 py-3 rounded-full shadow-lg hover:bg-red-700 transition-colors">お問い合わせ</a>
                </nav>
            </div>
        </div>
    </header>