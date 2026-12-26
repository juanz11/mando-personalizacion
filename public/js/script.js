const controllerModels = {
    ps5: {
        basePrice: 298000,
        parts: {
            frontShell: {
                title: "Front Shell Panel",
                layerId: "frontShellLayer",
                basePath: "https://customizer.diemgaming.com.ar/ps5/front-shell-panel",
                localLayers: "/ps5-layers/front-shell",
                localExt: "webp",
                colors: [
                    { name: "Default", color: "default", price: 0, type: "mate" },
                    { name: "Negro", color: "negro", price: 14990, type: "mate" },
                    { name: "Azul Mar Claro", color: "azul-mar-claro", price: 14990, type: "mate", image: "/Mandos%20Azul%20mar%20%20Claro.png" },
                    { name: "Rojo", color: "rojo", price: 14990, type: "mate" },
                    { name: "Naranja Fluor", color: "naranja-fluor", price: 14990, type: "mate" },
                    { name: "Gris", color: "gris", price: 14990, type: "mate" },
                    { name: "Blanco", color: "blanco", price: 14990, type: "mate" },
                    { name: "Bright Orange", color: "bright-orange", price: 16990, type: "solid", typeLabel: "Solid Colors — $16.99", image: "/Bright%20Orange.png" },
                    { name: "Scarlet Red", color: "fs-scarlet-red", price: 16990, type: "solid", typeLabel: "Solid Colors — $16.99" },
                    { name: "Heaven Blue", color: "fs-heaven-blue", price: 16990, type: "solid", typeLabel: "Solid Colors — $16.99" },
                    { name: "New Hope Gray", color: "fs-new-hope-gray", price: 16990, type: "solid", typeLabel: "Solid Colors — $16.99" },
                    { name: "Passion Red", color: "fs-passion-red", price: 16990, type: "solid", typeLabel: "Solid Colors — $16.99" },
                    { name: "Soft Touch Black", color: "fs-soft-touch-black", price: 16990, type: "solid", typeLabel: "Solid Colors — $16.99" },
                    { name: "Original White", color: "fs-original-white", price: 16990, type: "solid", typeLabel: "Solid Colors — $16.99" },
                    { name: "Cherry Blossoms Pink", color: "fs-cherry-blossoms-pink", price: 16990, type: "solid", typeLabel: "Solid Colors — $16.99" },
                    { name: "Blue", color: "fs-blue", price: 16990, type: "solid", typeLabel: "Solid Colors — $16.99" },
                    { name: "Caution Yellow", color: "fs-caution-yellow", price: 16990, type: "solid", typeLabel: "Solid Colors — $16.99" },
                    { name: "Racing Green", color: "fs-racing-green", price: 16990, type: "solid", typeLabel: "Solid Colors — $16.99" },
                    { name: "EEUU", color: "eeuu", price: 14990, type: "mate", image: "/EEUU.png", coversTouchpad: true },
                    { name: "Fuego Azul", color: "fuego-azul", price: 14990, type: "mate", image: "/Fuego%20azul.png" },
                    { name: "Wolf", color: "wolf", price: 14990, type: "mate", image: "/Wolf.png", coversTouchpad: true },
                    { name: "Carbon", color: "carbon", price: 14990, type: "mate", image: "/carbon.png", coversTouchpad: true },
                    { name: "Flowers", color: "flowers", price: 14990, type: "mate", image: "/flowers.png", coversTouchpad: true },
                    { name: "Galaxia", color: "galaxia", price: 14990, type: "mate", image: "/galaxia.png", coversTouchpad: true },
                    { name: "Hojas", color: "hojas", price: 14990, type: "mate", image: "/hojas.png", coversTouchpad: true },
                    { name: "Olas", color: "olas", price: 14990, type: "mate", image: "/olas.png", coversTouchpad: true },
                    { name: "Payaso", color: "payaso", price: 14990, type: "mate", image: "/payaso.png", coversTouchpad: true },
                    { name: "Golden Wave", color: "golden-wave", price: 14990, type: "mate", image: "/Golden%20wave.png", coversTouchpad: true },
                    { name: "Dibujo", color: "dibujo", price: 14990, type: "mate", image: "/Dibujo.png", coversTouchpad: true }
                ]
            },
            trim: {
                title: "Trim",
                layerId: "trimLayer",
                basePath: "https://customizer.diemgaming.com.ar/ps5/trim",
                localLayers: "/ps5-layers/trim",
                localExt: "webp",
                localAll: false,
                colors: [
                    { name: "Default", color: "default", price: 0, type: "mate" },
                    { name: "Negro", color: "negro", price: 6990, type: "mate" },
                    { name: "Azul Mar Claro", color: "azul-mar-claro", price: 6990, type: "mate", image: "/D%20Pad-%20Azul%20Claro.png" },
                    { name: "Verde Manzana", color: "verde-manzana", price: 6990, type: "mate" },
                    { name: "Gris", color: "gris", price: 6990, type: "mate" },
                    { name: "Rojo", color: "rojo", price: 6990, type: "mate" },
                    { name: "Naranja Fluor", color: "naranja-fluor", price: 6990, type: "mate" },
                    { name: "Blanco", color: "blanco", price: 6990, type: "mate" },
                    { name: "Glossy Graphite Carbon Fiber", color: "tr-glossy-graphite-carbon-fiber", price: 16990, type: "trtex", typeLabel: "Texturas — $16.99", local: true },
                    { name: "Soft Touch Blood Sacrifice", color: "tr-soft-touch-blood-sacrifice", price: 16990, type: "trtex", typeLabel: "Texturas — $16.99", local: true },
                    { name: "Glossy Chameleon Blue Purple", color: "tr-glossy-chameleon-blue-purple", price: 17990, type: "trcham", typeLabel: "Glossy Chameleon — $17.99", local: true },
                    { name: "Glossy Chameleon Green Purple", color: "tr-glossy-chameleon-green-purple", price: 17990, type: "trcham", typeLabel: "Glossy Chameleon — $17.99", local: true },
                    { name: "Matte UV Champagne Gold", color: "tr-matte-uv-champagne-gold", price: 15990, type: "trprem", typeLabel: "Premium — $15.99", local: true },
                    { name: "Soft Touch Vampire Red", color: "tr-soft-touch-vampire-red", price: 15990, type: "trprem", typeLabel: "Premium — $15.99", local: true },
                    { name: "Glossy Chrome Red", color: "tr-glossy-chrome-red", price: 15990, type: "trprem", typeLabel: "Premium — $15.99", local: true },
                    { name: "Matte UV Cherry Blossoms Pink", color: "tr-matte-uv-cherry-blossoms-pink", price: 14990, type: "trsolid", typeLabel: "Solid Colors — $14.99", local: true },
                    { name: "Soft Touch Dark Purple", color: "tr-soft-touch-dark-purple", price: 14990, type: "trsolid", typeLabel: "Solid Colors — $14.99", local: true },
                    { name: "Soft Touch Deep Blue", color: "tr-soft-touch-deep-blue", price: 14990, type: "trsolid", typeLabel: "Solid Colors — $14.99", local: true },
                    { name: "Clear Lime Green", color: "tr-clear-lime-green", price: 14990, type: "trsolid", typeLabel: "Solid Colors — $14.99", local: true },
                    { name: "Soft Touch Racing Green", color: "tr-soft-touch-racing-green", price: 14990, type: "trsolid", typeLabel: "Solid Colors — $14.99", local: true }
                ]
            },
            actionButtons: {
                title: "Action Buttons",
                layerId: "actionButtonsLayer",
                basePath: "https://customizer.diemgaming.com.ar/ps5/action-buttons",
                localLayers: "/ps5-layers/face",
                localExt: "webp",
                localAll: false,
                colors: [
                    { name: "Default", color: "default", price: 0, type: "mate" },
                    { name: "Negro", color: "negro", price: 5000, type: "mate" },
                    { name: "Rojo", color: "rojo", price: 5000, type: "mate" },
                    { name: "Azul", color: "azul", price: 5000, type: "mate" },
                    { name: "Verde", color: "verde", price: 5000, type: "mate" },
                    { name: "Rosa", color: "rosa", price: 5000, type: "mate" },
                    { name: "Amarillo", color: "amarillo", price: 5000, type: "mate" },
                    { name: "Azul Mar Claro", color: "azul-mar-claro", price: 5000, type: "mate", image: "/Botones%20derechos.png" },
                    { name: "Glossy Chameleon Blue Purple", color: "bt-glossy-chameleon-blue-purple", price: 9990, type: "fbcham", typeLabel: "Chameleon — $9.99", local: true },
                    { name: "Glossy Chameleon Green Purple", color: "bt-glossy-chameleon-green-purple", price: 9990, type: "fbcham", typeLabel: "Chameleon — $9.99", local: true },
                    { name: "Metallic Champagne Gold", color: "bt-metallic-champagne-gold", price: 8990, type: "fbprem", typeLabel: "Premium / Metallic — $8.99", local: true },
                    { name: "Matte UV Vampire Red", color: "bt-matte-uv-vampire-red", price: 8990, type: "fbprem", typeLabel: "Premium / Metallic — $8.99", local: true },
                    { name: "Bright Orange", color: "bt-bright-orange", price: 7990, type: "fbsol", typeLabel: "Solid Colors — $7.99", local: true },
                    { name: "Cherry Blossoms Pink", color: "bt-cherry-blossoms-pink", price: 7990, type: "fbsol", typeLabel: "Solid Colors — $7.99", local: true },
                    { name: "New Hope Gray", color: "bt-new-hope-gray", price: 7990, type: "fbsol", typeLabel: "Solid Colors — $7.99", local: true },
                    { name: "Dark Purple", color: "bt-dark-purple", price: 7990, type: "fbsol", typeLabel: "Solid Colors — $7.99", local: true },
                    { name: "Clear Lime Green", color: "bt-clear-lime-green", price: 6990, type: "fbclr", typeLabel: "Clear — $6.99", local: true }
                ]
            },
            dpad: {
                title: "D-pad",
                layerId: "dpadLayer",
                basePath: "https://customizer.diemgaming.com.ar/ps5/d-pad",
                localLayers: "/ps5-layers/dpad",
                localExt: "webp",
                localAll: false,
                colors: [
                    { name: "Default", color: "default", price: 0, type: "mate" },
                    { name: "Negro", color: "negro", price: 5000, type: "mate" },
                    { name: "Rojo", color: "rojo", price: 5000, type: "mate" },
                    { name: "Azul", color: "azul", price: 5000, type: "mate" },
                    { name: "Verde", color: "verde", price: 5000, type: "mate" },
                    { name: "Blanco", color: "blanco", price: 5000, type: "mate" },
                    { name: "Azul Mar Claro", color: "azul-mar-claro", price: 5000, type: "mate", image: "/Botones%20izquierdos.png" },
                    { name: "Glossy Chameleon Blue Purple", color: "bt-glossy-chameleon-blue-purple", price: 7990, type: "dpcham", typeLabel: "Chameleon — $7.99", local: true },
                    { name: "Glossy Chameleon Green Purple", color: "bt-glossy-chameleon-green-purple", price: 7990, type: "dpcham", typeLabel: "Chameleon — $7.99", local: true },
                    { name: "Metallic Champagne Gold", color: "bt-metallic-champagne-gold", price: 6990, type: "dpprem", typeLabel: "Premium / Metallic — $6.99", local: true },
                    { name: "Matte UV Vampire Red", color: "bt-matte-uv-vampire-red", price: 6990, type: "dpprem", typeLabel: "Premium / Metallic — $6.99", local: true },
                    { name: "Bright Orange", color: "bt-bright-orange", price: 5990, type: "dpsol", typeLabel: "Solid Colors — $5.99", local: true },
                    { name: "Cherry Blossoms Pink", color: "bt-cherry-blossoms-pink", price: 5990, type: "dpsol", typeLabel: "Solid Colors — $5.99", local: true },
                    { name: "New Hope Gray", color: "bt-new-hope-gray", price: 5990, type: "dpsol", typeLabel: "Solid Colors — $5.99", local: true },
                    { name: "Dark Purple", color: "bt-dark-purple", price: 5990, type: "dpsol", typeLabel: "Solid Colors — $5.99", local: true },
                    { name: "Clear Lime Green", color: "bt-clear-lime-green", price: 4990, type: "dpclr", typeLabel: "Clear — $4.99", local: true }
                ]
            },
            touchpad: {
                title: "Touchpad",
                layerId: "touchpadLayer",
                basePath: "https://customizer.diemgaming.com.ar/ps5/touchpad",
                localLayers: "/ps5-layers/touchpad",
                localExt: "webp",
                localAll: false,
                colors: [
                    { name: "Default", color: "default", price: 0, type: "mate" },
                    { name: "Negro", color: "negro", price: 6990, type: "mate" },
                    { name: "Gris", color: "gris", price: 6990, type: "mate" },
                    { name: "Blanco", color: "blanco", price: 6990, type: "mate" },
                    { name: "Azul", color: "azul", price: 6990, type: "mate" },
                    { name: "Azul Mar Claro", color: "azul-mar-claro", price: 6990, type: "mate", image: "/Touch%20Pad-%20Azul%20claro.png" },
                    { name: "Passion Red", color: "tp-passion-red", price: 9990, type: "tpcat", typeLabel: "Catálogo — $9.99", local: true },
                    { name: "Clear Lime Green", color: "tp-clear-lime-green", price: 9990, type: "tpcat", typeLabel: "Catálogo — $9.99", local: true },
                    { name: "Glossy Chrome Blue", color: "tp-glossy-chrome-blue", price: 9990, type: "tpcat", typeLabel: "Catálogo — $9.99", local: true },
                    { name: "Glossy Chameleon Green Purple", color: "tp-glossy-chameleon-green-purple", price: 9990, type: "tpcat", typeLabel: "Catálogo — $9.99", local: true },
                    { name: "Champagne Gold", color: "tp-champagne-gold", price: 9990, type: "tpcat", typeLabel: "Catálogo — $9.99", local: true },
                    { name: "Bright Orange", color: "tp-bright-orange", price: 9990, type: "tpcat", typeLabel: "Catálogo — $9.99", local: true },
                    { name: "Dark Purple", color: "tp-dark-purple", price: 9990, type: "tpcat", typeLabel: "Catálogo — $9.99", local: true }
                ]
            },
            sticks: {
                title: "Sticks",
                basePath: "https://customizer.diemgaming.com.ar/ps5/sticks",
                previewImage: "front.png",
                layers: [
                    { layerId: "sticksGenericLeftTop", variant: "generic-left", piece: "top" },
                    { layerId: "sticksGenericLeftBase", variant: "generic-left", piece: "base" },
                    { layerId: "sticksGenericRightTop", variant: "generic-right", piece: "top" },
                    { layerId: "sticksGenericRightBase", variant: "generic-right", piece: "base" }
                ],
                localLayers: "/ps5-layers/sticks",
                localExt: "webp",
                localAll: false,
                colors: [
                    { name: "Default", color: "default", price: 0, type: "mate" },
                    { name: "Negro", color: "negro", price: 5000, type: "mate" },
                    { name: "Azul Mar Claro", color: "azul-mar-claro", price: 5000, type: "mate", images: {
                        sticksGenericLeftTop: "/azul-mar-claro-top.png",
                        sticksGenericRightTop: "/azul-mar-claro-top%20derecho.png"
                    } },
                    { name: "Rojo", color: "rojo", price: 5000, type: "mate" },
                    { name: "Naranja Fluor", color: "naranja-fluor", price: 5000, type: "mate" },
                    { name: "Rosa", color: "rosa", price: 5000, type: "mate" },
                    { name: "Violeta", color: "violeta", price: 5000, type: "mate" },
                    { name: "Blanco", color: "blanco", price: 5000, type: "mate" },
                    { name: "Amarillo", color: "amarillo", price: 5000, type: "mate" },
                    { name: "Blue", color: "st-blue", price: 4990, type: "ststd", typeLabel: "Standard Colors — $4.99 (par)", local: true },
                    { name: "Green", color: "st-green", price: 4990, type: "ststd", typeLabel: "Standard Colors — $4.99 (par)", local: true },
                    { name: "Cherry Blossoms Pink", color: "st-cherry-blossoms-pink", price: 4990, type: "ststd", typeLabel: "Standard Colors — $4.99 (par)", local: true },
                    { name: "Classic Gray", color: "st-classic-gray", price: 4990, type: "ststd", typeLabel: "Standard Colors — $4.99 (par)", local: true },
                    { name: "Clear Lime Green", color: "st-clear-lime-green", price: 4990, type: "ststd", typeLabel: "Standard Colors — $4.99 (par)", local: true },
                    { name: "Black Metal", color: "st-black-metal", price: 6990, type: "stmetal", typeLabel: "Metal Aluminum — $6.99 (par)", local: true },
                    { name: "Gold Metal", color: "st-gold-metal", price: 6990, type: "stmetal", typeLabel: "Metal Aluminum — $6.99 (par)", local: true },
                    { name: "Silver Metal", color: "st-silver-metal", price: 6990, type: "stmetal", typeLabel: "Metal Aluminum — $6.99 (par)", local: true },
                    { name: "Red Metal", color: "st-red-metal", price: 6990, type: "stmetal", typeLabel: "Metal Aluminum — $6.99 (par)", local: true }
                ]
            },
            rings: {
                title: "Rings",
                layerId: "ringsLayer",
                basePath: "https://customizer.diemgaming.com.ar/ps5/rings",
                colors: [
                    { name: "Default", color: "default", price: 0, type: "mate" },
                    { name: "Negro", color: "negro", price: 5000, type: "mate" },
                    { name: "Rojo", color: "rojo", price: 5000, type: "mate" },
                    { name: "Azul", color: "azul", price: 5000, type: "mate" },
                    { name: "Cromo", color: "cromo", price: 10000, type: "mate" }
                ]
            },
            logo: {
                title: "Logo",
                layerId: "logoLayer",
                basePath: "https://customizer.diemgaming.com.ar/ps5/logo",
                localLayers: "/ps5-layers/logo",
                localExt: "webp",
                localAll: false,
                colors: [
                    { name: "Default", color: "default", price: 0, type: "mate" },
                    { name: "Cromo", color: "cromo", price: 5000, type: "mate" },
                    { name: "Dorado", color: "dorado", price: 5000, type: "mate" },
                    { name: "Multicolor Classic", color: "lg-multicolor", price: 5990, type: "lgmulti", typeLabel: "Multicolor — $5.99", local: true },
                    { name: "Black", color: "lg-black", price: 3990, type: "lgsolid", typeLabel: "Solid Colors — $3.99", local: true },
                    { name: "White", color: "lg-white", price: 3990, type: "lgsolid", typeLabel: "Solid Colors — $3.99", local: true },
                    { name: "Red", color: "lg-red", price: 3990, type: "lgsolid", typeLabel: "Solid Colors — $3.99", local: true },
                    { name: "Purple", color: "lg-purple", price: 3990, type: "lgsolid", typeLabel: "Solid Colors — $3.99", local: true },
                    { name: "Light Blue", color: "lg-light-blue", price: 3990, type: "lgsolid", typeLabel: "Solid Colors — $3.99", local: true },
                    { name: "Blue", color: "lg-blue", price: 3990, type: "lgsolid", typeLabel: "Solid Colors — $3.99", local: true },
                    { name: "Yellow", color: "lg-yellow", price: 3990, type: "lgsolid", typeLabel: "Solid Colors — $3.99", local: true },
                    { name: "Orange", color: "lg-orange", price: 3990, type: "lgsolid", typeLabel: "Solid Colors — $3.99", local: true },
                    { name: "Green", color: "lg-green", price: 3990, type: "lgsolid", typeLabel: "Solid Colors — $3.99", local: true }
                ]
            },
            backPanel: {
                title: "Back Shell",
                layerId: "backPanelLayer",
                side: "back",
                basePath: "https://customizer.diemgaming.com.ar/ps5/back-shell",
                localLayers: "/ps5-layers/back-shell",
                localExt: "webp",
                previewImage: "back.png",
                colors: [
                    { name: "Default", color: "default", price: 0, type: "solid", typeLabel: "Solid / Basic — $14.99" },
                    { name: "White", color: "solid-white", price: 14990, type: "solid", typeLabel: "Solid / Basic — $14.99" },
                    { name: "Black", color: "solid-black", price: 14990, type: "solid", typeLabel: "Solid / Basic — $14.99" },
                    { name: "Bright Orange", color: "solid-bright-orange", price: 14990, type: "solid", typeLabel: "Solid / Basic — $14.99" },
                    { name: "Lime Green", color: "solid-lime-green", price: 14990, type: "solid", typeLabel: "Solid / Basic — $14.99" },
                    { name: "Dark Purple", color: "solid-dark-purple", price: 14990, type: "solid", typeLabel: "Solid / Basic — $14.99" },
                    { name: "Cherry Blossoms Pink", color: "solid-cherry-blossoms-pink", price: 14990, type: "solid", typeLabel: "Solid / Basic — $14.99" },
                    { name: "Passion Red", color: "solid-passion-red", price: 14990, type: "solid", typeLabel: "Solid / Basic — $14.99" },
                    { name: "New Hope Gray", color: "solid-new-hope-gray", price: 14990, type: "solid", typeLabel: "Solid / Basic — $14.99" },
                    { name: "Vampire Red", color: "solid-vampire-red", price: 14990, type: "solid", typeLabel: "Solid / Basic — $14.99" },
                    { name: "Black/White", color: "nonslip-black-white", price: 17990, type: "nonslip", typeLabel: "Performance Non-Slip — $17.99" },
                    { name: "Classic Gray/Dark Gray", color: "nonslip-classic-gray-dark-gray", price: 17990, type: "nonslip", typeLabel: "Performance Non-Slip — $17.99" },
                    { name: "Black", color: "nonslip-black", price: 17990, type: "nonslip", typeLabel: "Performance Non-Slip — $17.99" },
                    { name: "Black", color: "rubber-black", price: 19990, type: "rubber", typeLabel: "Rubberized Grip — $19.99" },
                    { name: "White/Black", color: "rubber-white-black", price: 19990, type: "rubber", typeLabel: "Rubberized Grip — $19.99" },
                    { name: "Red/Black", color: "rubber-red-black", price: 19990, type: "rubber", typeLabel: "Rubberized Grip — $19.99" },
                    { name: "Blue/Black", color: "rubber-blue-black", price: 19990, type: "rubber", typeLabel: "Rubberized Grip — $19.99" },
                    { name: "Green/Black", color: "rubber-green-black", price: 19990, type: "rubber", typeLabel: "Rubberized Grip — $19.99" },
                    { name: "Purple/Black", color: "rubber-purple-black", price: 19990, type: "rubber", typeLabel: "Rubberized Grip — $19.99" },
                    { name: "Clear Lime Green", color: "clear-lime-green", price: 15990, type: "clear", typeLabel: "Clear — $15.99" },
                    { name: "Green/Purple", color: "chameleon-green-purple", price: 19990, type: "chameleon", typeLabel: "Glossy Chameleon — $19.99" }
                ]
            }
        }
    },
    xbox: {
        basePrice: 260000,
        parts: {
            frontShellPanel: {
                title: "Front Shell",
                layerId: "frontShellPanelLayer",
                basePath: "https://customizer.diemgaming.com.ar/xbox/front-shell-panel",
                previewImage: "front.png",
                tintSource: { type: "mate", color: "blanco" },
                localLayers: "/xbox-layers/front-shell",
                colors: [
                    { name: "Default", color: "default", price: 0, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Black", color: "black", price: 24990, type: "standard", typeLabel: "Retail" },
                    { name: "Neon Green", color: "neon-green", price: 29990, type: "standard", typeLabel: "Retail" },
                    { name: "Cherry Blossoms Pink", color: "cherry-blossoms-pink", price: 29990, type: "standard", typeLabel: "Retail" },
                    { name: "Chameleon Blue Purple", color: "chameleon-blue-purple", price: 39990, type: "standard", typeLabel: "Retail" },
                    { name: "Vampire Red", color: "vampire-red", price: 39990, type: "standard", typeLabel: "Retail" },
                    { name: "Joker", color: "joker", price: 31970, type: "texturas", typeLabel: "Textura" },
                    { name: "Bicolor", color: "bicolor", price: 31970, type: "texturas", typeLabel: "Textura" },
                    { name: "Golden", color: "golden", price: 31970, type: "texturas", typeLabel: "Textura" },
                    { name: "Palmeras", color: "palmeras", price: 31970, type: "texturas", typeLabel: "Textura" },
                    { name: "Rosas", color: "rosas", price: 31970, type: "texturas", typeLabel: "Textura" },
                    { name: "Transparente", color: "transparente", price: 31970, type: "texturas", typeLabel: "Textura" },
                    { name: "Gris", color: "gris", price: 14990, type: "mate", typeLabel: "Mate" },
                    { name: "Naranja", color: "naranja", price: 14990, type: "mate", typeLabel: "Mate" },
                    { name: "Rojo", color: "rojo", price: 14990, type: "mate", typeLabel: "Mate" },
                    { name: "Blanco", color: "blanco", price: 14990, type: "mate", typeLabel: "Mate" }
                ]
            },
            actionButtons: {
                title: "ABXY Buttons",
                layerId: "actionButtonsLayer",
                basePath: "https://customizer.diemgaming.com.ar/xbox/action-buttons",
                previewImage: "front.png",
                tintSource: { type: "mate", color: "amarillo" },
                localLayers: "/xbox-layers/abxy",
                colors: [
                    { name: "Default", color: "default", price: 0, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Light Violet", color: "light-violet", price: 8990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Heaven Blue", color: "heaven-blue", price: 8990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Cherry Blossoms Pink", color: "cherry-blossoms-pink", price: 8990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "New Hope Gray", color: "new-hope-gray", price: 8990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Passion Red", color: "passion-red", price: 8990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "White", color: "white", price: 8990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Lime Green", color: "lime-green", price: 8990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Black", color: "black", price: 8990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Matte UV Dark Purple", color: "matte-uv-dark-purple", price: 9990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Glossy Chameleon Green Purple", color: "glossy-chameleon-green-purple", price: 9990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Glossy Chameleon Blue Purple", color: "glossy-chameleon-blue-purple", price: 9990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Clear Green", color: "clear-green", price: 9990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Glow in Dark Green", color: "glow-in-dark-green", price: 9990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Vampire Red", color: "vampire-red", price: 9990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Glossy Chrome Red", color: "glossy-chrome-red", price: 9990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Glossy Chrome Silver", color: "glossy-chrome-silver", price: 9990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Glossy Chrome Gold", color: "glossy-chrome-gold", price: 9990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Rojo", color: "rojo", price: 5000, type: "mate", typeLabel: "Mate" },
                    { name: "Azul", color: "azul", price: 5000, type: "mate", typeLabel: "Mate" },
                    { name: "Verde", color: "verde", price: 5000, type: "mate", typeLabel: "Mate" },
                    { name: "Rosa", color: "rosa", price: 5000, type: "mate", typeLabel: "Mate" },
                    { name: "Amarillo", color: "amarillo", price: 5000, type: "mate", typeLabel: "Mate" }
                ]
            },
            dpad: {
                title: "D-Pad",
                layerId: "dPadLayer",
                basePath: "https://customizer.diemgaming.com.ar/xbox/d-pad",
                previewImage: "front.png",
                tintSource: { type: "mate", color: "blanco" },
                localLayers: "/xbox-layers/dpad",
                colors: [
                    { name: "Default", color: "default", price: 0, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Light Violet", color: "light-violet", price: 4990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Heaven Blue", color: "heaven-blue", price: 4990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Cherry Blossoms Pink", color: "cherry-blossoms-pink", price: 4990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "New Hope Gray", color: "new-hope-gray", price: 4990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Passion Red", color: "passion-red", price: 4990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "White", color: "white", price: 4990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Lime Green", color: "lime-green", price: 4990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Black", color: "black", price: 4990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Matte UV Dark Purple", color: "matte-uv-dark-purple", price: 5990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Glossy Chameleon Green Purple", color: "glossy-chameleon-green-purple", price: 5990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Glossy Chameleon Blue Purple", color: "glossy-chameleon-blue-purple", price: 5990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Clear Green", color: "clear-green", price: 5990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Glow in Dark Green", color: "glow-in-dark-green", price: 5990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Vampire Red", color: "vampire-red", price: 5990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Glossy Chrome Red", color: "glossy-chrome-red", price: 5990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Glossy Chrome Silver", color: "glossy-chrome-silver", price: 5990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Glossy Chrome Gold", color: "glossy-chrome-gold", price: 5990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Rojo", color: "rojo", price: 5000, type: "mate", typeLabel: "Mate" },
                    { name: "Azul", color: "azul", price: 5000, type: "mate", typeLabel: "Mate" },
                    { name: "Verde", color: "verde", price: 5000, type: "mate", typeLabel: "Mate" },
                    { name: "Blanco", color: "blanco", price: 5000, type: "mate", typeLabel: "Mate" }
                ]
            },
            menuButtons: {
                title: "Menu Buttons",
                layerId: "shareOptionsLayer",
                basePath: "https://customizer.diemgaming.com.ar/xbox/share-options",
                previewImage: "front.png",
                tintSource: { type: "mate", color: "blanco" },
                localLayers: "/xbox-layers/menu",
                colors: [
                    { name: "Default", color: "default", price: 0, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Light Violet", color: "light-violet", price: 4990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Heaven Blue", color: "heaven-blue", price: 4990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Cherry Blossoms Pink", color: "cherry-blossoms-pink", price: 4990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "New Hope Gray", color: "new-hope-gray", price: 4990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Passion Red", color: "passion-red", price: 4990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "White", color: "white", price: 4990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Lime Green", color: "lime-green", price: 4990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Black", color: "black", price: 4990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Matte UV Dark Purple", color: "matte-uv-dark-purple", price: 5990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Glossy Chameleon Green Purple", color: "glossy-chameleon-green-purple", price: 5990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Glossy Chameleon Blue Purple", color: "glossy-chameleon-blue-purple", price: 5990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Clear Green", color: "clear-green", price: 5990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Glow in Dark Green", color: "glow-in-dark-green", price: 5990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Vampire Red", color: "vampire-red", price: 5990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Glossy Chrome Red", color: "glossy-chrome-red", price: 5990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Glossy Chrome Silver", color: "glossy-chrome-silver", price: 5990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Glossy Chrome Gold", color: "glossy-chrome-gold", price: 5990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Negro", color: "negro", price: 8000, type: "mate", typeLabel: "Hub Central - Mate" },
                    { name: "Rojo", color: "rojo", price: 8000, type: "mate", typeLabel: "Hub Central - Mate" },
                    { name: "Azul", color: "azul", price: 8000, type: "mate", typeLabel: "Hub Central - Mate" },
                    { name: "Gris", color: "gris", price: 8000, type: "mate", typeLabel: "Hub Central - Mate" },
                    { name: "Blanco", color: "blanco", price: 8000, type: "mate", typeLabel: "Hub Central - Mate" }
                ]
            },
            guideBar: {
                title: "Middle Bar / Guide LED",
                colors: [
                    { name: "Default", color: "default", price: 0, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Light Violet", color: "light-violet", price: 2990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Heaven Blue", color: "heaven-blue", price: 2990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Cherry Blossoms Pink", color: "cherry-blossoms-pink", price: 2990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "New Hope Gray", color: "new-hope-gray", price: 2990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Passion Red", color: "passion-red", price: 2990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "White", color: "white", price: 2990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Lime Green", color: "lime-green", price: 2990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Black", color: "black", price: 2990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Matte UV Dark Purple", color: "matte-uv-dark-purple", price: 3990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Glossy Chameleon Green Purple", color: "glossy-chameleon-green-purple", price: 3990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Glossy Chameleon Blue Purple", color: "glossy-chameleon-blue-purple", price: 3990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Clear Green", color: "clear-green", price: 3990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Glow in Dark Green", color: "glow-in-dark-green", price: 3990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Vampire Red", color: "vampire-red", price: 3990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Glossy Chrome Red", color: "glossy-chrome-red", price: 3990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Glossy Chrome Silver", color: "glossy-chrome-silver", price: 3990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Glossy Chrome Gold", color: "glossy-chrome-gold", price: 3990, type: "special", typeLabel: "Special Finishes" }
                ]
            },
            shareButton: {
                title: "Share Button",
                layerId: "shareButtonLayer",
                localLayers: "/xbox-layers/share",
                colors: [
                    { name: "Default", color: "default", price: 0, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Light Violet", color: "light-violet", price: 2990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Heaven Blue", color: "heaven-blue", price: 2990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Cherry Blossoms Pink", color: "cherry-blossoms-pink", price: 2990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "New Hope Gray", color: "new-hope-gray", price: 2990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Passion Red", color: "passion-red", price: 2990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "White", color: "white", price: 2990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Lime Green", color: "lime-green", price: 2990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Black", color: "black", price: 2990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Matte UV Dark Purple", color: "matte-uv-dark-purple", price: 3990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Glossy Chameleon Green Purple", color: "glossy-chameleon-green-purple", price: 3990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Glossy Chameleon Blue Purple", color: "glossy-chameleon-blue-purple", price: 3990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Clear Green", color: "clear-green", price: 3990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Glow in Dark Green", color: "glow-in-dark-green", price: 3990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Vampire Red", color: "vampire-red", price: 3990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Glossy Chrome Red", color: "glossy-chrome-red", price: 3990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Glossy Chrome Silver", color: "glossy-chrome-silver", price: 3990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Glossy Chrome Gold", color: "glossy-chrome-gold", price: 3990, type: "special", typeLabel: "Special Finishes" }
                ]
            },
            bumpers: {
                title: "Bumpers (LB / RB)",
                layerId: "bumpersLayer",
                basePath: "https://customizer.diemgaming.com.ar/xbox/bumpers",
                previewImage: "front.png",
                variant: "front",
                tintSource: { type: "mate", color: "blanco" },
                localLayers: "/xbox-layers/bumpers",
                colors: [
                    { name: "Default", color: "default", price: 0, type: "standard", typeLabel: "Standard Colors" },
                    { name: "White", color: "white", price: 7990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Black", color: "black", price: 7990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "New Hope Gray", color: "new-hope-gray", price: 7990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Heaven Blue", color: "heaven-blue", price: 7990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Light Violet", color: "light-violet", price: 7990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Cherry Blossoms Pink", color: "cherry-blossoms-pink", price: 7990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Passion Red", color: "passion-red", price: 7990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Vampire Red", color: "vampire-red", price: 7990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Lime Green", color: "lime-green", price: 7990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Matte UV Dark Purple", color: "matte-uv-dark-purple", price: 7990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Glossy Chameleon Blue Purple", color: "glossy-chameleon-blue-purple", price: 7990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Glossy Chameleon Green Purple", color: "glossy-chameleon-green-purple", price: 7990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Clear Green", color: "clear-green", price: 7990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Glow in Dark Green", color: "glow-in-dark-green", price: 7990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Glossy Chrome Red", color: "glossy-chrome-red", price: 7990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Glossy Chrome Silver", color: "glossy-chrome-silver", price: 7990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Glossy Chrome Gold", color: "glossy-chrome-gold", price: 7990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Negro", color: "negro", price: 8000, type: "mate", typeLabel: "Bumpers + Triggers - Mate" },
                    { name: "Rojo", color: "rojo", price: 8000, type: "mate", typeLabel: "Bumpers + Triggers - Mate" },
                    { name: "Azul", color: "azul", price: 8000, type: "mate", typeLabel: "Bumpers + Triggers - Mate" },
                    { name: "Verde", color: "verde", price: 8000, type: "mate", typeLabel: "Bumpers + Triggers - Mate" },
                    { name: "Naranja", color: "naranja", price: 8000, type: "mate", typeLabel: "Bumpers + Triggers - Mate" },
                    { name: "Blanco", color: "blanco", price: 8000, type: "mate", typeLabel: "Bumpers + Triggers - Mate" }
                ]
            },
            triggers: {
                title: "Triggers (LT / RT)",
                colors: [
                    { name: "Default", color: "default", price: 0, type: "standard", typeLabel: "Standard Colors" },
                    { name: "White", color: "white", price: 8990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Black", color: "black", price: 8990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "New Hope Gray", color: "new-hope-gray", price: 8990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Heaven Blue", color: "heaven-blue", price: 8990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Light Violet", color: "light-violet", price: 8990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Cherry Blossoms Pink", color: "cherry-blossoms-pink", price: 8990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Passion Red", color: "passion-red", price: 8990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Vampire Red", color: "vampire-red", price: 8990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Lime Green", color: "lime-green", price: 8990, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Matte UV Dark Purple", color: "matte-uv-dark-purple", price: 8990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Glossy Chameleon Blue Purple", color: "glossy-chameleon-blue-purple", price: 8990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Glossy Chameleon Green Purple", color: "glossy-chameleon-green-purple", price: 8990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Clear Green", color: "clear-green", price: 8990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Glow in Dark Green", color: "glow-in-dark-green", price: 8990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Glossy Chrome Red", color: "glossy-chrome-red", price: 8990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Glossy Chrome Silver", color: "glossy-chrome-silver", price: 8990, type: "special", typeLabel: "Special Finishes" },
                    { name: "Glossy Chrome Gold", color: "glossy-chrome-gold", price: 8990, type: "special", typeLabel: "Special Finishes" }
                ]
            },
            sticks: {
                title: "Thumbsticks",
                layerId: "sticksLayer",
                basePath: "https://customizer.diemgaming.com.ar/xbox/sticks",
                previewImage: "front.png",
                tintSource: { type: "mate", color: "blanco" },
                localLayers: "/xbox-layers/sticks",
                colors: [
                    { name: "Default", color: "default", price: 0, type: "standard", typeLabel: "Standard Colors" },
                    { name: "Black", color: "black", price: 6990, type: "standard", typeLabel: "Standard Colors - $6.99" },
                    { name: "White", color: "white", price: 6990, type: "standard", typeLabel: "Standard Colors - $6.99" },
                    { name: "Cherry Blossoms Pink", color: "cherry-blossoms-pink", price: 6990, type: "standard", typeLabel: "Standard Colors - $6.99" },
                    { name: "Heaven Blue", color: "heaven-blue", price: 6990, type: "standard", typeLabel: "Standard Colors - $6.99" },
                    { name: "Deep Blue", color: "deep-blue", price: 6990, type: "standard", typeLabel: "Standard Colors - $6.99" },
                    { name: "Carmine Red", color: "carmine-red", price: 6990, type: "standard", typeLabel: "Standard Colors - $6.99" },
                    { name: "Dark Purple", color: "dark-purple", price: 6990, type: "standard", typeLabel: "Standard Colors - $6.99" },
                    { name: "Caution Yellow", color: "caution-yellow", price: 6990, type: "standard", typeLabel: "Standard Colors - $6.99" },
                    { name: "Bright Orange", color: "bright-orange", price: 6990, type: "standard", typeLabel: "Standard Colors - $6.99" },
                    { name: "Lime Green", color: "lime-green", price: 6990, type: "standard", typeLabel: "Standard Colors - $6.99" },
                    { name: "New Hope Gray", color: "new-hope-gray", price: 6990, type: "standard", typeLabel: "Standard Colors - $6.99" },
                    { name: "Green Metal", color: "green-metal", price: 10990, type: "metal", typeLabel: "Metal Colors - $10.99" },
                    { name: "Purple Metal", color: "purple-metal", price: 10990, type: "metal", typeLabel: "Metal Colors - $10.99" },
                    { name: "Blue Metal", color: "blue-metal", price: 10990, type: "metal", typeLabel: "Metal Colors - $10.99" },
                    { name: "Negro", color: "negro", price: 8000, type: "mate", typeLabel: "Mate" },
                    { name: "Azul Mar Claro", color: "azul-mar-claro", price: 8000, type: "mate", typeLabel: "Mate" },
                    { name: "Azul", color: "azul", price: 8000, type: "mate", typeLabel: "Mate" },
                    { name: "Rojo", color: "rojo", price: 8000, type: "mate", typeLabel: "Mate" },
                    { name: "Naranja Fluor", color: "naranja-fluor", price: 8000, type: "mate", typeLabel: "Mate" },
                    { name: "Rosa", color: "rosa", price: 8000, type: "mate", typeLabel: "Mate" },
                    { name: "Violeta", color: "violeta", price: 8000, type: "mate", typeLabel: "Mate" },
                    { name: "Blanco", color: "blanco", price: 8000, type: "mate", typeLabel: "Mate" },
                    { name: "Amarillo", color: "amarillo", price: 8000, type: "mate", typeLabel: "Mate" }
                ]
            },
            backShell: {
                title: "Back Shell",
                layerId: "backShellLayer",
                side: "back",
                basePath: "https://customizer.diemgaming.com.ar/xbox/back-shell",
                previewImage: "back.png",
                tintSource: { type: "texturas", color: "blanco" },
                colors: [
                    { name: "Default", color: "default", price: 0, type: "standard", typeLabel: "Standard Colors" },
                    { name: "White", color: "white", price: 16990, type: "standard", typeLabel: "Back Shell + Battery Cover" },
                    { name: "Soft Touch Black", color: "soft-touch-black", price: 16990, type: "standard", typeLabel: "Back Shell + Battery Cover" },
                    { name: "Azul", color: "azul", price: 19990, type: "texturas", typeLabel: "Grip Antideslizante" },
                    { name: "Rojo", color: "rojo", price: 19990, type: "texturas", typeLabel: "Grip Antideslizante" },
                    { name: "Verde", color: "verde", price: 19990, type: "texturas", typeLabel: "Grip Antideslizante" },
                    { name: "Negro", color: "negro", price: 19990, type: "texturas", typeLabel: "Grip Antideslizante" },
                    { name: "Blanco", color: "blanco", price: 19990, type: "texturas", typeLabel: "Grip Antideslizante" }
                ]
            },
            sideRails: {
                title: "Side Rails",
                side: "back",
                colors: [
                    { name: "Default", color: "default", price: 0, type: "standard", typeLabel: "Standard Colors" },
                    { name: "White", color: "white", price: 12990, type: "standard", typeLabel: "Side Rails" },
                    { name: "Soft Touch Black", color: "soft-touch-black", price: 12990, type: "standard", typeLabel: "Side Rails" },
                    { name: "Rubberized Black", color: "rubberized-black", price: 15990, type: "standard", typeLabel: "Side Rails" }
                ]
            },
            digitalTriggers: {
                title: "Digital Triggers",
                layerId: "digitalTriggersLayer",
                side: "back",
                basePath: "https://customizer.diemgaming.com.ar/xbox/digital-triggers",
                previewImage: "triggers_xbox.png",
                colors: [
                    { name: "Default", color: "default", price: 0, type: "mate" },
                    { name: "Negro", color: "negro", price: 5000, type: "mate" },
                    { name: "Blanco", color: "blanco", price: 5000, type: "mate" },
                    { name: "Rojo", color: "rojo", price: 5000, type: "mate" }
                ]
            },
            halfEffect: {
                title: "Análogos Magnéticos TMR",
                layerId: "halfEffectLayer",
                side: "back",
                basePath: "https://customizer.diemgaming.com.ar/xbox/half-effect",
                previewImage: "front.jpg",
                colors: [
                    { name: "Default", color: "default", price: 0, type: "mate" },
                    { name: "Negro", color: "negro", price: 5000, type: "mate" },
                    { name: "Blanco", color: "blanco", price: 5000, type: "mate" },
                    { name: "Rojo", color: "rojo", price: 5000, type: "mate" }
                ]
            },
            backButtons: {
                title: "Back Buttons",
                layerId: "backButtonsLayer",
                side: "back",
                basePath: "https://customizer.diemgaming.com.ar/xbox/back-buttons",
                previewImage: "back.png",
                colors: [
                    { name: "Default", color: "default", price: 0, type: "mate" },
                    { name: "Negro", color: "negro", price: 5000, type: "mate" },
                    { name: "Rojo", color: "rojo", price: 5000, type: "mate" },
                    { name: "Azul", color: "azul", price: 5000, type: "mate" }
                ]
            }
        }
    }
};

const colorSwatches = {
    'lg-multicolor': 'conic-gradient(#e3161d 0 25%, #f7d117 0 50%, #18b8d8 0 75%, #1f5fe0 0)',
    'lg-black': '#1a1a1c',
    'lg-white': '#f4f4f4',
    'lg-red': '#d8141b',
    'lg-purple': '#7a1fc2',
    'lg-light-blue': '#3fb8ec',
    'lg-blue': '#1546d8',
    'lg-yellow': '#f7c91a',
    'lg-orange': '#f2620f',
    'lg-green': '#2fae38',
    'tr-glossy-graphite-carbon-fiber': 'repeating-linear-gradient(45deg, #1b1b1d 0 4px, #3a3a3e 4px 8px)',
    'tr-soft-touch-blood-sacrifice': 'radial-gradient(circle at 35% 40%, #9e0b12 0 18%, transparent 19%), radial-gradient(circle at 68% 65%, #9e0b12 0 12%, transparent 13%), #f2f2f2',
    'tr-glossy-chameleon-blue-purple': 'linear-gradient(135deg, #2962ff 0%, #9c27b0 100%)',
    'tr-glossy-chameleon-green-purple': 'linear-gradient(135deg, #19c2a0 0%, #7b2fbf 100%)',
    'tr-matte-uv-champagne-gold': '#d8c79a',
    'tr-soft-touch-vampire-red': '#7a0f16',
    'tr-glossy-chrome-red': '#c8101c',
    'tr-matte-uv-cherry-blossoms-pink': '#f3c6d0',
    'tr-soft-touch-dark-purple': '#4b2a8f',
    'tr-soft-touch-deep-blue': '#1a4fbf',
    'tr-clear-lime-green': 'rgba(200, 242, 28, 0.7)',
    'tr-soft-touch-racing-green': '#1e4b38',
    'bt-glossy-chameleon-blue-purple': 'linear-gradient(135deg, #2962ff 0%, #9c27b0 100%)',
    'bt-glossy-chameleon-green-purple': 'linear-gradient(135deg, #19c2a0 0%, #7b2fbf 100%)',
    'bt-metallic-champagne-gold': 'linear-gradient(135deg, #d8c79a 0%, #ffffff 50%, #d8c79a 100%)',
    'bt-matte-uv-vampire-red': '#7a0f16',
    'bt-bright-orange': '#f26a1b',
    'bt-cherry-blossoms-pink': '#f3c6d0',
    'bt-new-hope-gray': '#a0a4a9',
    'bt-dark-purple': '#4b2a8f',
    'bt-clear-lime-green': 'rgba(200, 242, 28, 0.7)',
    'tp-passion-red': '#d01c22',
    'tp-clear-lime-green': 'rgba(200, 242, 28, 0.7)',
    'tp-glossy-chrome-blue': '#1638d6',
    'tp-glossy-chameleon-green-purple': 'linear-gradient(135deg, #19c2a0 0%, #7b2fbf 100%)',
    'tp-champagne-gold': '#d8c79a',
    'tp-bright-orange': '#f26a1b',
    'tp-dark-purple': '#4b2a8f',
    'st-blue': '#1f5fd6',
    'st-green': '#2fae3a',
    'st-cherry-blossoms-pink': '#f3c6d0',
    'st-classic-gray': '#55585e',
    'st-clear-lime-green': 'rgba(200, 242, 28, 0.7)',
    'st-black-metal': 'linear-gradient(135deg, #2a2b2e 0%, #ffffff 50%, #2a2b2e 100%)',
    'st-gold-metal': 'linear-gradient(135deg, #d9a441 0%, #ffffff 50%, #d9a441 100%)',
    'st-silver-metal': 'linear-gradient(135deg, #c8ccd2 0%, #ffffff 50%, #c8ccd2 100%)',
    'st-red-metal': 'linear-gradient(135deg, #c81a24 0%, #ffffff 50%, #c81a24 100%)',
    'fs-scarlet-red': '#8e1418',
    'fs-heaven-blue': '#8ccfe8',
    'fs-new-hope-gray': '#a0a4a9',
    'fs-passion-red': '#d01c22',
    'fs-soft-touch-black': '#1a1a1b',
    'fs-original-white': '#f1f2f5',
    'fs-cherry-blossoms-pink': '#f3c6d0',
    'fs-blue': '#1565d8',
    'fs-caution-yellow': '#f6b333',
    'fs-racing-green': '#1e4b38',
    'solid-white': '#f2f3f5',
    'solid-black': '#1b1b1d',
    'solid-bright-orange': '#ff6a13',
    'solid-lime-green': '#4cd137',
    'solid-dark-purple': '#5b2a9e',
    'solid-cherry-blossoms-pink': '#f4c2d7',
    'solid-passion-red': '#d7191f',
    'solid-new-hope-gray': '#b9bcc3',
    'solid-vampire-red': '#8e0d16',
    'nonslip-black-white': 'linear-gradient(90deg, #1c1c1e 0 30%, #f2f3f5 30% 70%, #1c1c1e 70%)',
    'nonslip-classic-gray-dark-gray': 'linear-gradient(90deg, #4a4c52 0 30%, #9a9ca2 30% 70%, #4a4c52 70%)',
    'nonslip-black': 'linear-gradient(90deg, #111 0 30%, #2a2a2e 30% 70%, #111 70%)',
    'rubber-black': 'radial-gradient(circle at 30% 30%, #555 0 12%, transparent 13%), radial-gradient(circle at 70% 60%, #555 0 10%, transparent 11%), #141416',
    'rubber-white-black': 'radial-gradient(circle at 30% 30%, #eee 0 14%, transparent 15%), radial-gradient(circle at 70% 65%, #eee 0 12%, transparent 13%), #141416',
    'rubber-red-black': 'radial-gradient(circle at 30% 30%, #d41a24 0 14%, transparent 15%), radial-gradient(circle at 70% 65%, #d41a24 0 12%, transparent 13%), #141416',
    'rubber-blue-black': 'radial-gradient(circle at 30% 30%, #2f8fe0 0 14%, transparent 15%), radial-gradient(circle at 70% 65%, #2f8fe0 0 12%, transparent 13%), #141416',
    'rubber-green-black': 'radial-gradient(circle at 30% 30%, #2fb83a 0 14%, transparent 15%), radial-gradient(circle at 70% 65%, #2fb83a 0 12%, transparent 13%), #141416',
    'rubber-purple-black': 'radial-gradient(circle at 30% 30%, #6a3ac8 0 14%, transparent 15%), radial-gradient(circle at 70% 65%, #6a3ac8 0 12%, transparent 13%), #141416',
    'clear-lime-green': 'rgba(200, 242, 28, 0.7)',
    'chameleon-green-purple': 'linear-gradient(135deg, #19c2a0 0%, #7b2fbf 100%)',
    'light-violet': '#b39ddb',
    'heaven-blue': '#4fc3f7',
    'cherry-blossoms-pink': '#f8bbd0',
    'new-hope-gray': '#9e9e9e',
    'passion-red': '#e53935',
    'white': '#f5f7fa',
    'black': '#111111',
    'lime-green': '#9ccc65',
    'deep-blue': '#1a3fa8',
    'carmine-red': '#b71c1c',
    'dark-purple': '#4a148c',
    'caution-yellow': '#fdd835',
    'neon-green': '#76ff03',
    'vampire-red': '#8b0000',
    'soft-touch-black': '#1a1a1a',
    'rubberized-black': 'repeating-linear-gradient(45deg, #111 0 3px, #2a2a2a 3px 6px)',
    'matte-uv-dark-purple': '#5e35b1',
    'glossy-chameleon-green-purple': 'linear-gradient(135deg, #00c853 0%, #7b1fa2 100%)',
    'glossy-chameleon-blue-purple': 'linear-gradient(135deg, #2962ff 0%, #9c27b0 100%)',
    'chameleon-blue-purple': 'linear-gradient(135deg, #2962ff 0%, #9c27b0 100%)',
    'clear-green': 'rgba(76, 175, 80, 0.55)',
    'glow-in-dark-green': '#b2ff59',
    'glossy-chrome-red': 'linear-gradient(135deg, #ff5252 0%, #8b0000 50%, #ff8a80 100%)',
    'glossy-chrome-silver': 'linear-gradient(135deg, #f5f5f5 0%, #9e9e9e 50%, #e0e0e0 100%)',
    'glossy-chrome-gold': 'linear-gradient(135deg, #ffe082 0%, #c49000 50%, #ffd54f 100%)',
    'green-metal': 'linear-gradient(135deg, #a5d6a7 0%, #2e7d32 100%)',
    'purple-metal': 'linear-gradient(135deg, #ce93d8 0%, #6a1b9a 100%)',
    'blue-metal': 'linear-gradient(135deg, #90caf9 0%, #1565c0 100%)',
    'default': '#f5f7fa',
    'negro': '#111111',
    'rojo': '#d32f2f',
    'azul': '#1976d2',
    'azul-mar-claro': '#4fc3f7',
    'verde': '#388e3c',
    'verde-manzana': '#7cb342',
    'blanco': '#f5f7fa',
    'gris': '#9e9e9e',
    'naranja-fluor': '#ff9800',
    'naranja': '#ff9800',
    'bright-orange': '#ff7300',
    'rosa': '#e91e63',
    'rosas': '#e91e63',
    'amarillo': '#ffeb3b',
    'violeta': '#7b1fa2',
    'cromo': '#c0c0c0',
    'dorado': '#ffd700',
    'oro': '#ffd700',
    'gold': '#ffd700',
    'golden': '#ffd700',
    'silver': '#c0c0c0',
    'plata': '#c0c0c0',
    'carbon': '#333333',
    'transparente': 'rgba(255,255,255,0.3)',
    'bicolor': 'linear-gradient(90deg, #d32f2f 0%, #1976d2 100%)',
    'palmeras': 'linear-gradient(45deg, #388e3c 0%, #ff9800 100%)',
    'joker': 'linear-gradient(135deg, #7b1fa2 0%, #22d3ee 100%)',
    'eeuu': 'linear-gradient(135deg, #1e3a6e 0%, #b22234 100%)',
    'fuego-azul': 'linear-gradient(135deg, #1976d2 0%, #00e5ff 100%)',
    'wolf': '#546e7a',
    'flowers': 'linear-gradient(135deg, #e91e63 0%, #7b1fa2 100%)',
    'galaxia': 'linear-gradient(135deg, #311b92 0%, #7b1fa2 50%, #e91e63 100%)',
    'hojas': 'linear-gradient(135deg, #1b5e20 0%, #4caf50 100%)',
    'olas': 'linear-gradient(135deg, #01579b 0%, #29b6f6 100%)',
    'payaso': 'linear-gradient(135deg, #e53935 0%, #fdd835 50%, #8e24aa 100%)',
    'golden-wave': 'linear-gradient(135deg, #111111 0%, #111111 45%, #f5a623 55%, #111111 100%)',
    'dibujo': 'linear-gradient(135deg, #29b6f6 0%, #fdd835 50%, #43a047 100%)'
};

function getSwatchColor(color) {
    const nameKey = color.name.toLowerCase().replace(/\s+/g, '-');
    return colorSwatches[color.color] || colorSwatches[nameKey] || 'linear-gradient(135deg, #555 0%, #777 100%)';
}

const orderTypes = { new: 79990, mailIn: 55000 };
let selectedOrderType = 'new';
let currentModel = 'ps5';
let currentPart = 'frontShell';
let selectedColors = {};
let totalPrice = 79990;
let tabButtons = [];
let isBack = false;
let baseImage = null;
let controllerParts = controllerModels.ps5.parts;

const tabTitle = document.getElementById('tabTitle');
const colorOptions = document.getElementById('colorOptions');
const totalPriceElement = document.getElementById('totalPrice');
const menuToggle = document.getElementById('menuToggle');
const nav = document.querySelector('.nav');
const tabsNav = document.getElementById('tabsNav');
const controllerLayers = document.getElementById('controllerLayers');

function init() {
    currentModel = document.body.dataset.model || 'ps5';
    if (!controllerModels[currentModel]) currentModel = 'ps5';

    controllerParts = controllerModels[currentModel].parts;
    baseImage = document.getElementById('baseImage');
    totalPrice = orderTypes[selectedOrderType];

    if (currentModel === 'xbox') {
        generateXboxUI();
    }

    Object.keys(controllerParts).forEach(part => {
        selectedColors[part] = controllerParts[part].colors[0];
    });

    const designParam = new URLSearchParams(window.location.search).get('design');
    if (designParam && controllerParts.frontShell) {
        const preset = controllerParts.frontShell.colors.find(c => c.color === designParam);
        if (preset) {
            selectedColors.frontShell = preset;
            if (preset.coversTouchpad && controllerParts.touchpad) {
                const defaultTouchpad = controllerParts.touchpad.colors.find(c => c.color === 'default');
                if (defaultTouchpad) selectedColors.touchpad = defaultTouchpad;
            }
        }
    }

    setupTabs();
    setupRotate();
    setupMobileMenu();
    setupOrderType();

    currentPart = Object.keys(controllerParts)[0];
    if (tabTitle) tabTitle.textContent = controllerParts[currentPart].title;
    renderColorOptions(currentPart);
    updateController();
    updatePrice();
}

function generateXboxUI() {
    if (!tabsNav || !controllerLayers) return;

    tabsNav.innerHTML = '';
    controllerLayers.querySelectorAll('.color-layer').forEach(img => img.remove());

    const parts = Object.keys(controllerParts);
    parts.forEach((part, index) => {
        const partConfig = controllerParts[part];
        const btn = document.createElement('button');
        btn.className = `tab-btn ${index === 0 ? 'active' : ''}`;
        btn.dataset.tab = part;
        btn.title = partConfig.title;
        btn.innerHTML = partConfig.basePath && partConfig.previewImage
            ? `<img src="${partConfig.basePath}/${partConfig.previewImage}" alt="${partConfig.title}" onerror="this.outerHTML='<span class=&quot;tab-text&quot;>'+this.alt+'</span>'">`
            : `<span class="tab-text">${partConfig.title}</span>`;
        tabsNav.appendChild(btn);
    });

    parts.forEach(part => {
        const partConfig = controllerParts[part];
        if (!partConfig.layerId || document.getElementById(partConfig.layerId)) return;
        const img = document.createElement('img');
        img.id = partConfig.layerId;
        img.src = '';
        img.alt = partConfig.title;
        img.className = 'controller-layer color-layer';
        img.style.display = 'none';
        img.onerror = function () { this.style.display = 'none'; this.src = ''; };
        controllerLayers.appendChild(img);
    });
}

function setupTabs() {
    tabButtons = document.querySelectorAll('.tab-btn');
    tabButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            const tab = btn.dataset.tab;
            switchTab(tab);
        });
    });
}

