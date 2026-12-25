-- 0.8.12: align upgraded schema defaults with fresh installations.
ALTER TABLE `#__jtdemomanager_demos` ALTER COLUMN `sandbox_profile` SET DEFAULT 'restricted';
