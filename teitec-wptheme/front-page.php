<?php get_header(); ?>

<!-- Hero Section -->
<section class="relative pt-20 h-[600px] md:h-[800px] overflow-hidden">
    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/hero.png" alt="Happy Family with Solar Home"
        class="absolute inset-0 w-full h-full object-cover" />
    <div class="absolute inset-0 bg-gradient-to-r from-black/10 to-transparent"></div>

    <!-- Red Box Overlay -->
    <div
        class="absolute bottom-0 left-0 md:bottom-20 md:left-20 bg-primary/90 text-white p-8 md:p-12 max-w-xl backdrop-blur-sm rounded-tr-3xl shadow-2xl">
        <div class="text-sm font-bold mb-2 tracking-widest uppercase opacity-90 animate-fade-in-up"
            style="animation-delay: 0.2s; opacity: 0;">Total Support for Your Life</div>
        <h1 class="text-3xl md:text-5xl font-bold leading-tight mb-6 animate-fade-in-up"
            style="animation-delay: 0.4s; opacity: 0;">
            太陽と暮らす。<br />
            未来をつくる。
        </h1>
        <p class="mb-8 text-white/90 leading-relaxed font-medium animate-fade-in-up"
            style="animation-delay: 0.6s; opacity: 0;">
            施工実績5,000件突破。<br />
            地域密着の安心アフターサポートで、<br />
            あなたのエコな暮らしを支えます。
        </p>
        <a href="#contact"
            class="inline-block bg-white text-primary px-8 py-3 rounded-full font-bold hover:bg-gray-100 transition-colors animate-fade-in-up"
            style="animation-delay: 0.8s; opacity: 0;">
            無料シミュレーションはこちら
        </a>
    </div>
</section>

<!-- News Section -->
<section id="news" class="py-16 md:py-24 bg-white">
    <div class="container mx-auto px-4 max-w-4xl">
        <h2 class="text-4xl font-bold text-center mb-2">NEWS</h2>
        <p class="text-center text-gray-500 mb-12 text-sm tracking-widest">お知らせ</p>

        <div class="space-y-4">
            <a href="#"
                class="group block border-b border-gray-100 pb-4 hover:bg-gray-50 transition-colors p-4 rounded-lg">
                <div class="flex flex-col md:flex-row md:items-center gap-4">
                    <span class="text-gray-400 text-sm font-mono">2026.01.08</span>
                    <span
                        class="bg-primary text-white text-xs px-2 py-1 rounded inline-block w-20 text-center">イベント</span>
                    <span class="group-hover:text-primary transition-colors font-medium">週末の「太陽光発電・蓄電池
                        無料相談会」開催のお知らせ</span>
                </div>
            </a>
            <a href="#"
                class="group block border-b border-gray-100 pb-4 hover:bg-gray-50 transition-colors p-4 rounded-lg">
                <div class="flex flex-col md:flex-row md:items-center gap-4">
                    <span class="text-gray-400 text-sm font-mono">2025.12.20</span>
                    <span
                        class="bg-gray-600 text-white text-xs px-2 py-1 rounded inline-block w-20 text-center">お知らせ</span>
                    <span class="group-hover:text-primary transition-colors font-medium">年末年始の休業について</span>
                </div>
            </a>
            <a href="#"
                class="group block border-b border-gray-100 pb-4 hover:bg-gray-50 transition-colors p-4 rounded-lg">
                <div class="flex flex-col md:flex-row md:items-center gap-4">
                    <span class="text-gray-400 text-sm font-mono">2025.11.15</span>
                    <span
                        class="bg-primary text-white text-xs px-2 py-1 rounded inline-block w-20 text-center">実績</span>
                    <span class="group-hover:text-primary transition-colors font-medium">施工実績が5,000件を突破しました</span>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- Merit Section -->
