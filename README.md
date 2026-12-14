## Example

```php
<?php
 namespace MauticPlugin\VocativeBundle;
 
 use Mautic\PluginBundle\Bundle\PluginBundleBase;
 
 class VocativeBundle extends PluginBundleBase
 {
 
 }
```
*Try that in your IDE without the PluginBundleBase class available. Pain in the %body_part%.*

## Purpose
By fetching this skeleton to your code, the problem is solved.
Your IDE will finally get access to all those classes you are inheriting from.

## Usage

Every version of this skeleton is pinned to one Mautic version of the same number:
skeleton `2.16.5` gives you `mautic/core` `2.16.5`, skeleton `3.3.5` gives you `mautic/core` `3.3.5`.
Available: Mautic 1.2.4 to 2.11.0 (older releases) and 2.12.2, 2.13.1, 2.14.2, 2.15.3, 2.16.5, 3.0.2, 3.1.2, 3.2.5, 3.3.5.
For Mautic 4 and newer use [`mautic/core-lib`](https://packagist.org/packages/mautic/core-lib) instead.

Old Mautic can not be installed by today's Composer from Packagist alone, and Composer reads the needed settings from
**your** `composer.json` only (not from a dependency's), so add these to it:

```json
{
  "repositories": [
    {"type": "git", "url": "https://github.com/mautic/BazingaOAuthServerBundle.git"},
    {"type": "git", "url": "https://github.com/mautic/intl.git"},
    {"type": "package", "package": {"name": "mautic/grapejs-builder", "version": "1.0-RC4", "type": "mautic-plugin",
      "source": {"url": "https://github.com/mautic/plugin-grapesjs-builder.git", "type": "git", "reference": "1.0-RC4"},
      "require": {"composer/installers": "~1.0"}, "extra": {"installer-name": "GrapesJsBuilderBundle"}}}
  ],
  "require-dev": {
    "friendsofmautic/bundle-skeleton": "3.3.5"
  },
  "minimum-stability": "dev",
  "prefer-stable": true,
  "config": {
    "platform": {"php": "7.4.99"},
    "allow-plugins": false,
    "policy": {"advisories": {"block": false}}
  }
}
```

- `platform.php` lets Composer install Mautic even when you run a newer PHP: set it to the highest PHP the chosen Mautic
  allows (7.1.99 for Mautic 2.12–2.14, 7.2.99 for 2.15, 7.3.99 for 2.16–3.1, 7.4.99 for 3.2–3.3); your other
  dependencies are then resolved for that PHP too
- the repositories host Mautic's own forks it depends on (`mautic/grapejs-builder` is needed by Mautic 3.3 only)
- `minimum-stability` because Mautic requires a development branch of `willdurand/oauth-server-bundle`
- `policy.advisories.block: false` because Composer refuses to install packages with known security advisories, and every
  old Mautic (with many of its dependencies) has some; this switches the protection off for **every** package of your
  project, so keep the skeleton in a plugin's own development repository, never in a project you deploy, and never run
  such Mautic in production
- `allow-plugins: false` keeps Mautic's Composer plugins from installing its own plugins into your project
- if your PHP lacks extensions Mautic needs at runtime (`bcmath`, `imap`, `intl`…), add `--ignore-platform-req=ext-*` to `composer update`; your IDE and static analysis do not need them

Then:
 - copy & paste whole *MauticSkeletonBundle* under name of **your** bundle name to a place you want
 - replace in the copied *MauticSkeletonBundle* the *Skeleton* word in every place by **your** bundle name
 - get inspired by EventListener\WhyMeSubscriber and **remove it**, or **rewrite**
 - on Mautic 3 an integration (like Integration\HealthySkeletonIntegration) loads only when it is registered as service
   `mautic.integration.<name>` under `services.integrations` in *Config/config.php*, with the constructor arguments
   its parent `AbstractIntegration` needs in that Mautic version (see Mautic's own plugins for examples)

## Development

`make test-all` runs the tests in Docker on the lowest and highest PHP the pinned Mautic allows
(listed in `.github/php-versions.json`), `make test PHP=7.1` on one of them.

## Troubleshooting
 If any error happens, check the logs for what happened.
 
 1. they are placed in app/logs dir in your Mautic, like `/var/www/mautic/app/logs/mautic_prod-2016-02-19.php` for example
 2. or, if they are more fatal or just Mautic does not catch them (error 500), see your web-server logs, like `/var/log/apache2/error.log`

## Technical details
This library provides [Mautic](https://www.mautic.org/) code by [composer](https://getcomposer.org/) ([packagist.org](https://packagist.org/) respectively),

# Hint for mautic Twig plugin
If you are going to create a Mautic plugin for [Twig](https://twig.symfony.com/doc/2.x/), a good start can be [mautic-twig-plugin-skeleton](https://github.com/dongilbert/mautic-twig-plugin-skeleton).
