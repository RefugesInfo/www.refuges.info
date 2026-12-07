#!/bin/bash
# Affiche "5h=NN hebdo=NN" (en %) ; code retour 0 si les deux sont < SEUIL (défaut 60), 1 sinon, 2 si indisponible.
# Usage : quotas.sh [seuil]
SEUIL="${1:-60}"
claude -p ok --model haiku --output-format stream-json --verbose 2>/dev/null | python3 -I -c '
import sys, json
seuil = float(sys.argv[1]); h5 = hb = None
for l in sys.stdin:
    try: e = json.loads(l)
    except ValueError: continue
    if e.get("type") != "rate_limit_event": continue
    w = (e.get("rate_limit_info") or e).get("unifiedWindows") or e.get("unifiedWindows") or {}
    h5 = (w.get("five_hour") or {}).get("utilization", h5)
    hb = (w.get("seven_day") or {}).get("utilization", hb)
if h5 is None and hb is None:
    print("quotas indisponibles"); sys.exit(2)
p = lambda v: "?" if v is None else "%d" % round(v * 100)
print("5h=%s hebdo=%s" % (p(h5), p(hb)))
sys.exit(0 if all(v is None or v * 100 < seuil for v in (h5, hb)) else 1)
' "$SEUIL"
