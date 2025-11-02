function generateAIPrediction($history) {
    if (!$history || count($history) === 0) {
        return [
            'prediction' => 'SMALL',
            'confidence' => 50,
            'pattern' => 'UNKNOWN'
        ];
    }

    $recent = array_slice($history, 0, 20);
    $bigCount = 0;
    $streak = 1;
    $last = $recent[0]['isBig'];
    $maxStreak = 1;

    foreach ($recent as $i => $item) {
        if ($item['isBig'] === 'BIG') $bigCount++;
        if ($i > 0) {
            if ($item['isBig'] === $recent[$i - 1]['isBig']) {
                $streak++;
                $maxStreak = max($maxStreak, $streak);
            } else {
                $streak = 1;
            }
        }
    }

    $trend = ($bigCount / count($recent)) * 100;
    $prediction = $trend > 50 ? 'BIG' : 'SMALL';

    // Reverse streak pattern: if last 3 same, predict opposite
    if ($maxStreak >= 3) {
        $prediction = ($last === 'BIG') ? 'SMALL' : 'BIG';
    }

    // Confidence based on trend strength and streak length
    $confidence = round(min(100, abs($trend - 50) * 2 + $maxStreak * 5));

    updateStats('predictions_made');

    return [
        'prediction' => $prediction,
        'confidence' => $confidence,
        'trend_analysis' => [
            'big_percentage' => round($trend, 2),
            'small_percentage' => round(100 - $trend, 2),
            'streak_strength' => $maxStreak,
            'pattern' => $maxStreak >= 4 ? 'STRONG_STREAK' : ($trend > 60 ? 'TREND_BIG' : ($trend < 40 ? 'TREND_SMALL' : 'BALANCED'))
        ]
    ];
}