<section id="merit" class="py-20 bg-gray-50">
    <div class="container mx-auto px-4 max-w-6xl">
        <h2 class="text-4xl font-bold text-center mb-2">MERIT</h2>
        <p class="text-center text-gray-500 mb-16 text-sm tracking-widest">太陽光発電のメリット</p>

        <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-white p-8 rounded-xl shadow-sm text-center">
                <div
                    class="w-20 h-20 bg-yellow-50 rounded-full flex items-center justify-center mx-auto mb-6 text-yellow-500">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                        </path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-4">電気代を大幅削減</h3>
                <p class="text-gray-600 text-sm leading-relaxed">
                    自家発電した電気を使用することで、電力会社から買う電気を減らせます。余った電気は売電して収入にすることも可能です。
                </p>
            </div>
            <div class="bg-white p-8 rounded-xl shadow-sm text-center">
                <div
                    class="w-20 h-20 bg-blue-50 rounded-full flex items-center justify-center mx-auto mb-6 text-blue-500">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-4">停電時も安心</h3>
                <p class="text-gray-600 text-sm leading-relaxed">
                    災害などで停電しても、自立運転機能により太陽が出ている間は電気が使えます。蓄電池と組み合わせれば夜間も安心です。
                </p>
            </div>
            <div class="bg-white p-8 rounded-xl shadow-sm text-center">
                <div
                    class="w-20 h-20 bg-green-50 rounded-full flex items-center justify-center mx-auto mb-6 text-green-500">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                        </path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-4">環境への貢献</h3>
                <p class="text-gray-600 text-sm leading-relaxed">
                    CO2を排出しないクリーンなエネルギー。地球温暖化対策に貢献しながら、環境に優しい暮らしを実現できます。
                </p>
            </div>
        </div>
    </div>
</section>

<!-- About Us Section -->
<section id="about" class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="flex flex-col md:flex-row items-center gap-12 max-w-6xl mx-auto">
            <div class="w-full md:w-1/2">
                <div class="relative">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/panels_modern.png"
                        alt="High quality solar panels" class="rounded-lg shadow-xl w-full" />
                    <div class="absolute -bottom-6 -right-6 w-32 h-32 bg-primary rounded-lg -z-10 hidden md:block">
                    </div>
                </div>
            </div>
            <div class="w-full md:w-1/2">
                <span class="text-primary font-bold tracking-widest text-sm mb-2 block">ABOUT US</span>
                <h2 class="text-3xl md:text-4xl font-bold mb-6 leading-relaxed">
                    「売って終わり」ではない。<br />
                    一生涯のお付き合いを。
                </h2>
                <p class="text-gray-600 leading-8 mb-6">
                    私たちTEITECは、単にソーラーパネルを販売する会社ではありません。お客様のライフスタイルに合わせたエネルギー設計をご提案し、施工から数十年にわたるメンテナンスまで、責任を持ってサポートいたします。
                </p>
                <p class="text-gray-600 leading-8 mb-8">
                    自然エネルギーを通じて、家計にも地球にも優しい暮らしを。確かな技術力と、地域密着ならではの迅速な対応で、お客様の信頼にお応えします。
                </p>
                <a href="#"
                    class="text-primary font-bold border-b-2 border-primary pb-1 hover:text-red-700 hover:border-red-700 transition-colors">
                    私たちについてもっと詳しく →
                </a>
            </div>
        </div>
</section>

