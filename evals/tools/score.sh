#!/bin/sh
# Usage: sh tools/score.sh <unit> <test file>
# Scores a test file written for one unit: whether PHPStan accepts it, whether it passes against the
# correct implementation, and which wrong implementations it kills.
set -u

unit=units/$1
test_file=$2

run_tests() {
  EVAL_IMPLEMENTATION=$1 vendor/bin/phpunit --bootstrap tools/bootstrap.php "$test_file" >/dev/null 2>&1
}

if vendor/bin/phpstan analyse --no-progress --error-format=raw "$unit/impl/correct.php" "$test_file"; then
  echo "phpstan: pass"
else
  echo "phpstan: fail"
fi

if ! run_tests "$unit/impl/correct.php"; then
  echo "correct: fail, so the tests are wrong and the mutants aren't scored"
  exit 1
fi
echo "correct: pass"

killed=0
total=0
for mutant in "$unit"/impl/mutants/*.php; do
  total=$((total + 1))
  if run_tests "$mutant"; then
    echo "survived: $(basename "$mutant" .php)"
  else
    killed=$((killed + 1))
    echo "killed: $(basename "$mutant" .php)"
  fi
done
echo "score: $killed/$total"