function switchTab(part) {
    currentPart = part;

    tabButtons.forEach(btn => {
        btn.classList.remove('active');
        if (btn.dataset.tab === part) btn.classList.add('active');
    });

    if (tabTitle) tabTitle.textContent = controllerParts[part].title;
    renderColorOptions(part);
}

function renderColorOptions(part) {
    const partConfig = controllerParts[part];
    const types = [...new Set(partConfig.colors.map(c => c.type))];
    let html = '';

    types.forEach(type => {
        const colors = partConfig.colors.filter(c => c.type === type);
        const label = colors[0].typeLabel || (type.charAt(0).toUpperCase() + type.slice(1));

        html += `
            <div class="color-group">
                <label class="group-label">${label}</label>
                <div class="color-grid">
                    ${colors.map(color => createColorButton(color, part, partConfig)).join('')}
                </div>
            </div>
        `;
    });

    colorOptions.innerHTML = html;

    const colorButtons = colorOptions.querySelectorAll('.color-btn');
    colorButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            const colorName = btn.dataset.color;
            const price = parseInt(btn.dataset.price);
            const partName = btn.dataset.part;

            selectColor(partName, colorName, price);

            colorButtons.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
        });
    });

    const currentColor = selectedColors[part];
    colorButtons.forEach(btn => {
        if (btn.dataset.color === currentColor.color) {
            btn.classList.add('active');
        }
    });
}

