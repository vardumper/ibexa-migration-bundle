<?php

namespace vardumper\IbexaMigrationBundle;

use vardumper\IbexaMigrationBundle\DependencyInjection\CompilerPass\TaggedServicesCompilerPass;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\HttpKernel\Bundle\Bundle;

class IbexaMigrationBundle extends Bundle
{
    public function getName(): string
    {
        // Distinct from ibexa/migrations' IbexaMigrationBundle so both can be
        // enabled in the same kernel (e.g. Cohesivo installs).
        return 'VardumperIbexaMigrationBundle';
    }

    public function build(ContainerBuilder $container): void
    {
        parent::build($container);

        $container->addCompilerPass(new TaggedServicesCompilerPass());
    }
}
