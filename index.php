<?php
$activePage = 'home';
require_once __DIR__ . '/config.php';

// Obtener productos destacados de edición limitada y mejor valorados
$limited_products = [];
$top_rated_products = [];

if ($pdo) {
    try {
        // Obtener limitados
        $stmt = $pdo->prepare("SELECT * FROM products WHERE isLimitedEdition = 1 LIMIT 3");
        $stmt->execute();
        $limited_products = $stmt->fetchAll();

        // Obtener mejor valorados
        $stmt2 = $pdo->prepare("SELECT * FROM products WHERE isTopRated = 1 LIMIT 4");
        $stmt2->execute();
        $top_rated_products = $stmt2->fetchAll();
        
        // Si no hay top rated con bandera, tomar algunos productos por precio/id
        if (count($top_rated_products) === 0) {
            $stmt2 = $pdo->prepare("SELECT * FROM products LIMIT 4");
            $stmt2->execute();
            $top_rated_products = $stmt2->fetchAll();
        }
    } catch (PDOException $e) {
        // Fallback a simulación
        $db_error = $e->getMessage();
    }
}

// Fallback si no hay conexión o falló
if (!$pdo || empty($limited_products)) {
    $products = $_SESSION['mock_products'];
    
    // Filtrar de la lista de simulación
    foreach ($products as $p) {
        if (isset($p['isLimitedEdition']) && $p['isLimitedEdition']) {
            $limited_products[] = $p;
        }
        if (isset($p['isTopRated']) && $p['isTopRated']) {
            $top_rated_products[] = $p;
        }
    }
    
    // Garantizar que tengamos datos
    if (empty($limited_products)) {
        $limited_products = array_slice($products, 0, 2);
    }
    if (empty($top_rated_products)) {
        $top_rated_products = array_slice($products, 2, 4);
    }
}

include_once __DIR__ . '/header.php';
?>

<!-- Sección Hero Cinematográfica -->
<section class="relative h-[85vh] flex items-center justify-center overflow-hidden bg-black">
    <!-- Capa de Fondo (Imagen de Alta Costura) -->
    <div class="absolute inset-0 opacity-40 mix-blend-luminosity">
        <img src="https://images.unsplash.com/photo-1596462502278-27bfdc403348?q=80&w=1600&auto=format&fit=crop" 
             alt="Luminaura Haute Cosmétique" 
             class="w-full h-full object-cover object-center transform scale-105 animate-[pulse_10s_infinite]">
    </div>
    <!-- Capa de Sombra Radial para Dramatismo Visual -->
    <div class="absolute inset-0 bg-gradient-to-t from-[#121414] via-transparent to-black/70"></div>

    <!-- Contenido del Banner -->
    <div class="relative max-w-4xl mx-auto text-center px-4 z-10 flex flex-col items-center gap-6">
        <span class="text-gold uppercase tracking-[0.4em] text-[10px] sm:text-xs font-sans font-semibold mb-2">
            La Experiencia Definitiva de Alta Cosmética
        </span>
        <h2 class="font-serif text-4xl sm:text-7xl font-light text-white tracking-wide uppercase leading-tight">
            Revela Tu <br class="sm:hidden">
            <span class="font-serif italic font-normal text-gold text-glow">Luz Interior</span>
        </h2>
        <div class="w-16 h-[1px] bg-gold/50 my-2"></div>
        <p class="font-sans text-xs sm:text-sm text-[#d0c5af] max-w-xl leading-relaxed tracking-wider font-light">
            Fórmulas de vanguardia fusionadas con metales preciosos e ingredientes botánicos exclusivos. Diseñadas en París, elaboradas a mano en Milán para el cuidado más refinado.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 mt-6">
            <a href="catalog.php" 
               class="bg-gold text-black hover:bg-gold-light text-xs font-sans font-bold uppercase tracking-[0.2em] px-8 py-4 transition-all duration-300 shadow-xl hover:translate-y-[-2px]">
                Explorar Colecciones
            </a>
            <a href="profile.php" 
               class="border border-[#f2ca50]/30 hover:border-gold bg-[#121414]/80 hover:bg-black/60 text-white text-xs font-sans font-semibold uppercase tracking-[0.2em] px-8 py-4 transition-all duration-300">
                Atelier Club VIP
            </a>
        </div>
    </div>
</section>

