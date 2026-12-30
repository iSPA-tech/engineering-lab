.DEFAULT_GOAL := help
.PHONY: help doctor verify lab

LAB ?=

help: ## List the available commands
	@awk -F ':.*## ' '/^[a-z]+:.*## / { printf "  make %-10s %s\n", $$1, $$2 }' $(MAKEFILE_LIST)
	@printf '\n  Example: make lab LAB=SE-001\n'

doctor: ## Check the tools on this machine
	@bash scripts/doctor.sh

verify: ## Run every repository check
	@bash scripts/verify.sh

lab: ## Show a lab's status and run its starter (LAB=SE-001)
	@bash scripts/lab.sh "$(LAB)"
