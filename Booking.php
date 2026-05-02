<?php

declare(strict_types=1);

class Booking
{
    public function __construct(
        public DateTime $startDate,
        public DateTime $endDate,
    ) {
        if ($this->startDate > $this->endDate) {
            throw new InvalidArgumentException('startDate не может быть позже endDate');
        }
    }

    public function getDays(): int
    {
        $start = clone $this->startDate;
        $start->setTime(0, 0, 0);
        $end = clone $this->endDate;
        $end->setTime(0, 0, 0);

        return (int) $start->diff($end)->days + 1;
    }
    
    public function overlaps(Booking $other): bool
    {
        return $this->startDate <= $other->endDate && $other->startDate <= $this->endDate;
    }
}
