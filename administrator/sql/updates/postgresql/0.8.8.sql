-- 0.8.8: optional local screenshot used by image-only and iframe fallback previews.
ALTER TABLE "#__jtdemomanager_demos" ADD COLUMN "preview_image" varchar(1024) NOT NULL DEFAULT '';