function createColorButton(color, part, partConfig) {
    const isSelected = selectedColors[part].color === color.color;
    const activeClass = isSelected ? 'active' : '';

    return `
        <button class="color-btn ${activeClass}"
                data-color="${color.color}"
                data-price="${color.price}"
                data-part="${part}">
            <span class="color-preview">
                <span class="color-dot" style="background: ${getSwatchColor(color)}"></span>
            </span>
            <span class="color-name">${color.name}</span>
        </button>
    `;
}

function getImageUrl(partConfig, color, layer) {
    // Capas propias (editables de Xbox) para los colores del catálogo nuevo
    if (usesLocalLayer(partConfig, color)) {
        // Los sticks nuevos son una sola imagen (tapas); las piezas "base" quedan vacías
        if (layer && layer.piece === 'base') return `${partConfig.localLayers}/none.${partConfig.localExt || 'png'}`;
        return `${partConfig.localLayers}/${color.color}.${partConfig.localExt || 'png'}`;
    }
    if (color.color === 'default' && !partConfig.basePath) {
        return '';
    }
    if (needsTint(partConfig, color)) {
        color = partConfig.tintSource;
    }
    if (layer && layer.layerId && color.images && color.images[layer.layerId]) {
        return color.images[layer.layerId];
    }
    if (color.image) {
        return color.image;
    }
    if (color.color === 'default') {
        return `${partConfig.basePath}/${partConfig.previewImage || 'front.png'}`;
    }
    const variant = (layer && layer.variant ? layer.variant : partConfig.variant) || '';
    const piece = layer && layer.piece ? '-' + layer.piece : '';
    if (variant) {
        return `${partConfig.basePath}/${color.type}/${variant}/${color.color}/${color.color}${piece}.png`;
    }
    return `${partConfig.basePath}/${color.type}/${color.color}.png`;
}

