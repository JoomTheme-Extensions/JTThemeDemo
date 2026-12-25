-- Copyright (C) 2026 JoomTheme. License: GPL-2.0-or-later.
ALTER TABLE "#__jtdemomanager_demos" ADD COLUMN "gallery" text DEFAULT NULL;
ALTER TABLE "#__jtdemomanager_demos" ADD COLUMN "template_version" varchar(64) NOT NULL DEFAULT '';
ALTER TABLE "#__jtdemomanager_demos" ADD COLUMN "joomla_compat" varchar(255) NOT NULL DEFAULT '';
ALTER TABLE "#__jtdemomanager_demos" ADD COLUMN "php_compat" varchar(255) NOT NULL DEFAULT '';
ALTER TABLE "#__jtdemomanager_demos" ADD COLUMN "meta_title" varchar(255) NOT NULL DEFAULT '';
ALTER TABLE "#__jtdemomanager_demos" ADD COLUMN "meta_description" varchar(500) NOT NULL DEFAULT '';
ALTER TABLE "#__jtdemomanager_demos" ADD COLUMN "release_date" date DEFAULT NULL;
