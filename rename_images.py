#!/usr/bin/env python3
"""
Rename image files in assets/images to a sanitized, DB-style format.

Rules:
- Remove single/double quotes
- Replace any char not in [A-Za-z0-9_-] with underscore
- Collapse repeated underscores
- Trim leading/trailing underscores

Collisions:
- If the target filename already exists, the original file is skipped.

Usage (from repo root):
    python rename_images.py
"""

from __future__ import annotations

import re
from pathlib import Path


ALLOWED_EXTS = {".avif", ".jpg", ".jpeg", ".png", ".gif", ".webp", ".svg"}
IMAGE_DIR = Path("assets/images")


def sanitize_name(name: str) -> str:
    """Apply the sanitization rules to the stem of a filename."""
    name = name.replace("'", "").replace('"', "")
    # Allow dots and hyphens to match DB paths (e.g., G.T., 1.5)
    name = re.sub(r"[^A-Za-z0-9_.-]", "_", name)
    name = re.sub(r"_+", "_", name)
    return name.strip("_")


def main() -> None:
    if not IMAGE_DIR.is_dir():
        print(f"Images folder not found: {IMAGE_DIR}")
        return

    files = [p for p in IMAGE_DIR.iterdir() if p.is_file() and p.suffix.lower() in ALLOWED_EXTS]
    if not files:
        print("No image files found.")
        return

    ok = 0
    skipped = 0
    errors = 0

    for src in files:
        stem = src.stem
        ext = src.suffix
        new_stem = sanitize_name(stem)

        if not new_stem:
            print(f"SKIP (empty sanitized): {src.name}")
            skipped += 1
            continue

        new_name = f"{new_stem}{ext}"
        if new_name == src.name:
            # Already sanitized
            continue

        dst = src.with_name(new_name)

        if dst.exists():
            print(f"SKIP (exists): {src.name} -> {new_name}")
            skipped += 1
            continue

        try:
            _ = src.rename(dst)
            print(f"OK: {src.name} -> {new_name}")
            ok += 1
        except Exception as exc:  # pragma: no cover - CLI safety
            print(f"ERR: {src.name} -> {new_name} ({exc})")
            errors += 1

    print(f"\nDone. Renamed: {ok}, Skipped: {skipped}, Errors: {errors}")


if __name__ == "__main__":
    main()

