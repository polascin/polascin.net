#!/usr/bin/env bash
# OpenSSH reads stdin only after the handshake. Never replay a remote command.
set -euo pipefail

log=$(mktemp)
trap 'rm -f -- "$log"' EXIT
for delay in 3 6 12 24 48 0; do
	: >"$log"
	if ssh -v -E "$log" "$@"; then
		status=0
	else
		status=$?
	fi
	# Only trust the local client's pre-protocol diagnostic, not remote stderr.
	if ((status != 255 || delay == 0)) ||
		! grep -Eq '^debug1: kex_exchange_identification: banner line 0: Exceeded MaxStartups[[:space:]]*$' "$log" ||
		grep -Eq '^(Authenticated to |debug1: (Remote protocol version|Sending command:))' "$log"; then
		grep -Ev '^(debug[123]: |Authenticated to |Transferred: |Bytes per second: )' "$log" >&2 || true
		if ((status == 255)) && grep -q 'Exceeded MaxStartups' "$log"; then
			echo '[ssh] WebSupport: Exceeded MaxStartups.' >&2
		fi
		exit "$status"
	fi
	wait_for=$((delay + RANDOM % 4))
	echo "[ssh] WebSupport: Exceeded MaxStartups pred prihlásením. Ďalší pokus o $wait_for s." >&2
	sleep "$wait_for"
done