<!-- Promise Section -->
<section id="promise" class="py-20 bg-gray-50">
    <div class="container mx-auto px-4 max-w-6xl">
        <h2 class="text-4xl font-bold text-center mb-2">OUR PROMISE</h2>
        <p class="text-center text-gray-500 mb-16 text-sm tracking-widest">3つの約束</p>

        <div class="grid md:grid-cols-3 gap-8">
            <!-- Card 1 -->
            <div
                class="bg-white border border-gray-100 p-8 rounded-xl shadow-lg hover:shadow-xl transition-shadow text-center group">
                <div
                    class="w-16 h-16 bg-red-50 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:bg-primary transition-colors">
                    <svg class="w-8 h-8 text-primary group-hover:text-white transition-colors" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z">
                        </path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-4">丁寧なヒアリング</h3>
                <p class="text-gray-600 text-sm leading-relaxed">
                    専門用語を使わず、わかりやすい言葉で。お客様の不安や疑問が解消されるまで、じっくりとお話を伺います。
                </p>
            </div>

            <!-- Card 2 -->
            <div
                class="bg-white border border-gray-100 p-8 rounded-xl shadow-lg hover:shadow-xl transition-shadow text-center group">
                <div
                    class="w-16 h-16 bg-red-50 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:bg-primary transition-colors">
                    <svg class="w-8 h-8 text-primary group-hover:text-white transition-colors" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-4">最適なプラン提案</h3>
                <p class="text-gray-600 text-sm leading-relaxed">
                    家の形状、家族構成、電気使用量。それぞれの条件に合わせて、最もコストメリットの出るプランを作成します。
                </p>
            </div>

            <!-- Card 3 -->
            <div
                class="bg-white border border-gray-100 p-8 rounded-xl shadow-lg hover:shadow-xl transition-shadow text-center group">
                <div
                    class="w-16 h-16 bg-red-50 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:bg-primary transition-colors">
                    <svg class="w-8 h-8 text-primary group-hover:text-white transition-colors" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636">
                        </path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-4">しつこい営業はゼロ</h3>
                <p class="text-gray-600 text-sm leading-relaxed">
                    強引な訪問販売や電話営業は一切行いません。お客様のペースでご検討いただけるよう、安心できる環境を守ります。
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Flow Section -->
<section id="flow" class="py-20 bg-white">
    <div class="container mx-auto px-4 max-w-4xl">
        <h2 class="text-4xl font-bold text-center mb-2">FLOW</h2>
        <p class="text-center text-gray-500 mb-16 text-sm tracking-widest">導入までの流れ</p>

        <div
            class="space-y-8 relative before:absolute before:inset-0 before:ml-5 before:-translate-x-px md:before:mx-auto md:before:translate-x-0 before:h-full before:w-0.5 before:bg-gradient-to-b before:from-transparent before:via-slate-300 before:to-transparent">
            <!-- Step 1 -->
            <div
                class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active">
                <div
                    class="flex items-center justify-center w-10 h-10 rounded-full border border-white bg-slate-300 group-[.is-active]:bg-primary text-slate-500 group-[.is-active]:text-white shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 z-10 font-bold">
                    1
                </div>
                <div
                    class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] bg-white p-6 rounded-lg border border-gray-100 shadow-sm">
                    <h3 class="font-bold text-lg mb-2 text-gray-800">お問い合わせ</h3>
                    <p class="text-sm text-gray-600">お電話またはウェブサイトのお問い合わせフォームよりお気軽にご連絡ください。専門スタッフが親身に対応いたします。</p>
                </div>
            </div>
            <!-- Step 2 -->
            <div
                class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active">
                <div
                    class="flex items-center justify-center w-10 h-10 rounded-full border border-white bg-slate-300 group-[.is-active]:bg-primary text-slate-500 group-[.is-active]:text-white shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 z-10 font-bold">
                    2
                </div>
                <div
                    class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] bg-white p-6 rounded-lg border border-gray-100 shadow-sm">
                    <h3 class="font-bold text-lg mb-2 text-gray-800">現地調査・シミュレーション</h3>
                    <p class="text-sm text-gray-600">屋根の形状や日当たりなどを調査し、お客様に最適なプランと発電シミュレーション、お見積りを作成します。</p>
                </div>
            </div>
            <!-- Step 3 -->
            <div
                class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active">
                <div
                    class="flex items-center justify-center w-10 h-10 rounded-full border border-white bg-slate-300 group-[.is-active]:bg-primary text-slate-500 group-[.is-active]:text-white shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 z-10 font-bold">
                    3
                </div>
                <div
                    class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] bg-white p-6 rounded-lg border border-gray-100 shadow-sm">
                    <h3 class="font-bold text-lg mb-2 text-gray-800">ご契約</h3>
                    <p class="text-sm text-gray-600">プラン内容にご納得いただけましたら、ご契約となります。補助金の申請手続きなども代行いたします。</p>
                </div>
            </div>
            <!-- Step 4 -->
            <div
                class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active">
                <div
                    class="flex items-center justify-center w-10 h-10 rounded-full border border-white bg-slate-300 group-[.is-active]:bg-primary text-slate-500 group-[.is-active]:text-white shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 z-10 font-bold">
                    4
                </div>
                <div
                    class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] bg-white p-6 rounded-lg border border-gray-100 shadow-sm">
                    <h3 class="font-bold text-lg mb-2 text-gray-800">設置工事</h3>
                    <p class="text-sm text-gray-600">経験豊富な自社職人が、安全確実に施工いたします。工事期間は通常1〜2日程度です。</p>
                </div>
            </div>
            <!-- Step 5 -->
            <div
                class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active">
                <div
                    class="flex items-center justify-center w-10 h-10 rounded-full border border-white bg-slate-300 group-[.is-active]:bg-primary text-slate-500 group-[.is-active]:text-white shadow shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 z-10 font-bold">
                    5
                </div>
                <div
                    class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] bg-white p-6 rounded-lg border border-gray-100 shadow-sm">
                    <h3 class="font-bold text-lg mb-2 text-gray-800">アフターサポート</h3>
                    <p class="text-sm text-gray-600">設置後も定期点検を実施。万が一のトラブルにも迅速に対応し、長期にわたって安心をお届けします。</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Staff Section -->
