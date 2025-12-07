<?php
defined('_JEXEC') or die;

class ModHelloWorldHelper
{
    public static function getGreeting($params)
    {
        // Get the 'greeting' param from the module settings
        return $params->get('greeting', 'Hello, Joomla!');
    }
}
