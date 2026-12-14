# PHP versions this skeleton is tested on: the lowest and highest the required Mautic allows, from PHP 7.0 up.
PHP_VERSIONS := $(shell tr -d '[]",' < .github/php-versions.json)
PHP ?= $(lastword $(PHP_VERSIONS))
# One vendor directory per PHP version, so switching versions needs no reinstall.
VAR_DIR = var/php-$(PHP)
DOCKER_RUN = docker run --rm --user $(shell id -u):$(shell id -g) --volume "$(CURDIR)":/app --workdir /app \
	--env COMPOSER_VENDOR_DIR=$(VAR_DIR)/vendor
# Composer runs in its own image (git and unzip included, which old Debian-based PHP images
# can no longer install) and resolves dependencies for the target PHP through platform.php.
# Tests only load Mautic classes, so the PHP extensions Mautic needs at runtime are not required.
COMPOSER_RUN = $(DOCKER_RUN) --env COMPOSER_HOME=/app/$(VAR_DIR)/composer-home \
	--env COMPOSER_CACHE_DIR=/app/var/composer-cache --env COMPOSER_ROOT_VERSION=dev-master composer:2

.PHONY: help install test test-all ci shell

help:
	@echo "make test PHP=7.1   run the tests on one PHP version (default $(PHP))"
	@echo "make test-all       run the tests on PHP $(PHP_VERSIONS)"
	@echo "make ci             everything CI runs"

install:
	$(COMPOSER_RUN) composer config --global platform.php $(PHP).99
	$(COMPOSER_RUN) composer update --no-interaction --no-progress --quiet --ignore-platform-req='ext-*'

test: install
	$(DOCKER_RUN) php:$(PHP)-cli php $(VAR_DIR)/vendor/bin/phpunit

test-all:
	@for version in $(PHP_VERSIONS); do \
		echo "=== PHP $$version"; \
		$(MAKE) --no-print-directory test PHP=$$version || exit 1; \
	done

ci: test-all

shell:
	docker run --rm --interactive --tty --user $(shell id -u):$(shell id -g) --volume "$(CURDIR)":/app --workdir /app \
		--env COMPOSER_VENDOR_DIR=$(VAR_DIR)/vendor php:$(PHP)-cli bash
