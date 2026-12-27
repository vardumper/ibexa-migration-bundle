<?php

namespace vardumper\IbexaMigrationBundle\Tests\helper;

use vardumper\IbexaMigrationBundle\API\Event\BeforeStepExecutionEvent;

class BeforeStepExecutionListener
{
    static $executions = 0;

    public function onBeforeStepExecution(BeforeStepExecutionEvent $event)
    {
        self::$executions++;
    }

    public static function getExecutions()
    {
        return self::$executions;
    }
}
