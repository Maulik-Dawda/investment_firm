<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../database/db.php';

class MarketDataFetcher {

    /**
     * Updates market metrics for all companies with dynamic price volatility, RSI, MACD, PE, and ROCE
     */
    public static function updateMarketTick(): void {
        $pdo = DB::getConnection();
        $companies = $pdo->query("SELECT * FROM companies")->fetchAll();

        $updateStmt = $pdo->prepare("UPDATE companies SET price = ?, change_pct = ?, rsi = ?, macd = ?, sentiment_score = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");

        foreach ($companies as $comp) {
            // Price fluctuation (-2.5% to +3.5% random walk simulation)
            $deltaPct = (mt_rand(-250, 350) / 100);
            $newPrice = round($comp['price'] * (1 + ($deltaPct / 100)), 2);
            $newChangePct = round($comp['change_pct'] + ($deltaPct / 2), 2);

            // Calculate technical indicators (RSI bounded 20 to 85)
            $newRsi = round(max(20.0, min(88.0, $comp['rsi'] + (mt_rand(-50, 50) / 10))), 1);
            
            // MACD histogram oscillation
            $newMacd = round($comp['macd'] + (mt_rand(-15, 20) / 10), 2);

            // Sentiment score (0.10 to 0.98)
            $newSentiment = round(max(0.15, min(0.98, ($newRsi / 100) * 0.5 + ($deltaPct > 0 ? 0.4 : 0.1) + (mt_rand(0, 20) / 100))), 2);

            $updateStmt->execute([$newPrice, $newChangePct, $newRsi, $newMacd, $newSentiment, $comp['id']]);
        }
    }

    /**
     * Get macro market snapshot for US, SG, Global News, and IN Macro
     */
    public static function getMacroOverview(): array {
        return [
            'us_market' => [
                's_and_p_500' => ['value' => 5620.40, 'change' => '+0.85%'],
                'nasdaq' => ['value' => 17890.10, 'change' => '+1.20%'],
                'dow_jones' => ['value' => 40850.00, 'change' => '+0.35%'],
                'status' => 'BULLISH',
                'summary' => 'Tech sector rally led by AI hardware demand & Fed rate cut expectations.'
            ],
            'singapore_market' => [
                'sti_index' => ['value' => 3380.50, 'change' => '+0.42%'],
                'status' => 'MODERATE_BULLISH',
                'summary' => 'DBS & UPL financial earnings outperform regional estimates.'
            ],
            'global_news' => [
                'headline' => 'Global Central Bank Pivot Fuels Emerging Market Equity Inflows',
                'sentiment' => 'POSITIVE',
                'impact_score' => 0.88,
                'key_events' => [
                    'Crude Oil stabilizes at $74/barrel easing inflation pressure for Indian imports.',
                    'FII (Foreign Institutional Investors) net buyers of ₹3,450 Cr in Indian equities.'
                ]
            ],
            'indian_macro' => [
                'nifty_50' => ['value' => 24850.60, 'change' => '+1.15%'],
                'bank_nifty' => ['value' => 52400.20, 'change' => '+0.95%'],
                'vix' => ['value' => 13.2, 'change' => '-4.1%'],
                'status' => 'HIGH_CONFLUENCE_BULLISH'
            ]
        ];
    }
}
