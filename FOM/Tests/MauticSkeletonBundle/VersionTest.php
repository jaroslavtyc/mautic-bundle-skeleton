<?php
namespace FOM\Tests\MauticSkeletonBundle;

use PHPUnit\Framework\TestCase;

class VersionTest extends TestCase
{
    /**
     * @test
     */
    public function Skeleton_allows_lowest_php_version_mautic_allows()
    {
        $mauticLowestPhp = $this->getLowestVersion($this->getPhpRequirement(FOM_TESTS_VENDOR_DIR . '/mautic/core/composer.json'));
        $skeletonLowestPhp = $this->getLowestVersion($this->getPhpRequirement(__DIR__ . '/../../../composer.json'));

        self::assertTrue(
            \version_compare($skeletonLowestPhp, $mauticLowestPhp, '<='),
            "Skeleton requires PHP $skeletonLowestPhp at least, but Mautic allows PHP $mauticLowestPhp already"
        );
    }

    private function getPhpRequirement($composerJsonPath)
    {
        self::assertFileExists($composerJsonPath);
        $composerSettings = \json_decode(\file_get_contents($composerJsonPath), true /* as array */);
        self::assertNotEmpty($composerSettings['require']['php'], "No PHP requirement in $composerJsonPath");

        return $composerSettings['require']['php'];
    }

    private function getLowestVersion($versionConstraint)
    {
        self::assertSame(
            1,
            \preg_match('~(?<major>\d+)\.(?<minor>\d+)(?:\.(?<patch>\d+))?~', $versionConstraint, $matches),
            "Can not find a version in PHP requirement '$versionConstraint'"
        );

        return $matches['major'] . '.' . $matches['minor'] . '.' . (isset($matches['patch']) ? $matches['patch'] : '0');
    }
}
