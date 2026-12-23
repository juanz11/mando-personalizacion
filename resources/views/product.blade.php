<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $product['name'] }} | RTE Custom Controller</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}?v={{ filemtime(public_path('css/styles.css')) }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        .product-page { padding: 140px 0 80px; min-height: 100vh; }
        .product-wrap { max-width: 1180px; margin: 0 auto; padding: 0 24px; }
        .product-back { display: inline-block; margin-bottom: 24px; color: #9aa0aa; text-decoration: none; font-size: 0.9rem; }
        .product-back:hover { color: #fff; }
        .product-grid { display: grid; grid-template-columns: 1.15fr 1fr; gap: 48px; align-items: start; }
        .product-stage { position: relative; aspect-ratio: 1 / 0.82; border-radius: 20px; background: radial-gradient(ellipse at 50% 45%, #1b1e25 0%, #0b0c0f 72%); border: 1px solid #1f2228; display: flex; align-items: center; justify-content: center; overflow: hidden; }
        .product-stage img { width: 86%; height: 86%; object-fit: contain; filter: drop-shadow(0 24px 36px rgba(0,0,0,0.65)); transition: opacity 0.25s ease; }
        .product-thumbs { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-top: 14px; }
        .product-thumb { padding: 8px; border: 1px solid #26282c; border-radius: 12px; background: #111319; cursor: pointer; color: #9aa0aa; font: 500 0.72rem 'Poppins', sans-serif; display: flex; flex-direction: column; align-items: center; gap: 6px; }
        .product-thumb img { width: 100%; aspect-ratio: 1 / 0.8; object-fit: contain; }
        .product-thumb.active { border-color: #4ade80; color: #fff; }
        .product-eyebrow { color: #4ade80; font-size: 0.8rem; letter-spacing: 0.08em; text-transform: uppercase; }
        .product-info h1 { font-size: 2.4rem; line-height: 1.1; margin: 10px 0 6px; }
        .product-model { color: #9aa0aa; font-weight: 600; letter-spacing: 0.06em; }
        .product-price { font-size: 2.2rem; font-weight: 800; margin: 22px 0; }
        .product-features { margin: 0 0 28px; padding: 20px 22px; border: 1px solid #26282c; border-radius: 16px; background: #111319; }
        .product-features h3 { font-size: 1rem; margin-bottom: 12px; }
        .product-features ul { list-style: none; padding: 0; margin: 0; display: grid; gap: 10px; }
        .product-features li { display: flex; gap: 10px; align-items: flex-start; color: #d6d9df; }
        .product-features li::before { content: ''; flex: 0 0 18px; height: 18px; margin-top: 2px; border-radius: 50%; background: #4ade80 url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath fill='none' stroke='%23000' stroke-width='3' d='M5 12l5 5 9-10'/%3E%3C/svg%3E") center / 12px no-repeat; }
        .product-buy { width: 100%; padding: 16px; border: 0; border-radius: 14px; background: #e31e24; color: #fff; font: 700 1rem 'Poppins', sans-serif; letter-spacing: 0.06em; text-transform: uppercase; cursor: pointer; box-shadow: 0 10px 28px rgba(227, 30, 36, 0.35); }
        .product-buy:disabled { opacity: 0.6; cursor: wait; }
        .product-custom { display: block; margin-top: 16px; color: #4ade80; text-decoration: none; font-size: 0.9rem; font-weight: 600; text-align: center; }
        @media (max-width: 900px) {
            .product-grid { grid-template-columns: 1fr; gap: 28px; }
            .product-info h1 { font-size: 1.9rem; }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="header-content">
            <a href="{{ url('/') }}" class="logo">
                <img src="{{ asset('Recurso 8LOGO BANNER.png') }}" alt="RTE Custom Controller">
            </a>
            <nav class="nav" id="mainNav">
                <a href="{{ url('/') }}" class="nav-link" data-i18n="custom_nav_home">INICIO</a>
                <a href="{{ url('/#plataformas') }}" class="nav-link" data-i18n="custom_nav_platforms">PLATAFORMAS</a>
                <a href="{{ url('/#features') }}" class="nav-link" data-i18n="custom_nav_features">CARACTERÍSTICAS</a>
                <a href="{{ route('repair') }}" class="nav-link" data-i18n="custom_nav_repair">REPARACIÓN</a>
                @if(auth()->check())
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.orders.index') }}" class="nav-link" style="color:#4ade80;">ADMIN</a>
                    @endif
                    <a href="{{ route('orders.index') }}" class="nav-link" data-i18n="custom_nav_orders">MIS ÓRDENES</a>
                    <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                        @csrf
                        <button type="submit" class="nav-link" style="background:none;border:none;cursor:pointer;" data-i18n="custom_nav_logout">CERRAR SESIÓN</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="nav-link" data-i18n="custom_nav_login">INICIAR SESIÓN</a>
                @endif
            </nav>

            <div class="country-switch" style="display:flex; align-items:center; gap:8px; margin-left:12px; flex-shrink:0;">
                <button type="button" class="site-country-btn" data-country="VE" title="Venezuela" style="background:none;border:2px solid transparent;border-radius:50%;padding:4px;cursor:pointer;font-size:1.25rem;flex-shrink:0;width:32px;height:32px;display:flex;align-items:center;justify-content:center;"><img src="{{ asset('Bandera-Venezuela.png') }}" alt="Venezuela" style="width:22px;height:22px;border-radius:50%;object-fit:cover;display:block;"></button>
                <button type="button" class="site-country-btn" data-country="US" title="United States" style="background:none;border:2px solid transparent;border-radius:50%;padding:4px;cursor:pointer;font-size:1.25rem;flex-shrink:0;width:32px;height:32px;display:flex;align-items:center;justify-content:center;"><img src="{{ asset('Bandera-USA.png') }}" alt="United States" style="width:22px;height:22px;border-radius:50%;object-fit:cover;display:block;"></button>
            </div>

            <button class="menu-toggle" id="menuToggle" aria-label="Abrir menú">
                <svg viewBox="0 0 24 24" width="24" height="24">
                    <path fill="currentColor" d="M3 18h18v-2H3zm0-5h18v-2H3zm0-7v2h18V6z"/>
                </svg>
            </button>
        </div>
    </header>

    @php
        $views = [
            'front' => 'prod_view_front',
            'angle' => 'prod_view_angle',
            'back' => 'prod_view_back',
            'back-angle' => 'prod_view_back_angle',
        ];
    @endphp
    <main class="product-page">
        <div class="product-wrap">
            <a href="{{ url('/') }}#controles-listos" class="product-back" data-i18n="prod_back">← Volver al inicio</a>
            <div class="product-grid">
                <div>
                    <div class="product-stage">
                        <img id="productMain" src="{{ asset('catalog/' . $slug . '/front.webp') }}" alt="{{ $product['name'] }}">
                    </div>
                    <div class="product-thumbs">
                        @foreach($views as $file => $label)
                            <button type="button" class="product-thumb {{ $loop->first ? 'active' : '' }}" data-src="{{ asset('catalog/' . $slug . '/' . $file . '.webp') }}">
                                <img src="{{ asset('catalog/' . $slug . '/' . $file . '.webp') }}" alt="" loading="lazy">
                                <span data-i18n="{{ $label }}">{{ $label }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="product-info">
                    <span class="product-eyebrow" data-i18n="prod_ready">Control listo para jugar</span>
                    <h1>{{ $product['name'] }}</h1>
                    <div class="product-model">{{ strtoupper($product['model']) }} CUSTOM CONTROLLER</div>
                    <div class="product-price">${{ number_format($product['price'], 2) }}</div>

                    <div class="product-features">
                        <h3 data-i18n="prod_features">Características y mejoras</h3>
                        <ul>
                            @foreach($product['features'] as $feature)
                                <li data-es="{{ $feature['es'] }}" data-en="{{ $feature['en'] }}">{{ $feature['es'] }}</li>
                            @endforeach
                        </ul>
                    </div>

                    <form id="buyForm" method="POST" action="{{ route('cart.add') }}">
                        @csrf
                        <input type="hidden" name="catalog_slug" value="{{ $slug }}">
                        <input type="hidden" name="model" value="{{ $product['model'] }}">
                        <input type="hidden" name="price" value="{{ $product['price'] }}">
                        <input type="hidden" name="product_name" value="{{ $product['name'] }}">
                        <input type="hidden" name="configuration" value="{{ json_encode([
                            'model' => $product['model'],
                            'catalog' => $slug,
                            'summary' => 'Catálogo: ' . $product['name'] . ' — ' . implode(', ', array_column($product['features'], 'en')),
                            'front' => [asset('catalog/' . $slug . '/front.webp')],
                            'back' => [asset('catalog/' . $slug . '/back.webp')],
                        ]) }}">
                        <button type="submit" class="product-buy" data-i18n="prod_buy">Agregar al carrito</button>
                    </form>
                    <a href="{{ url('/' . $product['model']) }}" class="product-custom" data-i18n="prod_custom">¿Querés cambiarle algo? Personalizá tu propio control →</a>
                </div>
            </div>
        </div>
    </main>

    <footer class="footer">
        <div class="footer-content">
            <p data-i18n="custom_footer_copy">Copyright {{ date('Y') }}  RTE Custom Controller. Todos los derechos reservados.</p>
            <p data-i18n="custom_footer_dev">Desarrollado por <a href="#" target="_blank">Daayi</a></p>
        </div>
    </footer>
    <script>
        (function() {
            const translations = {
                es: {
                    custom_nav_home: 'INICIO',
                    custom_nav_platforms: 'PLATAFORMAS',
                    custom_nav_features: 'CARACTERÍSTICAS',
                    custom_nav_orders: 'MIS ÓRDENES',
                    custom_nav_logout: 'CERRAR SESIÓN',
                    custom_nav_login: 'INICIAR SESIÓN',
                    custom_back: 'Elegir otro modelo',
                    custom_order_type_label: 'Tipo de pedido',
                    custom_order_new_title: 'Control nuevo',
                    custom_order_new_price: 'Desde $79.99',
                    custom_order_mail_title: 'Envío control propio',
                    custom_order_mail_desc: 'Dirección MRW: La Esmeralda, San Diego, Carabobo\nZoom: San Diego, Centro Comercial Fin de Siglo\nHorario: 10 AM - 6:00 PM (cita previa)\nLunes a sábado, domingo con cita previa\nTel: 0251-110421 / 0412-7141909',
                    custom_order_mail_price: 'Desde $55.00',
                    custom_quote: 'Cotizar',
                    custom_footer_copy: 'Copyright ' + new Date().getFullYear() + ' © RTE Custom Controller. Todos los derechos reservados.',
                    custom_footer_dev: 'Desarrollado por ',
                    custom_modal_eyebrow: 'Resumen de tu pedido',
                    custom_modal_title: 'Confirmá tu cotización',
                    custom_modal_total: 'Total estimado',
                    custom_modal_note: 'Usaremos los datos de tu cuenta (nombre, email y teléfono) para el pedido.',
                    custom_modal_submit: 'Confirmar pedido',
                    custom_modal_success_title: '¡Pedido recibido!',
                    custom_modal_close: 'Cerrar',
                    custom_sec_cosmetics: 'Cosméticos',
                    prod_back: '← Volver al inicio',
                    prod_ready: 'Control listo para jugar',
                    prod_features: 'Características y mejoras',
                    prod_buy: 'Agregar al carrito',
                    prod_custom: '¿Querés cambiarle algo? Personalizá tu propio control →',
                    prod_view_front: 'Frente', prod_view_angle: 'Lateral', prod_view_back: 'Atrás', prod_view_back_angle: 'Atrás lateral',
                    rep_eyebrow: 'Servicio técnico',
                    rep_title: 'Reparación de Drift + Adicionales',
                    rep_intro: 'Para clientes que ya tienen su control y solo quieren repararlo, sin cambiarle el diseño.',
                    rep_step1: '1. Elegí tu control',
                    rep_step2: '2. Adicionales opcionales',
                    rep_step3: '3. Enviá tu control',
                    rep_clicky_desc: 'Botones frontales y gatillos tipo clic de mouse.',
                    rep_back_desc: 'Incluye carcasa compatible y grips.',
                    rep_submit: 'Solicitar reparación',
                    rep_hint: 'Elegí el modelo de tu control para continuar.',
                    custom_nav_repair: 'REPARACIÓN',
                    custom_repair_link: '¿Solo querés reparar tu control (drift)? Andá a Reparación →',
                    custom_mod_remap: 'Rear Button Remap Kit',
                    custom_mod_remap_desc: '4 botones traseros remapeables + flex cables + placa de control con LED.',
                    custom_mod_remap_none: 'Sin kit',
                    custom_sec_mods: 'Mods',
                    custom_sec_extras: 'Extras',
                    custom_mods_drift: 'Reparación de drift (joysticks)',
                    custom_mods_none: 'Sin reparación',
                    custom_mods_upgrades: 'Mejoras',
                    custom_mod_clicky: 'Mouse Click Buttons',
                    custom_mod_clicky_desc: 'Botones frontales y gatillos tipo clic de mouse.',
                    custom_mod_back: '4 Back Buttons Kit',
                    custom_mod_back_desc: 'Incluye carcasa compatible y grips.',
                    custom_extra_warranty: 'Garantía extendida (12 meses)',
                    custom_extra_warranty_desc: 'Pasá de la garantía estándar de 90 días (gratis) a 12 meses de cobertura.',
                    custom_extra_rush: 'Servicio urgente',
                    custom_extra_rush_desc: 'Tu pedido pasa al frente de la cola. Lo armamos y enviamos más rápido.',
                    custom_extra_tiktok: 'Reseña en TikTok',
                    custom_extra_tiktok_desc: 'Mostramos tu mando personalizado en nuestro TikTok (@rtcustom) y te etiquetamos.',
                    custom_full_discount: '¡20% OFF por personalizar TODO tu mando!'
                },
                en: {
                    custom_nav_home: 'HOME',
                    custom_nav_platforms: 'PLATFORMS',
                    custom_nav_features: 'FEATURES',
                    custom_nav_orders: 'MY ORDERS',
                    custom_nav_logout: 'LOG OUT',
                    custom_nav_login: 'LOG IN',
                    custom_back: 'Choose another model',
                    custom_order_type_label: 'Order type',
                    custom_order_new_title: 'New Controller',
                    custom_order_new_price: 'Starting at $79.99',
                    custom_order_mail_title: 'Mail-In / Own Controller',
                    custom_order_mail_desc: 'USPS / FedEx / DHL: 1224 Shakopee Ave E, Shakopee, MN 55379\nPhone: +1 612 564 0351',
                    custom_order_mail_price: 'Starting at $55.00',
                    custom_quote: 'Quote',
                    custom_footer_copy: 'Copyright ' + new Date().getFullYear() + ' © RTE Custom Controller. All rights reserved.',
                    custom_footer_dev: 'Developed by ',
                    custom_modal_eyebrow: 'Order summary',
                    custom_modal_title: 'Confirm your quote',
                    custom_modal_total: 'Estimated total',
                    custom_modal_note: 'We will use your account details (name, email and phone) for the order.',
                    custom_modal_submit: 'Confirm order',
                    custom_modal_success_title: 'Order received!',
                    custom_modal_close: 'Close',
                    custom_sec_cosmetics: 'Cosmetics',
                    prod_back: '← Back to home',
                    prod_ready: 'Ready-to-play controller',
                    prod_features: 'Features & Upgrades',
                    prod_buy: 'Add to cart',
                    prod_custom: 'Want to change something? Customize your own controller →',
                    prod_view_front: 'Front', prod_view_angle: 'Side', prod_view_back: 'Back', prod_view_back_angle: 'Back side',
                    rep_eyebrow: 'Repair service',
                    rep_title: 'Stick Drift Repair + Add-ons',
                    rep_intro: 'For customers who already have their controller and just want it repaired, without changing its design.',
                    rep_step1: '1. Choose your controller',
                    rep_step2: '2. Optional add-ons',
                    rep_step3: '3. Ship your controller',
                    rep_clicky_desc: 'Clicky face buttons and triggers.',
                    rep_back_desc: 'Includes compatible shell and grips.',
                    rep_submit: 'Request repair',
                    rep_hint: 'Choose your controller model to continue.',
                    custom_nav_repair: 'REPAIR',
                    custom_repair_link: 'Just need to fix your controller (stick drift)? Go to Repair →',
                    custom_mod_remap: 'Rear Button Remap Kit',
                    custom_mod_remap_desc: '4 remappable back buttons + flex cables + LED control board.',
                    custom_mod_remap_none: 'No kit',
                    custom_sec_mods: 'Mods',
                    custom_sec_extras: 'Extras',
                    custom_mods_drift: 'Stick drift repair',
                    custom_mods_none: 'No repair',
                    custom_mods_upgrades: 'Upgrades',
                    custom_mod_clicky: 'Mouse Click Buttons',
                    custom_mod_clicky_desc: 'Clicky face buttons and triggers.',
                    custom_mod_back: '4 Back Buttons Kit',
                    custom_mod_back_desc: 'Includes compatible shell and grips.',
                    custom_extra_warranty: 'Extended Warranty (12 months)',
                    custom_extra_warranty_desc: 'Upgrade from our standard 90 days (free) to 12 months of coverage.',
                    custom_extra_rush: 'Rush Service',
                    custom_extra_rush_desc: 'Move your order to the front of the queue. Build and ship faster.',
                    custom_extra_tiktok: 'TikTok Review',
                    custom_extra_tiktok_desc: "We'll feature your custom controller on our TikTok (@rtcustom) and tag you.",
                    custom_full_discount: '20% OFF for customizing EVERY part of your controller!'
                }
            };

            function setLang(lang) {
                document.documentElement.lang = lang === 'en' ? 'en' : 'es';
                document.querySelectorAll('[data-i18n]').forEach(el => {
                    const key = el.dataset.i18n;
                    if (translations[lang] && translations[lang][key]) {
                        if (key === 'custom_footer_dev') {
                            const link = el.querySelector('a');
                            const devText = translations[lang][key];
                            if (link) {
                                el.textContent = devText;
                                el.appendChild(link);
                            } else {
                                el.textContent = devText;
                            }
                        } else {
                            el.textContent = translations[lang][key];
                        }
                    }
                });
            }

            function detectCountry() {
                const stored = localStorage.getItem('rte_country');
                if (stored) return Promise.resolve(stored);
                return Promise.race([
                    fetch('https://ipapi.co/json/').then(r => { if (!r.ok) throw new Error(); return r.json(); }),
                    new Promise((_, reject) => setTimeout(() => reject(new Error()), 2000))
                ]).then(data => data.country_code === 'US' ? 'US' : 'VE').catch(() => {
                    const langs = navigator.languages || [navigator.language || 'es'];
                    return langs.some(l => (l || '').toLowerCase().startsWith('en')) ? 'US' : 'VE';
                });
            }

            detectCountry().then(saved => {
                localStorage.setItem('rte_country', saved);
                const lang = saved === 'US' ? 'en' : 'es';
                document.querySelectorAll('.site-country-btn').forEach(btn => {
                    if (btn.dataset.country === saved) {
                        btn.style.borderColor = '#4ade80';
                    }
                    btn.addEventListener('click', function() {
                        const selected = this.dataset.country;
                        localStorage.setItem('rte_country', selected);
                        document.querySelectorAll('.site-country-btn').forEach(b => b.style.borderColor = 'transparent');
                        this.style.borderColor = '#4ade80';
                        setLang(selected === 'US' ? 'en' : 'es');
                    });
                });
                setLang(lang);
            });
        })();
    </script>

    <script>
        (function () {
            // Galería
            const main = document.getElementById('productMain');
            document.querySelectorAll('.product-thumb').forEach(btn => {
                btn.addEventListener('click', () => {
                    document.querySelectorAll('.product-thumb').forEach(b => b.classList.toggle('active', b === btn));
                    main.style.opacity = 0;
                    setTimeout(() => { main.src = btn.dataset.src; main.style.opacity = 1; }, 150);
                });
            });

            // Características en el idioma elegido
            function syncFeatures() {
                const lang = document.documentElement.lang === 'en' ? 'en' : 'es';
                document.querySelectorAll('[data-es][data-en]').forEach(el => { el.textContent = el.dataset[lang]; });
            }
            new MutationObserver(syncFeatures).observe(document.documentElement, { attributes: true, attributeFilter: ['lang'] });
            syncFeatures();

            // Evitar doble envío
            document.getElementById('buyForm').addEventListener('submit', e => {
                e.target.querySelector('button').disabled = true;
            });

            // Menú móvil
            const menuToggle = document.getElementById('menuToggle');
            const nav = document.getElementById('mainNav');
            if (menuToggle && nav) menuToggle.addEventListener('click', () => nav.classList.toggle('mobile-active'));
        })();
    </script>
</body>
</html>
