-- ============================================================
-- Pesanara: tabel menus (siap import ke TiDB)
-- Catatan: foreign key ke tabel categories sengaja tidak disertakan.
-- Tambahkan setelah tabel categories ada (lihat bagian bawah).
-- ============================================================

DROP TABLE IF EXISTS `menus`;

CREATE TABLE `menus` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `category_id` bigint NOT NULL,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `price` decimal(12,2) NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stock` int NOT NULL DEFAULT '0',
  `is_available` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `fk_menus_categories` (`category_id`)
) ENGINE=InnoDB AUTO_INCREMENT=62 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `menus` (`id`, `category_id`, `name`, `description`, `price`, `image`, `stock`, `is_available`) VALUES
(2, 1, 'Cafe Latte', NULL, 20000.03, 'late_cofe.jpg', 96, 1),
(3, 1, 'HQ Latte (Aren)', NULL, 22000.00, 'Cofe_aren.jpg', 98, 1),
(4, 1, 'Spanish Latte', NULL, 22000.00, 'Spannish_late.jpg', 100, 1),
(5, 1, 'Dolce Latte', NULL, 24000.00, 'Cinnamon Dolce Latte.jpg', 99, 1),
(6, 1, 'Brewmillo Bliss', NULL, 24000.00, 'choco latte.jpg', 93, 1),
(7, 1, 'Vanilla Latte', NULL, 26000.00, 'Vanilla_late.jpg', 100, 1),
(8, 1, 'Caramel Macchiato', NULL, 26000.00, 'Caramel_machiato.jpg', 97, 1),
(9, 2, 'Frothy Chocolate', NULL, 28000.00, 'Fronty_chocolate.jpg', 100, 1),
(10, 2, 'Matcha Dream', NULL, 28000.00, 'Matcha_dream.jpg', 100, 1),
(11, 2, 'Velvet Brew', NULL, 24000.00, 'velvet_brew.jpg', 100, 1),
(12, 2, 'Ubee Pop', NULL, 24000.00, 'ube_pop.jpg', 100, 1),
(13, 2, 'Crush & Cream', NULL, 25000.00, 'crush& cream.jpg', 100, 1),
(14, 2, 'Aren Latte Jelly', NULL, 25000.00, 'aren_latte_jelly.jpg', 100, 1),
(15, 3, 'Thai Tea', NULL, 20000.00, 'Thai tea.jpg', 100, 1),
(16, 3, 'Lemon Tea', NULL, 20000.00, 'lemon_tea.jpg', 100, 1),
(17, 3, 'Lychee Tea', NULL, 22000.00, 'lychee tea.jpg', 100, 1),
(18, 3, 'Strawberry Tea', NULL, 22000.00, 'Strawbery tea.jpg', 100, 1),
(19, 4, 'Lemonade Guava', NULL, 22000.00, 'lemonade guava.jpg', 100, 1),
(20, 4, 'Lychee Mojito', NULL, 26000.00, 'lyche mojito.jpg', 100, 1),
(21, 4, 'Strawberry Mojito', NULL, 26000.00, 'strawbery mojito.jpg', 100, 1),
(22, 5, 'Sundae Hershey', NULL, 17000.00, 'sunday hesery.jpg', 100, 1),
(23, 5, 'Affogato', NULL, 19000.00, 'affogato.jpg', 99, 1),
(24, 5, 'Sundae Caramel Jelly', NULL, 20000.00, 'sundae caramel jely.jpg', 100, 1),
(25, 6, 'Chicken Teriyaki', NULL, 25000.00, 'chicken teriyaki.jpg', 100, 1),
(43, 6, 'Chicken Pedas Manis', NULL, 25000.00, 'chicken pedas manis.jpg', 100, 1),
(44, 6, 'Chicken BBQ', NULL, 25000.00, 'chicken bbq.jpg', 100, 1),
(45, 6, 'Chicken Balado', NULL, 25000.00, 'chicken balado.jpg', 100, 1),
(46, 6, 'HQ Chicken Fried Rice', NULL, 27000.00, 'chicken fried rice.jpg', 100, 1),
(47, 6, 'Chicken Cheese Twister w/ Fries', NULL, 29000.00, 'chicken twister.jpg', 100, 1),
(48, 6, 'Beef Teriyaki', NULL, 30000.00, 'beef teriyaki.jpg', 100, 1),
(49, 6, 'Cheese Burger w/ Fries', NULL, 30000.00, 'cheese burger.jpg', 100, 1),
(50, 6, 'Double Beef Cheese Burger w/ Fries', NULL, 36000.00, 'double cheese burger.jpg', 100, 1),
(51, 7, 'Mie Rebus Special HQ', NULL, 20000.00, 'mie rebus.jpg', 99, 1),
(52, 7, 'Carbonara', NULL, 25000.00, 'carbonara.jpg', 98, 1),
(53, 7, 'HQ Signature Fried Noodle', NULL, 27000.00, 'signature fried noodle.jpg', 99, 1),
(54, 8, 'Egg & Cheese Toast', NULL, 18000.00, 'egg chease toast.jpg', 100, 1),
(55, 8, 'Hershey Toast', NULL, 18000.00, 'hersey toast.jpg', 100, 1),
(56, 8, 'Beef & Cheese Toast', NULL, 26000.00, 'beef chease toast.jpg', 100, 1),
(57, 9, 'Classic French Fries', NULL, 23000.00, 'french fries.jpg', 100, 1),
(58, 9, 'Pop Chicken', NULL, 25000.00, 'pop chicken.jpg', 100, 1),
(59, 9, 'Snack Platter', NULL, 35000.00, 'snack platter.jpg', 100, 1);

-- ============================================================
-- OPSIONAL: jalankan HANYA setelah tabel `categories` sudah ada
-- dan berisi id 1 sampai 9.
-- ============================================================
-- ALTER TABLE `menus`
--   ADD CONSTRAINT `fk_menus_categories`
--   FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`)
--   ON DELETE RESTRICT ON UPDATE CASCADE;
