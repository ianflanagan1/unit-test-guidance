# unit-test-guidance

Guidance for writing unit tests, to be imported into the skills and prompts that generate them.

## Checks

The git pre-commit hook, `.githooks/pre-commit`, which `task setup` turns on, runs `task pre-commit`. That task refuses to run while the working tree has unstaged changes or untracked files, so commit with `git add -A && git commit -m "…"`.

Run each as `devbox run -- task <name>`:

| Task | Runs |
|---|---|
| `fix`, `fix:check`, `lint`, `analyze`, `test:unit`, `test:all` | Nothing yet: the repository holds only documents |
| `pre-commit` | Refuses unless everything is staged, then `fix`, `lint`, `analyze`, `test:unit`, then `git add -A`; the hook and `task pool:land` run it |
| `check` | `fix:check`, `lint`, `analyze`, `test:all`; for CI |

`evals/` is a project of its own, with its own `Taskfile.yml` and `devbox.json`; these tasks leave it alone, since its runs call a model. See `evals/README.md`.

Parallel agent sessions each work in a slot of the worktree pool (`task pool:start`; see `~/projects/go/pool-worktrees/README.md`), configured by `.config/pool-worktrees.toml`. A slot is at `~/pool-worktrees/claude/unit-test-guidance/slot-NN`, so a path to anything outside the repository must not be relative.

@~/projects/go/pool-worktrees/AGENT.md
