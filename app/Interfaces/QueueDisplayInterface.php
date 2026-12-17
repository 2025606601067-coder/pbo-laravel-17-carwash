<?php

declare(strict_types=1);

namespace App\Interfaces;

interface QueueDisplayInterface
{
    /**
     * Mengembalikan struktur data kartu untuk Live Bay Queue Board.
     *
     * @return array<string, mixed>
     */
    public function toDisplayCard(): array;

    /**
     * Label status antrean yang terbaca manusia.
     */
    public function getStatusLabel(): string;

    /**
     * Bobot prioritas antrean (Member Platinum/Gold mendapat prioritas lebih tinggi).
     */
    public function getPriorityWeight(): int;
}