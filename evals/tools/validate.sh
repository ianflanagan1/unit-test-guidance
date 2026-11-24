#!/bin/sh
# Checks every unit is fit to score against: each implementation passes PHPStan, the correct one
# passes every probe, and each wrong one fails at least one, so no wrong one is equivalent to it.
set -u

failed=0
for unit in units/*/; do
  unit=${unit%/}
  echo "== $(basename "$unit")"
  for implementation in "$unit"/impl/correct.php "$unit"/impl/mutants/*.php; do
    vendor/bin/phpstan analyse --no-progress --error-format=raw "$implementation" || {
      echo "  PHPStan rejects $implementation"
      failed=1
    }
  done
  if php tools/probe.php "$unit/impl/correct.php" "$unit/probes.php"; then
    echo "  correct passes every probe"
  else
    echo "  correct fails the probes above"
    failed=1
  fi
  for mutant in "$unit"/impl/mutants/*.php; do
    if php tools/probe.php "$mutant" "$unit/probes.php" 2>/dev/null; then
      echo "  $(basename "$mutant" .php) passes every probe, so nothing shows it is wrong"
      failed=1
    else
      echo "  $(basename "$mutant" .php) fails a probe"
    fi
  done
done
exit "$failed"