<section id="staff" class="py-20 bg-gray-50">
    <div class="container mx-auto px-4 max-w-6xl">
        <h2 class="text-4xl font-bold text-center mb-2">STAFF PROFILE</h2>
        <p class="text-center text-gray-500 mb-16 text-sm tracking-widest">スタッフ紹介</p>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <!-- Staff 1 -->
            <div class="bg-white rounded-lg overflow-hidden shadow hover:shadow-lg transition-shadow">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/staff_1.png" alt="Staff Member"
                    class="w-full h-64 object-cover object-top hover:scale-105 transition-transform duration-500" />
                <div class="p-6">
                    <p class="text-xs text-gray-500 mb-1">営業部 / 課長</p>
                    <h3 class="font-bold text-lg mb-2">田中 健一</h3>
                    <p class="text-xs text-gray-400">Kenichi Tanaka</p>
                </div>
            </div>
            <!-- Staff 2 (Reuse same image for demo with css filter/crop variation if needed, or just same) -->
            <div class="bg-white rounded-lg overflow-hidden shadow hover:shadow-lg transition-shadow">
                <!-- In a real app we would have 4 different images. Using grayscale filter for variety in demo if desired, or just same. reusing same. -->
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/staff_1.png" alt="Staff Member"
                    class="w-full h-64 object-cover object-center grayscale-[50%] hover:scale-105 transition-transform duration-500" />
                <div class="p-6">
                    <p class="text-xs text-gray-500 mb-1">施工管理</p>
                    <h3 class="font-bold text-lg mb-2">鈴木 さくら</h3>
                    <p class="text-xs text-gray-400">Sakura Suzuki</p>
                </div>
            </div>
            <!-- Staff 3 -->
            <div class="bg-white rounded-lg overflow-hidden shadow hover:shadow-lg transition-shadow">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/staff_1.png" alt="Staff Member"
                    class="w-full h-64 object-cover object-left hover:scale-105 transition-transform duration-500" />
                <div class="p-6">
                    <p class="text-xs text-gray-500 mb-1">カスタマーサポート</p>
                    <h3 class="font-bold text-lg mb-2">佐藤 浩二</h3>
                    <p class="text-xs text-gray-400">Koji Sato</p>
                </div>
            </div>
            <!-- Staff 4 -->
            <div class="bg-white rounded-lg overflow-hidden shadow hover:shadow-lg transition-shadow">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/staff_1.png" alt="Staff Member"
                    class="w-full h-64 object-cover object-right grayscale-[30%] hover:scale-105 transition-transform duration-500" />
                <div class="p-6">
                    <p class="text-xs text-gray-500 mb-1">プランナー</p>
                    <h3 class="font-bold text-lg mb-2">高橋 優子</h3>
                    <p class="text-xs text-gray-400">Yuko Takahashi</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section id="faq" class="py-20 bg-white">
    <div class="container mx-auto px-4 max-w-4xl">
        <h2 class="text-4xl font-bold text-center mb-2">Q&A</h2>
        <p class="text-center text-gray-500 mb-16 text-sm tracking-widest">よくあるご質問</p>

        <div class="space-y-4">
            <div class="bg-gray-50 rounded-lg p-6">
                <h3 class="font-bold text-lg mb-2 flex items-start gap-3">
                    <span class="text-primary">Q.</span>
                    <span>設置費用はどのくらいかかりますか？</span>
                </h3>
                <p class="text-gray-600 pl-7 text-sm leading-relaxed">
                    屋根の大きさや設置枚数によって異なりますが、一般的なご家庭では150万円〜250万円程度が目安です。無料シミュレーションにて詳細な金額をご提示いたします。
                </p>
            </div>
            <div class="bg-gray-50 rounded-lg p-6">
                <h3 class="font-bold text-lg mb-2 flex items-start gap-3">
                    <span class="text-primary">Q.</span>
                    <span>曇りや雨の日でも発電しますか？</span>
                </h3>
                <p class="text-gray-600 pl-7 text-sm leading-relaxed">
                    晴天時に比べると発電量は低下しますが、曇りや雨の日でも一定量の発電は行われます。
                </p>
            </div>
            <div class="bg-gray-50 rounded-lg p-6">
                <h3 class="font-bold text-lg mb-2 flex items-start gap-3">
                    <span class="text-primary">Q.</span>
                    <span>メンテナンスは必要ですか？</span>
                </h3>
                <p class="text-gray-600 pl-7 text-sm leading-relaxed">
                    長く安全にお使いいただくために定期的な点検をおすすめしています。TEITECでは設置後のアフターサポートも充実しておりますのでご安心ください。
                </p>
            </div>
            <div class="bg-gray-50 rounded-lg p-6">
                <h3 class="font-bold text-lg mb-2 flex items-start gap-3">
                    <span class="text-primary">Q.</span>
                    <span>保証期間は何年ですか？</span>
                </h3>
                <p class="text-gray-600 pl-7 text-sm leading-relaxed">
                    機器保証（15年）と出力保証（25年）、さらに施工保証（10年）をお付けしています。メーカーにより条件が異なりますので、詳しくはお問い合わせください。
                </p>
            </div>
            <div class="bg-gray-50 rounded-lg p-6">
                <h3 class="font-bold text-lg mb-2 flex items-start gap-3">
                    <span class="text-primary">Q.</span>
                    <span>工事期間はどのくらいですか？</span>
                </h3>
                <p class="text-gray-600 pl-7 text-sm leading-relaxed">
                    足場の設置からパネルの取り付け、電気配線工事まで含めて、通常は1日〜2日で完了します。室内の工事も短時間で済みますので、日常生活への影響は最小限です。
                </p>
            </div>
            <div class="bg-gray-50 rounded-lg p-6">
                <h3 class="font-bold text-lg mb-2 flex items-start gap-3">
                    <span class="text-primary">Q.</span>
                    <span>蓄電池も一緒に設置したほうが良いですか？</span>
                </h3>
                <p class="text-gray-600 pl-7 text-sm leading-relaxed">
                    昼間に発電した電気を貯めて夜間に使いたい場合や、停電対策を重視される場合は同時設置がおすすめです。セット導入による割引プランもご用意しております。
                </p>
            </div>
            <div class="bg-gray-50 rounded-lg p-6">
                <h3 class="font-bold text-lg mb-2 flex items-start gap-3">
                    <span class="text-primary">Q.</span>
                    <span>余った電気は本当に売れますか？</span>
                </h3>
                <p class="text-gray-600 pl-7 text-sm leading-relaxed">
                    はい、電力会社との受給契約を結ぶことで、固定価格買取制度（FIT）に基づき10年間は固定価格で買い取ってもらえます。手続きも代行いたします。
                </p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-primary text-white relative overflow-hidden">
    <div class="absolute inset-0 bg-black/10"></div>
    <div class="container mx-auto px-4 relative z-10 text-center">
        <h2 class="text-3xl md:text-5xl font-bold mb-6">あなたの家の発電量を、<br />今すぐシミュレーション</h2>
        <p class="text-lg md:text-xl mb-10 opacity-90 font-medium">
            「今の電気代、どれくらい安くなる？」<br class="md:hidden" />
            疑問にお答えします。<br />
            しつこい営業は一切ありません。<br class="md:hidden" />
            まずはお気軽にご確認ください。
        </p>
        <div class="flex flex-col md:flex-row justify-center gap-6">
            <a href="https://line.me/R/ti/p/@example" target="_blank"
                class="flex items-center justify-center gap-2 bg-[#06C755] text-white px-10 py-4 rounded-full font-bold text-xl hover:bg-[#05b34d] transition-colors shadow-lg">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                    <path
                        d="M20.3 12.03c0-4.62-4.14-8.4-9.22-8.4-5.1 0-9.24 3.78-9.24 8.4 0 4.14 3.25 7.6 7.73 8.27l-1.05 3.12c-.12.35.25.64.55.43l4.57-3c3.67-1.15 6.66-4.5 6.66-8.82" />
                </svg>
                LINEで相談する
            </a>
            <a href="tel:0120-123-456"
                class="flex items-center justify-center gap-2 bg-transparent border-2 border-white text-white px-10 py-4 rounded-full font-bold text-xl hover:bg-white/10 transition-colors">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                    <path
                        d="M20 15.5c-1.2 0-2.4-.2-3.6-.6-.3-.1-.7 0-1 .2l-2.2 2.2c-2.8-1.4-5.1-3.8-6.6-6.6l2.2-2.2c.3-.3.4-.7.2-1-.3-1.2-.5-2.3-.5-3.5 0-1.1-.9-2-2-2H3.5C2.4 2 1.5 2.9 1.5 4c0 10.5 8.5 19 19 19 .1 0 1.9-.9 2-2v-3.5c0-1.1-.9-2-2-2z" />
                </svg>
                0120-123-456
            </a>
        </div>
    </div>
