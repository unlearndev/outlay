#!/usr/bin/env bash
# PostToolUse hook: after Edit/Write to a PHP file in app/, run PHPStan on it.
# Exit 2 sends the errors back to Claude so it fixes them before moving on.
cd "$CLAUDE_PROJECT_DIR" || exit 0
file=$(jq -r '.tool_input.file_path // empty')
file=${file#"$(pwd -P)"/}
file=${file#"$PWD"/}
[[ $file == app/*.php && -f $file ]] || exit 0

out=$(vendor/bin/phpstan analyse --no-progress --error-format=raw --memory-limit=1G "$file" 2>&1) && exit 0
printf 'PHPStan failed on %s. Fix the code, not the check:\n%s\n' "$file" "$out" >&2
exit 2
