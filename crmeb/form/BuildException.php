<?php


namespace crmeb\form;


use Throwable;

/**
 * Class BuildException
 * @package crmeb\form
 */
class BuildException extends \RuntimeException
{
    public function __construct($message = "", $code = 0, Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
