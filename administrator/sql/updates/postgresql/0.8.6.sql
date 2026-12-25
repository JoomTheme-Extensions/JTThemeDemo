-- 0.8.6: globally throttle counted previews per demo; new entries use restricted iframe permissions.
ALTER TABLE "#__jtdemomanager_demos" ADD COLUMN "last_hit_at" timestamp without time zone DEFAULT NULL;
UPDATE "#__jtdemomanager_demos" SET "sandbox_profile" = 'restricted' WHERE "sandbox_profile" = 'standard';
