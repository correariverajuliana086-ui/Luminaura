<?php
require_once __DIR__ . '/config.php';

$cart_count = 0;
$subtotal = 0.00;

// Calcular estadísticas iniciales del carrito
foreach ($_SESSION['cart'] as $item) {
    $cart_count += $item['quantity'];
    $subtotal += ($item['price'] * $item['quantity']);
}

// Calcular tarifas adicionales
$tax_rate = 0.08; // 8% IVA
$tax = $subtotal * $tax_rate;
$shipping_cost = ($subtotal >= 150.00 || $subtotal == 0) ? 0.00 : 15.00;
$total = $subtotal + $tax + $shipping_cost;

// Procesar ACCIÓN: Actualizar Cantidad
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_qty') {
    $item_key = isset($_POST['item_key']) ? trim($_POST['item_key']) : '';
    $new_qty = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;

    if ($new_qty < 1) $new_qty = 1;
    if ($new_qty > 10) $new_qty = 10;

    if (isset($_SESSION['cart'][$item_key])) {
        $_SESSION['cart'][$item_key]['quantity'] = $new_qty;
        setNotification("Cantidad actualizada con éxito.");
    }
    header("Location: cart.php");
    exit;
}

// Procesar ACCIÓN: Eliminar Artículo
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'remove_item') {
    $item_key = isset($_POST['item_key']) ? trim($_POST['item_key']) : '';

    if (isset($_SESSION['cart'][$item_key])) {
        unset($_SESSION['cart'][$item_key]);
        setNotification("Artículo eliminado del carrito.");
    }
    header("Location: cart.php");
    exit;
}

// Procesar ACCIÓN: Realizar Pedido (Checkout)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'checkout') {
    if (empty($_SESSION['cart'])) {
        setNotification("El carrito está vacío.");
        header("Location: cart.php");
        exit;
    }

    $fullName = isset($_POST['fullName']) ? trim($_POST['fullName']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $address = isset($_POST['address']) ? trim($_POST['address']) : '';
    $city = isset($_POST['city']) ? trim($_POST['city']) : '';
    $postalCode = isset($_POST['postalCode']) ? trim($_POST['postalCode']) : '';

    // Validaciones básicas
    if (empty($fullName) || empty($email) || empty($address) || empty($city) || empty($postalCode)) {
        setNotification("Por favor, rellene todos los campos de envío.");
        header("Location: cart.php");
        exit;
    }

    // Generar ID único de pedido
    $order_id = 'ORD-' . date('Y') . '-' . rand(10000, 99999);
    $user = getCurrentUser();
    $user_id = $user ? $user['id'] : null;

    if ($pdo) {
        try {
            $pdo->beginTransaction();

            // 1. Insertar pedido principal
            $stmt = $pdo->prepare("INSERT INTO orders (id, user_id, fullName, email, address, city, postalCode, subtotal, tax, total, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pendiente')");
            $stmt->execute([$order_id, $user_id, $fullName, $email, $address, $city, $postalCode, $subtotal, $tax, $total]);

            // 2. Insertar elementos del pedido
            $stmt_item = $pdo->prepare("INSERT INTO order_items (order_id, product_id, shade_name, shade_color, quantity, price) VALUES (?, ?, ?, ?, ?, ?)");
            foreach ($_SESSION['cart'] as $item) {
                $shade_name = $item['selected_shade'] ? $item['selected_shade']['name'] : null;
                $shade_color = $item['selected_shade'] ? $item['selected_shade']['color'] : null;
                $stmt_item->execute([$order_id, $item['product_id'], $shade_name, $shade_color, $item['quantity'], $item['price']]);
            }

            $pdo->commit();
            
            // Vaciar carrito
            $_SESSION['cart'] = [];
            setNotification("¡Pedido {$order_id} realizado con éxito!");
            header("Location: profile.php");
            exit;

        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $db_error = $e->getMessage();
        }
    }

    // Fallback: Si no hay conexión, guardar en la simulación de sesión
    if (!$pdo || $db_error) {
        $new_order = [
            'id' => $order_id,
            'user_id' => $user_id,
            'fullName' => $fullName,
            'email' => $email,
            'address' => $address,
            'city' => $city,
            'postalCode' => $postalCode,
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total' => $total,
            'status' => 'pendiente',
            'courier' => null,
            'trackingNumber' => null,
            'created_at' => date('Y-m-d H:i:s'),
            'items' => []
        ];

        foreach ($_SESSION['cart'] as $item) {
            $new_order['items'][] = [
                'product_id' => $item['product_id'],
                'product_name' => $item['product_name'],
                'shade_name' => $item['selected_shade'] ? $item['selected_shade']['name'] : null,
                'shade_color' => $item['selected_shade'] ? $item['selected_shade']['color'] : null,
                'quantity' => $item['quantity'],
                'price' => $item['price']
            ];
        }

        $_SESSION['mock_orders'][] = $new_order;
        
        // Vaciar carrito
        $_SESSION['cart'] = [];
        setNotification("¡Pedido {$order_id} realizado con éxito (Modo Simulado)!");
        header("Location: profile.php");
        exit;
    }
}