</section>

<!-- Contact Form Section -->
<section id="contact-form" class="py-20 bg-gray-50">
    <div class="container mx-auto px-4 max-w-3xl">
        <h2 class="text-3xl font-bold text-center mb-12">お問い合わせフォーム</h2>

        <form class="bg-white p-8 md:p-12 rounded-xl shadow-lg space-y-6">
            <!-- Name -->
            <div>
                <label for="name" class="block text-sm font-bold text-gray-700 mb-2">お名前 <span
                        class="text-red-500">*</span></label>
                <input type="text" id="name" name="name" required
                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-colors"
                    placeholder="山田 太郎">
            </div>

            <!-- Phone -->
            <div>
                <label for="phone" class="block text-sm font-bold text-gray-700 mb-2">お電話番号 <span
                        class="text-red-500">*</span></label>
                <input type="tel" id="phone" name="phone" required
                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-colors"
                    placeholder="090-1234-5678">
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-bold text-gray-700 mb-2">メールアドレス <span
                        class="text-red-500">*</span></label>
                <input type="email" id="email" name="email" required
                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-colors"
                    placeholder="example@email.com">
            </div>

            <!-- Property Type -->
            <div>
                <label for="building_type" class="block text-sm font-bold text-gray-700 mb-2">住居タイプ <span
                        class="text-red-500">*</span></label>
                <div class="relative">
                    <select id="building_type" name="building_type" required
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-colors appearance-none bg-white">
                        <option value="" disabled selected>選択してください</option>
                        <option value="owned_house">持家（一戸建て）</option>
                        <option value="new_construction">新築予定（一戸建て）</option>
                        <option value="apartment_owned">分譲マンション（自己所有）</option>
                        <option value="apartment_rent">賃貸・その他</option>
                        <option value="corporate">法人・事業所</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-gray-500">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Address -->
            <div>
                <label for="address" class="block text-sm font-bold text-gray-700 mb-2">ご住所 <span
                        class="text-red-500">*</span></label>
                <p class="text-xs text-gray-400 mb-2">※Googleマップ等の衛星写真にて屋根の形状を確認させていただくため、番地までご入力ください。</p>
                <input type="text" id="address" name="address" required
                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-colors"
                    placeholder="東京都千代田区千代田1-1">
            </div>

            <!-- Electricity Bill -->
            <div>
                <label for="electricity_bill" class="block text-sm font-bold text-gray-700 mb-2">現在の電気代（月平均）</label>
                <div class="relative">
                    <select id="electricity_bill" name="electricity_bill"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-colors appearance-none bg-white">
                        <option value="" disabled selected>選択してください</option>
                        <option value="under_5k">5,000円未満</option>
                        <option value="5k_10k">5,000円 〜 10,000円</option>
                        <option value="10k_15k">10,000円 〜 15,000円</option>
                        <option value="15k_20k">15,000円 〜 20,000円</option>
                        <option value="20k_30k">20,000円 〜 30,000円</option>
                        <option value="over_30k">30,000円以上</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-gray-500">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                            <path
                                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Message -->
            <div>
                <label for="message" class="block text-sm font-bold text-gray-700 mb-2">お問い合わせ内容 <span
                        class="text-gray-400 font-normal">(任意)</span></label>
                <textarea id="message" name="message" rows="5"
                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-primary focus:ring-2 focus:ring-primary/20 outline-none transition-colors"
                    placeholder="ご質問やご要望をご自由にご記入ください。"></textarea>
            </div>

            <button type="submit"
                class="w-full bg-primary text-white font-bold py-4 rounded-lg text-lg hover:bg-red-700 transition-colors shadow-md">
                送信する
            </button>
        </form>
    </div>
