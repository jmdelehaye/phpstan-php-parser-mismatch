# phpstan-php-parser-mismatch

Minimal reproduction: `phpstan/phpstan` 2.3.7 bundles an unprefixed nikic/php-parser 5.9.0 in its PHAR
and calls `isPartialFunctionApplication()`, added in 5.9.0, but its `composer.json` does not declare it.
When a project's own older nikic/php-parser is loaded first, `RuleTestCase` crashes.

```bash
docker run --rm -u "$(id -u):$(id -g)" -v "$PWD:/app" -w /app composer:2 composer install
docker run --rm -u "$(id -u):$(id -g)" -v "$PWD:/app" -w /app composer:2 vendor/bin/phpunit --bootstrap tests/bootstrap.php tests
```

Expected with nikic/php-parser 5.7.0 or 5.8.0:

```
Error: Call to undefined method PhpParser\Node\Expr\MethodCall::isPartialFunctionApplication()
```

The test passes with nikic/php-parser 5.9.0 (`composer require --dev nikic/php-parser:5.9.0`), or when
`tests/bootstrap.php` does not use nikic/php-parser before PHPStan boots.