// Auto-completar formulario si el usuario está conectado
$user = getCurrentUser();
$form_name = $user ? $user['fullName'] : '';
$form_email = $user ? $user['email'] : '';

include_once __DIR__ . '/header.php';
?>

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="text-center mb-12">
        <span class="text-gold uppercase tracking-[0.3em] text-[10px] font-sans font-bold">Resumen de Selección</span>
        <h2 class="font-serif text-3xl sm:text-4xl text-white uppercase tracking-wider font-light mt-2">Su Carrito</h2>
        <div class="w-12 h-[1px] bg-gold/50 mx-auto mt-2"></div>
    </div>

    <?php if (empty($_SESSION['cart'])): ?>
        <!-- Carrito Vacío Screen -->
        <div class="text-center py-24 max-w-md mx-auto">
            <i data-lucide="shopping-bag" class="w-16 h-16 text-gold/40 mx-auto mb-6 animate-pulse"></i>
            <h3 class="font-serif text-xl text-[#f2ca50] uppercase tracking-widest mb-4">Su bolsa está vacía</h3>
            <p class="text-xs text-[#99907c] font-sans leading-relaxed mb-8">No ha seleccionado ninguna creación aún. Explore nuestro catálogo de cosméticos exclusivos para comenzar su experiencia.</p>
            <a href="catalog.php" class="bg-gold text-black text-xs font-sans font-bold uppercase tracking-widest px-8 py-4 hover:bg-gold-light transition-colors">
                Regresar al Catálogo
            </a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12 items-start">
            
            <!-- Columna Izquierda: Artículos del Carrito (2/3 de ancho) -->
            <div class="lg:col-span-2 flex flex-col gap-6">
                <div class="border border-[#f2ca50]/10 bg-black/20 p-6 flex flex-col gap-6">
                    <h3 class="font-serif text-xs uppercase tracking-widest text-white border-b border-white/5 pb-4">
                        Creaciones en su bolsa (<?php echo $cart_count; ?>)
                    </h3>
                    
                    <div class="flex flex-col gap-6 divide-y divide-white/5">
                        <?php foreach ($_SESSION['cart'] as $item): ?>
                            <div class="flex flex-col sm:flex-row gap-6 pt-6 first:pt-0 items-start justify-between">
                                <div class="flex gap-4 items-start">
                                    <!-- Imagen de Producto -->
                                    <div class="w-20 h-20 bg-[#1e2020] border border-[#f2ca50]/15 shrink-0 overflow-hidden">
                                        <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['product_name']); ?>" class="w-full h-full object-cover">
                                    </div>
                                    <!-- Información del Producto -->
                                    <div>
                                        <span class="text-[9px] text-gold font-mono uppercase tracking-widest"><?php echo htmlspecialchars($item['category']); ?></span>
                                        <h4 class="font-serif text-sm text-white uppercase tracking-wider font-semibold mt-0.5"><?php echo htmlspecialchars($item['product_name']); ?></h4>
                                        <p class="text-[11px] text-[#99907c] mt-0.5 font-sans"><?php echo htmlspecialchars($item['subtitle']); ?></p>
                                        
                                        <!-- Tono Seleccionado -->
                                        <?php if ($item['selected_shade']): ?>
                                            <div class="flex items-center gap-1.5 mt-2">
                                                <span class="w-3.5 h-3.5 rounded-full border border-white/10" style="background-color: <?php echo $item['selected_shade']['color']; ?>;"></span>
                                                <span class="text-[10px] text-gray-400 font-sans uppercase tracking-wider"><?php echo htmlspecialchars($item['selected_shade']['name']); ?></span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- Controles de Cantidad y Precio de un Elemento -->
                                <div class="flex flex-row sm:flex-col items-center sm:items-end justify-between sm:justify-start gap-4 w-full sm:w-auto">
                                    <div class="text-right">
                                        <span class="font-serif text-sm text-[#e6e2df] block"><?php echo formatPrice($item['price'] * $item['quantity']); ?></span>
                                        <span class="text-[10px] text-gray-500 font-mono mt-0.5 block"><?php echo formatPrice($item['price']); ?> c/u</span>
                                    </div>

                                    <!-- Ajuste de Cantidad y Botón de Eliminar -->
                                    <div class="flex items-center gap-4">
                                        <!-- Formulario de Actualizar Cantidad -->
                                        <form method="POST" action="" class="flex items-center border border-[#f2ca50]/15 bg-black/40 h-8">
                                            <input type="hidden" name="action" value="update_qty">
                                            <input type="hidden" name="item_key" value="<?php echo htmlspecialchars($item['id']); ?>">
                                            
                                            <button type="submit" name="quantity" value="<?php echo $item['quantity'] - 1; ?>" class="px-2 text-gray-500 hover:text-white transition-colors h-full focus:outline-none" <?php echo $item['quantity'] <= 1 ? 'disabled' : ''; ?>>
                                                <i data-lucide="minus" class="w-3 h-3"></i>
                                            </button>
                                            <span class="w-6 text-center text-xs font-sans text-white"><?php echo $item['quantity']; ?></span>
                                            <button type="submit" name="quantity" value="<?php echo $item['quantity'] + 1; ?>" class="px-2 text-gray-500 hover:text-white transition-colors h-full focus:outline-none" <?php echo $item['quantity'] >= 10 ? 'disabled' : ''; ?>>
                                                <i data-lucide="plus" class="w-3 h-3"></i>
                                            </button>
                                        </form>

                                        <!-- Formulario de Eliminar Elemento -->
                                        <form method="POST" action="">
                                            <input type="hidden" name="action" value="remove_item">
                                            <input type="hidden" name="item_key" value="<?php echo htmlspecialchars($item['id']); ?>">
                                            <button type="submit" class="p-2 border border-red-950/20 hover:border-red-500/30 hover:bg-red-500/5 text-gray-500 hover:text-red-400 transition-all rounded-sm" title="Eliminar Creación">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Columna Derecha: Resumen de Compra y Envío (1/3 de ancho) -->
            <div class="flex flex-col gap-8">
                
                <!-- Tarjeta de Resumen Financiero -->
                <div class="border border-[#f2ca50]/10 bg-black/40 p-6 flex flex-col gap-4">
                    <h3 class="font-serif text-xs uppercase tracking-widest text-white border-b border-white/5 pb-4">
                        Resumen de Pedido
                    </h3>
                    
                    <div class="flex flex-col gap-3 font-sans text-xs text-[#99907c]">
                        <div class="flex justify-between">
                            <span>Subtotal</span>
                            <span class="text-[#e6e2df]"><?php echo formatPrice($subtotal); ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span>Impuestos de Cortesía (8% IVA)</span>
                            <span class="text-[#e6e2df]"><?php echo formatPrice($tax); ?></span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span>Envío Courier Premium</span>
                            <?php if ($shipping_cost == 0): ?>
                                <span class="text-emerald-500 uppercase font-bold tracking-widest text-[9px] bg-emerald-500/10 px-1.5 py-0.5 rounded-sm">GRATIS</span>
                            <?php else: ?>
                                <span class="text-[#e6e2df]"><?php echo formatPrice($shipping_cost); ?></span>
                            <?php endif; ?>
                        </div>
                        <?php if ($shipping_cost > 0): ?>
                            <p class="text-[9px] text-amber-500 tracking-wider uppercase leading-snug mt-1">
                                Añada <span class="font-bold"><?php echo formatPrice(150.00 - $subtotal); ?></span> más para desbloquear envío Courier Premium GRATUITO.
                            </p>
                        <?php endif; ?>
                    </div>

                    <div class="border-t border-white/5 pt-4 flex justify-between items-baseline mt-2">
                        <span class="font-serif text-sm uppercase tracking-widest text-white">Total</span>
                        <span class="font-serif text-xl text-gold font-bold"><?php echo formatPrice($total); ?></span>
                    </div>
                </div>

                <!-- Formulario de Información de Envío -->
                <div class="border border-[#f2ca50]/10 bg-black/20 p-6 flex flex-col gap-6">
                    <h3 class="font-serif text-xs uppercase tracking-widest text-white border-b border-white/5 pb-4">
                        Detalles del Envío
                    </h3>

                    <form method="POST" action="" class="flex flex-col gap-4 font-sans text-xs">
                        <input type="hidden" name="action" value="checkout">
                        
                        <div class="flex flex-col gap-1.5">
                            <label class="text-[10px] text-gray-500 uppercase tracking-widest font-bold">Nombre Completo del Destinatario</label>
                            <input type="text" name="fullName" required value="<?php echo htmlspecialchars($form_name); ?>" placeholder="Ej. Juliana Correa"
                                   class="bg-black/40 border border-[#f2ca50]/15 px-4 py-3 text-white focus:outline-none focus:border-gold rounded-none placeholder:text-gray-700">
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label class="text-[10px] text-gray-500 uppercase tracking-widest font-bold">Correo Electrónico de Contacto</label>
                            <input type="email" name="email" required value="<?php echo htmlspecialchars($form_email); ?>" placeholder="Ej. juliana@atelier.com"
                                   class="bg-black/40 border border-[#f2ca50]/15 px-4 py-3 text-white focus:outline-none focus:border-gold rounded-none placeholder:text-gray-700">
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label class="text-[10px] text-gray-500 uppercase tracking-widest font-bold">Dirección de Entrega</label>
                            <input type="text" name="address" required placeholder="Calle, Avenida, Número, Piso"
                                   class="bg-black/40 border border-[#f2ca50]/15 px-4 py-3 text-white focus:outline-none focus:border-gold rounded-none placeholder:text-gray-700">
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div class="flex flex-col gap-1.5">
                                <label class="text-[10px] text-gray-500 uppercase tracking-widest font-bold">Ciudad</label>
                                <input type="text" name="city" required placeholder="Barcelona"
                                       class="bg-black/40 border border-[#f2ca50]/15 px-4 py-3 text-white focus:outline-none focus:border-gold rounded-none placeholder:text-gray-700">
                            </div>
                            <div class="flex flex-col gap-1.5">
                                <label class="text-[10px] text-gray-500 uppercase tracking-widest font-bold">Código Postal</label>
                                <input type="text" name="postalCode" required placeholder="08002"
                                       class="bg-black/40 border border-[#f2ca50]/15 px-4 py-3 text-white focus:outline-none focus:border-gold rounded-none placeholder:text-gray-700">
                            </div>
                        </div>

                        <!-- Botón de Envío del Checkout -->
                        <button type="submit" 
                                class="bg-gold text-black hover:bg-gold-light py-4 text-xs font-bold uppercase tracking-[0.2em] flex items-center justify-center gap-2 transition-all mt-4 rounded-none">
                            <i data-lucide="credit-card" class="w-4 h-4"></i> Finalizar Pedido
                        </button>
                        <p class="text-center text-[9px] text-[#99907c] uppercase tracking-widest mt-2 leading-relaxed">
                            Al finalizar, su pedido será registrado en el panel de control y procesado inmediatamente por nuestros mensajeros premium.
                        </p>
                    </form>
                </div>

            </div>

        </div>
    <?php endif; ?>
</main>

<?php
include_once __DIR__ . '/footer.php';
?>
