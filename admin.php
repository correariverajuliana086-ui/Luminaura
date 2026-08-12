<?php
require_once __DIR__ . '/config.php';

// Control de acceso: Solo administradores
if (!isAdmin()) {
    setNotification("Acceso restringido. Solo para administradores.");
    header("Location: index.php");
    exit;
}

$active_tab = isset($_GET['tab']) ? trim($_GET['tab']) : 'products';
$action = isset($_GET['action']) ? trim($_GET['action']) : '';
$edit_id = isset($_GET['id']) ? trim($_GET['id']) : '';

$edit_product = null;

// OBTENER PRODUCTO PARA EDICIÓN SI ES NECESARIO
if ($action === 'edit' && !empty($edit_id)) {
    if ($pdo) {
        try {
            $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
            $stmt->execute([$edit_id]);
            $edit_product = $stmt->fetch();
        } catch (PDOException $e) {
            $db_error = $e->getMessage();
        }
    }
    
    if (!$pdo || !$edit_product) {
        foreach ($_SESSION['mock_products'] as $mp) {
            if ($mp['id'] === $edit_id) {
                $edit_product = $mp;
                break;
            }
        }
    }
}

// ==========================================
// --- PROCESAR ACCIONES DE ADMINISTRACIÓN ---
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $post_action = $_POST['action'];

    // 1. PRODUCTO: AGREGAR O EDITAR
    if ($post_action === 'save_product') {
        $p_id = trim($_POST['id']);
        $p_name = trim($_POST['name']);
        $p_subtitle = trim($_POST['subtitle']);
        $p_price = floatval($_POST['price']);
        $p_category = trim($_POST['category']);
        $p_image = trim($_POST['image']);
        $p_description = trim($_POST['description']);
        $p_ingredients = trim($_POST['ingredients']);
        $p_application = trim($_POST['application']);
        $p_craftsmanshipDesc = trim($_POST['craftsmanshipDesc']);
        $p_craftsmanshipImg = trim($_POST['craftsmanshipImg']);
        $p_isLimited = isset($_POST['isLimitedEdition']) ? 1 : 0;
        $p_isTop = isset($_POST['isTopRated']) ? 1 : 0;

        if (empty($p_id) || empty($p_name) || empty($p_price)) {
            setNotification("Por favor, rellene los campos obligatorios del producto.");
        } else {
            $saved = false;
            
            if ($pdo) {
                try {
                    // Verificar si se está editando o insertando nuevo
                    $stmt_chk = $pdo->prepare("SELECT 1 FROM products WHERE id = ?");
                    $stmt_chk->execute([$p_id]);
                    $exists = $stmt_chk->fetchColumn();

                    if ($exists) {
                        // Actualizar
                        $sql = "UPDATE products SET name = ?, subtitle = ?, price = ?, category = ?, image = ?, description = ?, ingredients = ?, application = ?, craftsmanshipDesc = ?, craftsmanshipImg = ?, isLimitedEdition = ?, isTopRated = ? WHERE id = ?";
                        $stmt_upd = $pdo->prepare($sql);
                        $stmt_upd->execute([$p_name, $p_subtitle, $p_price, $p_category, $p_image, $p_description, $p_ingredients, $p_application, $p_craftsmanshipDesc, $p_craftsmanshipImg, $p_isLimited, $p_isTop, $p_id]);
                        setNotification("Producto {$p_name} actualizado con éxito.");
                    } else {
                        // Insertar nuevo
                        $sql = "INSERT INTO products (id, name, subtitle, price, category, image, description, ingredients, application, craftsmanshipDesc, craftsmanshipImg, isLimitedEdition, isTopRated) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                        $stmt_ins = $pdo->prepare($sql);
                        $stmt_ins->execute([$p_id, $p_name, $p_subtitle, $p_price, $p_category, $p_image, $p_description, $p_ingredients, $p_application, $p_craftsmanshipDesc, $p_craftsmanshipImg, $p_isLimited, $p_isTop]);
                        
                        // Insertar tonos por defecto para el nuevo producto
                        $stmt_shade = $pdo->prepare("INSERT INTO shades (product_id, name, color) VALUES (?, ?, ?)");
                        $stmt_shade->execute([$p_id, 'Original Rose', '#d4af37']);
                        $stmt_shade->execute([$p_id, 'Gold Velvet', '#8a2387']);

                        setNotification("Nuevo producto {$p_name} registrado en catálogo.");
                    }
                    $saved = true;
                } catch (PDOException $e) {
                    $db_error = $e->getMessage();
                }
            }

            // Fallback de Simulación en Sesión
            if (!$pdo || !$saved) {
                $found_idx = -1;
                foreach ($_SESSION['mock_products'] as $idx => $mp) {
                    if ($mp['id'] === $p_id) {
                        $found_idx = $idx;
                        break;
                    }
                }

                $new_prod_data = [
                    'id' => $p_id,
                    'name' => $p_name,
                    'subtitle' => $p_subtitle,
                    'price' => $p_price,
                    'category' => $p_category,
                    'image' => $p_image,
                    'description' => $p_description,
                    'ingredients' => $p_ingredients,
                    'application' => $p_application,
                    'craftsmanshipDesc' => $p_craftsmanshipDesc,
                    'craftsmanshipImg' => $p_craftsmanshipImg,
                    'isLimitedEdition' => $p_isLimited,
                    'isTopRated' => $p_isTop
                ];

                if ($found_idx >= 0) {
                    $_SESSION['mock_products'][$found_idx] = $new_prod_data;
                    setNotification("Producto {$p_name} actualizado (Modo Simulado).");
                } else {
                    $_SESSION['mock_products'][] = $new_prod_data;
                    // Tonos por defecto
                    $_SESSION['mock_shades'][$p_id] = [
                        ['name' => 'Original Rose', 'color' => '#d4af37'],
                        ['name' => 'Gold Velvet', 'color' => '#8a2387']
                    ];
                    setNotification("Nuevo producto {$p_name} creado (Modo Simulado).");
                }
            }

            header("Location: admin.php?tab=products");
            exit;
        }
    }

    // 2. PRODUCTO: ELIMINAR
    if ($post_action === 'delete_product') {
        $p_id = trim($_POST['id']);
        $deleted = false;

        if ($pdo) {
            try {
                $stmt_sh = $pdo->prepare("DELETE FROM shades WHERE product_id = ?");
                $stmt_sh->execute([$p_id]);
                
                $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
                $stmt->execute([$p_id]);
                setNotification("Producto eliminado del catálogo real.");
                $deleted = true;
            } catch (PDOException $e) {
                $db_error = $e->getMessage();
            }
        }

        if (!$pdo || !$deleted) {
            foreach ($_SESSION['mock_products'] as $idx => $mp) {
                if ($mp['id'] === $p_id) {
                    unset($_SESSION['mock_products'][$idx]);
                    $_SESSION['mock_products'] = array_values($_SESSION['mock_products']);
                    break;
                }
            }
            unset($_SESSION['mock_shades'][$p_id]);
            setNotification("Producto eliminado (Modo Simulado).");
        }
        header("Location: admin.php?tab=products");
        exit;
    }

    // 3. USUARIO: CAMBIAR ESTADO ACTIVO/INACTIVO
    if ($post_action === 'toggle_user_status') {
        $u_id = trim($_POST['id']);
        $new_status = intval($_POST['status']);
        $changed = false;

        if ($pdo) {
            try {
                $stmt = $pdo->prepare("UPDATE users SET isActive = ? WHERE id = ?");
                $stmt->execute([$new_status, $u_id]);
                setNotification("Estado del usuario modificado con éxito.");
                $changed = true;
            } catch (PDOException $e) {
                $db_error = $e->getMessage();
            }
        }

        if (!$pdo || !$changed) {
            foreach ($_SESSION['mock_users'] as &$mu) {
                if ($mu['id'] === $u_id) {
                    $mu['isActive'] = $new_status;
                    break;
                }
            }
            setNotification("Estado de usuario modificado (Modo Simulado).");
        }
        header("Location: admin.php?tab=users");
        exit;
    }

    // 4. USUARIO: CAMBIAR ROL (admin / standard)
    if ($post_action === 'change_user_role') {
        $u_id = trim($_POST['id']);
        $new_role = trim($_POST['role']);
        $changed = false;

        if ($pdo) {
            try {
                $stmt = $pdo->prepare("UPDATE users SET role = ? WHERE id = ?");
                $stmt->execute([$new_role, $u_id]);
                setNotification("Rol de usuario actualizado.");
                $changed = true;
            } catch (PDOException $e) {
                $db_error = $e->getMessage();
            }
        }

        if (!$pdo || !$changed) {
            foreach ($_SESSION['mock_users'] as &$mu) {
                if ($mu['id'] === $u_id) {
                    $mu['role'] = $new_role;
                    break;
                }
            }
            setNotification("Rol de usuario modificado (Modo Simulado).");
        }
        header("Location: admin.php?tab=users");
        exit;
    }

    // 5. PEDIDOS: ACEPTAR COMPRA
    if ($post_action === 'accept_order') {
        $ord_id = trim($_POST['id']);
        $updated = false;

        if ($pdo) {
            try {
                $stmt = $pdo->prepare("UPDATE orders SET status = 'aceptado' WHERE id = ?");
                $stmt->execute([$ord_id]);
                setNotification("¡Pedido {$ord_id} Aceptado! Se puede proceder a coordinar el envío.");
                $updated = true;
            } catch (PDOException $e) {
                $db_error = $e->getMessage();
            }
        }

        if (!$pdo || !$updated) {
            foreach ($_SESSION['mock_orders'] as &$mo) {
                if ($mo['id'] === $ord_id) {
                    $mo['status'] = 'aceptado';
                    break;
                }
            }
            setNotification("Pedido {$ord_id} Aceptado (Modo Simulado).");
        }
        header("Location: admin.php?tab=orders");
        exit;
    }

    // 6. PEDIDOS: CUADRAR ENVÍO (DESPACHO)
    if ($post_action === 'ship_order') {
        $ord_id = trim($_POST['id']);
        $courier = trim($_POST['courier']);
        $tracking = trim($_POST['tracking_number']);
        $updated = false;

        if (empty($courier) || empty($tracking)) {
            setNotification("Por favor, introduzca la mensajería y código de tracking.");
        } else {
            if ($pdo) {
                try {
                    $stmt = $pdo->prepare("UPDATE orders SET status = 'enviado', courier = ?, trackingNumber = ? WHERE id = ?");
                    $stmt->execute([$courier, $tracking, $ord_id]);
                    setNotification("¡Pedido {$ord_id} despachado! Tracking asignado.");
                    $updated = true;
                } catch (PDOException $e) {
                    $db_error = $e->getMessage();
                }
            }

            if (!$pdo || !$updated) {
                foreach ($_SESSION['mock_orders'] as &$mo) {
                    if ($mo['id'] === $ord_id) {
                        $mo['status'] = 'enviado';
                        $mo['courier'] = $courier;
                        $mo['trackingNumber'] = $tracking;
                        break;
                    }
                }
                setNotification("Pedido {$ord_id} despachado (Modo Simulado).");
            }
        }
        header("Location: admin.php?tab=orders");
        exit;
    }
}

