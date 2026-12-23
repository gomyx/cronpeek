<?php
declare(strict_types=1);
namespace CronPeek;

final class Schedule
{
    /** @var array<int, array<int,bool>> */
    private array $sets;

    public function __construct(string $expr)
    {
        $f = preg_split('/\s+/', trim($expr));
        if ($f === false || count($f) !== 5) { throw new \InvalidArgumentException('need 5 fields'); }
        $lim = [[0, 59], [0, 23], [1, 31], [1, 12], [0, 6]];
        $this->sets = [];
        foreach ($f as $i => $field) { $this->sets[$i] = self::parse($field, $lim[$i][0], $lim[$i][1]); }
    }

    /** @return array<int,bool> */
    private static function parse(string $field, int $lo, int $hi): array
    {
        $out = [];
        foreach (explode(',', $field) as $part) {
            $step = 1;
            if (str_contains($part, '/')) { [$part, $s] = explode('/', $part, 2); $step = max(1, (int) $s); }
            if ($part === '*') { [$a, $b] = [$lo, $hi]; }
            elseif (str_contains($part, '-')) { [$a, $b] = array_map('intval', explode('-', $part, 2)); }
            else { $a = $b = (int) $part; }
            if ($a < $lo || $b > $hi || $a > $b) { throw new \InvalidArgumentException("bad field: $field"); }
            for ($v = $a; $v <= $b; $v += $step) { $out[$v] = true; }
        }
        return $out;
    }

    public function matches(\DateTimeInterface $t): bool
    {
        return isset($this->sets[0][(int) $t->format('i')], $this->sets[1][(int) $t->format('G')],
            $this->sets[2][(int) $t->format('j')], $this->sets[3][(int) $t->format('n')], $this->sets[4][(int) $t->format('w')]);
    }

    /** @return list<\DateTimeImmutable> */
    public function next(\DateTimeImmutable $from, int $count = 5): array
    {
        $t = $from->setTime((int) $from->format('G'), (int) $from->format('i'))->modify('+1 minute');
        $out = [];
        for ($i = 0; $i < 527040 && count($out) < $count; $i++) {   // at most one year of minutes
            if ($this->matches($t)) { $out[] = $t; }
            $t = $t->modify('+1 minute');
        }
        return $out;
    }
}
