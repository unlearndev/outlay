#!/usr/bin/env bash
# Stop hook: when Claude thinks it's done, run `composer check`.
# If it fails, block the stop and send the output back so Claude fixes it.
# If Claude has already been sent back once (stop_hook_active), let it stop,
# so this can never loop forever.
cd "$CLAUDE_PROJECT_DIR" || exit 0

active=$(jq -r '.stop_hook_active // false')
[[ $active == true ]] && exit 0

out=$(composer check 2>&1) && exit 0

# Keep the reason to a readable size; the end of the output is where failures land.
out=$(tail -n 200 <<<"$out")

jq -n --arg out "$out" '{
    decision: "block",
    reason: ("`composer check` failed, so this task is not done. Fix the code, not the check, then finish again.\n\n" + $out)
}'
exit 0
