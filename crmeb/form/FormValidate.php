<?php


namespace crmeb\form;


/**
 * Class FormValidate
 * @package crmeb\form
 */
class FormValidate extends \RuntimeException
{
    public function __construct($message = "", $code = 0, Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
