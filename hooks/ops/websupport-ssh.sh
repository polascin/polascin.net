#!/usr/bin/env bash
# SSH na hosting websupport s výberom funkčnej IPv4 adresy (Beh #127).
#
# Ak má hostiteľ viac záznamov A, skript skúsi adresy
# po jednej. Kontrolu host kľúča nevypína a known_hosts nemení. Adresu s
# nezhodou kľúča alebo so zatvoreným spojením preskočí. Prvú, na ktorej
# kontrola prejde, použije aj pre samotný príkaz.
#
# Použitie:
#   hooks/ops/websupport-ssh.sh websupport echo OK
#   GIT_SSH_COMMAND="hooks/ops/websupport-ssh.sh" git fetch websupport
#
# Git pred hostiteľa pridá vlastné voľby, najmä `-o SendEnv=GIT_PROTOCOL`.
# Tie sa neposielajú ďalej, okrem tohto jedného SendEnv. Kontrola host kľúča
# ostáva vždy yes. Stdin sa pri skúške nečíta a pri samotnom príkaze ostáva.

set -euo pipefail

if [[ $# -lt 1 ]]; then
	echo "Použitie: websupport-ssh.sh [voľby SSH] websupport [príkaz...]" >&2
	exit 2
fi

config_only=0
raw=("$@")
idx=0
forward_sendenv=0
while [[ $idx -lt ${#raw[@]} ]]; do
	token=${raw[$idx]}
	case "$token" in
	--)
		idx=$((idx + 1))
		break
		;;
	-G)
		config_only=1
		idx=$((idx + 1))
		;;
	-o)
		idx=$((idx + 1))
		if [[ $idx -ge ${#raw[@]} ]]; then
			echo "websupport-ssh.sh: neúplná voľba SSH." >&2
			exit 2
		fi
		if [[ ${raw[$idx]} == SendEnv=GIT_PROTOCOL ]]; then
			forward_sendenv=1
		fi
		idx=$((idx + 1))
		;;
	-oSendEnv=GIT_PROTOCOL)
		forward_sendenv=1
		idx=$((idx + 1))
		;;
	-o*)
		idx=$((idx + 1))
		;;
	-p | -i | -l | -F | -c | -E | -b | -B | -D | -e | -I | -J | -L | -m | -O | -Q | -R | -S | -W | -w)
		idx=$((idx + 2))
		if [[ $idx -gt ${#raw[@]} ]]; then
			echo "websupport-ssh.sh: neúplná voľba SSH." >&2
			exit 2
		fi
		;;
	-*)
		idx=$((idx + 1))
		;;
	*)
		break
		;;
	esac
done

if [[ $idx -ge ${#raw[@]} ]]; then
	echo "Použitie: websupport-ssh.sh [voľby SSH] websupport [príkaz...]" >&2
	exit 2
fi

ssh_host=${raw[$idx]}
idx=$((idx + 1))
if [[ $ssh_host == -* ]]; then
	echo "websupport-ssh.sh: host nesmie začínať pomlčkou." >&2
	exit 2
fi
remote_cmd=("${raw[@]:$idx}")

[[ "$ssh_host" == websupport ]] || exit 2
config=$(ssh -G -T websupport </dev/null)
if (( config_only )); then
    printf '%s\n' "$config"
    exit 0
fi
resolve_name=$(awk '$1 == "hostname" {print $2}' <<<"$config")
[[ -n "$resolve_name" && "$resolve_name" != websupport ]] || exit 1

host_key=$(awk '$1 == "hostkeyalias" {print $2}' <<<"$config")
port=$(awk '$1 == "port" {print $2}' <<<"$config")
if [[ -z "$host_key" ]]; then
    host_key=$resolve_name
    if [[ -n "$port" && "$port" != 22 ]]; then
        host_key="[$resolve_name]:$port"
    fi
fi
mapfile -t ips < <(getent ahostsv4 "$resolve_name" | awk '{print $1}' | sort -u)
if [[ ${#ips[@]} -eq 0 ]]; then
	echo "websupport-ssh.sh: žiadna IPv4 adresa pre ${resolve_name}." >&2
	exit 1
fi

valid_ips=()
for ip in "${ips[@]}"; do
	if [[ $ip =~ ^([0-9]{1,3})\.([0-9]{1,3})\.([0-9]{1,3})\.([0-9]{1,3})$ ]]; then
		octet_ok=1
		for octet in "${BASH_REMATCH[@]:1}"; do
			if ((10#$octet > 255)); then
				octet_ok=0
			fi
		done
		if [[ $octet_ok -eq 1 ]]; then
			valid_ips+=("$ip")
		fi
	fi
done
if [[ ${#valid_ips[@]} -eq 0 ]]; then
	echo "websupport-ssh.sh: žiadna použiteľná IPv4 adresa pre ${resolve_name}." >&2
	exit 1
fi

skip_reason() {
	local err_file=$1
	grep -q -E 'HOST IDENTIFICATION HAS CHANGED|Host key verification failed|Connection closed|Connection reset|kex_exchange_identification|Connection timed out|No route to host|Connection refused' "$err_file"
}

for ip in "${valid_ips[@]}"; do
	err=$(mktemp)
	# Skúšobné spojenie nesmie čítať stdin určený pre vzdialený príkaz.
	if ssh -n -4 \
		-o BatchMode=yes \
		-o ConnectTimeout=15 \
		-o ConnectionAttempts=1 \
		-o StrictHostKeyChecking=yes \
		-o HostKeyAlias="$host_key" -o HostName="$ip" \
		"$ssh_host" true 2>"$err"; then
		rm -f "$err"
		if [[ ${#remote_cmd[@]} -eq 0 ]]; then
			exit 0
		fi
		ssh_cmd=(
			ssh -4
			-o BatchMode=yes
			-o ConnectTimeout=30
			-o StrictHostKeyChecking=yes
			-o HostKeyAlias="$host_key" -o HostName="$ip"
		)
		if [[ $forward_sendenv -eq 1 ]]; then
			ssh_cmd+=(-o SendEnv=GIT_PROTOCOL)
		fi
		ssh_cmd+=("$ssh_host")
		ssh_cmd+=("${remote_cmd[@]}")
		exec "${ssh_cmd[@]}"
	fi
	if skip_reason "$err"; then
		rm -f "$err"
		continue
	fi
	cat "$err" >&2
	rm -f "$err"
	exit 1
done

echo "websupport-ssh.sh: žiadna IPv4 adresa ${resolve_name} neprešla kontrolou host kľúča." >&2
exit 1
