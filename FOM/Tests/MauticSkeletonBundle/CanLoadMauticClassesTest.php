<?php
namespace FOM\Tests\MauticSkeletonBundle;

class CanLoadMauticClassesTest extends AbstractCanLoadAnyClassTest
{
    /**
     * @test
     * @dataProvider provideBundlesPluginsBuildOn
     */
    public function I_can_load_any_class_of_mautic_bundle($bundleName)
    {
        $this->I_can_load_any_class_from(
            FOM_TESTS_VENDOR_DIR . '/mautic/core/app/bundles/' . $bundleName,
            'Mautic\\' . $bundleName
        );
    }

    public function provideBundlesPluginsBuildOn()
    {
        return [
            ['ApiBundle'],
            ['CoreBundle'],
            ['DynamicContentBundle'],
            ['EmailBundle'],
            ['LeadBundle'],
            ['PluginBundle'],
        ];
    }

    /**
     * @test
     */
    public function I_can_load_any_class_of_skeleton_bundle()
    {
        $this->I_can_load_any_class_from(
            __DIR__ . '/../../MauticSkeletonBundle',
            'MauticPlugin\MauticSkeletonBundle'
        );
    }
}
