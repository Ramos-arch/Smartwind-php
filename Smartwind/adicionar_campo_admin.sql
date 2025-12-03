-- Script para adicionar campo is_admin na tabela usuarios
ALTER TABLE `usuarios` ADD COLUMN `is_admin` TINYINT(1) DEFAULT 0 AFTER `senha`;

-- Exemplo: Definir um usuário como admin (substitua o email pelo email do admin)
-- UPDATE `usuarios` SET `is_admin` = 1 WHERE `email` = 'admin@smartwind.com';