<!-- Grid de Categorías Rápidas -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
    <div class="text-center mb-12">
        <h3 class="font-serif text-xs uppercase tracking-[0.3em] text-[#99907c]">Navegación del Atelier</h3>
        <p class="font-serif text-2xl text-white uppercase tracking-wider mt-2">Áreas de Belleza</p>
    </div>
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        <!-- Labios -->
        <a href="catalog.php?category=labios" class="group relative aspect-[3/4] overflow-hidden bg-black/50 border border-[#f2ca50]/5">
            <img src="https://images.unsplash.com/photo-1586495777744-4413f21062fa?q=80&w=600&auto=format&fit=crop" 
                 alt="Labios" class="w-full h-full object-cover opacity-60 group-hover:opacity-80 group-hover:scale-105 transition-all duration-700 mix-blend-luminosity hover:mix-blend-normal">
            <div class="absolute inset-0 bg-gradient-to-t from-black via-black/10 to-transparent"></div>
            <div class="absolute bottom-6 left-6 flex flex-col gap-1">
                <span class="text-gold text-[9px] uppercase tracking-widest font-sans font-semibold">Haute Lips</span>
                <span class="font-serif text-base text-white uppercase tracking-wider group-hover:text-gold transition-colors">Labios</span>
            </div>
        </a>
        <!-- Ojos -->
        <a href="catalog.php?category=ojos" class="group relative aspect-[3/4] overflow-hidden bg-black/50 border border-[#f2ca50]/5">
            <img src="https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?q=80&w=600&auto=format&fit=crop" 
                 alt="Ojos" class="w-full h-full object-cover opacity-60 group-hover:opacity-80 group-hover:scale-105 transition-all duration-700 mix-blend-luminosity hover:mix-blend-normal">
            <div class="absolute inset-0 bg-gradient-to-t from-black via-black/10 to-transparent"></div>
            <div class="absolute bottom-6 left-6 flex flex-col gap-1">
                <span class="text-gold text-[9px] uppercase tracking-widest font-sans font-semibold">Celestial Eyes</span>
                <span class="font-serif text-base text-white uppercase tracking-wider group-hover:text-gold transition-colors">Ojos</span>
            </div>
        </a>
        <!-- Rostro -->
        <a href="catalog.php?category=rostro" class="group relative aspect-[3/4] overflow-hidden bg-black/50 border border-[#f2ca50]/5">
            <img src="https://images.unsplash.com/photo-1616683693504-3ea7e9ad6fec?q=80&w=600&auto=format&fit=crop" 
                 alt="Rostro" class="w-full h-full object-cover opacity-60 group-hover:opacity-80 group-hover:scale-105 transition-all duration-700 mix-blend-luminosity hover:mix-blend-normal">
            <div class="absolute inset-0 bg-gradient-to-t from-black via-black/10 to-transparent"></div>
            <div class="absolute bottom-6 left-6 flex flex-col gap-1">
                <span class="text-gold text-[9px] uppercase tracking-widest font-sans font-semibold">Silk Foundation</span>
                <span class="font-serif text-base text-white uppercase tracking-wider group-hover:text-gold transition-colors">Rostro</span>
            </div>
        </a>
        <!-- Brochas -->
        <a href="catalog.php?category=brochas" class="group relative aspect-[3/4] overflow-hidden bg-black/50 border border-[#f2ca50]/5">
            <img src="https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?q=80&w=600&auto=format&fit=crop" 
                 alt="Brochas" class="w-full h-full object-cover opacity-60 group-hover:opacity-80 group-hover:scale-105 transition-all duration-700 mix-blend-luminosity hover:mix-blend-normal">
            <div class="absolute inset-0 bg-gradient-to-t from-black via-black/10 to-transparent"></div>
            <div class="absolute bottom-6 left-6 flex flex-col gap-1">
                <span class="text-gold text-[9px] uppercase tracking-widest font-sans font-semibold">Atelier Tools</span>
                <span class="font-serif text-base text-white uppercase tracking-wider group-hover:text-gold transition-colors">Brochas</span>
            </div>
        </a>
    </div>
</section>

