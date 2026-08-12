<?php
require_once __DIR__ . '/config.php';

$active_tab = isset($_GET['tab']) ? trim($_GET['tab']) : 'login';

// Redireccionar al login de forma predeterminada si no está autenticado
$currentUser = getCurrentUser();

// --- PROCESAR LOGOUT ---
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    unset($_SESSION['current_user']);
    setNotification("Sesión cerrada con éxito.");
    header("Location: profile.php");
    exit;
}

// --- PROCESAR INICIO DE SESIÓN ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        setNotification("Por favor, rellene todos los campos.");
    } else {
        $authenticated_user = null;

        // Intentar autenticar contra la base de datos real
        if ($pdo) {
            try {
                $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
                $stmt->execute([$email]);
                $db_user = $stmt->fetch();

                if ($db_user) {
                    if (!$db_user['isActive']) {
                        setNotification("Su cuenta ha sido desactivada por el administrador.");
                    } elseif (password_verify($password, $db_user['password']) || $password === $db_user['password']) {
                        // Soporta tanto contraseñas hash como de desarrollo plano 'admin123' / 'user123'
                        $authenticated_user = $db_user;
                    }
                }
            } catch (PDOException $e) {
                $db_error = $e->getMessage();
            }
        }

        // Fallback: autenticar contra simulación en memoria de sesión
        if (!$pdo || $db_error) {
            $mock_users = $_SESSION['mock_users'];
            foreach ($mock_users as $mu) {
                if ($mu['email'] === $email) {
                    if ($mu['password'] === $password) {
                        if (!$mu['isActive']) {
                            setNotification("Su cuenta ha sido desactivada por el administrador.");
                        } else {
                            $authenticated_user = $mu;
                        }
                    }
                    break;
                }
            }
        }

        if ($authenticated_user) {
            $_SESSION['current_user'] = [
                'id' => $authenticated_user['id'],
                'email' => $authenticated_user['email'],
                'fullName' => $authenticated_user['fullName'],
                'role' => $authenticated_user['role'],
            ];
            setNotification("¡Bienvenido de nuevo, {$authenticated_user['fullName']}!");
            header("Location: profile.php");
            exit;
        } else if (!isset($_SESSION['notification'])) {
            setNotification("Credenciales inválidas o cuenta inactiva.");
        }
    }
    header("Location: profile.php?tab=login");
    exit;
}

// --- PROCESAR REGISTRO ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'register') {
    $fullName = trim($_POST['fullName']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    if (empty($fullName) || empty($email) || empty($password)) {
        setNotification("Por favor, rellene todos los campos requeridos.");
    } elseif ($password !== $confirm_password) {
        setNotification("Las contraseñas no coinciden.");
    } else {
        $user_id = 'user-' . rand(1000, 9999);
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        $role = 'standard';
        $isActive = 1;
        $success = false;

        if ($pdo) {
            try {
                // Verificar si existe el correo
                $stmt_chk = $pdo->prepare("SELECT 1 FROM users WHERE email = ?");
                $stmt_chk->execute([$email]);
                if ($stmt_chk->fetchColumn()) {
                    setNotification("El correo ya está registrado.");
                } else {
                    $stmt_ins = $pdo->prepare("INSERT INTO users (id, email, password, fullName, role, isActive) VALUES (?, ?, ?, ?, ?, ?)");
                    $stmt_ins->execute([$user_id, $email, $hashed_password, $fullName, $role, $isActive]);
                    $success = true;
                }
            } catch (PDOException $e) {
                $db_error = $e->getMessage();
            }
        }

        // Fallback: Registrar en la simulación de sesión
        if (!$pdo || $db_error) {
            $exists = false;
            foreach ($_SESSION['mock_users'] as $mu) {
                if ($mu['email'] === $email) {
                    $exists = true;
                    break;
                }
            }

            if ($exists) {
                setNotification("El correo ya está registrado.");
            } else {
                $_SESSION['mock_users'][] = [
                    'id' => $user_id,
                    'email' => $email,
                    'password' => $password, // texto plano para depuración en modo simulado
                    'fullName' => $fullName,
                    'role' => $role,
                    'isActive' => $isActive
                ];
                $success = true;
            }
        }

        if ($success) {
            $_SESSION['current_user'] = [
                'id' => $user_id,
                'email' => $email,
                'fullName' => $fullName,
                'role' => $role
            ];
            setNotification("¡Bienvenido al Atelier Club, {$fullName}!");
            header("Location: profile.php");
            exit;
        }
    }
    header("Location: profile.php?tab=register");
    exit;
}

