<?php
/**
 * Footer Global para Luminaura (PHP Version)
 */
?>
    <!-- Banner de Compromiso y Artesanía de la Marca -->
    <section class="border-t border-[#f2ca50]/10 bg-black/40 py-16 px-4">
        <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-10 text-center md:text-left">
            <div class="flex flex-col items-center md:items-start gap-4">
                <i data-lucide="award" class="w-8 h-8 text-gold"></i>
                <h4 class="font-serif text-[#e6e2df] uppercase tracking-wider text-sm font-semibold">Artesanía de Alta Gama</h4>
                <p class="font-sans text-xs text-[#99907c] leading-relaxed">Cada fórmula es terminada a mano en nuestros ateliers asociados en Milán y París, mezclando metales preciosos como oro de 24K y extractos botánicos de primer prensado.</p>
            </div>
            <div class="flex flex-col items-center md:items-start gap-4">
                <i data-lucide="sparkles" class="w-8 h-8 text-gold"></i>
                <h4 class="font-serif text-[#e6e2df] uppercase tracking-wider text-sm font-semibold">Garantía Luminaura</h4>
                <p class="font-sans text-xs text-[#99907c] leading-relaxed">Ofrecemos devoluciones de cortesía dentro de los 30 días si el tono seleccionado no se funde perfectamente con su tono de piel o no cumple con sus expectativas absolutas.</p>
            </div>
            <div class="flex flex-col items-center md:items-start gap-4">
                <i data-lucide="shopping-bag" class="w-8 h-8 text-gold"></i>
                <h4 class="font-serif text-[#e6e2df] uppercase tracking-wider text-sm font-semibold">Socio Atelier Club</h4>
                <p class="font-sans text-xs text-[#99907c] leading-relaxed">Únase a nuestro exclusivo club de fidelización para recibir invitaciones prioritarias a lanzamientos de edición limitada, consultas virtuales y obsequios de alta gama.</p>
            </div>
        </div>
    </section>

    <!-- Footer Editorial Principal -->
    <footer class="bg-[#0b0c0c] border-t border-[#f2ca50]/10 pt-16 pb-8 px-4">
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-16">
                <!-- Columna 1: Brand & Newsletter -->
                <div class="md:col-span-2 flex flex-col gap-6">
                    <div class="flex flex-col">
                        <span class="font-serif text-xl uppercase tracking-[0.3em] text-[#e6e2df]">Luminaura</span>
                        <span class="text-[8px] uppercase tracking-[0.5em] text-[#99907c] mt-0.5">haute cosmétique</span>
                    </div>
                    <p class="font-sans text-xs text-[#99907c] max-w-sm leading-relaxed">Subscríbase al boletín del Atelier para recibir noticias exclusivas sobre fórmulas experimentales, eventos privados y preventas del club gold.</p>
                    <form action="#" method="POST" onsubmit="event.preventDefault(); alert('¡Gracias por subscribirse al Atelier de Luminaura!')" class="flex gap-2 max-w-sm">
                        <input type="email" placeholder="Su correo electrónico..." required
                               class="bg-black border border-[#f2ca50]/15 text-xs text-white px-4 py-3 focus:outline-none focus:border-gold w-full rounded-none">
                        <button type="submit" class="bg-gold text-black hover:bg-gold-light text-xs font-sans font-bold uppercase tracking-widest px-6 py-3 transition-colors shrink-0 rounded-none">
                            Unirse
                        </button>
                    </form>
                </div>

                <!-- Columna 2: Colecciones -->
                <div class="flex flex-col gap-4">
                    <h5 class="font-serif text-xs uppercase tracking-widest text-[#e6e2df] font-semibold">Colecciones</h5>
                    <div class="flex flex-col gap-2.5 text-xs text-[#99907c]">
                        <a href="catalog.php?category=labios" class="hover:text-gold transition-colors">Labios Elegantes</a>
                        <a href="catalog.php?category=ojos" class="hover:text-gold transition-colors">Mirada Celestial</a>
                        <a href="catalog.php?category=rostro" class="hover:text-gold transition-colors">Piel de Seda</a>
                        <a href="catalog.php?category=brochas" class="hover:text-gold transition-colors">Brochas Profesionales</a>
                    </div>
                </div>

                <!-- Columna 3: Atelier Info -->
                <div class="flex flex-col gap-4">
                    <h5 class="font-serif text-xs uppercase tracking-widest text-[#e6e2df] font-semibold">Soporte & Privacidad</h5>
                    <div class="flex flex-col gap-2.5 text-xs text-[#99907c]">
                        <a href="#" onclick="alert('Atención al Cliente Privada: support@luminaura.atelier')" class="hover:text-gold transition-colors">Contacto Privado</a>
                        <a href="#" onclick="alert('Envíos prioritarios de cortesía en 24h/48h')" class="hover:text-gold transition-colors">Envíos & Devoluciones</a>
                        <a href="#" onclick="alert('Términos y condiciones del Atelier Club')" class="hover:text-gold transition-colors">Términos de Uso</a>
                        <a href="#" onclick="alert('Política de privacidad y cookies')" class="hover:text-gold transition-colors">Tratamiento de Datos</a>
                    </div>
                </div>
            </div>

            <!-- Footer Bottom -->
            <div class="flex flex-col sm:flex-row items-center justify-between pt-8 border-t border-[#f2ca50]/5 text-center sm:text-left">
                <p class="text-[10px] text-[#99907c] uppercase tracking-widest mb-4 sm:mb-0">
                    &copy; <?php echo date('Y'); ?> Luminaura Cosmetics. Todos los derechos reservados • Creado con PHP y MySQL.
                </p>
                <div class="flex gap-6 text-[10px] text-[#99907c] uppercase tracking-widest font-sans">
                    <span>Paris</span>
                    <span>•</span>
                    <span>Milano</span>
                    <span>•</span>
                    <span>Barcelona</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Lucide Icons Library Injection & Initialize -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        // Inicializar iconos de Lucide
        lucide.createIcons();

        // Control de Menú Móvil
        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            if (menu.classList.contains('hidden')) {
                menu.classList.remove('hidden');
                document.body.style.overflow = 'hidden'; // Evitar scroll
            } else {
                menu.classList.add('hidden');
                document.body.style.overflow = ''; // Restaurar scroll
            }
        }

        // Control de Barra de Búsqueda Móvil
        function toggleMobileSearch() {
            const searchBar = document.getElementById('mobile-search-bar');
            searchBar.classList.toggle('hidden');
        }
    </script>
</body>
</html>
