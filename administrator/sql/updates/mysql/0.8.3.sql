-- Copyright (C) 2026 JoomTheme. License: GPL-2.0-or-later.
ALTER TABLE `#__jtdemomanager_demos` ADD COLUMN `preview_mode` varchar(16) NOT NULL DEFAULT 'iframe';
ALTER TABLE `#__jtdemomanager_demos` ADD COLUMN `sandbox_profile` varchar(16) NOT NULL DEFAULT 'standard';
