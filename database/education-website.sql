SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `users` (`id`, `name`, `email`, `password`, `created_at`) VALUES
(1, 'Fauzan Doli Ar Razaq Panggabean', 'Fauzanadmin@gmail.com', '$2y$10$oBb0E4IIprwSbkKknFClj.EZokBdgJ8JB8A.OkDBmKWhSVBJKpwD2', '2025-09-14 13:04:43'),
(2, 'anang', 'Ananaguser@gmail.com', '$2y$10$N1cB/llzSGHI4FVJjrpAOevvRDCy/GiWSwoV2UZlAPYAJJtrbo5/y', '2025-09-21 17:39:04');

ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;
