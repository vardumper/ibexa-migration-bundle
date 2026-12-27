<?php

namespace vardumper\IbexaMigrationBundle\Core\FieldHandler;

use vardumper\IbexaMigrationBundle\API\ReferenceResolverInterface;

abstract class AbstractFieldHandler
{
    /** @var ReferenceResolverInterface $referenceResolver */
    protected $referenceResolver;

    public function setReferenceResolver(ReferenceResolverInterface $referenceResolver)
    {
        $this->referenceResolver = $referenceResolver;
    }
}
