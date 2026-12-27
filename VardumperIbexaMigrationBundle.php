<?php

namespace vardumper\IbexaMigrationBundle;

use vardumper\IbexaMigrationBundle\DependencyInjection\CompilerPass\TaggedServicesCompilerPass;
use vardumper\IbexaMigrationBundle\DependencyInjection\IbexaMigrationExtension;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\HttpKernel\Bundle\Bundle;

class VardumperIbexaMigrationBundle extends Bundle
{
    // Renamed from IbexaMigrationBundle so the bundle name is distinct from
    // ibexa/migrations' IbexaMigrationBundle and both can be enabled in the
    // same kernel (e.g. Cohesivo installs).
    public function getContainerExtension(): IbexaMigrationExtension
    {
        return new IbexaMigrationExtension();
    }

    public function build(ContainerBuilder $container): void
    {
        parent::build($container);

        $container->addCompilerPass(new TaggedServicesCompilerPass());
    }
}
