<?php

declare(strict_types=1);

class Car
{
    public array $bookings = [];

    public function isAvailable(DateTime $start, DateTime $end): bool
    {
        if ($start > $end) {
            throw new InvalidArgumentException('Начало периода не может быть позже конца');
        }

        $requested = new Booking($start, $end);

        foreach ($this->bookings as $booking) {
            if ($requested->overlaps($booking)) {
                return false;
            }
        }

        return true;
    }
}
