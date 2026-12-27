<?php

namespace vardumper\IbexaMigrationBundle\API;

use vardumper\IbexaMigrationBundle\API\Exception\LoopBreakException;
use vardumper\IbexaMigrationBundle\API\Exception\LoopContinueException;
use vardumper\IbexaMigrationBundle\API\Exception\MigrationAbortedException;
use vardumper\IbexaMigrationBundle\API\Exception\MigrationStepSkippedException;
use vardumper\IbexaMigrationBundle\API\Exception\MigrationSuspendedException;
use vardumper\IbexaMigrationBundle\API\Value\MigrationStep;

/**
 * Interface that all migration definition handlers need to implement.
 *
 * @todo we should add here the methods that allow validation of a $dsl...
 */
interface ExecutorInterface
{

    /**
     * Returns the list of supported types of actions (the 'type' key in the yml files)
     *
     * @return string[]
     */
    public function supportedTypes();

    /**
     * Executes a single action in a migration
     *
     * @param MigrationStep $step
     * @return mixed the results of the execution step are wrapped in an event which can be listened to
     * @throws LoopBreakException
     * @throws LoopContinueException
     * @throws MigrationAbortedException
     * @throws MigrationStepSkippedException
     * @throws MigrationSuspendedException
     * @throws \Exception
     */
    public function execute(MigrationStep $step);
}
