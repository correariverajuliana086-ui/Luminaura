<?php
require_once __DIR__ . '/config.php';

// Obtener el ID del producto
$product_id = isset($_GET['id']) ? trim($_GET['id']) : '';

// Inicializar variables del producto
$product = null;
$shades = [];

if ($pdo) {
    try {
        // Consultar el producto por ID
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$product_id]);
        $product = $stmt->fetch();

        if ($product) {
            // Consultar tonos correspondientes
            $stmt_shades = $pdo->prepare("SELECT name, color FROM shades WHERE product_id = ?");
            $stmt_shades->execute([$product_id]);
            $shades = $stmt_shades->fetchAll();
        }
    } catch (PDOException $e) {
        $db_error = $e->getMessage();
    }
}

// Fallback de simulación en memoria si no hay base de datos
if (!$pdo || !$product) {
    $mock_prods = $_SESSION['mock_products'];
    foreach ($mock_prods as $p) {
        if ($p['id'] === $product_id) {
            $product = $p;
            break;
        }
    }
    
    if ($product && isset($_SESSION['mock_shades'][$product_id])) {
        $shades = $_SESSION['mock_shades'][$product_id];
    }
}

// Si el producto no se encuentra en absoluto, redirigir al catálogo con error
if (!$product) {
    setNotification("El producto solicitado no está disponible.");
    header("Location: catalog.php");
    exit;
}

// Procesar ACCIÓN: Agregar al carrito
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_to_cart') {
    $qty = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
    $selected_shade_name = isset($_POST['shade_name']) ? trim($_POST['shade_name']) : '';
    $selected_shade_color = isset($_POST['shade_color']) ? trim($_POST['shade_color']) : '';

    if ($qty < 1) $qty = 1;

    // Crear clave única para el producto + combinación de tono para acumular correctamente
    $item_key = $product['id'];
    if (!empty($selected_shade_name)) {
        $item_key .= '_' . strtolower(str_replace(' ', '_', $selected_shade_name));
    }

    if (isset($_SESSION['cart'][$item_key])) {
        $_SESSION['cart'][$item_key]['quantity'] += $qty;
    } else {
        $_SESSION['cart'][$item_key] = [
            'id' => $item_key,
            'product_id' => $product['id'],
            'product_name' => $product['name'],
            'image' => $product['image'],
            'price' => $product['price'],
            'category' => $product['category'],
            'subtitle' => $product['subtitle'],
            'selected_shade' => !empty($selected_shade_name) ? [
                'name' => $selected_shade_name,
                'color' => $selected_shade_color
            ] : null,
            'quantity' => $qty
        ];
    }

    setNotification("¡{$product['name']} añadido al carrito!");
    header("Location: cart.php");
    exit;
}

// Procesar ACCIÓN: Alternar Favorito
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'toggle_favorite') {
    $user = getCurrentUser();
    
    if ($user && $pdo) {
        try {
            // Verificar si ya existe en favoritos
            $stmt_check = $pdo->prepare("SELECT 1 FROM favorites WHERE user_id = ? AND product_id = ?");
            $stmt_check->execute([$user['id'], $product['id']]);
            $exists = $stmt_check->fetchColumn();

            if ($exists) {
                $stmt_del = $pdo->prepare("DELETE FROM favorites WHERE user_id = ? AND product_id = ?");
                $stmt_del->execute([$user['id'], $product['id']]);
                setNotification("Eliminado de favoritos.");
            } else {
                $stmt_ins = $pdo->prepare("INSERT INTO favorites (user_id, product_id) VALUES (?, ?)");
                $stmt_ins->execute([$user['id'], $product['id']]);
                setNotification("Añadido a sus favoritos.");
            }
        } catch (PDOException $e) {
            // Error silencioso en BD, alternar en sesión
            $_SESSION['guest_favorites'] = toggleArrayValue($_SESSION['guest_favorites'], $product['id']);
        }
    } else {
        // Para invitados, manejar en sesión
        if (!in_array($product['id'], $_SESSION['guest_favorites'])) {
            $_SESSION['guest_favorites'][] = $product['id'];
            setNotification("Añadido a favoritos temporales.");
        } else {
            $_SESSION['guest_favorites'] = array_values(array_diff($_SESSION['guest_favorites'], [$product['id']]));
            setNotification("Eliminado de favoritos temporales.");
        }
    }

    // Recargar página para reflejar cambios de estado
    header("Location: product.php?id=" . urlencode($product['id']));
    exit;
}

