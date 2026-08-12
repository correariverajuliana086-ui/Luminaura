<?php
require_once __DIR__ . '/config.php';

// Calcular cantidad de elementos en el carrito
$cart_count = 0;
foreach ($_SESSION['cart'] as $item) {
    $cart_count += $item['quantity'];
}

$currentUser = getCurrentUser();
$activePage = isset($activePage) ? $activePage : 'home';
?>
<!DOCTYPE html>
<html lang="es" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luminaura Atelier • PHP Version</title>
    <!-- Tailwind CSS Play CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400&family=JetBrains+Mono:wght@300;400;500&display=swap" rel="stylesheet">
    <!-- Configuración del tema de Tailwind -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    },
                    colors: {
                        gold: {
                            light: '#ffe088',
                            DEFAULT: '#f2ca50',
                            dark: '#cda422',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body {
            background-color: #121414;
            color: #c9c6c5;
        }

        .text-glow {
            text-shadow: 0 0 10px rgba(242, 202, 80, 0.2);
        }
    </style>
</head>

<body class="font-sans antialiased selection:bg-gold selection:text-black">

    <!-- Notificaciones instantáneas (Flash Alerts) -->
    <?php $flash_notification = getNotification(); ?>
    <?php if ($flash_notification): ?>
        <div id="flash-banner" class="fixed top-6 right-6 z-50 bg-[#1e2222] border border-gold/30 text-[#e6e2df] px-6 py-4 flex items-center gap-3 shadow-2xl transition-all duration-500 animate-bounce">
            <span class="w-2 h-2 rounded-full bg-gold animate-ping"></span>
            <p class="font-sans text-xs uppercase tracking-widest"><?php echo htmlspecialchars($flash_notification); ?></p>
            <button onclick="document.getElementById('flash-banner').remove()" class="text-gray-400 hover:text-white ml-4">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
    <?php endif; ?>

    <!-- Banner Superior Editorial -->
    <div class="bg-black/95 text-[#f2ca50] py-2 text-center text-[10px] font-sans font-medium uppercase tracking-[0.25em] border-b border-[#f2ca50]/10 px-4">
        Colección Exclusiva • Envíos Premium de Cortesía en Pedidos Superiores a $150
    </div>

    <!-- Header Principal -->
    <header class="sticky top-0 z-40 bg-[#121414]/90 backdrop-blur-md border-b border-[#f2ca50]/10 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">

            <!-- Izquierda: Menú Móvil y Navegación Desktop -->
            <div class="flex items-center gap-8">
                <!-- Botón de menú para móvil -->
                <button onclick="toggleMobileMenu()" class="md:hidden text-[#c9c6c5] hover:text-[#f2ca50] transition-colors focus:outline-none" aria-label="Abrir Menú">
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </button>

                <!-- Navegación Primaria (Desktop) -->
                <nav class="hidden md:flex items-center gap-8">
                    <a href="index.php" class="text-xs uppercase tracking-[0.2em] font-medium transition-colors <?php echo $activePage === 'home' ? 'text-gold' : 'text-[#c9c6c5] hover:text-gold'; ?>">
                        Atelier
                    </a>
                    <a href="catalog.php" class="text-xs uppercase tracking-[0.2em] font-medium transition-colors <?php echo $activePage === 'catalog' ? 'text-gold' : 'text-[#c9c6c5] hover:text-gold'; ?>">
                        Colecciones
                    </a>
                    <a href="profile.php" class="text-xs uppercase tracking-[0.2em] font-medium transition-colors <?php echo $activePage === 'profile' ? 'text-gold' : 'text-[#c9c6c5] hover:text-gold'; ?>">
                        Atelier Club
                    </a>
                    <?php if (isAdmin()): ?>
                        <a href="admin.php" class="text-xs uppercase tracking-[0.2em] font-semibold text-gold/90 hover:text-gold transition-colors flex items-center gap-1.5 <?php echo $activePage === 'admin' ? 'text-gold font-bold underline decoration-gold/30 underline-offset-4' : ''; ?>">
                            <i data-lucide="shield" class="w-3.5 h-3.5"></i> Panel Admin
                        </a>
                    <?php endif; ?>
                </nav>
            </div>

            <!-- Centro: Logo Identitario -->
            <a href="index.php" class="text-center select-none group focus:outline-none">
                <h1 class="font-serif text-2xl font-semibold uppercase tracking-[0.3em] text-[#e6e2df] group-hover:text-gold transition-colors duration-500">
                    Luminaura
                </h1>
                <p class="text-[8px] uppercase tracking-[0.55em] text-[#99907c] mt-0.5 pl-1">
                    haute cosmétique
                </p>
            </a>

            <!-- Derecha: Acciones Rápidas (Buscador, Carrito, Perfil, Cerrar Sesión) -->
            <div class="flex items-center gap-3 sm:gap-4">

                <!-- Buscador de Desktop (Desplegable) -->
                <div class="relative hidden sm:block">
                    <form action="catalog.php" method="GET" class="flex items-center">
                        <input type="text" name="q" placeholder="Buscar en el Atelier..."
                            value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>"
                            class="bg-black/40 border border-[#f2ca50]/20 rounded-full px-4 py-1.5 text-xs text-[#e6e2df] focus:outline-none focus:border-gold w-40 focus:w-60 transition-all duration-300 font-sans pl-8 placeholder:text-gray-600">
                        <i data-lucide="search" class="w-3.5 h-3.5 text-gray-500 absolute left-3 top-2.5"></i>
                    </form>
                </div>

                <!-- Icono de Búsqueda Móvil -->
                <button onclick="toggleMobileSearch()" class="sm:hidden text-[#c9c6c5] hover:text-gold p-2 transition-colors">
                    <i data-lucide="search" class="w-5 h-5"></i>
                </button>

                <!-- Icono de Perfil -->
                <a href="profile.php" class="text-[#c9c6c5] hover:text-gold p-2 transition-colors relative" aria-label="Perfil de Usuario" title="Atelier Club">
                    <i data-lucide="user" class="w-5 h-5"></i>
                    <?php if ($currentUser): ?>
                        <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-emerald-500 border border-[#121414]" title="Sesión activa"></span>
                    <?php endif; ?>
                </a>

                <!-- Icono de Carrito con Contador Dynamic -->
                <a href="cart.php" class="text-[#c9c6c5] hover:text-gold p-2 transition-colors relative" aria-label="Ver Carrito de Compras">
                    <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                    <?php if ($cart_count > 0): ?>
                        <span class="absolute -top-1 -right-1 bg-gold text-[#121414] font-sans font-bold text-[9px] w-5 h-5 rounded-full flex items-center justify-center animate-pulse">
                            <?php echo $cart_count; ?>
                        </span>
                    <?php endif; ?>
                </a>

                <!-- Cerrar Sesión Directo (Desktop) -->
                <?php if ($currentUser): ?>
                    <form method="GET" action="profile.php" class="hidden md:flex">
                        <input type="hidden" name="action" value="logout">
                        <button type="submit" class="text-red-400/80 hover:text-red-400 p-2 transition-colors" title="Cerrar Sesión">
                            <i data-lucide="log-out" class="w-5 h-5"></i>
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <!-- Barra de búsqueda para móvil (Desplegable) -->
        <div id="mobile-search-bar" class="hidden sm:hidden bg-black/95 border-b border-[#f2ca50]/15 px-4 py-3">
            <form action="catalog.php" method="GET" class="relative">
                <input type="text" name="q" placeholder="Buscar cosmética de lujo..."
                    value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>"
                    class="w-full bg-[#121414] border border-[#f2ca50]/30 rounded-md py-2.5 px-4 text-xs text-[#e6e2df] focus:outline-none focus:border-gold font-sans pl-10 placeholder:text-gray-500">
                <i data-lucide="search" class="w-4 h-4 text-gray-500 absolute left-3 top-3"></i>
            </form>
        </div>

        <!-- Menú Móvil Desplegable (Sidebar/Drawer) -->
        <div id="mobile-menu" class="hidden fixed inset-0 z-50 bg-[#121414] flex flex-col justify-between p-6 transition-all duration-300">
            <div>
                <!-- Header del menú -->
                <div class="flex items-center justify-between pb-6 border-b border-[#f2ca50]/10 mb-8">
                    <h2 class="font-serif text-lg font-bold uppercase tracking-widest text-[#e6e2df]">Menu</h2>
                    <button onclick="toggleMobileMenu()" class="text-[#c9c6c5] hover:text-gold focus:outline-none">
                        <i data-lucide="x" class="w-6 h-6"></i>
                    </button>
                </div>

                <!-- Enlaces de navegación -->
                <div class="flex flex-col gap-6">
                    <a href="index.php" class="text-left font-serif text-xl uppercase tracking-widest transition-colors pb-2 border-b border-white/5 <?php echo $activePage === 'home' ? 'text-gold' : 'text-[#c9c6c5] hover:text-gold'; ?>">
                        Atelier Principal
                    </a>
                    <a href="catalog.php" class="text-left font-serif text-xl uppercase tracking-widest transition-colors pb-2 border-b border-white/5 <?php echo $activePage === 'catalog' ? 'text-gold' : 'text-[#c9c6c5] hover:text-gold'; ?>">
                        Colecciones
                    </a>
                    <a href="profile.php" class="text-left font-serif text-xl uppercase tracking-widest transition-colors pb-2 border-b border-white/5 <?php echo $activePage === 'profile' ? 'text-gold' : 'text-[#c9c6c5] hover:text-gold'; ?>">
                        Atelier Club
                    </a>
                    <?php if (isAdmin()): ?>
                        <a href="admin.php" class="text-left font-serif text-xl uppercase tracking-widest text-gold pb-2 border-b border-white/5 flex items-center gap-2">
                            <i data-lucide="shield" class="w-5 h-5"></i> Panel Admin
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Footer del menú móvil -->
            <div class="pt-6 border-t border-[#f2ca50]/10">
                <?php if ($currentUser): ?>
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex flex-col">
                            <span class="text-[10px] text-gray-500 uppercase tracking-widest font-sans">Sesión activa como</span>
                            <span class="text-xs text-[#e6e2df] font-sans font-medium"><?php echo htmlspecialchars($currentUser['fullName']); ?></span>
                        </div>
                        <span class="bg-[#f2ca50]/10 text-gold text-[9px] px-2 py-0.5 font-sans font-bold tracking-widest uppercase">
                            <?php echo $currentUser['role'] === 'admin' ? 'Admin' : 'Socio VIP'; ?>
                        </span>
                    </div>
                    <form method="GET" action="profile.php">
                        <input type="hidden" name="action" value="logout">
                        <button type="submit" class="block w-full py-3 bg-red-950/20 hover:bg-red-950/40 text-red-400 text-center text-xs uppercase tracking-widest font-bold font-sans border border-red-900/30 transition-all">
                            Cerrar Sesión
                        </button>
                    </form>
                <?php else: ?>
                    <a href="profile.php" class="block w-full py-3 bg-gold text-[#121414] text-center text-xs uppercase tracking-widest font-bold font-sans hover:bg-gold-light transition-all">
                        Iniciar Sesión / Registro
                    </a>
                <?php endif; ?>
                <p class="text-center text-[9px] text-[#99907c] uppercase tracking-widest mt-6">Luminaura Paris • Milano • Barcelona</p>
            </div>
        </div>
    </header>

    <!-- Indicador de Error de Base de Datos para Depuración Local -->
    <?php if ($db_error && !isset($_SESSION['hide_db_alert'])): ?>
        <div class="bg-amber-950/30 border-y border-amber-500/20 text-amber-300 px-4 py-4 font-sans text-xs">
            <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                <div class="flex items-start gap-2.5">
                    <i data-lucide="alert-circle" class="w-5 h-5 text-amber-500 shrink-0 mt-0.5"></i>
                    <div>
                        <p class="font-bold uppercase tracking-wider mb-0.5">Aviso de Entorno Local: Base de datos desconectada</p>
                        <p class="text-amber-200/80 leading-relaxed">No se pudo establecer conexión con MySQL (Error: <?php echo htmlspecialchars($db_error); ?>). La aplicación PHP funcionará con un conjunto de datos simulación en memoria/sesión para que puedas visualizar toda la interfaz y flujos sin dependencias. Para usar MySQL real, importa el archivo <code class="bg-black/40 px-1 py-0.5 text-gold rounded font-mono">schema.sql</code> en tu gestor y ajusta las credenciales en <code class="bg-black/40 px-1 py-0.5 text-gold rounded font-mono">config.php</code>.</p>
                    </div>
                </div>
                <form method="POST" action="" class="shrink-0">
                    <button type="submit" name="dismiss_db_alert" class="bg-amber-500/10 hover:bg-amber-500/20 border border-amber-500/30 text-amber-200 font-bold px-3 py-1.5 uppercase tracking-widest text-[9px] transition-all">
                        Entendido, ocultar
                    </button>
                </form>
            </div>
        </div>
        <?php
        // Manejar el botón de ocultar
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['dismiss_db_alert'])) {
            $_SESSION['hide_db_alert'] = true;
            header("Location: " . $_SERVER['REQUEST_URI']);
            exit;
        }
        ?>
    <?php endif; ?>

    <!-- Simulación de base de datos en caso de que no haya conexión MySQL (Para que la demo PHP sea robusta e impecable) -->
    <?php
    if (!$pdo) {
        // Cargar datos pre-semillados en la sesión si no se pudo conectar a la BD
        if (!isset($_SESSION['mock_products'])) {
            // Recrear array de productos idéntico
            $_SESSION['mock_products'] = [
                [
                    'id' => 'velvet-gold',
                    'name' => 'Velvet Gold Lipstick',
                    'category' => 'labios',
                    'price' => 25.00,
                    'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCAhDsHn4SQ_XHGFcZrh87mPRxecZNggy_OPGnw08O9wNaQrQfZcmdwW9BuWe2XkHoZjBrl4eiqsz1c3b6TKOeVRD0WTAvrM2OZnqS8csVBe7fG4FLMEziYZxDGzdvVd8BWLIf3PoXZ07JZj3j5Be7gjQINEn-Lu9ALI_RmpH4PBSvSMjx77NQpC3GDs4aGBVJ2TKhJ_pspMVi-ynFNkM9gf-QDvwIY7q7tzSrRkPcIv630A0u4oKEC',
                    'subtitle' => 'Signature Collection',
                    'isLimitedEdition' => true,
                    'isTopRated' => false,
                    'description' => 'Experience the ultimate expression of luxury. Our Velvet Gold Lipstick combines hyper-pigmented color with a weightless, creamy matte finish. Infused with 24K gold particles for a subtle celestial shimmer that catches the light with every movement.',
                    'ingredients' => 'Octyldodecanol, Polybutene, Phenyl Propyldimethylsiloxysilicate, 24K Gold Particles, Microcrystalline Wax, Synthetic Beeswax, Pure Carmine Pigments, Shea Butter, Macadamia Seed Oil, Vitamin E, Fragrance.',
                    'application' => 'Apply directly from the bullet to the lips, starting from the center and working outwards. For a more defined look, pair with our Precision Lip Pencil. Re-apply as desired for a more intense satin-matte finish.',
                    'craftsmanshipImg' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCtNUO0pCvbxNnuizAOOnbzT5pb-WIu-l4pM82RcBVcxs6I5jjr_DP0o_a2i5uxQZ0O8DN7zCHnl99kgf3eWfN5Ja_yCOvx5Nmil6qINtRghm1PwdkKIHAWr_KkaIHvVyrLr59bLJ_daO5HV8o6yXAZYcaAu2raLSbDh3KVhTMwJ__BRwfaaohgSo-AKYkkMmcPu_Z2473fN00-StqEvptiqQIZTD_a8ABJJskmUbWDngLkOd6-rYtH',
                    'craftsmanshipDesc' => 'Each Velvet Gold Lipstick is hand-finished in our Milanese atelier. The formula features a patented blend of micro-oils and pure pigments, ensuring 12-hour wear without compromising on hydration.'
                ],
                [
                    'id' => 'aura-palette',
                    'name' => 'Paleta "Aura Gold"',
                    'category' => 'ojos',
                    'price' => 82.00,
                    'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDk167_Zfvd6AF7UIblSVLRDpsnXM9c13Vuxrb1Sq-DAaCQrBD5ww5Eyq17sBb9xGU1YkfPzKH-mDsEEKtawm2gPKV2u6vGq-Q4IBjpxtBnozpmmqSnC3mKSG_3t2FCznLhnN1vuKBxcxYP1zNTESInsk35ORZ_Vve3N32GW0XhC1tAerMlCDCzU-hmZtBGXEXLLlacVChzpZouwAImXFDMX120verXEox6GGukcj__QeqK46HFl-jP',
                    'subtitle' => 'Edición Limitada',
                    'isLimitedEdition' => true,
                    'isTopRated' => false,
                    'description' => 'An eyeshadow palette with nine shimmering shades ranging from deep bronze to sparkling champagne gold. Sits on a dark marble surface with dramatic shadows and elegant lighting that highlights the texture of the pressed powders.',
                    'ingredients' => 'Mica, Talc, Silica, Dimethicone, Magnesium Stearate, Caprylic/Capric Triglyceride, Jojoba Seed Oil, 24K Gold Dust, Phenoxyethanol, Ethylhexylglycerin. May contain: Titanium Dioxide, Iron Oxides.',
                    'application' => 'Use a flat blending brush to pack shimmering shades onto the lid. Blend deeper matte colors into the crease with a fluffy tapered brush for seamless transition and dramatic contour.',
                    'craftsmanshipImg' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDk167_Zfvd6AF7UIblSVLRDpsnXM9c13Vuxrb1Sq-DAaCQrBD5ww5Eyq17sBb9xGU1YkfPzKH-mDsEEKtawm2gPKV2u6vGq-Q4IBjpxtBnozpmmqSnC3mKSG_3t2FCznLhnN1vuKBxcxYP1zNTESInsk35ORZ_Vve3N32GW0XhC1tAerMlCDCzU-hmZtBGXEXLLlacVChzpZouwAImXFDMX120verXEox6GGukcj__QeqK46HFl-jP',
                    'craftsmanshipDesc' => 'Crafted with premium high-density binders and cold-pressed luxury oils, our eyeshadow shadows offer immediate payoff with zero fallout and deep, multidimensional light refraction.'
                ],
                [
                    'id' => 'rouge-elixir',
                    'name' => 'Rouge Élixir',
                    'category' => 'labios',
                    'price' => 54.00,
                    'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDUbTuCIH6ArnYpiK8Sw-khv0o7cxfiwSjQfjyEPaw_-gf7IWPL1fSOiqutUZ2wBJoscP1UJS7c5o8ghE2IHPGqncCatHiylOtH3hGOSodBSYzcXa-_R_Ex_Aqkt5_BcbVkNGcqO7V-TbOluhBGeMsFiKkaFkmhbrgsWFyxEDf_z2ZlCpET897GiSzWLCYqEv57dfmibGAKHmbn62d3Dz3QNNuyJ_G8-T0Tj5HREPBrQud7QWmzb3gd',
                    'subtitle' => 'Deep Lip Pigment',
                    'isLimitedEdition' => false,
                    'isTopRated' => false,
                    'description' => 'Pigmento puro, hidratación absoluta. A luxurious dark lipstick case with gold trim, standing upright on a reflective black surface with a single spotlight highlighting the gold details.',
                    'ingredients' => 'Rich Plant-Based Oils, Hydrating Spheres, Concentrated Pure Pigments, Jojoba Esters, Castor Seed Oil, Candelilla Wax, Rose Centifolia Flower Extract, Vitamin E.',
                    'application' => 'Apply Rouge Élixir to clean lips. Outline lips first with lip liner, then fill in with Rouge Élixir for a plump, incredibly hydrated satin-bold finish.',
                    'craftsmanshipImg' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDUbTuCIH6ArnYpiK8Sw-khv0o7cxfiwSjQfjyEPaw_-gf7IWPL1fSOiqutUZ2wBJoscP1UJS7c5o8ghE2IHPGqncCatHiylOtH3hGOSodBSYzcXa-_R_Ex_Aqkt5_BcbVkNGcqO7V-TbOluhBGeMsFiKkaFkmhbrgsWFyxEDf_z2ZlCpET897GiSzWLCYqEv57dfmibGAKHmbn62d3Dz3QNNuyJ_G8-T0Tj5HREPBrQud7QWmzb3gd',
                    'craftsmanshipDesc' => 'Featuring micro-encapsulated hyaluronic acid that expands upon contact with lip moisture, providing continuous hydration and a plump appearance for over 8 hours.'
                ],
                [
                    'id' => 'lumiere-oil',
                    'name' => 'Lumiere Oil',
                    'category' => 'rostro',
                    'price' => 82.00,
                    'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAVpHAGlFKG77Faf2vnkhHuG9ZWTT3hT4eokk0T1tSW-nOQijdnyywcGn5I6LKef11Xbql_FkquUkgwgl4JakLg4_Gz2rHDWhwt0_4WPAOHztMrhcf-MycNrmToGXyL6FrkIe3fj2SUFYitq1kNU1F5ggi5n81E9lRTqwwkTvDUHXIedjWGJV3SAOGdt3hVrUWTREpT-zgiOr_JmucwdfMGLOf7ir3qlfQ6Zsm6ITTFdAARKJvCCqfQ',
                    'subtitle' => 'El secreto de un acabado impecable',
                    'isLimitedEdition' => false,
                    'isTopRated' => false,
                    'description' => 'A clear glass bottle of golden facial oil with gold flakes suspended inside. Designed for deeply nourishing hydration, cellular restoration, and a glass-skin finish.',
                    'ingredients' => 'Squalane, Caprylic/Capric Triglyceride, Jojoba Seed Oil, Argan Oil, Rosehip Fruit Oil, Gold 24K Flakes, Tocopherol, Bisabolol, Sunflower Seed Oil, Jasmine Absolute.',
                    'application' => 'Warm 2-3 drops of Lumiere Oil between your palms. Gently press into cleansed face and neck morning and night. Can be used as a makeup primer for a luminous, hydrated base.',
                    'craftsmanshipImg' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAVpHAGlFKG77Faf2vnkhHuG9ZWTT3hT4eokk0T1tSW-nOQijdnyywcGn5I6LKef11Xbql_FkquUkgwgl4JakLg4_Gz2rHDWhwt0_4WPAOHztMrhcf-MycNrmToGXyL6FrkIe3fj2SUFYitq1kNU1F5ggi5n81E9lRTqwwkTvDUHXIedjWGJV3SAOGdt3hVrUWTREpT-zgiOr_JmucwdfMGLOf7ir3qlfQ6Zsm6ITTFdAARKJvCCqfQ',
                    'craftsmanshipDesc' => 'Using pure 24K gold flakes, which act as a natural electrical conductor to stimulate facial microcirculation and enhance the dermal absorption of our cold-pressed organic botanicals.'
                ],
                [
                    'id' => 'glow-veil',
                    'name' => 'Glow Veil Compact',
                    'category' => 'rostro',
                    'price' => 62.00,
                    'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDtPcCVLATylDzZG1HLrjhSwZIusgmoND_2QAe-CCF9jPZ_SXcpMe7UkpHLTw5w6-ZCoxZQTlrZzWbrdpxABVZg_rTSaubBay0Jg17Uh5JH-CFwBjpCvBejNDbjpCaoHw6rII4NzZAxSsQ9arlmSMsrSkYrYu7FyvywYliLYUMIBmPaK355y9XNGyw3kB15p-9OryY-KC9MYjVI1PiRKK6ivEFo9syGCT_D1Cp-uijez5RvsfgtuBsP',
                    'subtitle' => 'Highlighter Universal',
                    'isLimitedEdition' => false,
                    'isTopRated' => true,
                    'description' => 'A gold and black compact powder case, open to reveal a finely milled highlighter powder with a sunburst pattern. Minimalist luxury aesthetic. Delivers an ethereal, candlelit skin-finish.',
                    'ingredients' => 'Mica, Synthetic Fluorphlogopite, Dimethicone, Alumina, Silica, Glycerin, Caprylyl Glycol, Pentylene Glycol, Sodium Dehydroacetate, Precious Pearl Powder.',
                    'application' => 'Sweep over high points of the face—cheekbones, brow bones, down the bridge of the nose, and cupid\'s bow—using a fan or fluffy highlighting brush.',
                    'craftsmanshipImg' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDtPcCVLATylDzZG1HLrjhSwZIusgmoND_2QAe-CCF9jPZ_SXcpMe7UkpHLTw5w6-ZCoxZQTlrZzWbrdpxABVZg_rTSaubBay0Jg17Uh5JH-CFwBjpCvBejNDbjpCaoHw6rII4NzZAxSsQ9arlmSMsrSkYrYu7FyvywYliLYUMIBmPaK355y9XNGyw3kB15p-9OryY-KC9MYjVI1PiRKK6ivEFo9syGCT_D1Cp-uijez5RvsfgtuBsP',
                    'craftsmanshipDesc' => 'Engineered using specialized spherical micro-pearls that reflect light in a continuous, soft-focus sheets of luminosity, avoiding the harsh glittery look of standard highlighters.'
                ],
                [
                    'id' => 'master-set',
                    'name' => 'The Master Set',
                    'category' => 'brochas',
                    'price' => 110.00,
                    'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAwJ4cArCg22GQIjLP1P_xAiLJ90wnLkpnifqad7rdqjebuFN-1h1QmdX3Jvden90xL3pPsicM1vLRugwS2ZDDjgG5HzR9v6CObY8f0o9HKNhQJ7V52JCYS-1bFTsN5oSoXwy2eSorXEm4M8wcCv6Nuv4OzLnXmWACNobkrXfwxXcWA4PG54SOp5U43OGLXpgIS2IgQfHwpe-3-CC4bTK2IOS-M2gnDL-3hKlSaV8N2tIe4OqVNwQyb',
                    'subtitle' => '4 Professional Brushes',
                    'isLimitedEdition' => false,
                    'isTopRated' => false,
                    'description' => 'A set of four high-quality makeup brushes with black handles and gold ferrules, standing in a marble holder. Soft focus background, premium beauty aesthetic.',
                    'ingredients' => 'Hypoallergenic Synthetic Dermofiber Bristles, Anodized Golden Aluminium Ferrules, FSC-Certified Matte Black Wooden Handles.',
                    'application' => 'Includes: 1 Foundation Buffing Brush, 1 Precision Cheek & Contour Brush, 1 All-Over Powder Brush, and 1 Tapered Eye Blending Brush. Clean weekly with mild brush cleanser.',
                    'craftsmanshipImg' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuAwJ4cArCg22GQIjLP1P_xAiLJ90wnLkpnifqad7rdqjebuFN-1h1QmdX3Jvden90xL3pPsicM1vLRugwS2ZDDjgG5HzR9v6CObY8f0o9HKNhQJ7V52JCYS-1bFTsN5oSoXwy2eSorXEm4M8wcCv6Nuv4OzLnXmWACNobkrXfwxXcWA4PG54SOp5U43OGLXpgIS2IgQfHwpe-3-CC4bTK2IOS-M2gnDL-3hKlSaV8N2tIe4OqVNwQyb',
                    'craftsmanshipDesc' => 'Our custom synthetic Dermofiber mimic the natural cuticle texture of squirrel hair, picking up and dispensing exactly the right amount of product for airbrushed results.'
                ],
                [
                    'id' => 'skin-silk',
                    'name' => 'Skin Silk Base',
                    'category' => 'rostro',
                    'price' => 75.00,
                    'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuC-t--Ez_EBWq8xSGbzSm4PaOTrShkb3sMoaqTyHkOdZQFArYcU9cCQBGSvOroyIQYDKioyElXESwOpUxz_VT53vvo-f5vH0hI3KdPcS39ix0Ln2891ubkKIkq0DO0RRvnabbUP1HfIJM3WxZLFDyuGF5o8HpLdjq4YJYmXBsizXvmyQmB81K4UHvXVQJStbVlX8LUftyPqh07toxF7G2BN2Zf9CUYgSqo00W70_7CJ7S66tza5TTFx',
                    'subtitle' => 'Long-wear Foundation',
                    'isLimitedEdition' => false,
                    'isTopRated' => false,
                    'description' => 'A sleek black glass foundation bottle with a gold pump top, reflecting soft warm light. Cinematic lighting. Medium, buildable cover with a weightless, skin-like breathable barrier.',
                    'ingredients' => 'Water, Cyclopentasiloxane, Ethylhexyl Methoxycinnamate, Dimethicone, Glycerin, Silica, Cetyl PEG/PPG-10/1 Dimethicone, Niacinamide, Sodium Hyaluronate, Centella Asiatica Extract.',
                    'application' => 'Dispense 1-2 pumps onto the back of your hand. Dot onto forehead, cheeks, nose, and chin. Blend outwards using a beauty sponge or a dense foundation brush.',
                    'craftsmanshipImg' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuC-t--Ez_EBWq8xSGbzSm4PaOTrShkb3sMoaqTyHkOdZQFArYcU9cCQBGSvOroyIQYDKioyElXESwOpUxz_VT53vvo-f5vH0hI3KdPcS39ix0Ln2891ubkKIkq0DO0RRvnabbUP1HfIJM3WxZLFDyuGF5o8HpLdjq4YJYmXBsizXvmyQmB81K4UHvXVQJStbVlX8LUftyPqh07toxF7G2BN2Zf9CUYgSqo00W70_7CJ7S66tza5TTFx',
                    'craftsmanshipDesc' => 'Using our bio-mesh formula, Skin Silk sits like a flexible microscopic grid over the skin, allowing sweat and oils to vent without disrupting the setting layer.'
                ],
                [
                    'id' => 'petal-stain',
                    'name' => 'Petal Stain Cream',
                    'category' => 'rostro',
                    'price' => 48.00,
                    'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuC-HiwopXqfLd9xTMdyZ82AqxIXUwff25279nkK4tbPBdwlDHRG_2ml-Fwe_bYIACHoNBRn3ZQAUAOQp9SYLU807rHYc0yPAKHEz5e6UdHw-OkQNToc3xIwIBfR_sNChEHYStQkdY5s3pte1SjIULaMz6mljNrQp6PHvnGpNzQGxF7WOGRhwvmGtufhhzwjGDtAzoQ6lxNWxZMchvt_et-4ZcKuKUwbDfwGN7XnIogtxt2Z3pu7P-Xa',
                    'subtitle' => 'Hydrating Blush',
                    'isLimitedEdition' => false,
                    'isTopRated' => false,
                    'description' => 'Macro shot of a high-end cream blush in a gold circular tin, showing a rich berry-pink texture. Melts beautifully on contact with skin heat for an organic, radiant flush.',
                    'ingredients' => 'Squalane, Castor Seed Oil, Silica, Candelilla Wax, Carnauba Wax, Shea Butter, Rose Extract, Cranberry Seed Oil, Vitamin E, Iron Oxides.',
                    'application' => 'Dab a small amount onto the apples of the cheeks with fingers or a brush. Pat gently and blend upwards and outwards toward the hairline for a natural lifting effect.',
                    'craftsmanshipImg' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuC-HiwopXqfLd9xTMdyZ82AqxIXUwff25279nkK4tbPBdwlDHRG_2ml-Fwe_bYIACHoNBRn3ZQAUAOQp9SYLU807rHYc0yPAKHEz5e6UdHw-OkQNToc3xIwIBfR_sNChEHYStQkdY5s3pte1SjIULaMz6mljNrQp6PHvnGpNzQGxF7WOGRhwvmGtufhhzwjGDtAzoQ6lxNWxZMchvt_et-4ZcKuKUwbDfwGN7XnIogtxt2Z3pu7P-Xa',
                    'craftsmanshipDesc' => 'Formulated with organic Damask rose concentrate and skin-repairing squalane to nourish cheek cells while granting a natural, radiant visual bloom.'
                ],
                [
                    'id' => 'velvet-crimson',
                    'name' => 'Velvet Crimson',
                    'category' => 'labios',
                    'price' => 45.00,
                    'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDijbe00oX0s7v4e5r6e6oGEsSryGvLPlvu1HTgWQDEMYtO8Vrg29ORiZRHsLzneEriOxDX7s3Yw3OldBDAXCE4_kLy4rjTibjY8I4G9saw0quwf5zrxC30GQY-OLVqxXlR6uYq1ErC30YRXbwRkTQXQftT7kBwLjSIKJJgo_PmbpJwZ8DokywxwbPi8fpq_EDJoLTIHF90WPOZfa4EIFkoJPeUTZ-T7ergdNhj1Fn1b1B3XJJu1rTT',
                    'subtitle' => 'Classic Velvet Bullet',
                    'isLimitedEdition' => false,
                    'isTopRated' => false,
                    'description' => 'A high-end, luxury lipstick in a sleek, obsidian-black case with intricate gold filigree engravings. The lipstick bullet is a deep, velvety crimson red.',
                    'ingredients' => 'Beeswax, Carnauba Wax, Castor Oil, Macadamia Seed Oil, Pure Crimson Pigments, 24K Liquid Gold Powder, Fragrance.',
                    'application' => 'Swipe across top and bottom lips. Accentuate outer lines first for a sharp, high-fashion display, then fill in for a majestic deep velvet crimson appearance.',
                    'craftsmanshipImg' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuDijbe00oX0s7v4e5r6e6oGEsSryGvLPlvu1HTgWQDEMYtO8Vrg29ORiZRHsLzneEriOxDX7s3Yw3OldBDAXCE4_kLy4rjTibjY8I4G9saw0quwf5zrxC30GQY-OLVqxXlR6uYq1ErC30YRXbwRkTQXQftT7kBwLjSIKJJgo_PmbpJwZ8DokywxwbPi8fpq_EDJoLTIHF90WPOZfa4EIFkoJPeUTZ-T7ergdNhj1Fn1b1B3XJJu1rTT',
                    'craftsmanshipDesc' => 'Features hand-etched filigree casings designed in Paris. Each bullet is molded at exact optimal cool-temperatures to maintain the rich velvet flocking on the surface.'
                ],
                [
                    'id' => 'sculpt-brush-set',
                    'name' => 'Sculpt Brush Set',
                    'category' => 'brochas',
                    'price' => 120.00,
                    'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuD1MzlxpZgr9KgXrhLA0g9U9TTYpF5GknNKu9d6mXo-v5x4G05KnmtA4rxRMQt52mzTUe4o7WM6-xbhVDev5x-WAavP_Ql3eUI9gI9W1j1B2nB3qFGmnPUaIHRIfJC7eleLViDqUne7Cwox-_6rJkJhJLInLZ1c9yXDF0U3yN0ShJzxfnwqUN4ZVV4QsiHNoyytqWaH2gb6wtXIoSj3yLyfgf6__zTe_OCCn2Z1ULBipmwXymx0pRog',
                    'subtitle' => 'Artisanal Contour Brushes',
                    'isLimitedEdition' => false,
                    'isTopRated' => false,
                    'description' => 'A set of professional makeup brushes with matte black handles and gold-toned ferrules. Soft focus backdrop. The synthetic bristles taper beautifully for pristine, smooth contouring.',
                    'ingredients' => 'Premium Micro-Fibers, Double-crimped Golden Ferrules, Hardwood handles with velvet-feel satin finish.',
                    'application' => 'Perfect for blending contour creams, powder shadows, highlight packing, and detail baking across the facial zones. Wash gently and flat dry.',
                    'craftsmanshipImg' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuD1MzlxpZgr9KgXrhLA0g9U9TTYpF5GknNKu9d6mXo-v5x4G05KnmtA4rxRMQt52mzTUe4o7WM6-xbhVDev5x-WAavP_Ql3eUI9gI9W1j1B2nB3qFGmnPUaIHRIfJC7eleLViDqUne7Cwox-_6rJkJhJLInLZ1c9yXDF0U3yN0ShJzxfnwqUN4ZVV4QsiHNoyytqWaH2gb6wtXIoSj3yLyfgf6__zTe_OCCn2Z1ULBipmwXymx0pRog',
                    'craftsmanshipDesc' => 'Each brush is weighted with steel balance cores inside the handle, allowing makeup artists the absolute peak of pressure-distribution control.'
                ],
                [
                    'id' => 'precision-ink',
                    'name' => 'Precision Ink',
                    'category' => 'ojos',
                    'price' => 32.00,
                    'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBO9VV-XC41r_E0qQvMGNkVZOduLLMSJszbxkbqu2ScK-sZ00_vzcKauxdfLGVWh1DUb86LVdE0aIv9tk3-f9Sg5EIuJPqNu6deMuqbQ4hZjVpWoFECaCg1GOGwcQTHsGhluy-e9cTuHCeYolmKX5c5Cy6dmn2Mn3UNhz8oMwG5eQK_OtLJsjHI27skYkNq7fxnKlcIGe4YDPPmg5T5CtxAeno5pZG0Mtd7B9edU0zUQheWhIZz8UL9',
                    'subtitle' => 'Liquid Eyeliner',
                    'isLimitedEdition' => false,
                    'isTopRated' => false,
                    'description' => 'An elegant liquid eyeliner in a slim gold pen-style container. The tip is shown drawing a precise, sharp black line on a dark surface. Waterproof and high-definition pigment.',
                    'ingredients' => 'Aqua, Styrene/Acrylates Copolymer, Butylene Glycol, Carbon Black, Laureth-21, Phenoxyethanol, Ethylhexylglycerin, Pearl Dust.',
                    'application' => 'Trace a thin line along the upper lash line. Extend outwards and upwards at the outer corner of the eye to create a perfect, smudge-proof gold-standard wing.',
                    'craftsmanshipImg' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBO9VV-XC41r_E0qQvMGNkVZOduLLMSJszbxkbqu2ScK-sZ00_vzcKauxdfLGVWh1DUb86LVdE0aIv9tk3-f9Sg5EIuJPqNu6deMuqbQ4hZjVpWoFECaCg1GOGwcQTHsGhluy-e9cTuHCeYolmKX5c5Cy6dmn2Mn3UNhz8oMwG5eQK_OtLJsjHI27skYkNq7fxnKlcIGe4YDPPmg5T5CtxAeno5pZG0Mtd7B9edU0zUQheWhIZz8UL9',
                    'craftsmanshipDesc' => 'Uses an internal ink flow-regulation pump mechanism that ensures a constant micro-dose of rich carbon-black ink down to the absolute tip of the 0.1mm synthetic brush pen.'
                ],
                [
                    'id' => 'sunlit-glow',
                    'name' => 'Sunlit Glow',
                    'category' => 'rostro',
                    'price' => 54.00,
                    'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCqgJFp57ennoHfBrfql-cBmq25WyacJQu8dmLHZ039WkYHjJrIkc4xQDuwJtodAqzS1594YQw3BFDMCvJe9oER5TwMcb7EN2lkwQAA9S3SQoaP2CL-sDrPIi-ftyHoiuAJflp2f8BWGjrdXSjz0aLaSlPHFiE8cKH6HkEwLzLrtr-gfkAC_4vCAuYQLv6j5E61kct_6AV8uWWYyBHvHtRL5u_QxG1S2f32RT9NR8IEQ2bHj2Z0kQy3',
                    'subtitle' => 'Luminous Compact Powder',
                    'isLimitedEdition' => false,
                    'isTopRated' => false,
                    'description' => 'A round, golden compact mirror with a textured exterior that resembles sunrays. The compact is slightly open, revealing a finely milled translucent powder inside. Soft gold reflection.',
                    'ingredients' => 'Talc, Synthetic Fluorphlogopite, Zinc Stearate, Dimethicone, Silica, Caprylic/Capric Triglyceride, Phenoxyethanol, Tocopheryl Acetate, Silk Powder.',
                    'application' => 'Pat gently onto the forehead, nose, and chin using the powder puff included, or sweep all over with a large powder brush to lock in makeup and control shine.',
                    'craftsmanshipImg' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCqgJFp57ennoHfBrfql-cBmq25WyacJQu8dmLHZ039WkYHjJrIkc4xQDuwJtodAqzS1594YQw3BFDMCvJe9oER5TwMcb7EN2lkwQAA9S3SQoaP2CL-sDrPIi-ftyHoiuAJflp2f8BWGjrdXSjz0aLaSlPHFiE8cKH6HkEwLzLrtr-gfkAC_4vCAuYQLv6j5E61kct_6AV8uWWYyBHvHtRL5u_QxG1S2f32RT9NR8IEQ2bHj2Z0kQy3',
                    'craftsmanshipDesc' => 'The gold compact shell is modeled after classical French sunburst architecture, hot-stamped in zinc alloy and electroplated with 18K yellow gold.'
                ],
                [
                    'id' => 'midnight-elixir',
                    'name' => 'Midnight Elixir',
                    'category' => 'rostro',
                    'price' => 95.00,
                    'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuB6-hLqMK457YPaICZUvpZ_ZrXi-hpaz5MixogXHqKv8SbQifhL16yBCNfU8tTjfDSs7z1Rf1TuRRRIv-UAvGTRZNBAPrDpVH7P2GEdGISxx5GhIshY5HiAMpkjI8CeqbGSRPYKqX40ZO00-S92LYQvjMGc01N7lylXogZgX56M5rwOf4SVRKQvygqHFZmEVJAg4q80h-z6jVqZBjH6qu8xtvgTMBAjYLdG02SHzjUsHW7japbMLWM7',
                    'subtitle' => 'Overnight Recovery Oil',
                    'isLimitedEdition' => false,
                    'isTopRated' => false,
                    'description' => 'A luxury face oil in a dark amethyst-tinted glass bottle with a golden dropper. The oil is clear and luminous. Formulated with botanicals to restore radiance while you sleep.',
                    'ingredients' => 'Squalane, Evening Primrose Oil, Rosehip Oil, Sweet Almond Oil, Amethyst Extract, Vitamin A, Lavender Oil, Calendula extract.',
                    'application' => 'Massage 3-4 drops into clean face and neck in your evening routine. Inhale deeply the natural lavender aroma for relaxation and deep botanical nutrition.',
                    'craftsmanshipImg' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuB6-hLqMK457YPaICZUvpZ_ZrXi-hpaz5MixogXHqKv8SbQifhL16yBCNfU8tTjfDSs7z1Rf1TuRRRIv-UAvGTRZNBAPrDpVH7P2GEdGISxx5GhIshY5HiAMpkjI8CeqbGSRPYKqX40ZO00-S92LYQvjMGc01N7lylXogZgX56M5rwOf4SVRKQvygqHFZmEVJAg4q80h-z6jVqZBjH6qu8xtvgTMBAjYLdG02SHzjUsHW7japbMLWM7',
                    'craftsmanshipDesc' => 'Bottled in custom violet-tinted glass, which filters out active UV rays and preserves the delicate natural antioxidant content of the active botanical serums.'
                ],
                [
                    'id' => 'volume-noir',
                    'name' => 'Volume Noir',
                    'category' => 'ojos',
                    'price' => 38.00,
                    'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCNYujuoRyJTdfY3XzeXx-U4ZFguwOagskQwR7dDa2lAv05wrseLrC1HhKyse-bhwSWVH3SmXGOWqzWLWBW32DhP-4nG0upHfDrwM7KRZj9RQccpG37bd_GyzRCMUEEtFntsAqJV-31XlimtqcdylAa6L8tMWl629j3MRjq_KPG7XrxBXDiBmJeELSw8S0pcVIklz3zWPYevMIxGdVXyaY4ZkWk0vCKlRWZ03l3ZhzrH55WHFKJCm8K',
                    'subtitle' => 'Ultra-Volume Mascara',
                    'isLimitedEdition' => false,
                    'isTopRated' => false,
                    'description' => 'A sleek black mascara wand with a dense, curved brush head. The wand is pulling out of a gold-capped tube, showing the thick, jet-black formula. Volumizing and curling.',
                    'ingredients' => 'Water, Beeswax, Copernicia Cerifera Cera, Stearic Acid, Styrene/Acrylates Copolymer, Glyceryl Stearate, Charcoal Black pigments, Panthenol, Keratin.',
                    'application' => 'Sweep wand from the roots of the eyelashes to the tips with a gentle zig-zag motion. Repeat for deep, dark dramatic volume without clumping.',
                    'craftsmanshipImg' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuCNYujuoRyJTdfY3XzeXx-U4ZFguwOagskQwR7dDa2lAv05wrseLrC1HhKyse-bhwSWVH3SmXGOWqzWLWBW32DhP-4nG0upHfDrwM7KRZj9RQccpG37bd_GyzRCMUEEtFntsAqJV-31XlimtqcdylAa6L8tMWl629j3MRjq_KPG7XrxBXDiBmJeELSw8S0pcVIklz3zWPYevMIxGdVXyaY4ZkWk0vCKlRWZ03l3ZhzrH55WHFKJCm8K',
                    'craftsmanshipDesc' => 'Our curved 3D fiber brush contains 300 individual micro-bristles that separate, coat, and set every lash, lifting them at an elegant 45-degree angle.'
                ],
                [
                    'id' => 'aurelian-elixir',
                    'name' => 'Aurelian Elixir',
                    'category' => 'rostro',
                    'price' => 185.00,
                    'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBrwpMSChjF-3z6KxAvc2gTPJF3VNq8ESoiY10ADCR9O6pAS0fmbeJrAoMxzHUBryWzvB8XiuBX839UcsZ8RapGVll8y7FS0JKPxDaXAXrTiLry9-FwzzTJr5PDJz3-MNDvkGsaoJaTPoMNeGpzKVDoBGujzgAClFPcheUWpIshMZOSQWjq1P-L3C4s0FnYXRjUdrsqCSXe5xTVDhPY3aCOzkSUh2OasIgyo_BmXdGmKOvoChwwRoWG',
                    'subtitle' => 'Radiance Restoring Oil • 30ml',
                    'isLimitedEdition' => false,
                    'isTopRated' => false,
                    'description' => 'A luxurious glass bottle of Luminaura gold-flecked facial oil reflecting soft studio lighting against a deep obsidian background. Premium age-defying restoration.',
                    'ingredients' => '24K Pure Gold Particles, Organic Rosehip Seed Oil, Argan Oil, Camellia Seed Oil, Retinol, Vitamin C, Frankincense Essential Oil, Squalane.',
                    'application' => 'Gently press 2-3 drops into clean facial skin each morning and evening. Can be blended into foundation for an ultra-premium dewy gold sheen.',
                    'craftsmanshipImg' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBrwpMSChjF-3z6KxAvc2gTPJF3VNq8ESoiY10ADCR9O6pAS0fmbeJrAoMxzHUBryWzvB8XiuBX839UcsZ8RapGVll8y7FS0JKPxDaXAXrTiLry9-FwzzTJr5PDJz3-MNDvkGsaoJaTPoMNeGpzKVDoBGujzgAClFPcheUWpIshMZOSQWjq1P-L3C4s0FnYXRjUdrsqCSXe5xTVDhPY3aCOzkSUh2OasIgyo_BmXdGmKOvoChwwRoWG',
                    'craftsmanshipDesc' => 'A masterpiece of anti-aging cosmetic chemistry, suspended with atomic gold that aids skin elasticity and protects dermal cells against oxidating agents.'
                ],
                [
                    'id' => 'celestial-highlight',
                    'name' => 'Celestial Highlight',
                    'category' => 'rostro',
                    'price' => 95.00,
                    'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBt2xMpyi2dt2DqtkbFTtO1t1uqGE1CcmGLUk1aPSVxWzoVEKv2GADLp7SRZ1pUkzBhYPqLXaU5vgCv0hGH7Fi6eH1lEXF1cnsCn1D04pIyz20a4HeW6kPkWNZ35Q3biUZfQs66o8Wy9iX-La7tsT-9LUolxe5TCW4t_E0t0gay9k7T8NLYrBCRxFlzNTJ7QTve5VQSElGgC4un7jQVgitK4BPR6gIR2cTpLq3RMS2Q7CCycjnHAXS4',
                    'subtitle' => 'Pressed Silk Pigment • Gilded Champagne',
                    'isLimitedEdition' => false,
                    'isTopRated' => false,
                    'description' => 'Close-up of a high-end cream-textured makeup palette with a shimmering gold lid. The texture of the powder inside is finely pressed with a repetitive geometric pattern.',
                    'ingredients' => 'Mica, Octyldodecyl Stearoyl Stearate, Zinc Stearate, Hydrogenated Polycyclopentadiene, Caprylic/Capric Triglyceride, Dimethicone, Lauroyl Lysine, Pearl Extract.',
                    'application' => 'Apply to high points of cheekbones, brow bones, and cupid\'s bow with a fan brush. Wet the brush slightly for an intense, metallic wet-gold look.',
                    'craftsmanshipImg' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBt2xMpyi2dt2DqtkbFTtO1t1uqGE1CcmGLUk1aPSVxWzoVEKv2GADLp7SRZ1pUkzBhYPqLXaU5vgCv0hGH7Fi6eH1lEXF1cnsCn1D04pIyz20a4HeW6kPkWNZ35Q3biUZfQs66o8Wy9iX-La7tsT-9LUolxe5TCW4t_E0t0gay9k7T8NLYrBCRxFlzNTJ7QTve5VQSElGgC4un7jQVgitK4BPR6gIR2cTpLq3RMS2Q7CCycjnHAXS4',
                    'craftsmanshipDesc' => 'The micro-milled champagne pearl pigments are cold-pressed in silk extracts, giving it a unique velvet touch and extreme visual elasticity on skin surface.'
                ],
                [
                    'id' => 'architectural-brush-4',
                    'name' => 'Architectural Brush No. 4',
                    'category' => 'brochas',
                    'price' => 120.00,
                    'image' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBMl2SyERVJtn3V08zUPiDtztN6zCPXFyO70_kQku1vO3p7pkSDF8nHItrd1Tr3eV8ptB5jV9sfPgeipDXspR6EWBltNULLX_lkphAgGoY50aPqgBbFLPwA5ypOEIzvhyBY7kcMDZjDN1adlhNA7tHs5VzUvFAlI1xHjmlthD0pGLlJh093DRbrzx9W1Do4wzD2ouiYw1X_v8ZgylVTwiqNd8RRXSIpRiJ6klW2jc72CDn14LqEbF40',
                    'subtitle' => 'Hand-finished Tapered Blending',
                    'isLimitedEdition' => false,
                    'isTopRated' => false,
                    'description' => 'A sleek black cosmetic brush set with gold ferrules and premium synthetic bristles, arranged in an artistic fan-like layout. Designed for immaculate blending.',
                    'ingredients' => 'Nylon-silk Vegan Bristles, Double-crimped Brass Ferrule, Premium Lacquered Ebony Timber Handle.',
                    'application' => 'Use to blend transition shades smoothly into the crease of the eyelids. Excellent for detailed nose contouring and localized setting powder application.',
                    'craftsmanshipImg' => 'https://lh3.googleusercontent.com/aida-public/AB6AXuBMl2SyERVJtn3V08zUPiDtztN6zCPXFyO70_kQku1vO3p7pkSDF8nHItrd1Tr3eV8ptB5jV9sfPgeipDXspR6EWBltNULLX_lkphAgGoY50aPqgBbFLPwA5ypOEIzvhyBY7kcMDZjDN1adlhNA7tHs5VzUvFAlI1xHjmlthD0pGLlJh093DRbrzx9W1Do4wzD2ouiYw1X_v8ZgylVTwiqNd8RRXSIpRiJ6klW2jc72CDn14LqEbF40',
                    'craftsmanshipDesc' => 'Each fiber bundle is assembled by master brush-makers, crimped with high-grade structural adhesive to prevent shedding, and carefully shaved to a perfect taper.'
                ]
            ];

            // Recrear tonos para la simulación
            $_SESSION['mock_shades'] = [
                'velvet-gold' => [
                    ['name' => 'Crimson Aura', 'color' => '#800020'],
                    ['name' => 'Nude Dusk', 'color' => '#D27D6B'],
                    ['name' => 'Plum Royalty', 'color' => '#630330'],
                    ['name' => 'Sunset Glow', 'color' => '#E9967A']
                ],
                'aura-palette' => [
                    ['name' => 'Aura Gold', 'color' => '#D4AF37'],
                    ['name' => 'Bronze Eclipse', 'color' => '#61401B'],
                    ['name' => 'Champagne Dust', 'color' => '#EEDC82']
                ],
                'rouge-elixir' => [
                    ['name' => 'Crimson Elixir', 'color' => '#800020'],
                    ['name' => 'Royal Plum', 'color' => '#4A0E17']
                ],
                'skin-silk' => [
                    ['name' => 'Alabaster 10', 'color' => '#F3E3D3'],
                    ['name' => 'Porcelain 20', 'color' => '#E8CBB3'],
                    ['name' => 'Warm Honey 40', 'color' => '#C69C7B'],
                    ['name' => 'Rich Cocoa 80', 'color' => '#6C4830']
                ],
                'petal-stain' => [
                    ['name' => 'Berry Glow', 'color' => '#A83F5E'],
                    ['name' => 'Dusty Rose', 'color' => '#B88A8F']
                ],
                'velvet-crimson' => [
                    ['name' => 'Royal Crimson', 'color' => '#900010'],
                    ['name' => 'Midnight Rose', 'color' => '#5F091E']
                ]
            ];

            // Recrear pedidos simulación
            $_SESSION['mock_orders'] = [
                [
                    'id' => 'ORD-2026-99382',
                    'user_id' => 'user-standard',
                    'fullName' => 'Juliana Correa',
                    'email' => 'juliana@atelier.com',
                    'address' => 'Calle Mayor, No. 12',
                    'city' => 'Barcelona',
                    'postalCode' => '08002',
                    'subtotal' => 120.00,
                    'tax' => 9.60,
                    'total' => 129.60,
                    'status' => 'enviado',
                    'courier' => 'DHL Express',
                    'trackingNumber' => 'TRK99283719283',
                    'created_at' => '2026-07-15 12:00:00',
                    'items' => [
                        ['product_id' => 'velvet-crimson', 'product_name' => 'Velvet Crimson', 'shade_name' => 'Royal Crimson', 'shade_color' => '#900010', 'quantity' => 1, 'price' => 45.00],
                        ['product_id' => 'skin-silk', 'product_name' => 'Skin Silk Base', 'shade_name' => 'Porcelain 20', 'shade_color' => '#E8CBB3', 'quantity' => 1, 'price' => 75.00]
                    ]
                ]
            ];

            // Recrear usuarios simulación
            $_SESSION['mock_users'] = [
                [
                    'id' => 'user-admin',
                    'email' => 'admin@atelier.com',
                    'password' => 'admin123',
                    'fullName' => 'Administrador Luminaura',
                    'role' => 'admin',
                    'isActive' => 1
                ],
                [
                    'id' => 'user-standard',
                    'email' => 'juliana@atelier.com',
                    'password' => 'user123',
                    'fullName' => 'Juliana Correa',
                    'role' => 'standard',
                    'isActive' => 1
                ]
            ];
        }
    }
    ?>