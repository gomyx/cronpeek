<?php
require __DIR__ . '/../src/Schedule.php';
use CronPeek\Schedule;
$s = new Schedule('*/15 9-17 * * 1-5');
$n = $s->next(new DateTimeImmutable('2026-12-25 08:50', new DateTimeZone('UTC')), 2); // Friday
$ok = $n[0]->format('Y-m-d H:i') === '2026-12-25 09:00' && $n[1]->format('H:i') === '09:15';
echo $ok ? "ok\n" : "FAIL\n"; exit($ok ? 0 : 1);