// Determinar si es favorito actualmente
$user_favorites = getUserFavorites($pdo);
$is_favorite = in_array($product['id'], $user_favorites);

include_once __DIR__ . '/header.php';
?>

<!-- Sección Detalle de Producto -->
<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    
    <!-- Enlace de regreso al catálogo -->
    <a href="catalog.php" class="inline-flex items-center gap-2 text-xs uppercase tracking-widest text-[#99907c] hover:text-gold transition-colors mb-12 font-sans">
        <i data-lucide="arrow-left" class="w-4 h-4"></i> Volver a las Colecciones
    </a>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-start">
        
        <!-- Columna Izquierda: Visuales -->
        <div class="flex flex-col gap-6">
            <!-- Imagen Primaria Refinada -->
            <div class="relative aspect-square overflow-hidden bg-black/40 border border-[#f2ca50]/10">
                <?php if (isset($product['isLimitedEdition']) && $product['isLimitedEdition']): ?>
                    <span class="absolute top-6 left-6 z-10 bg-[#f2ca50] text-[#121414] font-sans font-bold text-[9px] tracking-[0.2em] px-3 py-1.5 uppercase">
                        Edición Coleccionista • Limitada
                    </span>
                <?php endif; ?>
                <img src="<?php echo htmlspecialchars($product['image']); ?>" 
                     alt="<?php echo htmlspecialchars($product['name']); ?>" 
                     class="w-full h-full object-cover">
            </div>
        </div>

        <!-- Columna Derecha: Información Editorial -->
        <div class="flex flex-col gap-8">
            <!-- Cabecera de Producto -->
            <div class="flex flex-col gap-2">
                <div class="flex items-center justify-between">
                    <span class="text-gold font-sans text-xs uppercase tracking-[0.3em] font-semibold"><?php echo htmlspecialchars($product['subtitle']); ?></span>
                    
                    <!-- Botón Alternar Favorito -->
                    <form method="POST" action="">
                        <input type="hidden" name="action" value="toggle_favorite">
                        <button type="submit" class="p-2 border border-[#f2ca50]/15 hover:border-gold hover:bg-gold/5 transition-all text-[#c9c6c5] hover:text-gold" title="Alternar Favorito">
                            <i data-lucide="heart" class="w-5 h-5 <?php echo $is_favorite ? 'fill-gold text-gold animate-bounce' : ''; ?>"></i>
                        </button>
                    </form>
                </div>
                <h2 class="font-serif text-3xl sm:text-4xl text-white uppercase tracking-wide font-light"><?php echo htmlspecialchars($product['name']); ?></h2>
                <div class="flex items-center gap-4 mt-2">
                    <span class="font-serif text-2xl text-gold font-bold"><?php echo formatPrice($product['price']); ?></span>
                    <span class="bg-[#f2ca50]/10 text-gold text-[9px] font-sans font-semibold tracking-widest uppercase px-2 py-0.5 border border-gold/15 rounded-sm">
                        <?php echo htmlspecialchars($product['category']); ?>
                    </span>
                </div>
            </div>

            <!-- Descripción Principal -->
            <p class="font-sans text-xs sm:text-sm text-[#d0c5af] leading-relaxed tracking-wide font-light border-t border-white/5 pt-6">
                <?php echo htmlspecialchars($product['description']); ?>
            </p>

            <!-- Formulario de Compra (POST) -->
            <form method="POST" action="" class="flex flex-col gap-8 border-t border-white/5 pt-6">
                <input type="hidden" name="action" value="add_to_cart">
                
                <!-- Selector de Tonos (Shades) si aplican -->
                <?php if (!empty($shades)): ?>
                    <div class="flex flex-col gap-4">
                        <span class="text-[10px] text-gray-500 uppercase tracking-widest font-sans font-bold">
                            Seleccionar Tono de Atelier: <span id="selected-shade-display" class="text-[#e6e2df] ml-1 uppercase"><?php echo htmlspecialchars($shades[0]['name']); ?></span>
                        </span>
                        <!-- Inputs ocultos que se actualizan dinámicamente -->
                        <input type="hidden" name="shade_name" id="hidden-shade-name" value="<?php echo htmlspecialchars($shades[0]['name']); ?>">
                        <input type="hidden" name="shade_color" id="hidden-shade-color" value="<?php echo htmlspecialchars($shades[0]['color']); ?>">
                        
                        <div class="flex items-center gap-3">
                            <?php foreach ($shades as $idx => $shade): ?>
                                <button type="button" 
                                        onclick="selectShade('<?php echo htmlspecialchars($shade['name']); ?>', '<?php echo htmlspecialchars($shade['color']); ?>', this)"
                                        class="w-10 h-10 rounded-full border-2 transition-all p-0.5 <?php echo $idx === 0 ? 'border-gold scale-110 shadow-lg shadow-gold/20' : 'border-transparent hover:scale-105'; ?>"
                                        title="<?php echo htmlspecialchars($shade['name']); ?>">
                                    <span class="block w-full h-full rounded-full" style="background-color: <?php echo $shade['color']; ?>;"></span>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Contador de Cantidad y Botón de Añadir -->
                <div class="flex items-center gap-4">
                    <!-- Cantidad Selector -->
                    <div class="flex items-center border border-[#f2ca50]/20 bg-black/20 h-14">
                        <button type="button" onclick="decrementQty()" class="px-4 text-gray-400 hover:text-white transition-colors h-full focus:outline-none">
                            <i data-lucide="minus" class="w-4 h-4"></i>
                        </button>
                        <input type="number" name="quantity" id="quantity-input" value="1" min="1" max="10" readonly
                               class="w-12 bg-transparent text-center font-sans font-bold text-sm text-white focus:outline-none h-full p-0">
                        <button type="button" onclick="incrementQty()" class="px-4 text-gray-400 hover:text-white transition-colors h-full focus:outline-none">
                            <i data-lucide="plus" class="w-4 h-4"></i>
                        </button>
                    </div>

                    <!-- Botón de Envío -->
                    <button type="submit" 
                            class="flex-grow bg-gold text-black hover:bg-gold-light h-14 text-xs font-sans font-bold uppercase tracking-[0.2em] flex items-center justify-center gap-2 transition-all duration-300">
                        <i data-lucide="shopping-bag" class="w-4 h-4"></i> Añadir al Carrito
                    </button>
                </div>
            </form>

            <!-- Secciones Desplegables de Ingredientes y Aplicación (Ritual) -->
            <div class="border-t border-white/5 pt-6 flex flex-col gap-4">
                <!-- Ritual de Aplicación -->
                <div class="border-b border-white/5 pb-4">
                    <button onclick="toggleAccordion('acc-ritual')" class="w-full flex justify-between items-center text-left text-xs uppercase tracking-widest font-sans font-bold text-[#e6e2df] hover:text-gold transition-colors focus:outline-none">
                        <span>Ritual de Aplicación</span>
                        <i data-lucide="chevron-down" id="acc-ritual-icon" class="w-4 h-4 text-gold transform transition-transform"></i>
                    </button>
                    <div id="acc-ritual" class="hidden mt-3 font-sans text-xs text-[#99907c] leading-relaxed tracking-wide">
                        <?php echo htmlspecialchars($product['application']); ?>
                    </div>
                </div>

                <!-- Ingredientes Exclusivos -->
                <div class="border-b border-white/5 pb-4">
                    <button onclick="toggleAccordion('acc-ingredients')" class="w-full flex justify-between items-center text-left text-xs uppercase tracking-widest font-sans font-bold text-[#e6e2df] hover:text-gold transition-colors focus:outline-none">
                        <span>Ingredientes Exclusivos</span>
                        <i data-lucide="chevron-down" id="acc-ingredients-icon" class="w-4 h-4 text-gold transform transition-transform"></i>
                    </button>
                    <div id="acc-ingredients" class="hidden mt-3 font-sans text-xs text-[#99907c] leading-relaxed tracking-wide font-mono">
                        <?php echo htmlspecialchars($product['ingredients']); ?>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Sección de Artesanía y Detalle de Atelier -->
    <?php if (!empty($product['craftsmanshipImg'])): ?>
        <section class="mt-28 border-t border-[#f2ca50]/10 pt-20">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                <div class="flex flex-col gap-6 order-2 md:order-1">
                    <span class="text-gold font-sans text-xs uppercase tracking-widest font-semibold">El Proceso de Fabricación</span>
                    <h3 class="font-serif text-2xl sm:text-3xl text-white uppercase tracking-wider font-light">Artesanía de Alta Precisión</h3>
                    <div class="w-12 h-[1px] bg-gold/50"></div>
                    <p class="font-sans text-xs sm:text-sm text-[#99907c] leading-relaxed tracking-wide font-light">
                        <?php echo htmlspecialchars($product['craftsmanshipDesc']); ?>
                    </p>
                    <div class="flex items-center gap-4 text-xs font-mono text-gold">
                        <span>Paris Atelier</span>
                        <span>•</span>
                        <span>Milanese Laboratory</span>
                    </div>
                </div>
                <div class="aspect-[16/10] overflow-hidden bg-black/40 border border-[#f2ca50]/10 order-1 md:order-2">
                    <img src="<?php echo htmlspecialchars($product['craftsmanshipImg']); ?>" 
                         alt="Artesanía" class="w-full h-full object-cover">
                </div>
            </div>
        </section>
    <?php endif; ?>

