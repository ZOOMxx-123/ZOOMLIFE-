<?php
declare(strict_types=1);
namespace App\Domain\Gamification\DTOs;
final class XpAwardData
{
    public function __construct(
        public readonly int    $userId,
        public readonly int    $amount,
        public readonly string $reason,
        public readonly ?int   $taskId = null,
    ) {}
}