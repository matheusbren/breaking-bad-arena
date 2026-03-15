<?php
class InvalidActionException extends Exception
{
    public function __construct(string $message)
    {
        parent::__construct($message);
    }

    public function getFormattedMessage(): string
    {
        return "\033[31m[ERRO] " . $this->getMessage() . "\033[0m";
    }
}