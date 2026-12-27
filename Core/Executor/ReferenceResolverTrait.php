<?php

namespace vardumper\IbexaMigrationBundle\Core\Executor;

use vardumper\IbexaMigrationBundle\API\Collection\AbstractCollection;
use vardumper\IbexaMigrationBundle\API\Exception\InvalidMatchResultsNumberException;
use vardumper\IbexaMigrationBundle\API\Exception\InvalidStepDefinitionException;
use vardumper\IbexaMigrationBundle\API\ReferenceResolverInterface;
use vardumper\IbexaMigrationBundle\API\Value\MigrationStep;

/**
 * A trait, used by Executors, which has code useful to resolve references
 */
trait ReferenceResolverTrait
{
    /** @var ReferenceResolverInterface */
    protected $referenceResolver;

    protected function resolveReference($identifier)
    {
        return $this->referenceResolver->resolveReference($identifier);
    }

    /**
     * @todo should be moved into the reference resolver classes
     */
    protected function resolveReferencesRecursively($value)
    {
        if (is_array($value)) {
            foreach ($value as $key => $values) {
                $value[$key] = $this->resolveReferencesRecursively($values);
            }
            return $value;
        } else {
            return $this->resolveReference($value);
        }
    }
}
