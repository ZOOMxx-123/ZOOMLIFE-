<?php
declare(strict_types=1);
namespace App\Domain\Scoring\DTOs;
final class ScoringResult
{
    public function __construct(
        public readonly float $rawScore,
        public readonly float $penalties,
        public readonly float $bonuses,
        public readonly float $finalScore,
        public readonly array $breakdown,
    ) {}

    public function toArray(): array
    {
        return [
            'raw_score'   => $this->rawScore,
            'penalties'   => $this->penalties,
            'bonuses'     => $this->bonuses,
            'final_score' => $this->finalScore,
            'breakdown'   => $this->breakdown,
        ];
    }
}