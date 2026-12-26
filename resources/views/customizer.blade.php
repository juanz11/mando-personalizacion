<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>RTE Custom Controller | Personaliza tu Mando {{ $model === 'xbox' ? 'XBOX' : 'PS5' }}</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}?v={{ filemtime(public_path('css/styles.css')) }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        .section-tabs { display: flex; border: 1px solid #26282c; border-radius: 12px; overflow: hidden; margin: 18px 0 14px; background: #0b0d10; }
        .section-tab { flex: 1; padding: 12px 8px; background: transparent; border: 0; border-bottom: 3px solid transparent; color: #cfd3da; font: 700 0.85rem 'Poppins', sans-serif; letter-spacing: 0.06em; text-transform: uppercase; cursor: pointer; transition: all 0.2s; }
        .section-tab:hover { color: #fff; }
        .section-tab.active { color: #fff; border-bottom-color: #e31e24; }
        .panel-section[hidden] { display: none !important; }
        /* Cada sección ocupa el alto restante del panel y hace scroll por dentro */
        .panel-section { display: flex; flex-direction: column; flex: 1 1 auto; min-height: 0; }
        .panel-section .tab-content { min-height: 0; }
        .customization-panel > *:not(.panel-section), .panel-section > .tabs-nav { flex-shrink: 0; }
        .panel-section[data-section-panel="mods"],
        .panel-section[data-section-panel="extras"] { overflow-y: auto; padding: 4px 24px 24px; }
        .tab-content, .panel-section { scrollbar-width: thin; scrollbar-color: rgba(255,255,255,0.45) transparent; }
        .panel-section::-webkit-scrollbar { width: 8px; }
        .panel-section::-webkit-scrollbar-thumb, .tab-content::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.45); border-radius: 4px; }
        .tab-content::-webkit-scrollbar { width: 8px; }
        @media (max-width: 992px) { .panel-section { flex: none; } .panel-section[data-section-panel="mods"], .panel-section[data-section-panel="extras"] { overflow: visible; } }
        .addon-group-title { font-size: 0.95rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; margin: 6px 0 12px; color: #fff; }
        .addon-group-title:not(:first-child) { margin-top: 22px; }
        .addon-row { display: flex; align-items: center; gap: 14px; padding: 14px 16px; margin-bottom: 10px; border: 1px solid #26282c; border-radius: 12px; background: #111319; color: #fff; cursor: pointer; transition: border-color 0.2s; }
        .addon-row:hover { border-color: #3a3d44; }
        .addon-row:has(input:checked) { border-color: #4ade80; }
        .addon-icon { flex: 0 0 auto; display: flex; color: #fff; }
        .addon-info { flex: 1; display: flex; flex-direction: column; gap: 4px; min-width: 0; }
        .addon-info strong { font-size: 0.95rem; }
        .addon-info small { font-size: 0.8rem; color: #9aa0aa; line-height: 1.4; }
        .repair-link { display: block; padding: 12px 16px; margin-bottom: 18px; border: 1px dashed #3a3d44; border-radius: 12px; color: #4ade80; font-size: 0.85rem; font-weight: 600; text-decoration: none; }
        .repair-link:hover { border-color: #4ade80; }
        .addon-note { font-size: 0.8rem; color: #9aa0aa; margin: -6px 0 10px; }
        .addon-price { font-weight: 700; color: #fff; white-space: nowrap; }
        .addon-row input { width: 20px; height: 20px; accent-color: #4ade80; flex: 0 0 auto; cursor: pointer; }
        .tab-btn .tab-text { display: flex; align-items: center; justify-content: center; width: 100%; height: 100%; font-size: 0.62rem; font-weight: 600; line-height: 1.15; text-align: center; color: #cfd3da; }
        .controller-display { position: relative; }
        .kit-preview { position: absolute; inset: 0; z-index: 20; display: flex; align-items: center; justify-content: center; background: radial-gradient(ellipse at center, #16181d 0%, #0b0c0f 75%); border-radius: 18px; overflow: hidden; }
        .kit-preview[hidden] { display: none; }
        .kit-preview img { width: 88%; height: 88%; object-fit: contain; filter: drop-shadow(0 18px 30px rgba(0,0,0,0.6)); }
        .kit-preview-label { position: absolute; left: 16px; bottom: 14px; padding: 6px 12px; border-radius: 999px; background: rgba(255,255,255,0.1); color: #fff; font-size: 0.78rem; font-weight: 600; }
        .kit-preview-close { position: absolute; top: 10px; right: 12px; width: 34px; height: 34px; border: 0; border-radius: 50%; background: rgba(255,255,255,0.12); color: #fff; font-size: 1.3rem; line-height: 1; cursor: pointer; }
        .kit-layer { z-index: 6; }
        .kit-colors { display: flex; gap: 8px; margin-top: 8px; }
        .kit-color { display: inline-flex; align-items: center; gap: 6px; padding: 4px 10px 4px 6px; border: 1px solid #3a3d44; border-radius: 999px; font-size: 0.75rem; color: #cfd3da; cursor: pointer; }
        .kit-color input { position: absolute; opacity: 0; pointer-events: none; }
        .kit-color:has(input:checked) { border-color: #4ade80; color: #fff; }
        .kit-dot { width: 14px; height: 14px; border-radius: 50%; border: 1px solid #6b7280; }
        .kit-dot-black { background: #111; }
        .kit-dot-white { background: #f5f5f5; }
        .kit-thumb { flex: 0 0 auto; width: 56px; height: 40px; padding: 0; border: 1px solid #3a3d44; border-radius: 8px; background: #0b0d10; overflow: hidden; cursor: zoom-in; }
        .kit-thumb img { width: 100%; height: 100%; object-fit: contain; padding: 3px; }
        .order-type-btn.active {
            border-color: #4ade80 !important;
            box-shadow: 0 0 0 2px rgba(74, 222, 128, 0.2);
        }
        .order-type-btn.active strong {
            color: #4ade80;
        }
        #mailInNote {
            display: none;
            background: #0b0d10;
            border: 1px solid #26282c;
            border-left: 3px solid #4ade80;
            border-radius: 10px;
            padding: 12px 16px;
            margin-top: 12px;
            font-size: 0.85rem;
            color: #9aa0aa;
            line-height: 1.4;
            white-space: pre-line;
        }
    </style>
</head>
<body data-model="{{ $model }}">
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

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <!-- Controller Display Area -->
            <div class="controller-area">
                <div class="back-button">
                    <a href="{{ url('/') }}" class="back-link">
                        <svg viewBox="0 0 24 24" width="20" height="20">
                            <path fill="currentColor" d="M11.67 3.87 9.9 2.1 0 12l9.9 9.9 1.77-1.77L3.54 12z"/>
                        </svg>
                        <span data-i18n="custom_back">Elegir otro modelo</span>
                    </a>
                    <div class="platform-switch">
                        <a href="/ps5" class="platform-switch-btn {{ $model === 'ps5' ? 'active' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M6 12h.01M6 15h.01M17.5 9h.01M14.5 12h.01M2 12c0-3.5 1-6 3-6h14c2 0 3 2.5 3 6s-1 8-4 8c-1.5 0-2-1.5-3-3H9c-1 1.5-1.5 3-3 3-3 0-4-4.5-4-8Z"/>
                            </svg>
                            <span>PS5</span>
                        </a>
                        <a href="/xbox" class="platform-switch-btn {{ $model === 'xbox' ? 'active' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M8 9c1.5 2 2.5 3 4 3s2.5-1 4-3M6 18c1.5-2.5 3.5-4 6-4s4.5 1.5 6 4"/>
                            </svg>
                            <span>XBOX</span>
                        </a>
                    </div>
                </div>
                
                <div class="controller-display">
                    <div class="controller-front">
                        <div class="controller-layers" id="controllerLayers">
                            <!-- Imagen base del mando -->
                            <img id="baseImage" src="https://customizer.diemgaming.com.ar/{{ $model }}/base.png" alt="Base {{ $model === 'xbox' ? 'Xbox' : 'PS5' }} Controller" class="controller-layer base-layer">
                            
                            <!-- Capas de colores para cada parte (PS5) -->
                            <img id="frontShellLayer" src="" alt="Front Shell" class="controller-layer color-layer" style="display: none;">
                            <img id="trimLayer" src="" alt="Trim" class="controller-layer color-layer" style="display: none;">
                            <img id="actionButtonsLayer" src="" alt="Action Buttons" class="controller-layer color-layer" style="display: none;">
                            <img id="dpadLayer" src="" alt="D-pad" class="controller-layer color-layer" style="display: none;">
                            <img id="touchpadLayer" src="" alt="Touchpad" class="controller-layer color-layer" style="display: none;">
                            <img id="sticksGenericLeftTop" src="" alt="Stick Izquierdo Arriba" class="controller-layer color-layer" style="display: none;">
                            <img id="sticksGenericLeftBase" src="" alt="Stick Izquierdo Base" class="controller-layer color-layer" style="display: none;">
                            <img id="sticksGenericRightTop" src="" alt="Stick Derecho Arriba" class="controller-layer color-layer" style="display: none;">
                            <img id="sticksGenericRightBase" src="" alt="Stick Derecho Base" class="controller-layer color-layer" style="display: none;">
                            <img id="ringsLayer" src="" alt="Rings" class="controller-layer color-layer" style="display: none;">
                            <img id="logoLayer" src="" alt="Logo" class="controller-layer color-layer" style="display: none;">
                            <img id="backPanelLayer" src="" alt="Back Panel" class="controller-layer color-layer" style="display: none;">
                            <img id="digitalTriggersLayer" src="" alt="Digital Triggers" class="controller-layer color-layer" style="display: none;">
                            <img id="digitalButtonsLayer" src="" alt="Digital Buttons" class="controller-layer color-layer" style="display: none;">
                            <img id="halfEffectLayer" src="" alt="Half Effect" class="controller-layer color-layer" style="display: none;">
                            <img id="paddlesLayer" src="" alt="Paddles" class="controller-layer color-layer" style="display: none;">
                            <!-- 4 Back Buttons Kit: se ve al voltear el mando -->
                            <img id="backKitLayer" src="" alt="4 Back Buttons Kit" class="controller-layer kit-layer" data-base="{{ asset('back-kits/' . $model) }}" style="display: none;">
                        </div>
                    </div>

                    <!-- Vista del 4 Back Buttons Kit (se muestra al marcarlo) -->
                    <div class="kit-preview" id="kitPreview" hidden>
                        <img id="kitPreviewImg" src="{{ asset('back-kits/' . $model . '-black.png') }}" data-base="{{ asset('back-kits/' . $model) }}" alt="4 Back Buttons Kit">
                        <span class="kit-preview-label" data-i18n="custom_kit_preview">4 Back Buttons Kit · vista trasera</span>
                        <button type="button" class="kit-preview-close" id="kitPreviewClose" aria-label="Cerrar">&times;</button>
                    </div>
                </div>
                
                <div class="rotate-button">
                    <button class="rotate-btn" id="rotateBtn">
                        <svg viewBox="0 0 24 24" width="24" height="24">
                            <path fill="currentColor" d="m21.58 16.09-1.09-7.66C20.21 6.46 18.52 5 16.53 5H7.47C5.48 5 3.79 6.46 3.51 8.43l-1.09 7.66C2.2 17.63 3.39 19 4.94 19c.68 0 1.32-.27 1.8-.75L9 16h6l2.25 2.25c.48.48 1.13.75 1.8.75 1.56 0 2.75-1.37 2.53-2.91M11 11H9v2H8v-2H6v-1h2V8h1v2h2zm4-1c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1m2 3c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1"/>
                        </svg>
                        <svg viewBox="0 0 24 24" width="24" height="24">
                            <path fill="currentColor" d="m19 8-4 4h3c0 3.31-2.69 6-6 6-1.01 0-1.97-.25-2.8-.7l-1.46 1.46C8.97 19.54 10.43 20 12 20c4.42 0 8-3.58 8-8h3zM6 12c0-3.31 2.69-6 6-6 1.01 0 1.97.25 2.8.7l1.46-1.46C15.03 4.46 13.57 4 12 4c-4.42 0-8 3.58-8 8H1l4 4 4-4z"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Customization Panel -->
            <div class="customization-panel">
                <div class="order-type-section" style="margin-bottom: 20px;">
                    <p class="order-type-label" data-i18n="custom_order_type_label" style="font-size: 0.85rem; color: #9aa0aa; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 0.05em;">Tipo de pedido</p>
                    <div class="order-type-options" style="display: flex; gap: 12px;">
                        <button type="button" class="order-type-btn active" data-order-type="new" style="flex: 1; padding: 14px; border: 1px solid #26282c; border-radius: 12px; background: #0b0d10; color: #fff; cursor: pointer; text-align: left; transition: all 0.2s;">
                            <strong data-i18n="custom_order_new_title" style="display: block; font-size: 1rem; margin-bottom: 4px;">Control nuevo</strong>
                            <span data-i18n="custom_order_new_price" style="font-size: 0.85rem; color: #4ade80;">Desde $79.99</span>
                        </button>
                        <button type="button" class="order-type-btn" data-order-type="mailIn" style="flex: 1; padding: 14px; border: 1px solid #26282c; border-radius: 12px; background: #0b0d10; color: #fff; cursor: pointer; text-align: left; transition: all 0.2s;">
                            <strong data-i18n="custom_order_mail_title" style="display: block; font-size: 1rem; margin-bottom: 4px;">Envío control propio</strong>
                            <span data-i18n="custom_order_mail_price" style="font-size: 0.85rem; color: #4ade80;">Desde $55.00</span>
                        </button>
                    </div>
                    <p id="mailInNote" class="order-type-note" data-i18n="custom_order_mail_desc">
                        Dirección MRW: La Esmeralda, San Diego, Carabobo
Zoom: San Diego, Centro Comercial Fin de Siglo
Horario: 10 AM - 6:00 PM (cita previa)
Lunes a sábado, domingo con cita previa
Tel: 0251-110421 / 0412-7141909
                    </p>
                </div>

                <div class="price-section">
                    <h3 class="price" id="totalPrice">$ 79.99</h3>
                    <p id="fullCustomNotice" style="display:none; font-size:0.78rem; color:#4ade80; font-weight:600; margin:4px 0 8px;" data-i18n="custom_full_discount">¡20% OFF por personalizar TODO tu mando!</p>
                    <button type="button" class="order-btn" id="orderBtn" data-i18n="custom_quote">
                        Cotizar
                        <svg viewBox="0 0 24 24" width="20" height="20">
                            <path fill="currentColor" d="M20 2H4c-1 0-2 .9-2 2v3.01c0 .72.43 1.34 1 1.69V20c0 1.1 1.1 2 2 2h14c.9 0 2-.9 2-2V8.7c.57-.35 1-.97 1-1.69V4c0-1.1-1-2-2-2m-5 12H9v-2h6zm5-7H4V4l16-.02z"/>
                        </svg>
                    </button>
                    <small style="display:block; margin-top:8px; font-size:0.75rem; color:#9aa0aa;">También podés cotizar sin registrarte</small>
                </div>

                <!-- Secciones: Cosméticos / Mods / Extras -->
                <div class="section-tabs" role="tablist">
                    <button type="button" class="section-tab active" data-section="cosmetics" data-i18n="custom_sec_cosmetics">Cosméticos</button>
                    <button type="button" class="section-tab" data-section="mods" data-i18n="custom_sec_mods">Mods</button>
                    <button type="button" class="section-tab" data-section="extras" data-i18n="custom_sec_extras">Extras</button>
                </div>

                <div class="panel-section active" data-section-panel="cosmetics">
                <!-- Tabs Navigation -->
                <div class="tabs-nav" id="tabsNav">
                    <button class="tab-btn active" data-tab="frontShell">
                        <img src="https://customizer.diemgaming.com.ar/ps5/front-shell-panel/front.png" alt="Front Shell">
                    </button>
                    <button class="tab-btn" data-tab="trim">
                        <img src="https://customizer.diemgaming.com.ar/ps5/trim/trim.png" alt="Trim">
                    </button>
                    <button class="tab-btn" data-tab="actionButtons">
                        <img src="https://customizer.diemgaming.com.ar/ps5/action-buttons/front.png" alt="Action Buttons">
                    </button>
                    <button class="tab-btn" data-tab="dpad">
                        <img src="https://customizer.diemgaming.com.ar/ps5/d-pad/front.png" alt="D-pad">
                    </button>
                    <button class="tab-btn" data-tab="touchpad">
                        <img src="https://customizer.diemgaming.com.ar/ps5/touchpad/front.png" alt="Touchpad">
                    </button>
                    <button class="tab-btn" data-tab="sticks">
                        <img src="https://customizer.diemgaming.com.ar/ps5/sticks/front.png" alt="Sticks">
                    </button>
                    <button class="tab-btn" data-tab="rings">
                        <img src="https://customizer.diemgaming.com.ar/ps5/rings/front.png" alt="Rings">
                    </button>
                    <button class="tab-btn" data-tab="logo">
                        <img src="https://customizer.diemgaming.com.ar/ps5/logo/front.png" alt="Logo">
                    </button>
                    <button class="tab-btn" data-tab="backPanel">
                        <img src="https://customizer.diemgaming.com.ar/ps5/back-shell/back.png" alt="Back Shell">
                    </button>
                </div>

                <!-- Tab Content -->
                <div class="tab-content">
                    <h4 class="tab-title" id="tabTitle">Front Shell Panel</h4>
                    
                    <!-- Color Options -->
                    <div class="color-options" id="colorOptions">
                        <!-- Se llenará dinámicamente con JavaScript -->
                    </div>
                </div>
                </div>

                <!-- MODS -->
                <div class="panel-section" data-section-panel="mods" hidden>
                    <a href="{{ route('repair') }}" class="repair-link">
                        <span data-i18n="custom_repair_link">¿Solo querés reparar tu control (drift)? Andá a Reparación →</span>
                    </a>

                    @if($model === 'xbox')
                    <h4 class="addon-group-title" data-i18n="custom_mod_remap">Rear Button Remap Kit</h4>
                    <p class="addon-note" data-i18n="custom_mod_remap_desc">4 botones traseros remapeables + flex cables + placa de control con LED.</p>
                    <label class="addon-row">
                        <span class="addon-info"><strong data-i18n="custom_mod_remap_none">Sin kit</strong></span>
                        <span class="addon-price">$0.00</span>
                        <input type="radio" name="xbox_remap_kit" value="none" data-repair-price="0" checked onchange="updateRepairTotal()">
                    </label>
                    <label class="addon-row">
                        <span class="addon-info"><strong>Rear Button Remap Kit - White</strong></span>
                        <span class="addon-price">+$44.99</span>
                        <input type="radio" name="xbox_remap_kit" value="white" data-repair-price="44990" onchange="updateRepairTotal()">
                    </label>
                    <label class="addon-row">
                        <span class="addon-info"><strong>Rear Button Remap Kit - Black</strong></span>
                        <span class="addon-price">+$44.99</span>
                        <input type="radio" name="xbox_remap_kit" value="black" data-repair-price="44990" onchange="updateRepairTotal()">
                    </label>
                    @endif

                    <h4 class="addon-group-title" data-i18n="custom_mods_upgrades">Mejoras</h4>
                    <label class="addon-row">
                        <span class="addon-info">
                            <strong data-i18n="custom_mod_tmr">TMR Joysticks</strong>
                            <small data-i18n="custom_mod_tmr_desc">Joysticks magnéticos TMR: adiós al drift.</small>
                        </span>
                        <span class="addon-price">+$55.00</span>
                        <input type="checkbox" id="tmrCheckbox" value="tmr" data-repair-price="55000" onchange="updateRepairTotal()">
                    </label>
                    <label class="addon-row">
                        <span class="addon-info">
                            <strong data-i18n="custom_mod_clicky">Mouse Click Buttons</strong>
                            <small data-i18n="custom_mod_clicky_desc">Botones frontales y gatillos tipo clic de mouse.</small>
                        </span>
                        <span class="addon-price">+$70.00</span>
                        <input type="checkbox" data-repair-price="70000" onchange="updateRepairTotal()">
                    </label>
                    <label class="addon-row">
                        <span class="addon-info">
                            <strong data-i18n="custom_mod_back">4 Back Buttons Kit</strong>
                            <small data-i18n="custom_mod_back_desc">Incluye carcasa compatible y grips.</small>
                            <span class="kit-colors" role="radiogroup" aria-label="Color del kit">
                                <label class="kit-color"><input type="radio" name="back_kit_color" value="black" data-label="Black" checked><span class="kit-dot kit-dot-black"></span><span data-i18n="custom_kit_black">Negro</span></label>
                                <label class="kit-color"><input type="radio" name="back_kit_color" value="white" data-label="White"><span class="kit-dot kit-dot-white"></span><span data-i18n="custom_kit_white">Blanco</span></label>
                            </span>
                        </span>
                        <button type="button" class="kit-thumb" id="kitThumb" title="Ver el kit">
                            <img id="kitThumbImg" src="{{ asset('back-kits/' . $model . '-black.png') }}" alt="">
                        </button>
                        <span class="addon-price">+$70.00</span>
                        <input type="checkbox" id="backKitCheckbox" data-repair-price="70000" onchange="updateRepairTotal()">
                    </label>
                </div>

                <!-- EXTRAS -->
                <div class="panel-section" data-section-panel="extras" hidden>
                    <h4 class="addon-group-title">Extras</h4>
                    <label class="addon-row">
                        <span class="addon-icon">
                            <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
                        </span>
                        <span class="addon-info">
                            <strong data-i18n="custom_extra_warranty">Garantía extendida (12 meses)</strong>
                            <small data-i18n="custom_extra_warranty_desc">Pasá de la garantía estándar de 90 días (gratis) a 12 meses de cobertura.</small>
                        </span>
                        <span class="addon-price">+$29.99</span>
                        <input type="checkbox" data-repair-price="29990" onchange="updateRepairTotal()">
                    </label>
                    <label class="addon-row">
                        <span class="addon-icon">
                            <svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor"><path d="M13 2 3 14h7l-1 8 10-12h-7z"/></svg>
                        </span>
                        <span class="addon-info">
                            <strong data-i18n="custom_extra_rush">Servicio urgente</strong>
                            <small data-i18n="custom_extra_rush_desc">Tu pedido pasa al frente de la cola. Lo armamos y enviamos más rápido.</small>
                        </span>
                        <span class="addon-price">+$25.00</span>
                        <input type="checkbox" data-repair-price="25000" onchange="updateRepairTotal()">
                    </label>
                    <label class="addon-row">
                        <span class="addon-icon">
                            <svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor"><path d="M16.6 5.82A4.28 4.28 0 0 1 15.54 3h-3.09v12.4a2.59 2.59 0 0 1-2.59 2.5 2.6 2.6 0 0 1-2.6-2.6 2.6 2.6 0 0 1 3.4-2.47V9.68a5.73 5.73 0 0 0-.8-.05A5.7 5.7 0 0 0 4.16 15.3 5.7 5.7 0 0 0 9.86 21a5.7 5.7 0 0 0 5.7-5.7V9.01a7.35 7.35 0 0 0 4.3 1.38V7.3a4.28 4.28 0 0 1-3.26-1.48z"/></svg>
                        </span>
                        <span class="addon-info">
                            <strong data-i18n="custom_extra_tiktok">Reseña en TikTok</strong>
                            <small data-i18n="custom_extra_tiktok_desc">Mostramos tu mando personalizado en nuestro TikTok (@rtcustom) y te etiquetamos.</small>
                        </span>
                        <span class="addon-price">+$15.00</span>
                        <input type="checkbox" data-repair-price="15000" onchange="updateRepairTotal()">
                    </label>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <p data-i18n="custom_footer_copy">Copyright {{ date('Y') }}  RTE Custom Controller. Todos los derechos reservados.</p>
            <p data-i18n="custom_footer_dev">Desarrollado por <a href="#" target="_blank">Daayi</a></p>
        </div>
    </footer>

    <!-- Order / Quote Modal -->
    <div class="modal-overlay" id="orderModalOverlay">
        <div class="modal" id="orderModal" role="dialog" aria-modal="true" aria-labelledby="orderModalTitle">
            <button type="button" class="modal-close" id="orderModalClose" aria-label="Cerrar">
                <svg viewBox="0 0 24 24" width="20" height="20">
                    <path fill="currentColor" d="M18.3 5.71 12 12l6.3 6.29-1.41 1.42L10.59 13.4 4.3 19.7l-1.41-1.41L9.17 12 2.89 5.71 4.3 4.29l6.29 6.3 6.29-6.3z"/>
                </svg>
            </button>

            <!-- Form view -->
            <div class="modal-body" id="orderModalForm">
                <span class="modal-eyebrow" data-i18n="custom_modal_eyebrow">Resumen de tu pedido</span>
                <h3 id="orderModalTitle" data-i18n="custom_modal_title">Confirmá tu cotización</h3>

                <div class="modal-quote">
                    <span data-i18n="custom_modal_total">Total estimado</span>
                    <strong id="modalQuotePrice">$ 0,00</strong>
                </div>

                <form id="orderForm" class="order-form" novalidate>
                    <p class="form-note" style="margin-bottom: 18px;" data-i18n="custom_modal_note">Usaremos los datos de tu cuenta (nombre, email y teléfono) para el pedido.</p>

                    <button type="submit" class="btn-submit-order" data-i18n="custom_modal_submit">Confirmar pedido</button>
                </form>
            </div>

            <!-- Success view -->
            <div class="modal-success" id="orderSuccess" hidden>
                <div class="modal-success-icon">
                    <svg viewBox="0 0 24 24" width="32" height="32" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 6 9 17l-5-5"/>
                    </svg>
                </div>
                <h3 data-i18n="custom_modal_success_title">¡Pedido recibido!</h3>
                <p>Vamos a contactarte a <strong id="successContact"></strong> para validar el pago por <strong id="successMethod"></strong> y coordinar tu mando <strong id="successModel">{{ $model === 'xbox' ? 'Xbox' : 'PS5' }}</strong>.</p>
                <button type="button" class="btn-outline-modal" id="orderSuccessClose" data-i18n="custom_modal_close">Cerrar</button>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/script.js') }}?v={{ filemtime(public_path('js/script.js')) }}"></script>
    <script src="{{ asset('js/order-modal.js') }}?v={{ filemtime(public_path('js/order-modal.js')) }}"></script>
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
                    custom_kit_preview: '4 Back Buttons Kit · vista trasera',
                    custom_kit_black: 'Negro',
                    custom_kit_white: 'Blanco',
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
                    custom_mod_tmr: 'Joysticks TMR',
                    custom_mod_tmr_desc: 'Joysticks magnéticos TMR: adiós al drift.',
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
                    custom_kit_preview: '4 Back Buttons Kit · back view',
                    custom_kit_black: 'Black',
                    custom_kit_white: 'White',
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
                    custom_mod_tmr: 'TMR Joysticks',
                    custom_mod_tmr_desc: 'Magnetic TMR joysticks — no more stick drift.',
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
        // Devuelve el servicio de reparación y los adicionales marcados (precios en milésimas, igual que script.js)
        function getRepairSelection() {
            const items = [];
            let total = 0;
            // Cada opción marcada (radio o checkbox) cuenta una sola vez
            const checked = document.querySelectorAll('input[data-repair-price]:checked');
            checked.forEach(el => {
                if (!el || !(parseInt(el.dataset.repairPrice) > 0)) return;
                total += parseInt(el.dataset.repairPrice) || 0;
                const label = el.closest('label');
                const nameEl = label ? (label.querySelector('.addon-info strong') || label.querySelector('span')) : null;
                let name = nameEl ? nameEl.textContent.trim() : el.value;
                if (el.id === 'backKitCheckbox') {
                    const kitColor = document.querySelector('input[name="back_kit_color"]:checked');
                    if (kitColor) name += ` - ${kitColor.dataset.label}`;
                }
                items.push(name);
            });
            return { total, items };
        }

        // Pestañas Cosméticos / Mods / Extras
        document.addEventListener('DOMContentLoaded', () => {
            const tabs = document.querySelectorAll('.section-tab');
            tabs.forEach(tab => tab.addEventListener('click', () => {
                tabs.forEach(t => t.classList.toggle('active', t === tab));
                document.querySelectorAll('[data-section-panel]').forEach(panel => {
                    panel.hidden = panel.dataset.sectionPanel !== tab.dataset.section;
                });
            }));
        });

        // Capa del kit sobre el mando cuando está volteado
        function refreshKitLayer() {
            const layer = document.getElementById('backKitLayer');
            const kit = document.getElementById('backKitCheckbox');
            if (!layer || !kit) return;
            const color = (document.querySelector('input[name="back_kit_color"]:checked') || {}).value || 'black';
            const onBack = typeof isBack !== 'undefined' && isBack;
            if (kit.checked && onBack) {
                const src = `${layer.dataset.base}-${color}-overlay.png`;
                if (!layer.src.endsWith(src.split('/').pop())) layer.src = src;
                layer.style.display = 'block';
            } else {
                layer.style.display = 'none';
            }
        }

        // Voltea el mando a la vista trasera para ver el kit puesto
        function showKitOnController() {
            if (typeof isBack !== 'undefined' && !isBack && typeof toggleFlip === 'function') toggleFlip();
            else refreshKitLayer();
        }

        // 4 Back Buttons Kit: mostrar la vista trasera del kit al marcarlo o al tocar la miniatura
        document.addEventListener('DOMContentLoaded', () => {
            const preview = document.getElementById('kitPreview');
            const checkbox = document.getElementById('backKitCheckbox');
            const thumb = document.getElementById('kitThumb');
            const close = document.getElementById('kitPreviewClose');
            if (!preview) return;
            const show = () => { preview.hidden = false; if (window.innerWidth <= 992) preview.scrollIntoView({ behavior: 'smooth', block: 'center' }); };
            if (checkbox) checkbox.addEventListener('change', () => {
                preview.hidden = true;
                if (checkbox.checked) showKitOnController(); else refreshKitLayer();
            });
            if (thumb) thumb.addEventListener('click', (e) => { e.preventDefault(); e.stopPropagation(); show(); });
            if (close) close.addEventListener('click', () => { preview.hidden = true; });
            const previewImg = document.getElementById('kitPreviewImg');
            const thumbImg = document.getElementById('kitThumbImg');
            document.querySelectorAll('input[name="back_kit_color"]').forEach(radio => {
                // 'click' también funciona al tocar el color que ya está elegido
                radio.addEventListener('click', () => {
                    const src = `${previewImg.dataset.base}-${radio.value}.png`;
                    previewImg.src = src;
                    if (thumbImg) thumbImg.src = src;
                    // Elegir un color marca el kit automáticamente
                    if (checkbox && !checkbox.checked) {
                        checkbox.checked = true;
                        updateRepairTotal();
                    }
                    preview.hidden = true;
                    showKitOnController();
                });
            });
            // Al cambiar cualquier color del mando, volver a mostrar el mando
            document.addEventListener('click', (e) => { if (e.target.closest('.color-btn, .tab-btn')) preview.hidden = true; });
        });

        function updateRepairTotal() {
            const { total } = getRepairSelection();
            const repairTotalEl = document.getElementById('repairTotal');
            if (repairTotalEl) repairTotalEl.textContent = `$ ${(total / 1000).toFixed(2)}`;
            // Reflejar el servicio en el total principal que se envía al pago
            if (typeof updatePrice === 'function') updatePrice();
        }
    </script>
</body>
</html>
