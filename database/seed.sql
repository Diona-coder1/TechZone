-- TechZone sample catalogue data (fictional brands and prices, in euros).
-- Demo user accounts are NOT created here: they are created with password_hash()
-- by bin/seed-users.php, so no password hash is stored in the repository.

SET NAMES utf8mb4;

INSERT INTO categories (name, slug, description) VALUES
('Laptops',             'laptops',             'Ultrabooks, creator and gaming laptops'),
('Smartphones',         'smartphones',         'Everyday and flagship smartphones'),
('Gaming Accessories',  'gaming-accessories',  'Mice, gamepads, microphones and mousepads'),
('Mechanical Keyboards','mechanical-keyboards','Hot-swappable and tactile mechanical keyboards'),
('Headphones',          'headphones',          'Over-ear and in-ear headphones'),
('Monitors',            'monitors',            'Full HD, QHD and 4K displays'),
('PC Components',       'pc-components',       'Processors, memory, storage and graphics cards');

INSERT INTO products (category_id, name, slug, brand, description, price, stock) VALUES
(1, 'Ultrabook 14 Air',           'vertex-ultrabook-14-air',     'Vertex',   '14-inch ultrabook with 16 GB RAM and 512 GB SSD. Weighs 1.2 kg.', 1199.00, 12),
(1, 'Creator Pro 16',             'vertex-creator-pro-16',       'Vertex',   '16-inch laptop with a colour-accurate OLED panel for content creation.', 1849.00, 6),
(1, 'Lumen Air 13',               'lumen-air-13',                'Lumen',    'Fanless 13-inch laptop built for everyday work and study.', 949.00, 15),
(1, 'Arcadia Gamer 17',           'arcadia-gamer-17',            'Arcadia',  '17-inch gaming laptop with a 165 Hz display and dedicated graphics.', 1699.00, 8),
(2, 'Kinetic X5',                 'kinetic-x5',                  'Kinetic',  '6.7-inch smartphone with a 120 Hz display and triple camera.', 799.00, 20),
(2, 'Kinetic X5 Mini',            'kinetic-x5-mini',             'Kinetic',  'Compact 6.1-inch smartphone with all-day battery life.', 549.00, 25),
(2, 'Lumen Phone Pro',            'lumen-phone-pro',             'Lumen',    'Flagship smartphone with a telephoto lens and wireless charging.', 1099.00, 10),
(2, 'Arcadia Fold 2',             'arcadia-fold-2',              'Arcadia',  'Foldable smartphone with a 7.6-inch inner display.', 1399.00, 5),
(3, 'Nova Pulse Wireless Mouse',  'nova-pulse-wireless-mouse',   'Nova',     'Lightweight wireless gaming mouse with 26,000 DPI sensor.', 69.90, 40),
(3, 'Nova Gamepad Elite',         'nova-gamepad-elite',          'Nova',     'Wired controller with remappable back buttons and hair triggers.', 59.00, 30),
(3, 'Nova Stream Mic Pro',        'nova-stream-mic-pro',         'Nova',     'USB condenser microphone with cardioid pattern for streaming.', 129.00, 18),
(3, 'Vertex XL Mousepad',         'vertex-xl-mousepad',          'Vertex',   'Extra-large stitched-edge mousepad, 900 x 400 mm.', 24.90, 50),
(4, 'Keystone K87 Hot-Swap',      'keystone-k87-hot-swap',       'Keystone', '87-key keyboard with hot-swappable switch sockets and gasket mount.', 109.00, 22),
(4, 'Keystone K104 RGB',          'keystone-k104-rgb',           'Keystone', 'Full-size mechanical keyboard with per-key RGB lighting.', 139.00, 18),
(4, 'Keystone Compact 60',        'keystone-compact-60',         'Keystone', 'Compact 60% layout keyboard with USB-C and a detachable cable.', 89.00, 15),
(4, 'Arcadia Silent TKL',         'arcadia-silent-tkl',          'Arcadia',  'Tenkeyless keyboard with linear silent switches.', 129.90, 12),
(5, 'Lumen Sonic ANC',            'lumen-sonic-anc',             'Lumen',    'Over-ear headphones with active noise cancellation and 40 h battery.', 249.00, 14),
(5, 'Lumen Buds Lite',            'lumen-buds-lite',             'Lumen',    'True wireless earbuds with a charging case and IPX4 rating.', 79.00, 60),
(5, 'Vertex Studio Over-Ear',     'vertex-studio-over-ear',      'Vertex',   'Closed-back studio headphones with a flat, neutral response.', 189.00, 9),
(5, 'Arcadia Sport Earbuds',      'arcadia-sport-earbuds',       'Arcadia',  'Sweat-resistant earbuds with secure ear hooks.', 99.00, 35),
(6, 'Lumen View 27 4K',           'lumen-view-27-4k',            'Lumen',    '27-inch 4K UHD monitor with 99% sRGB coverage.', 429.00, 7),
(6, 'Vertex UltraWide 34',        'vertex-ultrawide-34',         'Vertex',   '34-inch curved UltraWide monitor at 3440 x 1440.', 699.00, 4),
(6, 'Arcadia Pixel 24 144Hz',     'arcadia-pixel-24-144hz',      'Arcadia',  '24-inch Full HD gaming monitor with a 144 Hz refresh rate.', 199.00, 20),
(7, 'Vertex Core 7 Processor',    'vertex-core-7-processor',     'Vertex',   '8-core desktop processor with 16 threads.', 289.00, 11),
(7, 'Kinetic 1TB NVMe SSD',       'kinetic-1tb-nvme-ssd',        'Kinetic',  'PCIe 4.0 NVMe solid-state drive with 7,000 MB/s read speed.', 89.90, 40),
(7, 'Lumen 32GB DDR5 Kit',        'lumen-32gb-ddr5-kit',         'Lumen',    'Dual-channel 2 x 16 GB DDR5 memory kit at 6000 MT/s.', 119.00, 25);

INSERT INTO coupons (code, discount_type, discount_value, min_subtotal, max_uses, expires_at, is_active) VALUES
('WELCOME10', 'percent', 10.00, 0.00,   NULL, NULL,                  1),
('SUMMER20',  'percent', 20.00, 200.00, 100,  '2027-12-31 23:59:59', 1),
('FLAT50',    'fixed',   50.00, 300.00, 50,   NULL,                  1);