<!-- Sección Edición Limitada (Mosaico de Lujo) -->
<section class="border-t border-[#f2ca50]/10 bg-black/20 py-24">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row items-center justify-between mb-16 gap-6">
            <div class="text-center md:text-left">
                <span class="text-gold font-mono text-xs uppercase tracking-widest">Ediciones Numeradas Limitadas</span>
                <h3 class="font-serif text-3xl sm:text-4xl text-white uppercase tracking-wide mt-2">Colección de Coleccionista</h3>
            </div>
            <a href="catalog.php" class="text-xs uppercase tracking-[0.2em] text-gold hover:text-gold-light flex items-center gap-2 border-b border-gold/30 pb-1 font-semibold transition-colors">
                Ver Todas Las Ediciones <i data-lucide="chevron-right" class="w-4 h-4"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <?php foreach ($limited_products as $prod): ?>
                <div class="bg-black/40 border border-[#f2ca50]/10 overflow-hidden flex flex-col h-full group hover:border-[#f2ca50]/30 transition-all duration-500">
                    <!-- Imagen de Producto -->
                    <div class="relative aspect-square overflow-hidden bg-[#181a1a]">
                        <span class="absolute top-4 left-4 z-10 bg-[#f2ca50] text-[#121414] font-sans font-bold text-[8px] tracking-[0.2em] px-2.5 py-1 uppercase">
                            Exclusivo • Oro 24K
                        </span>
                        <img src="<?php echo htmlspecialchars($prod['image']); ?>" 
                             alt="<?php echo htmlspecialchars($prod['name']); ?>" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        <div class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </div>
                    <!-- Info Corta -->
                    <div class="p-6 flex flex-col justify-between flex-grow gap-4">
                        <div>
                            <span class="text-[9px] text-[#99907c] uppercase tracking-widest font-sans"><?php echo htmlspecialchars($prod['subtitle']); ?></span>
                            <h4 class="font-serif text-lg text-[#e6e2df] group-hover:text-gold transition-colors mt-1 font-medium"><?php echo htmlspecialchars($prod['name']); ?></h4>
                            <p class="text-xs text-[#99907c] mt-2 line-clamp-3 font-sans leading-relaxed"><?php echo htmlspecialchars($prod['description']); ?></p>
                        </div>
                        <div class="flex items-center justify-between pt-4 border-t border-white/5 mt-auto">
                            <span class="font-serif text-base text-gold font-semibold"><?php echo formatPrice($prod['price']); ?></span>
                            <a href="product.php?id=<?php echo urlencode($prod['id']); ?>" 
                               class="bg-[#1e2020] hover:bg-gold hover:text-black text-[10px] text-white uppercase tracking-widest font-sans font-bold px-4 py-2.5 transition-all">
                                Detalle de Atelier
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Banner de Historia / Manifesto -->
<section class="py-24 relative bg-black/70 overflow-hidden border-t border-[#f2ca50]/10">
    <div class="max-w-4xl mx-auto px-4 text-center relative z-10 flex flex-col items-center gap-6">
        <i data-lucide="sparkles" class="w-10 h-10 text-gold/60"></i>
        <h3 class="font-serif text-3xl text-white italic">"La cosmética no es solo adorno, es una expresión de la escultura de la luz en la piel."</h3>
        <p class="font-sans text-xs uppercase tracking-[0.3em] text-[#99907c]">Juliana Correa • Fundadora y Directora de Luminaura</p>
    </div>
</section>

<!-- Sección Más Vendidos / Alta Calificación -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 border-t border-[#f2ca50]/10">
    <div class="text-center mb-16">
        <span class="text-gold font-sans text-xs uppercase tracking-widest font-semibold">Selección de Alta Calificación</span>
        <h3 class="font-serif text-3xl text-white uppercase tracking-wider mt-2">Favoritos del Atelier</h3>
        <p class="text-xs text-[#99907c] uppercase tracking-widest mt-1">Fórmulas legendarias aclamadas por profesionales</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
        <?php foreach ($top_rated_products as $prod): ?>
            <div class="group relative flex flex-col justify-between h-full bg-black/20 border border-[#f2ca50]/5 hover:border-gold/20 p-4 transition-all duration-500">
                <!-- Imagen -->
                <a href="product.php?id=<?php echo urlencode($prod['id']); ?>" class="relative aspect-square overflow-hidden bg-[#181a1a] block mb-4">
                    <?php if (isset($prod['isLimitedEdition']) && $prod['isLimitedEdition']): ?>
                        <span class="absolute top-2 left-2 z-10 bg-black/80 text-gold text-[8px] font-sans font-bold px-2 py-0.5 tracking-widest uppercase border border-gold/20">ED. LIMITADA</span>
                    <?php endif; ?>
                    <img src="<?php echo htmlspecialchars($prod['image']); ?>" 
                         alt="<?php echo htmlspecialchars($prod['name']); ?>" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-all duration-700">
                </a>
                
                <!-- Metadata -->
                <div class="flex flex-col gap-1.5 flex-grow">
                    <span class="text-[9px] text-gray-500 uppercase tracking-widest font-sans"><?php echo htmlspecialchars($prod['category']); ?></span>
                    <a href="product.php?id=<?php echo urlencode($prod['id']); ?>" class="font-serif text-sm text-[#e6e2df] hover:text-gold font-medium transition-colors line-clamp-1">
                        <?php echo htmlspecialchars($prod['name']); ?>
                    </a>
                    <p class="text-[11px] text-[#99907c] line-clamp-2 mt-1 leading-relaxed font-sans"><?php echo htmlspecialchars($prod['subtitle']); ?></p>
                </div>

                <!-- Footer del Card -->
                <div class="flex items-center justify-between pt-4 border-t border-white/5 mt-4">
                    <span class="font-serif text-sm text-gold font-semibold"><?php echo formatPrice($prod['price']); ?></span>
                    <a href="product.php?id=<?php echo urlencode($prod['id']); ?>" class="text-[#e6e2df] hover:text-gold text-[10px] uppercase tracking-widest font-bold transition-colors font-sans flex items-center gap-1">
                        Ver Detalle <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php
include_once __DIR__ . '/footer.php';
?>
