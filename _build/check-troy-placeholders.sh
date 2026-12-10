#!/usr/bin/env bash
# PRE-PROMOTE GATE. Fails (exit 1) if any literal "[TROY:" marker is still in published content.
# Each marker is a decision only Troy can make (price, sourced ranges, client naming, sample review, bio).
# Resolve it (edit the copy) or explicitly waive it (Troy says so), then re-run.
cd "$(dirname "$0")/.."
hits=$(grep -rn --include='*.md' --include='*.php' '\[TROY:' content 2>/dev/null | grep -v 'placeholders on this page' || true)
if [ -n "$hits" ]; then echo "UNRESOLVED [TROY: ...] markers:"; echo "$hits"; exit 1; fi
echo "OK: no [TROY: ...] markers remain."
