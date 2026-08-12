-- Base de Datos para Luminaura - Atelier Digital de Cosmética de Lujo
-- Diseñado para PHP y MySQL (PDO)

CREATE DATABASE IF NOT EXISTS `luminaura` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `luminaura`;

-- 1. Tabla de Usuarios
CREATE TABLE IF NOT EXISTS `users` (
  `id` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL, -- Almacena contraseñas (ej. hashes o simples para pruebas locales)
  `fullName` varchar(100) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'standard', -- 'standard' o 'admin'
  `isActive` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

-- Semilla de Usuarios (contraseñas en texto plano para desarrollo local, o admin123 y user123)
INSERT INTO `users` (`id`, `email`, `password`, `fullName`, `role`, `isActive`) VALUES
('user-admin', 'admin@atelier.com', '$2y$10$mALGb2GckUwKLkgTsn4xfeuB3/3yqXh99zAz3K3vJsvu5uCPz7iea', 'Administrador Luminaura', 'admin', 1), -- Hash para 'admin123'
('user-standard', 'juliana@atelier.com', '$2y$10$Q8oJ3eKUHS5VgZ4mG8JpD.g5mEAk6E3bcXqXVdvCDv/wZEW4ekFZW', 'Juliana Correa', 'standard', 1); -- Hash para 'user123'

-- Nota: Para pruebas locales fáciles de depurar, el código PHP soportará tanto la verificación de hash como texto plano (admin123 / user123).

-- 2. Tabla de Productos
CREATE TABLE IF NOT EXISTS `products` (
  `id` varchar(50) NOT NULL,
  `name` varchar(100) NOT NULL,
  `category` varchar(50) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` text NOT NULL,
  `subtitle` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `ingredients` text NOT NULL,
  `application` text NOT NULL,
  `craftsmanshipImg` text NOT NULL,
  `craftsmanshipDesc` text NOT NULL,
  `isLimitedEdition` tinyint(1) NOT NULL DEFAULT 0,
  `isTopRated` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB;

-- 3. Tabla de Tonos (Shades)
CREATE TABLE IF NOT EXISTS `shades` (
  `id` int NOT NULL AUTO_INCREMENT,
  `product_id` varchar(50) NOT NULL,
  `name` varchar(100) NOT NULL,
  `color` varchar(20) NOT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Semilla de Productos
INSERT INTO `products` (`id`, `name`, `category`, `price`, `image`, `subtitle`, `description`, `ingredients`, `application`, `craftsmanshipImg`, `craftsmanshipDesc`, `isLimitedEdition`, `isTopRated`) VALUES
('velvet-gold', 'Velvet Gold Lipstick', 'labios', 25.00, 'https://lh3.googleusercontent.com/aida-public/AB6AXuCAhDsHn4SQ_XHGFcZrh87mPRxecZNggy_OPGnw08O9wNaQrQfZcmdwW9BuWe2XkHoZjBrl4eiqsz1c3b6TKOeVRD0WTAvrM2OZnqS8csVBe7fG4FLMEziYZxDGzdvVd8BWLIf3PoXZ07JZj3j5Be7gjQINEn-Lu9ALI_RmpH4PBSvSMjx77NQpC3GDs4aGBVJ2TKhJ_pspMVi-ynFNkM9gf-QDvwIY7q7tzSrRkPcIv630A0u4oKEC', 'Signature Collection', 'Experience the ultimate expression of luxury. Our Velvet Gold Lipstick combines hyper-pigmented color with a weightless, creamy matte finish. Infused with 24K gold particles for a subtle celestial shimmer that catches the light with every movement.', 'Octyldodecanol, Polybutene, Phenyl Propyldimethylsiloxysilicate, 24K Gold Particles, Microcrystalline Wax, Synthetic Beeswax, Pure Carmine Pigments, Shea Butter, Macadamia Seed Oil, Vitamin E, Fragrance.', 'Apply directly from the bullet to the lips, starting from the center and working outwards. For a more defined look, pair with our Precision Lip Pencil. Re-apply as desired for a more intense satin-matte finish.', 'https://lh3.googleusercontent.com/aida-public/AB6AXuCtNUO0pCvbxNnuizAOOnbzT5pb-WIu-l4pM82RcBVcxs6I5jjr_DP0o_a2i5uxQZ0O8DN7zCHnl99kgf3eWfN5Ja_yCOvx5Nmil6qINtRghm1PwdkKIHAWr_KkaIHvVyrLr59bLJ_daO5HV8o6yXAZYcaAu2raLSbDh3KVhTMwJ__BRwfaaohgSo-AKYkkMmcPu_Z2473fN00-StqEvptiqQIZTD_a8ABJJskmUbWDngLkOd6-rYtH', 'Each Velvet Gold Lipstick is hand-finished in our Milanese atelier. The formula features a patented blend of micro-oils and pure pigments, ensuring 12-hour wear without compromising on hydration.', 1, 0),

('aura-palette', 'Paleta "Aura Gold"', 'ojos', 82.00, 'https://lh3.googleusercontent.com/aida-public/AB6AXuDk167_Zfvd6AF7UIblSVLRDpsnXM9c13Vuxrb1Sq-DAaCQrBD5ww5Eyq17sBb9xGU1YkfPzKH-mDsEEKtawm2gPKV2u6vGq-Q4IBjpxtBnozpmmqSnC3mKSG_3t2FCznLhnN1vuKBxcxYP1zNTESInsk35ORZ_Vve3N32GW0XhC1tAerMlCDCzU-hmZtBGXEXLLlacVChzpZouwAImXFDMX120verXEox6GGukcj__QeqK46HFl-jP', 'Edición Limitada', 'An eyeshadow palette with nine shimmering shades ranging from deep bronze to sparkling champagne gold. Sits on a dark marble surface with dramatic shadows and elegant lighting that highlights the texture of the pressed powders.', 'Mica, Talc, Silica, Dimethicone, Magnesium Stearate, Caprylic/Capric Triglyceride, Jojoba Seed Oil, 24K Gold Dust, Phenoxyethanol, Ethylhexylglycerin. May contain: Titanium Dioxide, Iron Oxides.', 'Use a flat blending brush to pack shimmering shades onto the lid. Blend deeper matte colors into the crease with a fluffy tapered brush for seamless transition and dramatic contour.', 'https://lh3.googleusercontent.com/aida-public/AB6AXuDk167_Zfvd6AF7UIblSVLRDpsnXM9c13Vuxrb1Sq-DAaCQrBD5ww5Eyq17sBb9xGU1YkfPzKH-mDsEEKtawm2gPKV2u6vGq-Q4IBjpxtBnozpmmqSnC3mKSG_3t2FCznLhnN1vuKBxcxYP1zNTESInsk35ORZ_Vve3N32GW0XhC1tAerMlCDCzU-hmZtBGXEXLLlacVChzpZouwAImXFDMX120verXEox6GGukcj__QeqK46HFl-jP', 'Crafted with premium high-density binders and cold-pressed luxury oils, our eyeshadow shadows offer immediate payoff with zero fallout and deep, multidimensional light refraction.', 1, 0),

('rouge-elixir', 'Rouge Élixir', 'labios', 54.00, 'https://lh3.googleusercontent.com/aida-public/AB6AXuDUbTuCIH6ArnYpiK8Sw-khv0o7cxfiwSjQfjyEPaw_-gf7IWPL1fSOiqutUZ2wBJoscP1UJS7c5o8ghE2IHPGqncCatHiylOtH3hGOSodBSYzcXa-_R_Ex_Aqkt5_BcbVkNGcqO7V-TbOluhBGeMsFiKkaFkmhbrgsWFyxEDf_z2ZlCpET897GiSzWLCYqEv57dfmibGAKHmbn62d3Dz3QNNuyJ_G8-T0Tj5HREPBrQud7QWmzb3gd', 'Deep Lip Pigment', 'Pigmento puro, hidratación absoluta. A luxurious dark lipstick case with gold trim, standing upright on a reflective black surface with a single spotlight highlighting the gold details.', 'Rich Plant-Based Oils, Hydrating Spheres, Concentrated Pure Pigments, Jojoba Esters, Castor Seed Oil, Candelilla Wax, Rose Centifolia Flower Extract, Vitamin E.', 'Apply Rouge Élixir to clean lips. Outline lips first with lip liner, then fill in with Rouge Élixir for a plump, incredibly hydrated satin-bold finish.', 'https://lh3.googleusercontent.com/aida-public/AB6AXuDUbTuCIH6ArnYpiK8Sw-khv0o7cxfiwSjQfjyEPaw_-gf7IWPL1fSOiqutUZ2wBJoscP1UJS7c5o8ghE2IHPGqncCatHiylOtH3hGOSodBSYzcXa-_R_Ex_Aqkt5_BcbVkNGcqO7V-TbOluhBGeMsFiKkaFkmhbrgsWFyxEDf_z2ZlCpET897GiSzWLCYqEv57dfmibGAKHmbn62d3Dz3QNNuyJ_G8-T0Tj5HREPBrQud7QWmzb3gd', 'Featuring micro-encapsulated hyaluronic acid that expands upon contact with lip moisture, providing continuous hydration and a plump appearance for over 8 hours.', 0, 0),

('lumiere-oil', 'Lumiere Oil', 'rostro', 82.00, 'https://lh3.googleusercontent.com/aida-public/AB6AXuAVpHAGlFKG77Faf2vnkhHuG9ZWTT3hT4eokk0T1tSW-nOQijdnyywcGn5I6LKef11Xbql_FkquUkgwgl4JakLg4_Gz2rHDWhwt0_4WPAOHztMrhcf-MycNrmToGXyL6FrkIe3fj2SUFYitq1kNU1F5ggi5n81E9lRTqwwkTvDUHXIedjWGJV3SAOGdt3hVrUWTREpT-zgiOr_JmucwdfMGLOf7ir3qlfQ6Zsm6ITTFdAARKJvCCqfQ', 'El secreto de un acabado impecable', 'A clear glass bottle of golden facial oil with gold flakes suspended inside. Designed for deeply nourishing hydration, cellular restoration, and a glass-skin finish.', 'Squalane, Caprylic/Capric Triglyceride, Jojoba Seed Oil, Argan Oil, Rosehip Fruit Oil, Gold 24K Flakes, Tocopherol, Bisabolol, Sunflower Seed Oil, Jasmine Absolute.', 'Warm 2-3 drops of Lumiere Oil between your palms. Gently press into cleansed face and neck morning and night. Can be used as a makeup primer for a luminous, hydrated base.', 'https://lh3.googleusercontent.com/aida-public/AB6AXuAVpHAGlFKG77Faf2vnkhHuG9ZWTT3hT4eokk0T1tSW-nOQijdnyywcGn5I6LKef11Xbql_FkquUkgwgl4JakLg4_Gz2rHDWhwt0_4WPAOHztMrhcf-MycNrmToGXyL6FrkIe3fj2SUFYitq1kNU1F5ggi5n81E9lRTqwwkTvDUHXIedjWGJV3SAOGdt3hVrUWTREpT-zgiOr_JmucwdfMGLOf7ir3qlfQ6Zsm6ITTFdAARKJvCCqfQ', 'Using pure 24K gold flakes, which act as a natural electrical conductor to stimulate facial microcirculation and enhance the dermal absorption of our cold-pressed organic botanicals.', 0, 0),

('glow-veil', 'Glow Veil Compact', 'rostro', 62.00, 'https://lh3.googleusercontent.com/aida-public/AB6AXuDtPcCVLATylDzZG1HLrjhSwZIusgmoND_2QAe-CCF9jPZ_SXcpMe7UkpHLTw5w6-ZCoxZQTlrZzWbrdpxABVZg_rTSaubBay0Jg17Uh5JH-CFwBjpCvBejNDbjpCaoHw6rII4NzZAxSsQ9arlmSMsrSkYrYu7FyvywYliLYUMIBmPaK355y9XNGyw3kB15p-9OryY-KC9MYjVI1PiRKK6ivEFo9syGCT_D1Cp-uijez5RvsfgtuBsP', 'Highlighter Universal', 'A gold and black compact powder case, open to reveal a finely milled highlighter powder with a sunburst pattern. Minimalist luxury aesthetic. Delivers an ethereal, candlelit skin-finish.', 'Mica, Synthetic Fluorphlogopite, Dimethicone, Alumina, Silica, Glycerin, Caprylyl Glycol, Pentylene Glycol, Sodium Dehydroacetate, Precious Pearl Powder.', 'Sweep over high points of the face—cheekbones, brow bones, down the bridge of the nose, and cupid\'s bow—using a fan or fluffy highlighting brush.', 'https://lh3.googleusercontent.com/aida-public/AB6AXuDtPcCVLATylDzZG1HLrjhSwZIusgmoND_2QAe-CCF9jPZ_SXcpMe7UkpHLTw5w6-ZCoxZQTlrZzWbrdpxABVZg_rTSaubBay0Jg17Uh5JH-CFwBjpCvBejNDbjpCaoHw6rII4NzZAxSsQ9arlmSMsrSkYrYu7FyvywYliLYUMIBmPaK355y9XNGyw3kB15p-9OryY-KC9MYjVI1PiRKK6ivEFo9syGCT_D1Cp-uijez5RvsfgtuBsP', 'Engineered using specialized spherical micro-pearls that reflect light in a continuous, soft-focus sheets of luminosity, avoiding the harsh glittery look of standard highlighters.', 0, 1),

('master-set', 'The Master Set', 'brochas', 110.00, 'https://lh3.googleusercontent.com/aida-public/AB6AXuAwJ4cArCg22GQIjLP1P_xAiLJ90wnLkpnifqad7rdqjebuFN-1h1QmdX3Jvden90xL3pPsicM1vLRugwS2ZDDjgG5HzR9v6CObY8f0o9HKNhQJ7V52JCYS-1bFTsN5oSoXwy2eSorXEm4M8wcCv6Nuv4OzLnXmWACNobkrXfwxXcWA4PG54SOp5U43OGLXpgIS2IgQfHwpe-3-CC4bTK2IOS-M2gnDL-3hKlSaV8N2tIe4OqVNwQyb', '4 Professional Brushes', 'A set of four high-quality makeup brushes with black handles and gold ferrules, standing in a marble holder. Soft focus background, premium beauty aesthetic.', 'Hypoallergenic Synthetic Dermofiber Bristles, Anodized Golden Aluminium Ferrules, FSC-Certified Matte Black Wooden Handles.', 'Includes: 1 Foundation Buffing Brush, 1 Precision Cheek & Contour Brush, 1 All-Over Powder Brush, and 1 Tapered Eye Blending Brush. Clean weekly with mild brush cleanser.', 'https://lh3.googleusercontent.com/aida-public/AB6AXuAwJ4cArCg22GQIjLP1P_xAiLJ90wnLkpnifqad7rdqjebuFN-1h1QmdX3Jvden90xL3pPsicM1vLRugwS2ZDDjgG5HzR9v6CObY8f0o9HKNhQJ7V52JCYS-1bFTsN5oSoXwy2eSorXEm4M8wcCv6Nuv4OzLnXmWACNobkrXfwxXcWA4PG54SOp5U43OGLXpgIS2IgQfHwpe-3-CC4bTK2IOS-M2gnDL-3hKlSaV8N2tIe4OqVNwQyb', 'Our custom synthetic Dermofiber mimic the natural cuticle texture of squirrel hair, picking up and dispensing exactly the right amount of product for airbrushed results.', 0, 0),

('skin-silk', 'Skin Silk Base', 'rostro', 75.00, 'https://lh3.googleusercontent.com/aida-public/AB6AXuC-t--Ez_EBWq8xSGbzSm4PaOTrShkb3sMoaqTyHkOdZQFArYcU9cCQBGSvOroyIQYDKioyElXESwOpUxz_VT53vvo-f5vH0hI3KdPcS39ix0Ln2891ubkKIkq0DO0RRvnabbUP1HfIJM3WxZLFDyuGF5o8HpLdjq4YJYmXBsizXvmyQmB81K4UHvXVQJStbVlX8LUftyPqh07toxF7G2BN2Zf9CUYgSqo00W70_7CJ7S66tza5TTFx', 'Long-wear Foundation', 'A sleek black glass foundation bottle with a gold pump top, reflecting soft warm light. Cinematic lighting. Medium, buildable cover with a weightless, skin-like breathable barrier.', 'Water, Cyclopentasiloxane, Ethylhexyl Methoxycinnamate, Dimethicone, Glycerin, Silica, Cetyl PEG/PPG-10/1 Dimethicone, Niacinamide, Sodium Hyaluronate, Centella Asiatica Extract.', 'Dispense 1-2 pumps onto the back of your hand. Dot onto forehead, cheeks, nose, and chin. Blend outwards using a beauty sponge or a dense foundation brush.', 'https://lh3.googleusercontent.com/aida-public/AB6AXuC-t--Ez_EBWq8xSGbzSm4PaOTrShkb3sMoaqTyHkOdZQFArYcU9cCQBGSvOroyIQYDKioyElXESwOpUxz_VT53vvo-f5vH0hI3KdPcS39ix0Ln2891ubkKIkq0DO0RRvnabbUP1HfIJM3WxZLFDyuGF5o8HpLdjq4YJYmXBsizXvmyQmB81K4UHvXVQJStbVlX8LUftyPqh07toxF7G2BN2Zf9CUYgSqo00W70_7CJ7S66tza5TTFx', 'Using our bio-mesh formula, Skin Silk sits like a flexible microscopic grid over the skin, allowing sweat and oils to vent without disrupting the setting layer.', 0, 0),

('petal-stain', 'Petal Stain Cream', 'rostro', 48.00, 'https://lh3.googleusercontent.com/aida-public/AB6AXuC-HiwopXqfLd9xTMdyZ82AqxIXUwff25279nkK4tbPBdwlDHRG_2ml-Fwe_bYIACHoNBRn3ZQAUAOQp9SYLU807rHYc0yPAKHEz5e6UdHw-OkQNToc3xIwIBfR_sNChEHYStQkdY5s3pte1SjIULaMz6mljNrQp6PHvnGpNzQGxF7WOGRhwvmGtufhhzwjGDtAzoQ6lxNWxZMchvt_et-4ZcKuKUwbDfwGN7XnIogtxt2Z3pu7P-Xa', 'Petal Stain Cream', 'rostro', 48.00, 'https://lh3.googleusercontent.com/aida-public/AB6AXuC-HiwopXqfLd9xTMdyZ82AqxIXUwff25279nkK4tbPBdwlDHRG_2ml-Fwe_bYIACHoNBRn3ZQAUAOQp9SYLU807rHYc0yPAKHEz5e6UdHw-OkQNToc3xIwIBfR_sNChEHYStQkdY5s3pte1SjIULaMz6mljNrQp6PHvnGpNzQGxF7WOGRhwvmGtufhhzwjGDtAzoQ6lxNWxZMchvt_et-4ZcKuKUwbDfwGN7XnIogtxt2Z3pu7P-Xa', 'Hydrating Blush', 'Macro shot of a high-end cream blush in a gold circular tin, showing a rich berry-pink texture. Melts beautifully on contact with skin heat for an organic, radiant flush.', 'Squalane, Castor Seed Oil, Silica, Candelilla Wax, Carnauba Wax, Shea Butter, Rose Extract, Cranberry Seed Oil, Vitamin E, Iron Oxides.', 'Dab a small amount onto the apples of the cheeks with fingers or a brush. Pat gently and blend upwards and outwards toward the hairline for a natural lifting effect.', 'https://lh3.googleusercontent.com/aida-public/AB6AXuC-HiwopXqfLd9xTMdyZ82AqxIXUwff25279nkK4tbPBdwlDHRG_2ml-Fwe_bYIACHoNBRn3ZQAUAOQp9SYLU807rHYc0yPAKHEz5e6UdHw-OkQNToc3xIwIBfR_sNChEHYStQkdY5s3pte1SjIULaMz6mljNrQp6PHvnGpNzQGxF7WOGRhwvmGtufhhzwjGDtAzoQ6lxNWxZMchvt_et-4ZcKuKUwbDfwGN7XnIogtxt2Z3pu7P-Xa', 'Formulated with organic Damask rose concentrate and skin-repairing squalane to nourish cheek cells while granting a natural, radiant visual bloom.', 0, 0),

('velvet-crimson', 'Velvet Crimson', 'labios', 45.00, 'https://lh3.googleusercontent.com/aida-public/AB6AXuDijbe00oX0s7v4e5r6e6oGEsSryGvLPlvu1HTgWQDEMYtO8Vrg29ORiZRHsLzneEriOxDX7s3Yw3OldBDAXCE4_kLy4rjTibjY8I4G9saw0quwf5zrxC30GQY-OLVqxXlR6uYq1ErC30YRXbwRkTQXQftT7kBwLjSIKJJgo_PmbpJwZ8DokywxwbPi8fpq_EDJoLTIHF90WPOZfa4EIFkoJPeUTZ-T7ergdNhj1Fn1b1B3XJJu1rTT', 'Classic Velvet Bullet', 'A high-end, luxury lipstick in a sleek, obsidian-black case with intricate gold filigree engravings. The lipstick bullet is a deep, velvety crimson red.', 'Beeswax, Carnauba Wax, Castor Oil, Macadamia Seed Oil, Pure Crimson Pigments, 24K Liquid Gold Powder, Fragrance.', 'Swipe across top and bottom lips. Accentuate outer lines first for a sharp, high-fashion display, then fill in for a majestic deep velvet crimson appearance.', 'https://lh3.googleusercontent.com/aida-public/AB6AXuDijbe00oX0s7v4e5r6e6oGEsSryGvLPlvu1HTgWQDEMYtO8Vrg29ORiZRHsLzneEriOxDX7s3Yw3OldBDAXCE4_kLy4rjTibjY8I4G9saw0quwf5zrxC30GQY-OLVqxXlR6uYq1ErC30YRXbwRkTQXQftT7kBwLjSIKJJgo_PmbpJwZ8DokywxwbPi8fpq_EDJoLTIHF90WPOZfa4EIFkoJPeUTZ-T7ergdNhj1Fn1b1B3XJJu1rTT', 'Features hand-etched filigree casings designed in Paris. Each bullet is molded at exact optimal cool-temperatures to maintain the rich velvet flocking on the surface.', 0, 0),

('sculpt-brush-set', 'Sculpt Brush Set', 'brochas', 120.00, 'https://lh3.googleusercontent.com/aida-public/AB6AXuD1MzlxpZgr9KgXrhLA0g9U9TTYpF5GknNKu9d6mXo-v5x4G05KnmtA4rxRMQt52mzTUe4o7WM6-xbhVDev5x-WAavP_Ql3eUI9gI9W1j1B2nB3qFGmnPUaIHRIfJC7eleLViDqUne7Cwox-_6rJkJhJLInLZ1c9yXDF0U3yN0ShJzxfnwqUN4ZVV4QsiHNoyytqWaH2gb6wtXIoSj3yLyfgf6__zTe_OCCn2Z1ULBipmwXymx0pRog', 'Artisanal Contour Brushes', 'A set of professional makeup brushes with matte black handles and gold-toned ferrules. Soft focus backdrop. The synthetic bristles taper beautifully for pristine, smooth contouring.', 'Premium Micro-Fibers, Double-crimped Golden Ferrules, Hardwood handles with velvet-feel satin finish.', 'Perfect for blending contour creams, powder shadows, highlight packing, and detail baking across the facial zones. Wash gently and flat dry.', 'https://lh3.googleusercontent.com/aida-public/AB6AXuD1MzlxpZgr9KgXrhLA0g9U9TTYpF5GknNKu9d6mXo-v5x4G05KnmtA4rxRMQt52mzTUe4o7WM6-xbhVDev5x-WAavP_Ql3eUI9gI9W1j1B2nB3qFGmnPUaIHRIfJC7eleLViDqUne7Cwox-_6rJkJhJLInLZ1c9yXDF0U3yN0ShJzxfnwqUN4ZVV4QsiHNoyytqWaH2gb6wtXIoSj3yLyfgf6__zTe_OCCn2Z1ULBipmwXymx0pRog', 'Each brush is weighted with steel balance cores inside the handle, allowing makeup artists the absolute peak of pressure-distribution control.', 0, 0),

('precision-ink', 'Precision Ink', 'ojos', 32.00, 'https://lh3.googleusercontent.com/aida-public/AB6AXuBO9VV-XC41r_E0qQvMGNkVZOduLLMSJszbxkbqu2ScK-sZ00_vzcKauxdfLGVWh1DUb86LVdE0aIv9tk3-f9Sg5EIuJPqNu6deMuqbQ4hZjVpWoFECaCg1GOGwcQTHsGhluy-e9cTuHCeYolmKX5c5Cy6dmn2Mn3UNhz8oMwG5eQK_OtLJsjHI27skYkNq7fxnKlcIGe4YDPPmg5T5CtxAeno5pZG0Mtd7B9edU0zUQheWhIZz8UL9', 'Liquid Eyeliner', 'An elegant liquid eyeliner in a slim gold pen-style container. The tip is shown drawing a precise, sharp black line on a dark surface. Waterproof and high-definition pigment.', 'Aqua, Styrene/Acrylates Copolymer, Butylene Glycol, Carbon Black, Laureth-21, Phenoxyethanol, Ethylhexylglycerin, Pearl Dust.', 'Trace a thin line along the upper lash line. Extend outwards and upwards at the outer corner of the eye to create a perfect, smudge-proof gold-standard wing.', 'https://lh3.googleusercontent.com/aida-public/AB6AXuBO9VV-XC41r_E0qQvMGNkVZOduLLMSJszbxkbqu2ScK-sZ00_vzcKauxdfLGVWh1DUb86LVdE0aIv9tk3-f9Sg5EIuJPqNu6deMuqbQ4hZjVpWoFECaCg1GOGwcQTHsGhluy-e9cTuHCeYolmKX5c5Cy6dmn2Mn3UNhz8oMwG5eQK_OtLJsjHI27skYkNq7fxnKlcIGe4YDPPmg5T5CtxAeno5pZG0Mtd7B9edU0zUQheWhIZz8UL9', 'Uses an internal ink flow-regulation pump mechanism that ensures a constant micro-dose of rich carbon-black ink down to the absolute tip of the 0.1mm synthetic brush pen.', 0, 0),

('sunlit-glow', 'Sunlit Glow', 'rostro', 54.00, 'https://lh3.googleusercontent.com/aida-public/AB6AXuCqgJFp57ennoHfBrfql-cBmq25WyacJQu8dmLHZ039WkYHjJrIkc4xQDuwJtodAqzS1594YQw3BFDMCvJe9oER5TwMcb7EN2lkwQAA9S3SQoaP2CL-sDrPIi-ftyHoiuAJflp2f8BWGjrdXSjz0aLaSlPHFiE8cKH6HkEwLzLrtr-gfkAC_4vCAuYQLv6j5E61kct_6AV8uWWYyBHvHtRL5u_QxG1S2f32RT9NR8IEQ2bHj2Z0kQy3', 'Luminous Compact Powder', 'A round, golden compact mirror with a textured exterior that resembles sunrays. The compact is slightly open, revealing a finely milled translucent powder inside. Soft gold reflection.', 'Talc, Synthetic Fluorphlogopite, Zinc Stearate, Dimethicone, Silica, Caprylic/Capric Triglyceride, Phenoxyethanol, Tocopheryl Acetate, Silk Powder.', 'Pat gently onto the forehead, nose, and chin using the powder puff included, or sweep all over with a large powder brush to lock in makeup and control shine.', 'https://lh3.googleusercontent.com/aida-public/AB6AXuCqgJFp57ennoHfBrfql-cBmq25WyacJQu8dmLHZ039WkYHjJrIkc4xQDuwJtodAqzS1594YQw3BFDMCvJe9oER5TwMcb7EN2lkwQAA9S3SQoaP2CL-sDrPIi-ftyHoiuAJflp2f8BWGjrdXSjz0aLaSlPHFiE8cKH6HkEwLzLrtr-gfkAC_4vCAuYQLv6j5E61kct_6AV8uWWYyBHvHtRL5u_QxG1S2f32RT9NR8IEQ2bHj2Z0kQy3', 'The gold compact shell is modeled after classical French sunburst architecture, hot-stamped in zinc alloy and electroplated with 18K yellow gold.', 0, 0),

('midnight-elixir', 'Midnight Elixir', 'rostro', 95.00, 'https://lh3.googleusercontent.com/aida-public/AB6AXuB6-hLqMK457YPaICZUvpZ_ZrXi-hpaz5MixogXHqKv8SbQifhL16yBCNfU8tTjfDSs7z1Rf1TuRRRIv-UAvGTRZNBAPrDpVH7P2GEdGISxx5GhIshY5HiAMpkjI8CeqbGSRPYKqX40ZO00-S92LYQvjMGc01N7lylXogZgX56M5rwOf4SVRKQvygqHFZmEVJAg4q80h-z6jVqZBjH6qu8xtvgTMBAjYLdG02SHzjUsHW7japbMLWM7', 'Overnight Recovery Oil', 'rostro', 95.00, 'https://lh3.googleusercontent.com/aida-public/AB6AXuB6-hLqMK457YPaICZUvpZ_ZrXi-hpaz5MixogXHqKv8SbQifhL16yBCNfU8tTjfDSs7z1Rf1TuRRRIv-UAvGTRZNBAPrDpVH7P2GEdGISxx5GhIshY5HiAMpkjI8CeqbGSRPYKqX40ZO00-S92LYQvjMGc01N7lylXogZgX56M5rwOf4SVRKQvygqHFZmEVJAg4q80h-z6jVqZBjH6qu8xtvgTMBAjYLdG02SHzjUsHW7japbMLWM7', 'Overnight Recovery Oil', 'A luxury face oil in a dark amethyst-tinted glass bottle with a golden dropper. The oil is clear and luminous. Formulated with botanicals to restore radiance while you sleep.', 'Squalane, Evening Primrose Oil, Rosehip Oil, Sweet Almond Oil, Amethyst Extract, Vitamin A, Lavender Oil, Calendula extract.', 'Massage 3-4 drops into clean face and neck in your evening routine. Inhale deeply the natural lavender aroma for relaxation and deep botanical nutrition.', 'https://lh3.googleusercontent.com/aida-public/AB6AXuB6-hLqMK457YPaICZUvpZ_ZrXi-hpaz5MixogXHqKv8SbQifhL16yBCNfU8tTjfDSs7z1Rf1TuRRRIv-UAvGTRZNBAPrDpVH7P2GEdGISxx5GhIshY5HiAMpkjI8CeqbGSRPYKqX40ZO00-S92LYQvjMGc01N7lylXogZgX56M5rwOf4SVRKQvygqHFZmEVJAg4q80h-z6jVqZBjH6qu8xtvgTMBAjYLdG02SHzjUsHW7japbMLWM7', 'Bottled in custom violet-tinted glass, which filters out active UV rays and preserves the delicate natural antioxidant content of the active botanical serums.', 0, 0),

('volume-noir', 'Volume Noir', 'ojos', 38.00, 'https://lh3.googleusercontent.com/aida-public/AB6AXuCNYujuoRyJTdfY3XzeXx-U4ZFguwOagskQwR7dDa2lAv05wrseLrC1HhKyse-bhwSWVH3SmXGOWqzWLWBW32DhP-4nG0upHfDrwM7KRZj9RQccpG37bd_GyzRCMUEEtFntsAqJV-31XlimtqcdylAa6L8tMWl629j3MRjq_KPG7XrxBXDiBmJeELSw8S0pcVIklz3zWPYevMIxGdVXyaY4ZkWk0vCKlRWZ03l3ZhzrH55WHFKJCm8K', 'Ultra-Volume Mascara', 'A sleek black mascara wand with a dense, curved brush head. The wand is pulling out of a gold-capped tube, showing the thick, jet-black formula. Volumizing and curling.', 'Water, Beeswax, Copernicia Cerifera Cera, Stearic Acid, Styrene/Acrylates Copolymer, Glyceryl Stearate, Charcoal Black pigments, Panthenol, Keratin.', 'Sweep wand from the roots of the eyelashes to the tips with a gentle zig-zag motion. Repeat for deep, dark dramatic volume without clumping.', 'https://lh3.googleusercontent.com/aida-public/AB6AXuCNYujuoRyJTdfY3XzeXx-U4ZFguwOagskQwR7dDa2lAv05wrseLrC1HhKyse-bhwSWVH3SmXGOWqzWLWBW32DhP-4nG0upHfDrwM7KRZj9RQccpG37bd_GyzRCMUEEtFntsAqJV-31XlimtqcdylAa6L8tMWl629j3MRjq_KPG7XrxBXDiBmJeELSw8S0pcVIklz3zWPYevMIxGdVXyaY4ZkWk0vCKlRWZ03l3ZhzrH55WHFKJCm8K', 'Our curved 3D fiber brush contains 300 individual micro-bristles that separate, coat, and set every lash, lifting them at an elegant 45-degree angle.', 0, 0),

('aurelian-elixir', 'Aurelian Elixir', 'rostro', 185.00, 'https://lh3.googleusercontent.com/aida-public/AB6AXuBrwpMSChjF-3z6KxAvc2gTPJF3VNq8ESoiY10ADCR9O6pAS0fmbeJrAoMxzHUBryWzvB8XiuBX839UcsZ8RapGVll8y7FS0JKPxDaXAXrTiLry9-FwzzTJr5PDJz3-MNDvkGsaoJaTPoMNeGpzKVDoBGujzgAClFPcheUWpIshMZOSQWjq1P-L3C4s0FnYXRjUdrsqCSXe5xTVDhPY3aCOzkSUh2OasIgyo_BmXdGmKOvoChwwRoWG', 'Radiance Restoring Oil • 30ml', 'A luxurious glass bottle of Luminaura gold-flecked facial oil reflecting soft studio lighting against a deep obsidian background. Premium age-defying restoration.', '24K Pure Gold Particles, Organic Rosehip Seed Oil, Argan Oil, Camellia Seed Oil, Retinol, Vitamin C, Frankincense Essential Oil, Squalane.', 'Gently press 2-3 drops into clean facial skin each morning and evening. Can be blended into foundation for an ultra-premium dewy gold sheen.', 'https://lh3.googleusercontent.com/aida-public/AB6AXuBrwpMSChjF-3z6KxAvc2gTPJF3VNq8ESoiY10ADCR9O6pAS0fmbeJrAoMxzHUBryWzvB8XiuBX839UcsZ8RapGVll8y7FS0JKPxDaXAXrTiLry9-FwzzTJr5PDJz3-MNDvkGsaoJaTPoMNeGpzKVDoBGujzgAClFPcheUWpIshMZOSQWjq1P-L3C4s0FnYXRjUdrsqCSXe5xTVDhPY3aCOzkSUh2OasIgyo_BmXdGmKOvoChwwRoWG', 'A masterpiece of anti-aging cosmetic chemistry, suspended with atomic gold that aids skin elasticity and protects dermal cells against oxidating agents.', 0, 0),

('celestial-highlight', 'Celestial Highlight', 'rostro', 95.00, 'https://lh3.googleusercontent.com/aida-public/AB6AXuBt2xMpyi2dt2DqtkbFTtO1t1uqGE1CcmGLUk1aPSVxWzoVEKv2GADLp7SRZ1pUkzBhYPqLXaU5vgCv0hGH7Fi6eH1lEXF1cnsCn1D04pIyz20a4HeW6kPkWNZ35Q3biUZfQs66o8Wy9iX-La7tsT-9LUolxe5TCW4t_E0t0gay9k7T8NLYrBCRxFlzNTJ7QTve5VQSElGgC4un7jQVgitK4BPR6gIR2cTpLq3RMS2Q7CCycjnHAXS4', 'Pressed Silk Pigment • Gilded Champagne', 'Close-up of a high-end cream-textured makeup palette with a shimmering gold lid. The texture of the powder inside is finely pressed with a repetitive geometric pattern.', 'Mica, Octyldodecyl Stearoyl Stearate, Zinc Stearate, Hydrogenated Polycyclopentadiene, Caprylic/Capric Triglyceride, Dimethicone, Lauroyl Lysine, Pearl Extract.', 'Apply to high points of cheekbones, brow bones, and cupid\'s bow with a fan brush. Wet the brush slightly for an intense, metallic wet-gold look.', 'https://lh3.googleusercontent.com/aida-public/AB6AXuBt2xMpyi2dt2DqtkbFTtO1t1uqGE1CcmGLUk1aPSVxWzoVEKv2GADLp7SRZ1pUkzBhYPqLXaU5vgCv0hGH7Fi6eH1lEXF1cnsCn1D04pIyz20a4HeW6kPkWNZ35Q3biUZfQs66o8Wy9iX-La7tsT-9LUolxe5TCW4t_E0t0gay9k7T8NLYrBCRxFlzNTJ7QTve5VQSElGgC4un7jQVgitK4BPR6gIR2cTpLq3RMS2Q7CCycjnHAXS4', 'The micro-milled champagne pearl pigments are cold-pressed in silk extracts, giving it a unique velvet touch and extreme visual elasticity on skin surface.', 0, 0),

('architectural-brush-4', 'Architectural Brush No. 4', 'brochas', 120.00, 'https://lh3.googleusercontent.com/aida-public/AB6AXuBMl2SyERVJtn3V08zUPiDtztN6zCPXFyO70_kQku1vO3p7pkSDF8nHItrd1Tr3eV8ptB5jV9sfPgeipDXspR6EWBltNULLX_lkphAgGoY50aPqgBbFLPwA5ypOEIzvhyBY7kcMDZjDN1adlhNA7tHs5VzUvFAlI1xHjmlthD0pGLlJh093DRbrzx9W1Do4wzD2ouiYw1X_v8ZgylVTwiqNd8RRXSIpRiJ6klW2jc72CDn14LqEbF40', 'Hand-finished Tapered Blending', 'A sleek black cosmetic brush set with gold ferrules and premium synthetic bristles, arranged in an artistic fan-like layout. Designed for immaculate blending.', 'Nylon-silk Vegan Bristles, Double-crimped Brass Ferrule, Premium Lacquered Ebony Timber Handle.', 'Use to blend transition shades smoothly into the crease of the eyelids. Excellent for detailed nose contouring and localized setting powder application.', 'https://lh3.googleusercontent.com/aida-public/AB6AXuBMl2SyERVJtn3V08zUPiDtztN6zCPXFyO70_kQku1vO3p7pkSDF8nHItrd1Tr3eV8ptB5jV9sfPgeipDXspR6EWBltNULLX_lkphAgGoY50aPqgBbFLPwA5ypOEIzvhyBY7kcMDZjDN1adlhNA7tHs5VzUvFAlI1xHjmlthD0pGLlJh093DRbrzx9W1Do4wzD2ouiYw1X_v8ZgylVTwiqNd8RRXSIpRiJ6klW2jc72CDn14LqEbF40', 'Each fiber bundle is assembled by master brush-makers, crimped with high-grade structural adhesive to prevent shedding, and carefully shaved to a perfect taper.', 0, 0);

-- Semilla de Tonos (Shades)
INSERT INTO `shades` (`product_id`, `name`, `color`) VALUES
('velvet-gold', 'Crimson Aura', '#800020'),
('velvet-gold', 'Nude Dusk', '#D27D6B'),
('velvet-gold', 'Plum Royalty', '#630330'),
('velvet-gold', 'Sunset Glow', '#E9967A'),

('aura-palette', 'Aura Gold', '#D4AF37'),
('aura-palette', 'Bronze Eclipse', '#61401B'),
('aura-palette', 'Champagne Dust', '#EEDC82'),

('rouge-elixir', 'Crimson Elixir', '#800020'),
('rouge-elixir', 'Royal Plum', '#4A0E17'),

('skin-silk', 'Alabaster 10', '#F3E3D3'),
('skin-silk', 'Porcelain 20', '#E8CBB3'),
('skin-silk', 'Warm Honey 40', '#C69C7B'),
('skin-silk', 'Rich Cocoa 80', '#6C4830'),

('petal-stain', 'Berry Glow', '#A83F5E'),
('petal-stain', 'Dusty Rose', '#B88A8F'),

('velvet-crimson', 'Royal Crimson', '#900010'),
('velvet-crimson', 'Midnight Rose', '#5F091E');

-- 4. Tabla de Pedidos (Orders)
CREATE TABLE IF NOT EXISTS `orders` (
  `id` varchar(50) NOT NULL,
  `user_id` varchar(50) DEFAULT NULL,
  `fullName` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `address` text NOT NULL,
  `city` varchar(100) NOT NULL,
  `postalCode` varchar(20) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `tax` decimal(10,2) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pendiente', -- 'pendiente', 'aceptado', 'enviado'
  `courier` varchar(100) DEFAULT NULL,
  `trackingNumber` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 5. Tabla de Detalles del Pedido (Order Items)
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` int NOT NULL AUTO_INCREMENT,
  `order_id` varchar(50) NOT NULL,
  `product_id` varchar(50) NOT NULL,
  `shade_name` varchar(100) DEFAULT NULL,
  `shade_color` varchar(20) DEFAULT NULL,
  `quantity` int NOT NULL,
  `price` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 6. Tabla de Favoritos (Favorites)
CREATE TABLE IF NOT EXISTS `favorites` (
  `user_id` varchar(50) NOT NULL,
  `product_id` varchar(50) NOT NULL,
  PRIMARY KEY (`user_id`, `product_id`),
  FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Pedidos iniciales simulados de ejemplo
INSERT INTO `orders` (`id`, `user_id`, `fullName`, `email`, `address`, `city`, `postalCode`, `subtotal`, `tax`, `total`, `status`, `courier`, `trackingNumber`) VALUES
('ORD-2026-99382', 'user-standard', 'Juliana Correa', 'juliana@atelier.com', 'Calle Mayor, No. 12', 'Barcelona', '08002', 120.00, 9.60, 129.60, 'enviado', 'DHL Express', 'TRK99283719283');

INSERT INTO `order_items` (`order_id`, `product_id`, `shade_name`, `shade_color`, `quantity`, `price`) VALUES
('ORD-2026-99382', 'velvet-crimson', 'Royal Crimson', '#900010', 1, 45.00),
('ORD-2026-99382', 'skin-silk', 'Porcelain 20', '#E8CBB3', 1, 75.00);

-- Favoritos de Juliana iniciales
INSERT INTO `favorites` (`user_id`, `product_id`) VALUES
('user-standard', 'velvet-gold'),
('user-standard', 'glow-veil');