</main>

<!-- JS para interactividad rápida -->
<script>
    // Selector de tonos interactivo
    function selectShade(name, color, buttonElement) {
        // Actualizar displays
        document.getElementById('selected-shade-display').innerText = name;
        document.getElementById('hidden-shade-name').value = name;
        document.getElementById('hidden-shade-color').value = color;

        // Limpiar estilos antiguos de botones de tono
        const buttons = buttonElement.parentElement.children;
        for (let btn of buttons) {
            btn.classList.remove('border-gold', 'scale-110', 'shadow-lg', 'shadow-gold/20');
            btn.classList.add('border-transparent');
        }

        // Aplicar estilos seleccionados
        buttonElement.classList.remove('border-transparent');
        buttonElement.classList.add('border-gold', 'scale-110', 'shadow-lg', 'shadow-gold/20');
    }

    // Cantidad counter
    function incrementQty() {
        const input = document.getElementById('quantity-input');
        let val = parseInt(input.value);
        if (val < 10) {
            input.value = val + 1;
        }
    }

    function decrementQty() {
        const input = document.getElementById('quantity-input');
        let val = parseInt(input.value);
        if (val > 1) {
            input.value = val - 1;
        }
    }

    // Acordeón de ingredientes / aplicación
    function toggleAccordion(id) {
        const panel = document.getElementById(id);
        const icon = document.getElementById(id + '-icon');
        panel.classList.toggle('hidden');
        icon.classList.toggle('rotate-180');
    }
</script>

<?php
include_once __DIR__ . '/footer.php';
?>
