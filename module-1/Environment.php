<?php
declare(strict_types=1);

enum Environment : string {
    case Local = 'local';
    case Staging = 'staging';
    case Production = 'production';
}