// =====================================
// --- OBTENER DATOS DE CADA SECCIÓN ---
// =====================================
$all_products = [];
$all_users = [];
$all_orders = [];

if ($pdo) {
    try {
        if ($active_tab === 'products') {
            $stmt = $pdo->query("SELECT * FROM products ORDER BY category, name");
            $all_products = $stmt->fetchAll();
        } elseif ($active_tab === 'users') {
            $stmt = $pdo->query("SELECT * FROM users ORDER BY role, email");
            $all_users = $stmt->fetchAll();
        } elseif ($active_tab === 'orders') {
            $stmt = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC");
            $all_orders = $stmt->fetchAll();
            foreach ($all_orders as &$ord) {
                $stmt_items = $pdo->prepare("
                    SELECT oi.*, p.name as product_name
                    FROM order_items oi
                    JOIN products p ON oi.product_id = p.id
                    WHERE oi.order_id = ?
                ");
                $stmt_items->execute([$ord['id']]);
                $ord['items'] = $stmt_items->fetchAll();
            }
        }
    } catch (PDOException $e) {
        $db_error = $e->getMessage();
    }
}

// Fallbacks de Simulación
if (!$pdo || $db_error) {
    if ($active_tab === 'products') {
        $all_products = $_SESSION['mock_products'];
    } elseif ($active_tab === 'users') {
        $all_users = $_SESSION['mock_users'];
    } elseif ($active_tab === 'orders') {
        $all_orders = $_SESSION['mock_orders'];
        // Ordenar por fecha desc
        usort($all_orders, function($a, $b) {
            return strcmp($b['created_at'], $a['created_at']);
        });
    }
}

include_once __DIR__ . '/header.php';
?>

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    
    <!-- Cabecera de Administración -->
    <div class="flex flex-col md:flex-row items-center justify-between border-b border-[#f2ca50]/15 pb-8 mb-12 gap-6">
        <div>
            <div class="flex items-center gap-3">
                <span class="bg-gold text-black font-mono text-[9px] font-bold uppercase px-2.5 py-0.5 rounded-sm">PANEL CONTROL</span>
                <span class="text-xs text-gray-500 uppercase tracking-widest font-mono">Modo: <?php echo $pdo ? 'MySQL Activo' : 'Simulación de Sesión'; ?></span>
            </div>
            <h2 class="font-serif text-3xl text-white uppercase tracking-wider mt-2 font-light">Atelier Command Center</h2>
        </div>
        
        <!-- Pestañas Principales del Panel -->
        <div class="flex border border-[#f2ca50]/10 bg-black/40 p-1.5 font-sans">
            <a href="admin.php?tab=products" 
               class="px-5 py-2.5 text-xs uppercase tracking-widest font-semibold transition-all <?php echo $active_tab === 'products' ? 'bg-gold text-black' : 'text-gray-400 hover:text-[#e6e2df]'; ?>">
                Productos
            </a>
            <a href="admin.php?tab=users" 
               class="px-5 py-2.5 text-xs uppercase tracking-widest font-semibold transition-all <?php echo $active_tab === 'users' ? 'bg-gold text-black' : 'text-gray-400 hover:text-[#e6e2df]'; ?>">
                Usuarios
            </a>
            <a href="admin.php?tab=orders" 
               class="px-5 py-2.5 text-xs uppercase tracking-widest font-semibold transition-all <?php echo $active_tab === 'orders' ? 'bg-gold text-black' : 'text-gray-400 hover:text-[#e6e2df]'; ?>">
                Pedidos & Compras
            </a>
        </div>
    </div>

    <!-- ======================================================== -->
    <!-- PESTAÑA: GESTIÓN DE PRODUCTOS                             -->
    <!-- ======================================================== -->
    <?php if ($active_tab === 'products'): ?>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12 items-start">
            
            <!-- Columna Izquierda: Formulario Agregar/Editar (1/3) -->
            <div class="bg-black/35 border border-[#f2ca50]/10 p-6 flex flex-col gap-6">
                <h3 class="font-serif text-sm text-white uppercase tracking-wider border-b border-white/5 pb-3">
                    <?php echo $edit_product ? 'Editar Creación' : 'Registrar Nueva Creación'; ?>
                </h3>
                
                <form method="POST" action="" class="flex flex-col gap-4 font-sans text-xs">
                    <input type="hidden" name="action" value="save_product">
                    
                    <div class="flex flex-col gap-1">
                        <label class="text-[9px] text-gray-500 uppercase tracking-widest font-bold">ID del Producto (Obligatorio, único)</label>
                        <input type="text" name="id" required placeholder="Ej. rouge-milan" 
                               value="<?php echo $edit_product ? htmlspecialchars($edit_product['id']) : ''; ?>"
                               <?php echo $edit_product ? 'readonly class="bg-[#111] text-gray-500 border border-white/5 px-4 py-2.5 cursor-not-allowed"' : 'class="bg-black border border-[#f2ca50]/15 px-4 py-2.5 text-white focus:outline-none focus:border-gold"'; ?>>
                    </div>

                    <div class="flex flex-col gap-1">
                        <label class="text-[9px] text-gray-500 uppercase tracking-widest font-bold">Nombre</label>
                        <input type="text" name="name" required placeholder="Rouge Milán Satin" 
                               value="<?php echo $edit_product ? htmlspecialchars($edit_product['name']) : ''; ?>"
                               class="bg-black border border-[#f2ca50]/15 px-4 py-2.5 text-white focus:outline-none focus:border-gold">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="flex flex-col gap-1">
                            <label class="text-[9px] text-gray-500 uppercase tracking-widest font-bold">Subtítulo Corto</label>
                            <input type="text" name="subtitle" placeholder="Lápiz Labial de Seda" 
                                   value="<?php echo $edit_product ? htmlspecialchars($edit_product['subtitle']) : ''; ?>"
                                   class="bg-black border border-[#f2ca50]/15 px-4 py-2.5 text-white focus:outline-none focus:border-gold">
                        </div>
                        <div class="flex flex-col gap-1">
                            <label class="text-[9px] text-gray-500 uppercase tracking-widest font-bold">Precio ($ USD)</label>
                            <input type="number" step="0.01" name="price" required placeholder="45.00" 
                                   value="<?php echo $edit_product ? htmlspecialchars($edit_product['price']) : ''; ?>"
                                   class="bg-black border border-[#f2ca50]/15 px-4 py-2.5 text-white focus:outline-none focus:border-gold">
                        </div>
                    </div>

                    <div class="flex flex-col gap-1">
                        <label class="text-[9px] text-gray-500 uppercase tracking-widest font-bold">Categoría</label>
                        <select name="category" class="bg-black border border-[#f2ca50]/15 px-4 py-2.5 text-white focus:outline-none focus:border-gold rounded-none">
                            <option value="labios" <?php echo $edit_product && $edit_product['category'] === 'labios' ? 'selected' : ''; ?>>Labios</option>
                            <option value="ojos" <?php echo $edit_product && $edit_product['category'] === 'ojos' ? 'selected' : ''; ?>>Ojos</option>
                            <option value="rostro" <?php echo $edit_product && $edit_product['category'] === 'rostro' ? 'selected' : ''; ?>>Rostro</option>
                            <option value="brochas" <?php echo $edit_product && $edit_product['category'] === 'brochas' ? 'selected' : ''; ?>>Brochas</option>
                        </select>
                    </div>

                    <div class="flex flex-col gap-1">
                        <label class="text-[9px] text-gray-500 uppercase tracking-widest font-bold">Imagen (URL)</label>
                        <input type="text" name="image" placeholder="https://images.unsplash.com/..." 
                               value="<?php echo $edit_product ? htmlspecialchars($edit_product['image']) : ''; ?>"
                               class="bg-black border border-[#f2ca50]/15 px-4 py-2.5 text-white focus:outline-none focus:border-gold">
                    </div>

                    <div class="flex flex-col gap-1">
                        <label class="text-[9px] text-gray-500 uppercase tracking-widest font-bold">Descripción Principal</label>
                        <textarea name="description" rows="3" placeholder="Fórmula hidratante con infusión botánica..."
                                  class="bg-black border border-[#f2ca50]/15 px-4 py-2 text-white focus:outline-none focus:border-gold rounded-none"><?php echo $edit_product ? htmlspecialchars($edit_product['description']) : ''; ?></textarea>
                    </div>

                    <!-- Pestañas Desplegables de Ingredientes / Rituales -->
                    <div class="flex flex-col gap-1">
                        <label class="text-[9px] text-gray-500 uppercase tracking-widest font-bold">Ingredientes</label>
                        <textarea name="ingredients" rows="2" placeholder="Oro de 24 quilates, extracto de jojoba..."
                                  class="bg-black border border-[#f2ca50]/15 px-4 py-2 text-white focus:outline-none focus:border-gold rounded-none"><?php echo $edit_product ? htmlspecialchars($edit_product['ingredients']) : ''; ?></textarea>
                    </div>

                    <div class="flex flex-col gap-1">
                        <label class="text-[9px] text-gray-500 uppercase tracking-widest font-bold">Ritual de Aplicación</label>
                        <textarea name="application" rows="2" placeholder="Deslice con suavidad partiendo del centro..."
                                  class="bg-black border border-[#f2ca50]/15 px-4 py-2 text-white focus:outline-none focus:border-gold rounded-none"><?php echo $edit_product ? htmlspecialchars($edit_product['application']) : ''; ?></textarea>
                    </div>

                    <!-- Detalles del Proceso de Artesanía -->
                    <div class="grid grid-cols-2 gap-4">
                        <div class="flex flex-col gap-1">
                            <label class="text-[9px] text-gray-500 uppercase tracking-widest font-bold">Artesanía Foto (URL)</label>
                            <input type="text" name="craftsmanshipImg" placeholder="https://..." 
                                   value="<?php echo $edit_product ? htmlspecialchars($edit_product['craftsmanshipImg']) : ''; ?>"
                                   class="bg-black border border-[#f2ca50]/15 px-4 py-2.5 text-white focus:outline-none focus:border-gold">
                        </div>
                        <div class="flex flex-col gap-1">
                            <label class="text-[9px] text-gray-500 uppercase tracking-widest font-bold">Artesanía Texto</label>
                            <input type="text" name="craftsmanshipDesc" placeholder="Prensado a mano..." 
                                   value="<?php echo $edit_product ? htmlspecialchars($edit_product['craftsmanshipDesc']) : ''; ?>"
                                   class="bg-black border border-[#f2ca50]/15 px-4 py-2.5 text-white focus:outline-none focus:border-gold">
                        </div>
                    </div>

                    <!-- Banderas especiales -->
                    <div class="flex items-center gap-6 mt-2">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="isLimitedEdition" value="1" <?php echo $edit_product && isset($edit_product['isLimitedEdition']) && $edit_product['isLimitedEdition'] ? 'checked' : ''; ?>
                                   class="rounded-none border-[#f2ca50]/15 bg-black text-gold focus:ring-0 focus:ring-offset-0 h-4 w-4">
                            <span class="text-[10px] text-gray-400 uppercase tracking-widest">Edición Limitada</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="isTopRated" value="1" <?php echo $edit_product && isset($edit_product['isTopRated']) && $edit_product['isTopRated'] ? 'checked' : ''; ?>
                                   class="rounded-none border-[#f2ca50]/15 bg-black text-gold focus:ring-0 focus:ring-offset-0 h-4 w-4">
                            <span class="text-[10px] text-gray-400 uppercase tracking-widest">Favorito/Top</span>
                        </label>
                    </div>

                    <!-- Botones de Acción Formulario -->
                    <div class="flex gap-2 mt-4">
                        <?php if ($edit_product): ?>
                            <a href="admin.php?tab=products" class="w-1/3 bg-zinc-900 border border-zinc-800 text-[#99907c] font-bold py-3 uppercase tracking-widest text-center flex items-center justify-center">
                                Cancelar
                            </a>
                        <?php endif; ?>
                        <button type="submit" class="bg-gold text-black hover:bg-gold-light font-bold py-3 uppercase tracking-widest <?php echo $edit_product ? 'w-2/3' : 'w-full'; ?>">
                            <?php echo $edit_product ? 'Guardar Cambios' : 'Crear Producto'; ?>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Columna Derecha: Listado de Productos (2/3) -->
            <div class="lg:col-span-2 border border-[#f2ca50]/10 bg-black/20 p-6 flex flex-col gap-6">
                <h3 class="font-serif text-sm text-white uppercase tracking-wider border-b border-white/5 pb-3">
                    Portfolio General (<?php echo count($all_products); ?> Productos)
                </h3>

                <div class="flex flex-col gap-4 max-h-[70vh] overflow-y-auto pr-2 divide-y divide-white/5">
                    <?php foreach ($all_products as $prod): ?>
                        <div class="flex items-center justify-between gap-4 pt-4 first:pt-0">
                            <div class="flex items-center gap-4">
                                <!-- Miniatura -->
                                <div class="w-14 h-14 bg-black border border-white/10 shrink-0 overflow-hidden">
                                    <img src="<?php echo htmlspecialchars($prod['image']); ?>" alt="Img" class="w-full h-full object-cover">
                                </div>
                                <!-- Info -->
                                <div class="text-xs">
                                    <div class="flex items-center gap-2">
                                        <h4 class="font-serif text-sm text-white uppercase tracking-wider font-semibold"><?php echo htmlspecialchars($prod['name']); ?></h4>
                                        <span class="text-[8px] bg-[#f2ca50]/15 text-gold border border-[#f2ca50]/20 px-1.5 uppercase tracking-widest"><?php echo htmlspecialchars($prod['category']); ?></span>
                                    </div>
                                    <p class="text-[10px] text-gray-500 font-sans mt-0.5"><?php echo htmlspecialchars($prod['subtitle']); ?> • <strong class="text-[#e6e2df]"><?php echo formatPrice($prod['price']); ?></strong></p>
                                    <p class="text-[9px] font-mono text-gold mt-1">ID: <?php echo htmlspecialchars($prod['id']); ?></p>
                                </div>
                            </div>

                            <!-- Botones Editar/Borrar -->
                            <div class="flex items-center gap-2 shrink-0">
                                <a href="admin.php?tab=products&action=edit&id=<?php echo urlencode($prod['id']); ?>" 
                                   class="p-2.5 border border-[#f2ca50]/15 hover:border-gold text-gray-400 hover:text-gold transition-all" title="Editar Producto">
                                    <i data-lucide="edit-3" class="w-4 h-4"></i>
                                </a>
                                <form method="POST" action="" onsubmit="return confirm('¿Seguro que desea eliminar esta creación del catálogo?');">
                                    <input type="hidden" name="action" value="delete_product">
                                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($prod['id']); ?>">
                                    <button type="submit" class="p-2.5 border border-red-950/20 hover:border-red-500/30 text-gray-500 hover:text-red-400 transition-all" title="Eliminar Producto">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

        </div>

    <!-- ======================================================== -->
    <!-- PESTAÑA: GESTIÓN DE USUARIOS                             -->
    <!-- ======================================================== -->
    <?php elseif ($active_tab === 'users'): ?>
        <div class="border border-[#f2ca50]/10 bg-black/20 p-6 sm:p-8 flex flex-col gap-6">
            <h3 class="font-serif text-sm text-white uppercase tracking-wider border-b border-white/5 pb-3">
                Cuentas del Atelier Club (<?php echo count($all_users); ?> Miembros)
            </h3>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs font-sans">
                    <thead>
                        <tr class="border-b border-white/5 text-[10px] text-gray-500 uppercase tracking-widest font-bold">
                            <th class="py-4 px-2">Socio</th>
                            <th class="py-4 px-2">Correo Electrónico</th>
                            <th class="py-4 px-2 text-center">Rol de Acceso</th>
                            <th class="py-4 px-2 text-center">Estado</th>
                            <th class="py-4 px-2 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5 text-[#e6e2df]">
                        <?php foreach ($all_users as $usr): ?>
                            <tr class="hover:bg-white/5 transition-colors">
                                <!-- Columna Socio -->
                                <td class="py-4 px-2 font-medium">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-8 h-8 rounded-full border border-[#f2ca50]/15 flex items-center justify-center bg-black/40 text-gold text-xs">
                                            <i data-lucide="user" class="w-4 h-4"></i>
                                        </div>
                                        <div>
                                            <span class="block text-white font-semibold"><?php echo htmlspecialchars($usr['fullName']); ?></span>
                                            <span class="text-[9px] text-gray-500 block font-mono">ID: <?php echo htmlspecialchars($usr['id']); ?></span>
                                        </div>
                                    </div>
                                </td>
                                <!-- Columna Email -->
                                <td class="py-4 px-2 font-mono"><?php echo htmlspecialchars($usr['email']); ?></td>
                                <!-- Columna Rol -->
                                <td class="py-4 px-2 text-center">
                                    <?php if ($usr['role'] === 'admin'): ?>
                                        <span class="bg-purple-500/10 text-purple-400 text-[8px] font-bold tracking-widest uppercase px-2.5 py-0.5 border border-purple-500/20 rounded-full">ADMIN</span>
                                    <?php else: ?>
                                        <span class="bg-[#f2ca50]/10 text-gold text-[8px] font-bold tracking-widest uppercase px-2.5 py-0.5 border border-[#f2ca50]/20 rounded-full">ESTÁNDAR</span>
                                    <?php endif; ?>
                                </td>
                                <!-- Columna Activo/Inactivo -->
                                <td class="py-4 px-2 text-center">
                                    <?php if (isset($usr['isActive']) && $usr['isActive']): ?>
                                        <span class="bg-emerald-500/15 text-emerald-400 text-[8px] font-bold tracking-widest uppercase px-2 py-0.5 border border-emerald-500/20 rounded-sm">ACTIVO</span>
                                    <?php else: ?>
                                        <span class="bg-red-500/15 text-red-400 text-[8px] font-bold tracking-widest uppercase px-2 py-0.5 border border-red-500/20 rounded-sm">DESACTIVADO</span>
                                    <?php endif; ?>
                                </td>
                                <!-- Columna Acciones -->
                                <td class="py-4 px-2 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <!-- Botón de Alternar Rol (Solo si no es sí mismo) -->
                                        <?php if ($usr['id'] !== $currentUser['id']): ?>
                                            <form method="POST" action="" class="inline">
                                                <input type="hidden" name="action" value="change_user_role">
                                                <input type="hidden" name="id" value="<?php echo htmlspecialchars($usr['id']); ?>">
                                                <input type="hidden" name="role" value="<?php echo $usr['role'] === 'admin' ? 'standard' : 'admin'; ?>">
                                                <button type="submit" class="bg-[#1e2020] hover:bg-gold hover:text-black border border-white/5 text-[9px] uppercase tracking-widest px-2.5 py-1.5 transition-colors font-bold rounded-sm">
                                                    Modificar Rol
                                                </button>
                                            </form>

                                            <!-- Botón de Activar/Desactivar -->
                                            <form method="POST" action="" class="inline">
                                                <input type="hidden" name="action" value="toggle_user_status">
                                                <input type="hidden" name="id" value="<?php echo htmlspecialchars($usr['id']); ?>">
                                                <input type="hidden" name="status" value="<?php echo (isset($usr['isActive']) && $usr['isActive']) ? '0' : '1'; ?>">
                                                
                                                <?php if (isset($usr['isActive']) && $usr['isActive']): ?>
                                                    <button type="submit" class="bg-red-950/20 hover:bg-red-900/40 border border-red-900/30 text-red-400 text-[9px] uppercase tracking-widest px-2.5 py-1.5 transition-all font-bold rounded-sm">
                                                        Desactivar
                                                    </button>
                                                <?php else: ?>
                                                    <button type="submit" class="bg-emerald-950/20 hover:bg-emerald-900/40 border border-emerald-900/30 text-emerald-400 text-[9px] uppercase tracking-widest px-2.5 py-1.5 transition-all font-bold rounded-sm">
                                                        Activar
                                                    </button>
                                                <?php endif; ?>
                                            </form>
                                        <?php else: ?>
                                            <span class="text-[9px] text-gray-500 font-mono italic">Su cuenta</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

    <!-- ======================================================== -->
    <!-- PESTAÑA: PEDIDOS & COMPRAS                                -->
    <!-- ======================================================== -->
    <?php elseif ($active_tab === 'orders'): ?>
        <div class="border border-[#f2ca50]/10 bg-black/20 p-6 sm:p-8 flex flex-col gap-6">
            <h3 class="font-serif text-sm text-white uppercase tracking-wider border-b border-white/5 pb-3">
                Panel de Compras y Coordinación de Envíos (<?php echo count($all_orders); ?> Adquisiciones)
            </h3>

            <?php if (empty($all_orders)): ?>
                <div class="text-center py-16">
                    <i data-lucide="package" class="w-10 h-10 text-gold/30 mx-auto mb-4"></i>
                    <p class="font-sans text-xs text-[#99907c] uppercase tracking-widest">No se ha registrado ninguna compra todavía.</p>
                </div>
            <?php else: ?>
                <div class="flex flex-col gap-8 divide-y divide-white/5">
                    <?php foreach ($all_orders as $ord): ?>
                        <div class="flex flex-col gap-5 pt-8 first:pt-0">
                            <!-- Fila Datos Básicos -->
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 bg-black/40 p-4 border border-white/5 text-xs font-sans">
                                <div>
                                    <span class="text-[9px] text-gray-500 uppercase tracking-widest font-bold">Orden ID</span>
                                    <p class="font-serif text-sm text-gold font-bold"><?php echo htmlspecialchars($ord['id']); ?></p>
                                </div>
                                <div>
                                    <span class="text-[9px] text-gray-500 uppercase tracking-widest font-bold">Comprador</span>
                                    <p class="text-white font-semibold"><?php echo htmlspecialchars($ord['fullName']); ?></p>
                                    <p class="text-[10px] text-gray-400 font-mono"><?php echo htmlspecialchars($ord['email']); ?></p>
                                </div>
                                <div>
                                    <span class="text-[9px] text-gray-500 uppercase tracking-widest font-bold">Destino de Envío</span>
                                    <p class="text-gray-300"><?php echo htmlspecialchars($ord['address']); ?></p>
                                    <p class="text-[10px] text-gray-400"><?php echo htmlspecialchars($ord['postalCode']); ?>, <?php echo htmlspecialchars($ord['city']); ?></p>
                                </div>
                                <div>
                                    <span class="text-[9px] text-gray-500 uppercase tracking-widest font-bold">Facturación total</span>
                                    <p class="font-serif text-sm text-white font-bold"><?php echo formatPrice($ord['total']); ?></p>
                                    <p class="text-[9px] text-gray-500">Impuestos incl.</p>
                                </div>
                            </div>

                            <!-- Fila de Control Administrativo -->
                            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 py-1.5 px-4 bg-gold/5 border border-[#f2ca50]/10 font-sans text-xs">
                                <div class="flex items-center gap-2.5">
                                    <span class="text-[9px] text-gray-500 uppercase tracking-widest font-bold">Estado actual:</span>
                                    
                                    <?php if ($ord['status'] === 'enviado'): ?>
                                        <span class="bg-emerald-500/10 text-emerald-400 text-[8px] font-bold tracking-widest uppercase px-2.5 py-0.5 border border-emerald-500/20 rounded-sm">PEDIDO ENVIADO</span>
                                    <?php elseif ($ord['status'] === 'aceptado'): ?>
                                        <span class="bg-blue-500/10 text-blue-400 text-[8px] font-bold tracking-widest uppercase px-2.5 py-0.5 border border-blue-500/20 rounded-sm">PEDIDO ACEPTADO / PENDIENTE ENVÍO</span>
                                    <?php else: ?>
                                        <span class="bg-amber-500/10 text-amber-400 text-[8px] font-bold tracking-widest uppercase px-2.5 py-0.5 border border-amber-500/20 rounded-sm">PENDIENTE DE ACEPTAR</span>
                                    <?php endif; ?>
                                </div>

                                <div class="flex items-center gap-4 w-full sm:w-auto justify-end">
                                    <?php if ($ord['status'] === 'pendiente'): ?>
                                        <!-- Formulario de Aceptar Pedido -->
                                        <form method="POST" action="">
                                            <input type="hidden" name="action" value="accept_order">
                                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($ord['id']); ?>">
                                            <button type="submit" class="bg-gold hover:bg-gold-light text-black text-[10px] uppercase tracking-widest font-bold px-4 py-2 rounded-none transition-colors">
                                                Aceptar Compra
                                            </button>
                                        </form>

                                    <?php elseif ($ord['status'] === 'aceptado'): ?>
                                        <!-- Formulario para Coordinar/Cuadrar el Envío (Courier y Tracking) -->
                                        <form method="POST" action="" class="flex items-center gap-2 w-full sm:w-auto">
                                            <input type="hidden" name="action" value="ship_order">
                                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($ord['id']); ?>">
                                            
                                            <input type="text" name="courier" required placeholder="Courier (DHL Premium)" 
                                                   class="bg-black border border-[#f2ca50]/15 text-[10px] text-white px-3 py-2 focus:outline-none placeholder:text-gray-600 rounded-none w-36 sm:w-44">
                                            
                                            <input type="text" name="tracking_number" required placeholder="Tracking Code (TRACK-102)" 
                                                   class="bg-black border border-[#f2ca50]/15 text-[10px] text-white px-3 py-2 focus:outline-none placeholder:text-gray-600 rounded-none w-36 sm:w-44">
                                            
                                            <button type="submit" class="bg-emerald-500 hover:bg-emerald-400 text-black text-[10px] uppercase tracking-widest font-bold px-4 py-2 rounded-none transition-colors">
                                                Despachar
                                            </button>
                                        </form>

                                    <?php elseif ($ord['status'] === 'enviado'): ?>
                                        <p class="text-[10px] text-emerald-500 font-bold uppercase tracking-wider flex items-center gap-1.5">
                                            <i data-lucide="check-circle" class="w-4 h-4"></i> Despachado por <?php echo htmlspecialchars($ord['courier']); ?> (<?php echo htmlspecialchars($ord['trackingNumber']); ?>)
                                        </p>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Listado de Creaciones del Pedido -->
                            <div class="flex flex-col gap-3 font-sans text-xs pl-4 border-l border-[#f2ca50]/10">
                                <span class="text-[9px] text-gray-500 uppercase tracking-widest font-bold">Creaciones Incluidas:</span>
                                <?php if (isset($ord['items']) && !empty($ord['items'])): ?>
                                    <?php foreach ($ord['items'] as $item): ?>
                                        <div class="flex items-center justify-between text-[#e6e2df] max-w-xl">
                                            <div class="flex items-center gap-1.5">
                                                <span class="w-1.5 h-1.5 rounded-full bg-gold"></span>
                                                <span class="font-semibold text-white uppercase"><?php echo htmlspecialchars($item['product_name']); ?></span>
                                                <?php if (!empty($item['shade_name'])): ?>
                                                    <span class="text-gray-500">• Tono: <?php echo htmlspecialchars($item['shade_name']); ?></span>
                                                <?php endif; ?>
                                            </div>
                                            <span class="font-mono text-gray-400"><?php echo $item['quantity']; ?> ud × <?php echo formatPrice($item['price']); ?></span>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

</main>

<?php
include_once __DIR__ . '/footer.php';
?>
