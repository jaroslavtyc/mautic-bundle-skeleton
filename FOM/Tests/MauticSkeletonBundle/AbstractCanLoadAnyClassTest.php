<?php
namespace FOM\Tests\MauticSkeletonBundle;

use PHPUnit\Framework\TestCase;

abstract class AbstractCanLoadAnyClassTest extends TestCase
{
    /** Templates, assets, translations, tests and fixtures: not classes a plugin builds on, and they need Mautic dev dependencies. */
    const SKIPPED_FOLDERS = ['Assets', 'DataFixtures', 'Test', 'Tests', 'Translations', 'Views'];

    protected function I_can_load_any_class_from($testedDir, $testedNamespace)
    {
        self::assertDirectoryExists($testedDir);
        foreach (\scandir($testedDir, SCANDIR_SORT_ASCENDING) as $file) {
            $path = $testedDir . DIRECTORY_SEPARATOR . $file;
            if ($file === '.' || $file === '..' || \in_array($file, self::SKIPPED_FOLDERS, true)) {
                continue;
            }
            if (\is_dir($path)) {
                if (!\preg_match('~^[A-Z]~', $file)) {
                    continue;
                }
                $this->I_can_load_any_class_from($path, $testedNamespace . '\\' . $file);
            } elseif (\preg_match('~^(?<className>[A-Z]\w+)\.php$~', $file, $matches)) {
                $className = $testedNamespace . '\\' . $matches['className'];
                self::assertTrue(
                    \class_exists($className) || \interface_exists($className) || \trait_exists($className),
                    $className
                );
            }
        }
    }
}
