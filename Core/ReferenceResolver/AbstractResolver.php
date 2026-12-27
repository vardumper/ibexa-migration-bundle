<?php

namespace vardumper\IbexaMigrationBundle\Core\ReferenceResolver;

use vardumper\IbexaMigrationBundle\API\EmbeddedReferenceResolverInterface;

abstract class AbstractResolver extends PrefixBasedResolver implements EmbeddedReferenceResolverInterface
{
    use EmbeddedRegexpReferenceResolverTrait;
}
