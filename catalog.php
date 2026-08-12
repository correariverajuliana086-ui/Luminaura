<?php
$activePage = 'catalog';
require_once __DIR__ . '/config.php';

// Capturar parámetros de filtrado y búsqueda
$selected_category = isset($_GET['category']) ? trim($_GET['category']) : '';
$search_query = isset($_GET['q']) ? trim($_GET['q']) : '';

$filtered_products = [];

// Lista de categorías para validación y UI
$categories = [
    '' => 'Todos',
    'labios' => 'Labios',
    'ojos' => 'Ojos',
    'rostro' => 'Rostro',
    'brochas' => 'Brochas'
];

if ($pdo) {
    try {
        // Consultar productos filtrados reales mediante MySQL
        $sql = "SELECT * FROM products WHERE 1=1";
        $params = [];

        if (!empty($selected_category)) {
            $sql .= " AND category = :category";
            $params['category'] = $selected_category;
        }

        if (!empty($search_query)) {
            $sql .= " AND (name LIKE :q OR subtitle LIKE :q OR description LIKE :q)";
            $params['q'] = '%' . $search_query . '%';
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $filtered_products = $stmt->fetchAll();
    } catch (PDOException $e) {
        $db_error = $e->getMessage();
    }
}

// Fallback de filtrado si no hay base de datos
if (!$pdo || $db_error) {
    $all_products = $_SESSION['mock_products'];
    
    $filtered_products = array_filter($all_products, function($prod) use ($selected_category, $search_query) {
        // Filtro por categoría
        if (!empty($selected_category) && $prod['category'] !== $selected_category) {
            return false;
        }
        
        // Filtro por búsqueda de texto
        if (!empty($search_query)) {
            $term = mb_strtolower($search_query, 'UTF-8');
            $name = mb_strtolower($prod['name'], 'UTF-8');
            $subtitle = mb_strtolower($prod['subtitle'], 'UTF-8');
            $desc = mb_strtolower($prod['description'], 'UTF-8');
            
            if (strpos($name, $term) === false && strpos($subtitle, $term) === false && strpos($desc, $term) === false) {
                return false;
            }
        }
        
        return true;
    });
}

include_once __DIR__ . '/header.php';
?>

<!-- Cabecera de Colección Editorial -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-8">
    <div class="text-center max-w-xl mx-auto flex flex-col items-center gap-4">
        <span class="text-gold uppercase tracking-[0.3em] text-[10px] font-sans font-bold">Catálogo de Alta Cosmética</span>
        <h2 class="font-serif text-3xl sm:text-5xl text-white uppercase tracking-wider font-light">Colecciones del Atelier</h2>
        <div class="w-12 h-[1px] bg-gold/50 my-1"></div>
        <p class="font-sans text-xs text-[#99907c] leading-relaxed tracking-wide">Explore nuestro portfolio de pigmentos refinados, polvos compactados con seda y aceites enriquecidos con partículas de oro genuino.</p>
    </div>
</section>

<!-- Barra de Filtrado por Categoría, Buscador y Resultados -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 mb-12 border-y border-[#f2ca50]/10">
    <div class="flex flex-col md:flex-row items-center justify-between gap-6 py-4">
        
        <!-- Tabs de Categoría -->
        <div class="flex flex-wrap justify-center gap-2 sm:gap-4 overflow-x-auto w-full md:w-auto">
            <?php foreach ($categories as $slug => $label): ?>
                <?php
                // Re-generar URL para el tab
                $query_params = $_GET;
                if ($slug === '') {
                    unset($query_params['category']);
                } else {
                    $query_params['category'] = $slug;
                }
                $href = 'catalog.php?' . http_build_query($query_params);
                $is_active = ($selected_category === $slug);
                ?>
                <a href="<?php echo htmlspecialchars($href); ?>" 
                   class="px-4 py-2 text-xs uppercase tracking-widest transition-all font-sans <?php echo $is_active ? 'bg-gold text-black font-bold border border-gold' : 'text-[#c9c6c5] hover:text-gold hover:bg-white/5 border border-transparent'; ?>">
                    <?php echo $label; ?>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Buscador integrado para Mobile/Desktop -->
        <div class="w-full md:w-80">
            <form action="catalog.php" method="GET" class="relative">
                <?php if (!empty($selected_category)): ?>
                    <input type="hidden" name="category" value="<?php echo htmlspecialchars($selected_category); ?>">
                <?php endif; ?>
                <input type="text" name="q" placeholder="Escribe para buscar..." 
                       value="<?php echo htmlspecialchars($search_query); ?>"
                       class="w-full bg-[#1e2020] border border-[#f2ca50]/15 text-xs text-[#e6e2df] px-4 py-3 rounded-none focus:outline-none focus:border-gold font-sans pr-10 placeholder:text-gray-500">
                <button type="submit" class="absolute right-3 top-3 text-gray-400 hover:text-gold">
                    <i data-lucide="search" class="w-4 h-4"></i>
                </button>
            </form>
        </div>

    </div>

    <!-- Indicador de filtros activos -->
    <?php if (!empty($selected_category) || !empty($search_query)): ?>
        <div class="flex flex-wrap items-center gap-3 pt-2 pb-4 text-xs">
            <span class="text-gray-500 font-sans uppercase tracking-wider text-[10px]">Filtros Activos:</span>
            
            <?php if (!empty($selected_category)): ?>
                <span class="bg-[#1e2020] text-gold border border-[#f2ca50]/20 px-3 py-1 font-sans text-[10px] flex items-center gap-1.5 uppercase tracking-widest">
                    Categoría: <?php echo $categories[$selected_category]; ?>
                    <a href="catalog.php?<?php $qp = $_GET; unset($qp['category']); echo http_build_query($qp); ?>" class="hover:text-white"><i data-lucide="x" class="w-3 h-3"></i></a>
                </span>
            <?php endif; ?>

            <?php if (!empty($search_query)): ?>
                <span class="bg-[#1e2020] text-gold border border-[#f2ca50]/20 px-3 py-1 font-sans text-[10px] flex items-center gap-1.5 uppercase tracking-widest">
                    Búsqueda: "<?php echo htmlspecialchars($search_query); ?>"
                    <a href="catalog.php?<?php $qp = $_GET; unset($qp['q']); echo http_build_query($qp); ?>" class="hover:text-white"><i data-lucide="x" class="w-3 h-3"></i></a>
                </span>
            <?php endif; ?>

            <a href="catalog.php" class="text-red-400/80 hover:text-red-400 text-[10px] uppercase tracking-widest font-sans ml-auto">
                Limpiar Todo
            </a>
        </div>
    <?php endif; ?>
</section>

<!-- Grid de Resultados del Catálogo -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-24">
    <div class="mb-6 flex justify-between items-center">
        <p class="text-xs text-gray-500 uppercase tracking-widest font-sans">
            Mostrando <span class="text-[#e6e2df] font-bold"><?php echo count($filtered_products); ?></span> creaciones de lujo
        </p>
    </div>

    <?php if (empty($filtered_products)): ?>
        <!-- Sin Resultados Screen -->
        <div class="text-center py-32 max-w-md mx-auto">
            <i data-lucide="search-code" class="w-12 h-12 text-gold/40 mx-auto mb-6"></i>
            <h3 class="font-serif text-xl text-[#f2ca50] uppercase tracking-widest mb-4">Sin Coincidencias</h3>
            <p class="text-xs text-[#99907c] font-sans leading-relaxed mb-8">El Atelier de Luminaura no ha podido encontrar productos que coincidan con sus filtros o término de búsqueda. Por favor, intente con otros términos.</p>
            <a href="catalog.php" class="bg-gold text-black text-xs font-sans font-bold uppercase tracking-widest px-6 py-3.5 hover:bg-gold-light transition-colors">
                Reiniciar Filtros
            </a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            <?php foreach ($filtered_products as $prod): ?>
                <div class="bg-black/15 border border-[#f2ca50]/5 hover:border-gold/25 p-4 flex flex-col justify-between h-full group hover:shadow-xl transition-all duration-500">
                    <div>
                        <!-- Enlace Imagen -->
                        <a href="product.php?id=<?php echo urlencode($prod['id']); ?>" class="relative aspect-square overflow-hidden bg-[#181a1a] block mb-4">
                            <?php if (isset($prod['isLimitedEdition']) && $prod['isLimitedEdition']): ?>
                                <span class="absolute top-2.5 left-2.5 z-10 bg-gold text-black font-sans font-bold text-[8px] px-2 py-0.5 tracking-[0.25em] uppercase border border-gold/10">LIMITADO</span>
                            <?php endif; ?>
                            <img src="<?php echo htmlspecialchars($prod['image']); ?>" 
                                 alt="<?php echo htmlspecialchars($prod['name']); ?>" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition-all duration-700">
                            <div class="absolute inset-0 bg-black/15 opacity-0 group-hover:opacity-100 transition-all duration-300"></div>
                        </a>

                        <!-- Datos del Producto -->
                        <span class="text-[9px] text-[#99907c] uppercase tracking-widest font-mono"><?php echo htmlspecialchars($prod['category']); ?></span>
                        <h4 class="font-serif text-base text-[#e6e2df] group-hover:text-gold mt-1.5 font-medium transition-colors line-clamp-1">
                            <a href="product.php?id=<?php echo urlencode($prod['id']); ?>">
                                <?php echo htmlspecialchars($prod['name']); ?>
                            </a>
                        </h4>
                        <p class="text-[11px] text-[#99907c] line-clamp-2 mt-2 leading-relaxed font-sans"><?php echo htmlspecialchars($prod['subtitle']); ?></p>
                    </div>

                    <!-- Fila de Precio y Compra -->
                    <div class="flex items-center justify-between pt-4 border-t border-white/5 mt-6">
                        <span class="font-serif text-base text-gold font-semibold"><?php echo formatPrice($prod['price']); ?></span>
                        <a href="product.php?id=<?php echo urlencode($prod['id']); ?>" 
                           class="bg-[#1e2020] hover:bg-gold hover:text-black text-[9px] text-white font-sans font-bold uppercase tracking-widest px-4 py-2.5 transition-all">
                            Atelier Detail
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php
include_once __DIR__ . '/footer.php';
?>