// --- PROCESAR EDICIÓN DEL NOMBRE ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_profile') {
    $newName = trim($_POST['fullName']);
    if (!empty($newName)) {
        if ($pdo) {
            try {
                $stmt = $pdo->prepare("UPDATE users SET fullName = ? WHERE id = ?");
                $stmt->execute([$newName, $currentUser['id']]);
                $_SESSION['current_user']['fullName'] = $newName;
                setNotification("Perfil actualizado.");
            } catch (PDOException $e) {
                $db_error = $e->getMessage();
            }
        }
        
        if (!$pdo || $db_error) {
            // Actualizar en simulación
            foreach ($_SESSION['mock_users'] as &$mu) {
                if ($mu['id'] === $currentUser['id']) {
                    $mu['fullName'] = $newName;
                    break;
                }
            }
            $_SESSION['current_user']['fullName'] = $newName;
            setNotification("Perfil actualizado (Modo Simulado).");
        }
    }
    header("Location: profile.php");
    exit;
}

// --- OBTENER HISTORIAL DE PEDIDOS Y FAVORITOS SI ESTÁ LOGUEADO ---
$orders = [];
$favorite_products = [];

if ($currentUser) {
    if ($pdo) {
        try {
            // 1. Obtener Pedidos con sus Items
            $stmt_orders = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
            $stmt_orders->execute([$currentUser['id']]);
            $orders = $stmt_orders->fetchAll();

            foreach ($orders as &$ord) {
                $stmt_items = $pdo->prepare("
                    SELECT oi.*, p.name as product_name, p.image as product_image, p.subtitle as product_subtitle
                    FROM order_items oi 
                    JOIN products p ON oi.product_id = p.id 
                    WHERE oi.order_id = ?
                ");
                $stmt_items->execute([$ord['id']]);
                $ord['items'] = $stmt_items->fetchAll();
            }

            // 2. Obtener Favoritos
            $stmt_favs = $pdo->prepare("
                SELECT p.* FROM favorites f 
                JOIN products p ON f.product_id = p.id 
                WHERE f.user_id = ?
            ");
            $stmt_favs->execute([$currentUser['id']]);
            $favorite_products = $stmt_favs->fetchAll();

        } catch (PDOException $e) {
            $db_error = $e->getMessage();
        }
    }

    // Fallback de Simulación en Memoria
    if (!$pdo || $db_error) {
        // Pedidos
        foreach ($_SESSION['mock_orders'] as $mo) {
            if ($mo['user_id'] === $currentUser['id']) {
                $orders[] = $mo;
            }
        }
        
        // Ordenar por fecha descendente
        usort($orders, function($a, $b) {
            return strcmp($b['created_at'], $a['created_at']);
        });

        // Favoritos
        $fav_ids = $_SESSION['guest_favorites']; // Para simulación simple usamos el global
        foreach ($_SESSION['mock_products'] as $mp) {
            if (in_array($mp['id'], $fav_ids)) {
                $favorite_products[] = $mp;
            }
        }
    }
}

include_once __DIR__ . '/header.php';
?>

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">

    <?php if (!$currentUser): ?>
        <!-- ============================================== -->
        <!-- MODO INVITADO: INICIAR SESIÓN O REGISTRARSE     -->
        <!-- ============================================== -->
        <div class="max-w-md mx-auto bg-black/35 border border-[#f2ca50]/10 p-8 shadow-2xl transition-all">
            
            <!-- Selector de Pestañas (Tabs) -->
            <div class="flex border-b border-white/5 mb-8">
                <a href="profile.php?tab=login" 
                   class="w-1/2 text-center pb-4 text-xs uppercase tracking-widest font-sans font-bold transition-all <?php echo $active_tab === 'login' ? 'text-gold border-b-2 border-gold font-bold' : 'text-gray-500 hover:text-white'; ?>">
                    Iniciar Sesión
                </a>
                <a href="profile.php?tab=register" 
                   class="w-1/2 text-center pb-4 text-xs uppercase tracking-widest font-sans font-bold transition-all <?php echo $active_tab === 'register' ? 'text-gold border-b-2 border-gold font-bold' : 'text-gray-500 hover:text-white'; ?>">
                    Crear Cuenta
                </a>
            </div>

            <?php if ($active_tab === 'login'): ?>
                <!-- FORMULARIO DE ACCESO -->
                <form method="POST" action="" class="flex flex-col gap-6">
                    <input type="hidden" name="action" value="login">
                    
                    <div class="text-center mb-2">
                        <h3 class="font-serif text-lg text-white uppercase tracking-wider">Atelier Club</h3>
                        <p class="text-[10px] text-gold uppercase tracking-widest mt-1 font-mono">Acceso Socios Premium</p>
                    </div>

                    <div class="flex flex-col gap-1.5 font-sans text-xs">
                        <label class="text-[10px] text-gray-500 uppercase tracking-widest font-bold">Correo Electrónico</label>
                        <input type="email" name="email" required placeholder="juliana@atelier.com"
                               class="bg-black/40 border border-[#f2ca50]/15 px-4 py-3 text-white focus:outline-none focus:border-gold rounded-none placeholder:text-gray-800">
                    </div>

                    <div class="flex flex-col gap-1.5 font-sans text-xs">
                        <label class="text-[10px] text-gray-500 uppercase tracking-widest font-bold">Contraseña</label>
                        <input type="password" name="password" required placeholder="••••••••"
                               class="bg-black/40 border border-[#f2ca50]/15 px-4 py-3 text-white focus:outline-none focus:border-gold rounded-none placeholder:text-gray-800">
                    </div>

                    <button type="submit" 
                            class="bg-gold text-black hover:bg-gold-light py-4 text-xs uppercase tracking-[0.2em] font-bold transition-all mt-4 rounded-none">
                        Entrar al Club
                    </button>

                    <div class="bg-[#1a1c1d] border border-white/5 p-4 mt-2">
                        <p class="text-[10px] text-gold uppercase tracking-widest font-bold mb-1 font-sans">Credenciales de Prueba:</p>
                        <p class="text-[11px] text-gray-400 font-sans">Socio VIP: <strong class="text-white font-mono">juliana@atelier.com</strong> / <strong class="text-white font-mono">user123</strong></p>
                        <p class="text-[11px] text-gray-400 font-sans">Admin: <strong class="text-white font-mono">admin@atelier.com</strong> / <strong class="text-white font-mono">admin123</strong></p>
                    </div>
                </form>

            <?php else: ?>
                <!-- FORMULARIO DE REGISTRO -->
                <form method="POST" action="" class="flex flex-col gap-5">
                    <input type="hidden" name="action" value="register">

                    <div class="text-center mb-2">
                        <h3 class="font-serif text-lg text-white uppercase tracking-wider">Unirse al Atelier</h3>
                        <p class="text-[10px] text-gold uppercase tracking-widest mt-1 font-mono">Registro de Cortesía</p>
                    </div>

                    <div class="flex flex-col gap-1.5 font-sans text-xs">
                        <label class="text-[10px] text-gray-500 uppercase tracking-widest font-bold">Nombre Completo</label>
                        <input type="text" name="fullName" required placeholder="Ej. Juliana Correa"
                               class="bg-black/40 border border-[#f2ca50]/15 px-4 py-3 text-white focus:outline-none focus:border-gold rounded-none placeholder:text-gray-800">
                    </div>

                    <div class="flex flex-col gap-1.5 font-sans text-xs">
                        <label class="text-[10px] text-gray-500 uppercase tracking-widest font-bold">Correo Electrónico</label>
                        <input type="email" name="email" required placeholder="Ej. juliana@atelier.com"
                               class="bg-black/40 border border-[#f2ca50]/15 px-4 py-3 text-white focus:outline-none focus:border-gold rounded-none placeholder:text-gray-800">
                    </div>

                    <div class="flex flex-col gap-1.5 font-sans text-xs">
                        <label class="text-[10px] text-gray-500 uppercase tracking-widest font-bold">Contraseña</label>
                        <input type="password" name="password" required placeholder="Cree una contraseña segura"
                               class="bg-black/40 border border-[#f2ca50]/15 px-4 py-3 text-white focus:outline-none focus:border-gold rounded-none placeholder:text-gray-800">
                    </div>

                    <div class="flex flex-col gap-1.5 font-sans text-xs">
                        <label class="text-[10px] text-gray-500 uppercase tracking-widest font-bold">Confirmar Contraseña</label>
                        <input type="password" name="confirm_password" required placeholder="Repita la contraseña"
                               class="bg-black/40 border border-[#f2ca50]/15 px-4 py-3 text-white focus:outline-none focus:border-gold rounded-none placeholder:text-gray-800">
                    </div>

                    <button type="submit" 
                            class="bg-gold text-black hover:bg-gold-light py-4 text-xs uppercase tracking-[0.2em] font-bold transition-all mt-4 rounded-none">
                        Registrarme
                    </button>
                </form>
            <?php endif; ?>

        </div>

    <?php else: ?>
        <!-- ============================================== -->
        <!-- MODO AUTENTICADO: PERFIL DEL SOCIO CLUB VIP    -->
        <!-- ============================================== -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12 items-start">
            
            <!-- Columna de Perfil / Sidebar (1/3) -->
            <div class="flex flex-col gap-8">
                
                <!-- Tarjeta de Detalles del Socio -->
                <div class="border border-[#f2ca50]/10 bg-black/45 p-6 flex flex-col gap-6 text-center md:text-left">
                    <div class="flex flex-col items-center">
                        <!-- Avatar de Lujo -->
                        <div class="w-20 h-20 rounded-full border border-[#f2ca50]/20 flex items-center justify-center bg-[#1e2020] mb-4 text-gold shadow-lg shadow-gold/10">
                            <i data-lucide="user" class="w-10 h-10"></i>
                        </div>
                        <h3 class="font-serif text-lg text-white uppercase tracking-wider font-semibold">
                            <?php echo htmlspecialchars($currentUser['fullName']); ?>
                        </h3>
                        <p class="text-xs text-gray-500 font-sans font-light mt-0.5"><?php echo htmlspecialchars($currentUser['email']); ?></p>
                        
                        <!-- Badge de Rol -->
                        <span class="bg-[#f2ca50]/10 text-gold text-[9px] font-sans font-bold tracking-[0.2em] uppercase px-3 py-1 border border-[#f2ca50]/25 rounded-full mt-4">
                            <?php echo $currentUser['role'] === 'admin' ? 'Administrador del Atelier' : 'Socio Atelier Club VIP'; ?>
                        </span>
                    </div>

                    <!-- Formulario de Actualizar Nombre -->
                    <form method="POST" action="" class="border-t border-white/5 pt-6 flex flex-col gap-4 text-left font-sans text-xs">
                        <input type="hidden" name="action" value="update_profile">
                        <div class="flex flex-col gap-1.5">
                            <label class="text-[10px] text-gray-500 uppercase tracking-widest font-bold">Modificar Nombre Completo</label>
                            <input type="text" name="fullName" required value="<?php echo htmlspecialchars($currentUser['fullName']); ?>"
                                   class="bg-black/40 border border-[#f2ca50]/15 px-4 py-2.5 text-white focus:outline-none focus:border-gold rounded-none">
                        </div>
                        <button type="submit" class="bg-[#181a1a] border border-[#f2ca50]/20 hover:bg-gold hover:text-black py-2 text-[10px] uppercase tracking-widest font-bold transition-all">
                            Guardar Cambios
                        </button>
                    </form>

                    <!-- Cerrar Sesión -->
                    <div class="border-t border-white/5 pt-4">
                        <a href="profile.php?action=logout" 
                           class="w-full bg-red-950/20 hover:bg-red-950/40 border border-red-900/30 text-red-400 text-center py-3 text-xs uppercase tracking-widest font-bold font-sans transition-all flex items-center justify-center gap-2">
                            <i data-lucide="log-out" class="w-4 h-4"></i> Cerrar Sesión
                        </a>
                    </div>
                </div>

            </div>

            <!-- Columna de Pedidos y Favoritos (2/3) -->
            <div class="lg:col-span-2 flex flex-col gap-12">
                
                <!-- Historial de Pedidos -->
                <div class="border border-[#f2ca50]/10 bg-black/20 p-6 sm:p-8 flex flex-col gap-6">
                    <h3 class="font-serif text-lg text-white uppercase tracking-wider border-b border-white/5 pb-4 flex items-center gap-2">
                        <i data-lucide="history" class="w-5 h-5 text-gold"></i> Historial de Pedidos
                    </h3>

                    <?php if (empty($orders)): ?>
                        <!-- Sin pedidos aún -->
                        <div class="text-center py-16 bg-black/10 border border-dashed border-[#f2ca50]/10">
                            <i data-lucide="package-open" class="w-10 h-10 text-gold/30 mx-auto mb-4"></i>
                            <p class="font-serif text-sm text-[#e6e2df] uppercase tracking-widest">Aún no tiene pedidos</p>
                            <p class="text-[11px] text-[#99907c] font-sans mt-1">Todas las compras que realice en el Atelier Club aparecerán registradas aquí.</p>
                            <a href="catalog.php" class="inline-block mt-4 text-xs text-gold underline tracking-widest uppercase font-sans font-bold hover:text-white">Explorar Cosméticos</a>
                        </div>
                    <?php else: ?>
                        <div class="flex flex-col gap-8 divide-y divide-white/5">
                            <?php foreach ($orders as $order_idx => $ord): ?>
                                <div class="flex flex-col gap-5 pt-8 first:pt-0">
                                    <!-- Cabecera del Pedido -->
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-black/40 p-4 border border-white/5">
                                        <div>
                                            <span class="text-[10px] text-gray-500 uppercase tracking-widest font-sans">Pedido ID</span>
                                            <span class="font-serif text-sm text-gold font-bold block"><?php echo htmlspecialchars($ord['id']); ?></span>
                                        </div>
                                        <div>
                                            <span class="text-[10px] text-gray-500 uppercase tracking-widest font-sans">Fecha de Adquisición</span>
                                            <span class="text-xs text-[#e6e2df] font-sans font-medium block"><?php echo htmlspecialchars(date('d/m/Y H:i', strtotime($ord['created_at']))); ?></span>
                                        </div>
                                        <div>
                                            <span class="text-[10px] text-gray-500 uppercase tracking-widest font-sans">Estado de Envíos</span>
                                            <span class="block mt-0.5">
                                                <?php if ($ord['status'] === 'enviado'): ?>
                                                    <span class="bg-emerald-500/10 text-emerald-400 text-[9px] font-sans font-bold tracking-widest uppercase px-2.5 py-1 border border-emerald-500/20 rounded-full">ENVIADO</span>
                                                <?php elseif ($ord['status'] === 'aceptado'): ?>
                                                    <span class="bg-blue-500/10 text-blue-400 text-[9px] font-sans font-bold tracking-widest uppercase px-2.5 py-1 border border-blue-500/20 rounded-full">ACEPTADO</span>
                                                <?php else: ?>
                                                    <span class="bg-amber-500/10 text-amber-400 text-[9px] font-sans font-bold tracking-widest uppercase px-2.5 py-1 border border-amber-500/20 rounded-full">PENDIENTE</span>
                                                <?php endif; ?>
                                            </span>
                                        </div>
                                        <div class="text-right">
                                            <span class="text-[10px] text-gray-500 uppercase tracking-widest font-sans">Total Cobrado</span>
                                            <span class="font-serif text-sm text-[#e6e2df] font-bold block"><?php echo formatPrice($ord['total']); ?></span>
                                        </div>
                                    </div>

                                    <!-- Tracking Courier si está enviado -->
                                    <?php if ($ord['status'] === 'enviado' && !empty($ord['courier'])): ?>
                                        <div class="bg-emerald-950/10 border border-emerald-500/15 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 font-sans text-xs">
                                            <div class="flex items-center gap-2.5">
                                                <i data-lucide="truck" class="w-5 h-5 text-emerald-500"></i>
                                                <div>
                                                    <p class="font-bold text-emerald-400 uppercase tracking-wider text-[10px]">Información de Seguimiento Premium</p>
                                                    <p class="text-gray-400 mt-0.5">Enviado por: <strong class="text-[#e6e2df]"><?php echo htmlspecialchars($ord['courier']); ?></strong></p>
                                                </div>
                                            </div>
                                            <div class="text-right">
                                                <p class="text-gray-500 uppercase tracking-widest text-[9px]">Código de Rastreo</p>
                                                <p class="font-mono text-xs text-[#e6e2df] font-bold"><?php echo htmlspecialchars($ord['trackingNumber']); ?></p>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    <!-- Artículos del Pedido -->
                                    <div class="flex flex-col gap-4">
                                        <?php if (isset($ord['items']) && !empty($ord['items'])): ?>
                                            <?php foreach ($ord['items'] as $item): ?>
                                                <div class="flex items-center gap-4 justify-between text-xs border-b border-white/5 pb-4 last:border-0 last:pb-0">
                                                    <div class="flex gap-4 items-center">
                                                        <!-- Miniatura -->
                                                        <div class="w-12 h-12 bg-black border border-white/10 shrink-0 overflow-hidden">
                                                            <img src="<?php echo htmlspecialchars($item['product_image']); ?>" alt="Mini" class="w-full h-full object-cover">
                                                        </div>
                                                        <!-- Info -->
                                                        <div>
                                                            <h4 class="font-serif text-xs text-white uppercase tracking-wider font-semibold"><?php echo htmlspecialchars($item['product_name']); ?></h4>
                                                            <p class="text-[10px] text-gray-500 font-sans mt-0.5"><?php echo htmlspecialchars($item['product_subtitle']); ?></p>
                                                            
                                                            <?php if (!empty($item['shade_name'])): ?>
                                                                <div class="flex items-center gap-1 mt-1">
                                                                    <span class="w-2.5 h-2.5 rounded-full border border-white/10" style="background-color: <?php echo $item['shade_color']; ?>;"></span>
                                                                    <span class="text-[9px] text-gray-400 uppercase font-sans tracking-widest"><?php echo htmlspecialchars($item['shade_name']); ?></span>
                                                                </div>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                    <div class="text-right">
                                                        <span class="font-serif text-[#e6e2df] font-bold block"><?php echo formatPrice($item['price'] * $item['quantity']); ?></span>
                                                        <span class="text-[10px] text-gray-500 font-mono block"><?php echo $item['quantity']; ?> ud • <?php echo formatPrice($item['price']); ?></span>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Favoritos Guardados -->
                <div class="border border-[#f2ca50]/10 bg-black/20 p-6 sm:p-8 flex flex-col gap-6">
                    <h3 class="font-serif text-lg text-white uppercase tracking-wider border-b border-white/5 pb-4 flex items-center gap-2">
                        <i data-lucide="heart" class="w-5 h-5 text-gold"></i> Mis Favoritos Guardados
                    </h3>

                    <?php if (empty($favorite_products)): ?>
                        <div class="text-center py-12">
                            <i data-lucide="heart-off" class="w-10 h-10 text-gold/30 mx-auto mb-4 animate-pulse"></i>
                            <p class="font-sans text-xs text-[#99907c] uppercase tracking-widest">No tiene productos guardados aún.</p>
                        </div>
                    <?php else: ?>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <?php foreach ($favorite_products as $fav): ?>
                                <div class="bg-black/30 border border-[#f2ca50]/10 p-4 flex gap-4 items-center justify-between group hover:border-[#f2ca50]/30 transition-all">
                                    <div class="flex gap-4 items-center">
                                        <!-- Miniatura -->
                                        <a href="product.php?id=<?php echo urlencode($fav['id']); ?>" class="w-16 h-16 bg-black border border-white/10 overflow-hidden block shrink-0">
                                            <img src="<?php echo htmlspecialchars($fav['image']); ?>" alt="Fav" class="w-full h-full object-cover">
                                        </a>
                                        <!-- Info -->
                                        <div class="text-xs">
                                            <h4 class="font-serif text-xs text-white uppercase tracking-wider font-semibold block line-clamp-1">
                                                <a href="product.php?id=<?php echo urlencode($fav['id']); ?>" class="hover:text-gold transition-colors">
                                                    <?php echo htmlspecialchars($fav['name']); ?>
                                                </a>
                                            </h4>
                                            <span class="font-serif text-gold block mt-1"><?php echo formatPrice($fav['price']); ?></span>
                                        </div>
                                    </div>
                                    <a href="product.php?id=<?php echo urlencode($fav['id']); ?>" class="text-[#c9c6c5] hover:text-gold p-2 transition-colors">
                                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    <?php endif; ?>

</main>

<?php
include_once __DIR__ . '/footer.php';
?>