function selectColor(part, color, price) {
    const partConfig = controllerParts[part];
    const colorObj = partConfig.colors.find(c => c.color === color);

    if (colorObj) {
        selectedColors[part] = colorObj;
        if (colorObj.coversTouchpad && controllerParts.touchpad) {
            const defaultTouchpad = controllerParts.touchpad.colors.find(c => c.color === 'default');
            if (defaultTouchpad) selectedColors.touchpad = defaultTouchpad;
        }
        updateController();
        updatePrice();
    }
}

// ---- Colores nuevos sin imagen propia: se tiñe la imagen clara de la pieza con un filtro SVG ----
const NATIVE_IMAGE_TYPES = ['mate', 'texturas'];

function usesLocalLayer(partConfig, color) {
    // Todos los colores lisos (catálogo nuevo y mate) usan las capas propias;
    // las texturas siguen usando sus imágenes originales
    return !!(partConfig.localLayers && color && color.color !== 'default'
        && !color.image && !color.images && color.type !== 'texturas'
        && (partConfig.localAll !== false || color.local));
}

function needsTint(partConfig, color) {
    if (usesLocalLayer(partConfig, color)) return false;
    return !!(partConfig.tintSource && color && color.color !== 'default'
        && !color.image && !color.images && !NATIVE_IMAGE_TYPES.includes(color.type));
}

