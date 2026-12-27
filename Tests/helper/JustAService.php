<?php

namespace vardumper\IbexaMigrationBundle\Tests\helper;

use vardumper\IbexaMigrationBundle\API\Exception\MigrationAbortedException;

class JustAService
{
    public function echoBack($string)
    {
        return $string;
    }

    public function throwMigrationAbortedException($msg)
    {
        throw  new MigrationAbortedException($msg);
    }
}
