<?php

declare(strict_types=1);

enum DatabaseDriver: string
{
    case Sqlite = 'sqlite';
    case MySql = 'mysql';
    case MsSql = 'mssql';
    case Postgresql = 'postgresql';
    case MongoDB = 'mongodb';
}
