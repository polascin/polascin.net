#!/usr/bin/env bash
# Bez siete. Falošné ssh a getent overia výber argumentov a zachovanie stdin.
set -euo pipefail
# Falošné ssh číta stdin do konca. Zdedený otvorený vstup by test zasekol.
exec </dev/null
cd "$(dirname "$0")/.."

root=$(mktemp -d)
trap 'rm -rf -- "$root"' EXIT
log=$root/ssh.log
stdin_log=$root/stdin
mkdir -p "$root/bin"

cat >"$root/bin/getent" <<'EOF'
#!/bin/sh
echo "203.0.113.10 STREAM r1"
if [ -n "${TEST_RETRY:-}" ]; then echo "203.0.113.11 STREAM r2"; fi
echo "999.999.999.999 STREAM bad"
echo "not-an-ip STREAM bad"
EOF
cat >"$root/bin/ssh" <<EOF
#!/bin/sh
if [ "\$1" = "-G" ]; then echo "hostname fixture.invalid"; echo "port 2222"; exit 0; fi
printf 'CALL'  >>"$log"
for arg in "\$@"; do
	printf '\\t%s' "\$arg" >>"$log"
done
printf '\\n' >>"$log"
if [ -n "\${TEST_RETRY:-}" ]; then
    case "\$*" in
        *HostName=203.0.113.10*) echo "Host key verification failed" >&2; exit 255 ;;
    esac
fi
read_stdin=1
for arg in "\$@"; do
	if [ "\$arg" = "-n" ]; then
		read_stdin=0
	fi
done
if [ "\$read_stdin" -eq 1 ]; then
	cat >"$stdin_log"
fi
exit 0
EOF
chmod +x "$root/bin/getent" "$root/bin/ssh"
export PATH="$root/bin:$PATH"

fail() {
	echo "FAIL $1" >&2
	exit 1
}

: >"$log"
rm -f "$stdin_log"
status=0
printf 'payload' | bash hooks/ops/websupport-ssh.sh -o SendEnv=GIT_PROTOCOL -o BatchMode=no websupport git-upload-pack 'git/polascin.net.git' >/dev/null || status=$?
[[ $status -eq 0 ]] || fail "git-args status $status"
[[ $(grep -c '^CALL' "$log") -eq 2 ]] || fail "očakávané dve spojenia"
probe=$(sed -n '1p' "$log")
real=$(sed -n '2p' "$log")
[[ $probe == *$'\t-n\t'* ]] || fail "skúška má -n"
[[ $probe == *$'\ttrue' ]] || fail "skúška končí true"
[[ $real != *$'\t-n\t'* ]] || fail "príkaz nesmie mať -n"
[[ $real == *$'\t-o\tSendEnv=GIT_PROTOCOL\t'* ]] || fail "chýba SendEnv"
[[ $real != *BatchMode=no* ]] || fail "cudzia voľba prešla"
[[ $real == *$'\t-o\tStrictHostKeyChecking=yes\t'* ]] || fail "chýba prísna kontrola"
[[ $real == *$'\t-o\tHostName=203.0.113.10\t'* ]] || fail "zlá adresa"
[[ $real == *$'\twebsupport\tgit-upload-pack\tgit/polascin.net.git' ]] || fail "zlý vzdialený príkaz"
[[ $real == *"HostKeyAlias=[fixture.invalid]:2222"* ]] || fail "nesprávna identita servera"
[[ $(cat "$log") != *999.999.999.999* ]] || fail "neplatná adresa sa skúšala"
[[ $(cat "$stdin_log") == payload ]] || fail "stdin sa stratil"
echo "PASS git-args"

: >"$log"
status=0
bash hooks/ops/websupport-ssh.sh websupport true >/dev/null || status=$?
[[ $status -eq 0 ]] || fail "priamy status $status"
real=$(sed -n '2p' "$log")
[[ $real == *$'\twebsupport\ttrue' ]] || fail "priamy príkaz"
[[ $real != *SendEnv* ]] || fail "SendEnv bez požiadavky"
echo "PASS direct"

status=0
bash hooks/ops/websupport-ssh.sh -o >/dev/null 2>&1 || status=$?
[[ $status -eq 2 ]] || fail "neúplná voľba $status"
status=0
bash hooks/ops/websupport-ssh.sh >/dev/null 2>&1 || status=$?
[[ $status -eq 2 ]] || fail "bez argumentov $status"
echo "PASS usage"

: >"$log"
bash hooks/ops/websupport-ssh.sh -G websupport >/dev/null
[[ ! -s "$log" ]] || fail "voľba -G nesmie otvoriť spojenie"
printf 'retry' | TEST_RETRY=1 bash hooks/ops/websupport-ssh.sh websupport true
[[ $(grep -c '^CALL' "$log") -eq 3 ]] || fail "chýba druhá skúška"
[[ $(tail -1 "$log") == *HostName=203.0.113.11* ]] || fail "neoverený cieľ"
[[ $(cat "$stdin_log") == retry ]] || fail "opakovaná skúška spotrebovala vstup"
echo "PASS config and fallback"
