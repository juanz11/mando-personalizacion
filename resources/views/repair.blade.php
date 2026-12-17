<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>RTE Custom Controller | Reparación de Drift</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}?v={{ filemtime(public_path('css/styles.css')) }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        .repair-page { padding: 140px 0 72px; min-height: 100vh; }
        .repair-wrap { max-width: 760px; margin: 0 auto; padding: 0 20px; }
        .repair-head { text-align: center; margin-bottom: 32px; }
        .repair-eyebrow { font-size: 0.85rem; color: #4ade80; text-transform: uppercase; letter-spacing: 0.05em; }
        .repair-head h1 { font-size: 2rem; margin: 12px 0; }
        .repair-head p { color: #9aa0aa; }
        .repair-card { padding: 20px; border: 1px solid #26282c; border-radius: 16px; background: #111319; margin-bottom: 16px; }
        .repair-card h3 { font-size: 1.05rem; margin-bottom: 14px; }
        .addon-row { display: flex; align-items: center; gap: 14px; padding: 14px 16px; margin-bottom: 10px; border: 1px solid #26282c; border-radius: 12px; background: #0b0d10; color: #fff; cursor: pointer; transition: border-color 0.2s; }
        .addon-row:last-child { margin-bottom: 0; }
        .addon-row:hover { border-color: #3a3d44; }
        .addon-row:has(input:checked) { border-color: #4ade80; }
        .addon-info { flex: 1; display: flex; flex-direction: column; gap: 4px; }
        .addon-info small { font-size: 0.8rem; color: #9aa0aa; }
        .addon-price { font-weight: 700; color: #4ade80; white-space: nowrap; }
        .addon-row input { width: 20px; height: 20px; accent-color: #4ade80; cursor: pointer; }
        .repair-ship { white-space: pre-line; font-size: 0.85rem; color: #9aa0aa; line-height: 1.5; border-left: 3px solid #4ade80; padding-left: 14px; }
        .repair-footer { display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; margin-top: 8px; }
        .repair-total { font-size: 1.6rem; font-weight: 800; }
        .repair-total span { color: #4ade80; }
        .repair-btn { padding: 14px 28px; border: 0; border-radius: 12px; background: #e31e24; color: #fff; font: 700 0.95rem 'Poppins', sans-serif; text-transform: uppercase; letter-spacing: 0.05em; cursor: pointer; }
        .repair-btn:disabled { opacity: 0.5; cursor: not-allowed; }
        .repair-hint { width: 100%; font-size: 0.8rem; color: #9aa0aa; }
    </style>
</head>
<body data-model="repair">
    <!-- Header -->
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


    <main class="repair-page">
        <div class="repair-wrap">
            <div class="repair-head">
                <span class="repair-eyebrow" data-i18n="rep_eyebrow">Servicio técnico</span>
                <h1 data-i18n="rep_title">Reparación de Drift + Adicionales</h1>
                <p data-i18n="rep_intro">Para clientes que ya tienen su control y solo quieren repararlo, sin cambiarle el diseño.</p>
            </div>

            <form id="repairForm">
                <div class="repair-card">
                    <h3 data-i18n="rep_step1">1. Elegí tu control</h3>
                    <label class="addon-row">
                        <span class="addon-info"><strong>PS4 DualShock 4</strong></span>
                        <span class="addon-price">$55.00</span>
                        <input type="radio" name="repair_model" value="ps4" data-price="55000">
                    </label>
                    <label class="addon-row">
                        <span class="addon-info"><strong>PS5 DualSense</strong></span>
                        <span class="addon-price">$55.00</span>
                        <input type="radio" name="repair_model" value="ps5" data-price="55000">
                    </label>
                    <label class="addon-row">
                        <span class="addon-info"><strong>Xbox</strong></span>
                        <span class="addon-price">$55.00</span>
                        <input type="radio" name="repair_model" value="xbox" data-price="55000">
                    </label>
                    <label class="addon-row">
                        <span class="addon-info"><strong>PS5 DualSense Edge</strong></span>
                        <span class="addon-price">$65.00</span>
                        <input type="radio" name="repair_model" value="edge" data-price="65000">
                    </label>
                </div>

                <div class="repair-card">
                    <h3 data-i18n="rep_step2">2. Adicionales opcionales</h3>
                    <label class="addon-row">
                        <span class="addon-info">
                            <strong>Mouse Click Buttons</strong>
                            <small data-i18n="rep_clicky_desc">Botones frontales y gatillos tipo clic de mouse.</small>
                        </span>
                        <span class="addon-price">+$70.00</span>
                        <input type="checkbox" data-price="70000">
                    </label>
                    <label class="addon-row">
                        <span class="addon-info">
                            <strong>4 Back Buttons Kit</strong>
                            <small data-i18n="rep_back_desc">Incluye carcasa compatible y grips.</small>
                        </span>
                        <span class="addon-price">+$70.00</span>
                        <input type="checkbox" data-price="70000">
                    </label>
                </div>

                <div class="repair-card">
                    <h3 data-i18n="rep_step3">3. Enviá tu control</h3>
                    <p class="repair-ship" data-i18n="custom_order_mail_desc">Dirección MRW: La Esmeralda, San Diego, Carabobo
Zoom: San Diego, Centro Comercial Fin de Siglo
Horario: 10 AM - 6:00 PM (cita previa)
Lunes a sábado, domingo con cita previa
Tel: 0251-110421 / 0412-7141909</p>
                </div>

                <div class="repair-footer">
                    <div class="repair-total">Total: <span id="repairTotal">$ 0.00</span></div>
                    <button type="submit" class="repair-btn" id="repairSubmit" disabled data-i18n="rep_submit">Solicitar reparación</button>
                    <p class="repair-hint" id="repairHint" data-i18n="rep_hint">Elegí el modelo de tu control para continuar.</p>
                </div>
            </form>
        </div>
    </main>

    <!-- Footer -->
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
            const form = document.getElementById('repairForm');
            const totalEl = document.getElementById('repairTotal');
            const submitBtn = document.getElementById('repairSubmit');
            const hint = document.getElementById('repairHint');

            function getSelection() {
                const items = [];
                let total = 0;
                form.querySelectorAll('input[data-price]:checked').forEach(el => {
                    total += parseInt(el.dataset.price) || 0;
                    items.push(el.closest('label').querySelector('strong').textContent.trim());
                });
                const model = form.querySelector('input[name="repair_model"]:checked');
                return { total, items, model };
            }

            function refresh() {
                const { total, model } = getSelection();
                totalEl.textContent = `$ ${(total / 1000).toFixed(2)}`;
                submitBtn.disabled = !model;
                hint.style.display = model ? 'none' : 'block';
            }

            form.addEventListener('change', refresh);

            form.addEventListener('submit', async (event) => {
                event.preventDefault();
                const { total, items, model } = getSelection();
                if (!model) return;

                const modelName = items[0];
                const payload = new FormData();
                payload.append('_token', document.querySelector('meta[name="csrf-token"]').content);
                payload.append('model', 'repair');
                payload.append('price', (total / 1000).toFixed(2));
                payload.append('product_name', `Reparación de drift - ${modelName}`);
                payload.append('configuration', JSON.stringify({
                    model: 'repair',
                    controller: model.value,
                    summary: items.join(', '),
                    front: [],
                    back: [],
                }));

                submitBtn.disabled = true;
                try {
                    const response = await fetch('/cart/add', { method: 'POST', body: payload });
                    if (response.redirected) { window.location.href = response.url; return; }
                    if (response.ok) { window.location.href = '/checkout'; return; }
                    alert('No se pudo continuar con la solicitud.');
                    console.error(await response.text());
                } catch (err) {
                    console.error(err);
                    alert('Error de conexión. Intentá de nuevo.');
                } finally {
                    submitBtn.disabled = false;
                }
            });

            // Menú móvil
            const menuToggle = document.getElementById('menuToggle');
            const nav = document.getElementById('mainNav');
            if (menuToggle && nav) menuToggle.addEventListener('click', () => nav.classList.toggle('mobile-active'));

            refresh();
        })();
    </script>
</body>
</html>