function parseSwatch(value) {
    const hex = value.match(/#([0-9a-f]{6}|[0-9a-f]{3})\b/i);
    if (hex) {
        let h = hex[1];
        if (h.length === 3) h = h.split('').map(ch => ch + ch).join('');
        return { r: parseInt(h.slice(0, 2), 16) / 255, g: parseInt(h.slice(2, 4), 16) / 255, b: parseInt(h.slice(4, 6), 16) / 255, a: 1 };
    }
    const rgba = value.match(/rgba?\(([^)]+)\)/i);
    if (rgba) {
        const [r, g, b, a] = rgba[1].split(',').map(v => parseFloat(v));
        return { r: r / 255, g: g / 255, b: b / 255, a: isNaN(a) ? 1 : a };
    }
    return { r: 1, g: 1, b: 1, a: 1 };
}

function ensureTintFilter(color) {
    const id = `tint-${color.color}`;
    if (document.getElementById(id)) return id;

    let svg = document.getElementById('tintFilters');
    if (!svg) {
        svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
        svg.id = 'tintFilters';
        svg.setAttribute('width', '0');
        svg.setAttribute('height', '0');
        svg.style.position = 'absolute';
        document.body.appendChild(svg);
    }

    const parsed = parseSwatch(getSwatchColor(color));
    // Piso mínimo para que los colores muy oscuros (negro) conserven las sombras de la pieza
    const lift = c => Math.max(c, 0.14);
    const r = lift(parsed.r), g = lift(parsed.g), b = lift(parsed.b), a = parsed.a;
    const gain = 1.15; // compensa que la imagen base no es blanco puro
    const row = c => `${(c * 0.2126 * gain).toFixed(4)} ${(c * 0.7152 * gain).toFixed(4)} ${(c * 0.0722 * gain).toFixed(4)} 0 0`;
    const filter = document.createElementNS('http://www.w3.org/2000/svg', 'filter');
    filter.id = id;
    filter.setAttribute('color-interpolation-filters', 'sRGB');
    filter.innerHTML = `<feColorMatrix type="matrix" values="${row(r)} ${row(g)} ${row(b)} 0 0 0 ${a} 0"/>`;
    svg.appendChild(filter);
    return id;
}

