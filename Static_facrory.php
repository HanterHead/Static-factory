<?php

interface Worker
{
    public function work();
}

class Developer implements Worker
{
    public function work()
    {
        var_dump('Developer');
    }
}

class Designer implements Worker
{
    public function work()
    {
        var_dump('Designer');
    }
}

class WorkerFactory
{
    public static function make($workerTitle): ?Worker
    {
        $clasName = strtoupper($workerTitle);

        if (class_exists($clasName)) {
            return new $clasName();
        }
        return null;
    }
}

$developer = WorkerFactory::make('developer');
$developer->work();