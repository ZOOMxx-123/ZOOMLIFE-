<?php
declare(strict_types=1);
namespace App\Domain\Scoring\Services;
use App\Domain\Scoring\DTOs\DailyLogData;
use App\Domain\Scoring\DTOs\ScoringResult;
final class DailyScoreCalculator
{
    private const MAX_SCORE         = 20.0;
    private const MIN_SCORE         = 0.0;
    private const WEIGHT_COMPLETION = 0.50;
    private const WEIGHT_TIMELINESS = 0.25;
    private const WEIGHT_CRITICAL   = 0.25;
    private const PENALTY_CRITICAL  = 3.0;
    private const BONUS_PERFECT     = 2.0;

    public function calculate(DailyLogData $data): ScoringResult
    {
        $c   = $this->calcCompletion($data);
        $t   = $this->calcTimeliness($data);
        $k   = $this->calcCritical($data);
        $raw = $c + $t + $k;
        $pen = $data->tasksSkippedCritical * self::PENALTY_CRITICAL;
        $bon = ($data->tasksTotal > 0 && $data->tasksCompleted === $data->tasksTotal)
             ? self::BONUS_PERFECT : 0.0;
        $final = min(self::MAX_SCORE, max(self::MIN_SCORE, $raw - $pen + $bon));
        return new ScoringResult(
            rawScore:   round($raw, 2),
            penalties:  round($pen, 2),
            bonuses:    round($bon, 2),
            finalScore: round($final, 2),
            breakdown:  ['completion' => $c, 'timeliness' => $t, 'critical' => $k],
        );
    }

    private function calcCompletion(DailyLogData $d): float
    {
        if ($d->tasksTotal === 0) return 0.0;
        return ($d->tasksCompleted / $d->tasksTotal) * self::WEIGHT_COMPLETION * self::MAX_SCORE;
    }

    private function calcTimeliness(DailyLogData $d): float
    {
        if ($d->tasksWithTime === 0) return self::WEIGHT_TIMELINESS * self::MAX_SCORE;
        return ($d->tasksOnTime / $d->tasksWithTime) * self::WEIGHT_TIMELINESS * self::MAX_SCORE;
    }

    private function calcCritical(DailyLogData $d): float
    {
        if ($d->tasksCriticalTotal === 0) return self::WEIGHT_CRITICAL * self::MAX_SCORE;
        return ($d->tasksCriticalDone / $d->tasksCriticalTotal) * self::WEIGHT_CRITICAL * self::MAX_SCORE;
    }
}