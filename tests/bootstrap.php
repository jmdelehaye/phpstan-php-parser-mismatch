<?php

require __DIR__ . '/../vendor/autoload.php';

// Any project code that uses nikic/php-parser before PHPStan boots, e.g. a code generator.
(new PhpParser\ParserFactory())->createForHostVersion()->parse('<?php $a->b();');