function applyTint(el, partConfig, color) {
    if (needsTint(partConfig, color)) {
        const id = ensureTintFilter(color);
        const glossy = /chrome|glossy|metal/.test(color.color) ? ' contrast(1.25) saturate(1.2)' : '';
        el.style.filter = `url(#${id})${glossy}`;
    } else {
        el.style.filter = '';
    }
}

function updateController() {
    Object.keys(selectedColors).forEach(part => {
        const colorObj = selectedColors[part];
        const partConfig = controllerParts[part];
        if (!partConfig) return;

        const layers = partConfig.layers || [{ layerId: partConfig.layerId }];

        layers.forEach(layer => {
            const el = document.getElementById(layer.layerId);
            if (!el) return;

            if (partConfig.side === 'back' && !isBack) {
                el.style.display = 'none';
                el.classList.remove('active');
                return;
            }
            if (partConfig.side !== 'back' && isBack) {
                el.style.display = 'none';
                el.classList.remove('active');
                return;
            }

            const imageUrl = getImageUrl(partConfig, colorObj, layer);
            el.src = imageUrl;
            applyTint(el, partConfig, colorObj);

            if (colorObj.color !== 'default' || colorObj.price > 0) {
                el.style.display = 'block';
                el.classList.add('active');
            } else {
                el.style.display = 'none';
                el.classList.remove('active');
            }
        });
    });
    // 4 Back Buttons Kit sobre la vista trasera (definido en customizer.blade.php)
    if (typeof refreshKitLayer === 'function') refreshKitLayer();
}

