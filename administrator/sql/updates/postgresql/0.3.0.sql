-- Copyright (C) 2026 JoomTheme. License: GPL-2.0-or-later.
ALTER TABLE "#__jtdemomanager_demos" ADD COLUMN "catid" integer NOT NULL DEFAULT 0;
CREATE INDEX "#__jtdemomanager_category" ON "#__jtdemomanager_demos" ("catid");