</section>

<!-- Company Overview Section -->
<section id="company" class="py-20 bg-white">
    <div class="container mx-auto px-4 max-w-4xl">
        <h2 class="text-4xl font-bold text-center mb-2">COMPANY</h2>
        <p class="text-center text-gray-500 mb-16 text-sm tracking-widest">会社概要</p>

        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <table class="w-full">
                <tbody class="divide-y divide-gray-100">
                    <tr class="hover:bg-gray-50 transition-colors">
                        <th class="bg-gray-50 px-6 py-5 text-left font-bold text-gray-700 w-1/3 align-top">会社名</th>
                        <td class="px-6 py-5 text-gray-600">株式会社サンライズソーラー</td>
                    </tr>
                    <tr class="hover:bg-gray-50 transition-colors">
                        <th class="bg-gray-50 px-6 py-5 text-left font-bold text-gray-700 w-1/3 align-top">代表者</th>
                        <td class="px-6 py-5 text-gray-600">代表取締役社長　山田 太郎</td>
                    </tr>
                    <tr class="hover:bg-gray-50 transition-colors">
                        <th class="bg-gray-50 px-6 py-5 text-left font-bold text-gray-700 w-1/3 align-top">設立</th>
                        <td class="px-6 py-5 text-gray-600">2010年4月1日</td>
                    </tr>
                    <tr class="hover:bg-gray-50 transition-colors">
                        <th class="bg-gray-50 px-6 py-5 text-left font-bold text-gray-700 w-1/3 align-top">資本金</th>
                        <td class="px-6 py-5 text-gray-600">3,000万円</td>
                    </tr>
                    <tr class="hover:bg-gray-50 transition-colors">
                        <th class="bg-gray-50 px-6 py-5 text-left font-bold text-gray-700 w-1/3 align-top">所在地</th>
                        <td class="px-6 py-5 text-gray-600">
                            〒100-0001<br />
                            東京都千代田区千代田1-1
                        </td>
                    </tr>
                    <tr class="hover:bg-gray-50 transition-colors">
                        <th class="bg-gray-50 px-6 py-5 text-left font-bold text-gray-700 w-1/3 align-top">電話番号</th>
                        <td class="px-6 py-5 text-gray-600">03-1234-5678</td>
                    </tr>
                    <tr class="hover:bg-gray-50 transition-colors">
                        <th class="bg-gray-50 px-6 py-5 text-left font-bold text-gray-700 w-1/3 align-top">FAX</th>
                        <td class="px-6 py-5 text-gray-600">03-1234-5679</td>
                    </tr>
                    <tr class="hover:bg-gray-50 transition-colors">
                        <th class="bg-gray-50 px-6 py-5 text-left font-bold text-gray-700 w-1/3 align-top">事業内容</th>
                        <td class="px-6 py-5 text-gray-600">
                            太陽光発電システムの販売・施工<br />
                            蓄電池システムの販売・施工<br />
                            オール電化設備の販売・施工<br />
                            電気工事・設備工事
                        </td>
                    </tr>
                    <tr class="hover:bg-gray-50 transition-colors">
                        <th class="bg-gray-50 px-6 py-5 text-left font-bold text-gray-700 w-1/3 align-top">許可番号</th>
                        <td class="px-6 py-5 text-gray-600">東京都知事許可（般-1）第00000号</td>
                    </tr>
                    <tr class="hover:bg-gray-50 transition-colors">
                        <th class="bg-gray-50 px-6 py-5 text-left font-bold text-gray-700 w-1/3 align-top">施工実績</th>
                        <td class="px-6 py-5 text-gray-600 font-bold text-primary">5,000件以上</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?php get_footer(); ?>