function updatePrice() {
    let additionalPrice = 0;

    Object.keys(selectedColors).forEach(part => {
        additionalPrice += selectedColors[part].price;
    });

    const fullCustom = Object.keys(selectedColors).every(part => selectedColors[part].color !== 'default');
    totalPrice = orderTypes[selectedOrderType] + additionalPrice;
    if (fullCustom) totalPrice = Math.round(totalPrice * 0.8);

    // Sumar reparación de drift + adicionales (sin descuento)
    if (typeof getRepairSelection === 'function') {
        totalPrice += getRepairSelection().total;
    }

    totalPriceElement.textContent = `$ ${(totalPrice / 1000).toFixed(2)}`;

    const notice = document.getElementById('fullCustomNotice');
    if (notice) notice.style.display = fullCustom ? 'block' : 'none';
}

function setupOrderType() {
    const orderTypeButtons = document.querySelectorAll('.order-type-btn');
    const mailInNote = document.getElementById('mailInNote');

    function updateOrderTypeState(orderType) {
        orderTypeButtons.forEach(b => b.classList.remove('active'));
        const selected = document.querySelector(`.order-type-btn[data-order-type="${orderType}"]`);
        if (selected) selected.classList.add('active');
        if (mailInNote) {
            mailInNote.style.display = orderType === 'mailIn' ? 'block' : 'none';
        }
    }

    orderTypeButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            selectedOrderType = btn.dataset.orderType;
            updateOrderTypeState(selectedOrderType);
            updatePrice();
        });
    });

    updateOrderTypeState(selectedOrderType);
}

function setupRotate() {
    const rotateBtn = document.getElementById('rotateBtn');
    if (!rotateBtn) return;
    rotateBtn.addEventListener('click', toggleFlip);
}

function toggleFlip() {
    isBack = !isBack;
    if (baseImage) {
        baseImage.src = `https://customizer.diemgaming.com.ar/${currentModel}/base${isBack ? '_back' : ''}.png`;
    }
    updateController();
    const targetPart = isBack
        ? Object.keys(controllerParts).find(p => controllerParts[p].side === 'back')
        : Object.keys(controllerParts)[0];
    if (targetPart) switchTab(targetPart);
}

function setupMobileMenu() {
    if (!menuToggle || !nav) return;

    menuToggle.addEventListener('click', () => {
        nav.classList.toggle('mobile-active');
    });

    nav.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', () => {
            nav.classList.remove('mobile-active');
        });
    });
}

document.addEventListener('DOMContentLoaded', init);
