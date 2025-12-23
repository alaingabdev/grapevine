<?php

namespace modmore\Commerce\Services;

use Parsedown;

final class Markdown
{
    public static function text(string $message): string
    {
        return self::parser()->text($message);
    }

    public static function inline(string $message): string
    {
        return self::parser()->line($message);
    }

    private static function parser(): Parsedown
    {
        $markdown = new Parsedown();
        $markdown->setSafeMode(true);
        $markdown->setBreaksEnabled(true);
        return $markdown;
    }
}
