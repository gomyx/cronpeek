# cronpeek

Experimental. Give it a crontab line like `*/15 9-17 * * 1-5` and a start time, get back the upcoming run times. No daemon, no dependencies.

Status: experimental, written as a small learning project. The API may change; pin a version if you use it.

## Install

```
composer require gomyx/cronpeek
```

Requires PHP 8.1 or newer. No other dependencies.

## Usage

```php
use CronPeek\Schedule;

$s = new Schedule('*/15 9-17 * * 1-5');
foreach ($s->next(new DateTimeImmutable()) as $t) echo $t->format('c'), "\n";
```

## Tests

```
composer test
```

The test script exits non-zero on failure, so it can run in CI as is.

## License

MIT
