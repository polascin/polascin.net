#!/usr/bin/env bash
# No network access. The fake OpenSSH client separates diagnostic and remote output.
set -euo pipefail
cd "$(dirname "$0")/.."
attempts=$(mktemp)
trap 'rm -f -- "$attempts"' EXIT
export attempts scenario

ssh() {
	[[ $1 == -v && $2 == -E ]] || return 90
	echo attempt >>"$attempts"
	case "$scenario" in
	denied) echo "Permission denied" >>"$3"; return 255 ;;
	late)
		echo 'debug1: Remote protocol version 2.0' >>"$3"
		echo 'debug1: kex_exchange_identification: banner line 0: Exceeded MaxStartups' >&2
		return 255 ;;
	remote) return 7 ;;
	recover)
		if [[ $(wc -l <"$attempts") -gt 1 ]]; then
			cat
			return 0
		fi ;;
	esac
	echo 'debug1: kex_exchange_identification: banner line 0: Exceeded MaxStartups' >>"$3"
	return 255
}
sleep() { :; }
export -f ssh sleep

check() {
	scenario=$1
	: >"$attempts"
	local status=0 output
	output=$(printf 'payload' | bash hooks/websupport-ssh.sh websupport true 2>/dev/null) || status=$?
	[[ $status == "$2" && $(wc -l <"$attempts") -eq $3 && $output == "$4" ]] ||
		{ echo "FAIL $scenario ($status)" >&2; exit 1; }
	echo "PASS $scenario"
}

check recover 0 2 payload
check exhausted 255 6 ''
check denied 255 1 ''
check late 255 1 ''
check remote 7 1 ''
