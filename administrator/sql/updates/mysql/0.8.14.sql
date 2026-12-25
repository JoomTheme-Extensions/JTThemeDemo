-- Optional catalog badge. Existing records stay unlabelled.
ALTER TABLE `#__jtdemomanager_demos` ADD COLUMN `price_badge` varchar(12) NOT NULL DEFAULT 'none';
