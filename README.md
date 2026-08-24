# investment_firm

An AI-Powered 24/7 Animated Virtual Office Investment Firm Web Application built in PHP.

## Executive Leadership & Hierarchy

- **Maulik** — Head of Office / CEO & Master AI Strategist.
- **Department Boss** — Oversees 10 Team Heads, processing multi-sector Deep Learning matrices.
- **Team Heads** — 1 Team Head for every 5 Company Analysts, aggregating real-time technical & sentiment analytics.
- **Market Specialists**:
  - **American Share Market Specialist** (NYSE / NASDAQ)
  - **Singapore Share Market Specialist** (SGX)
  - **Global News & Geopolitics Specialist**
  - **Indian Stock Market Macro Specialist**
- **Company Analysts**: Dedicated Virtual Analysts assigned to top Indian Stock Market (NSE / BSE) listed companies (e.g. Reliance, TCS, HDFC Bank, Infosys, ICICI, etc.). Each analyst inspects Screener fundamental metrics, TradingView technical indicators, live price action, and news feeds.

## AI & Deep Learning Model Architecture
- **Data Sources**: Simulated & live feeds from NSE, BSE, Screener.in, TradingView, and financial news.
- **95%+ Probability Target Engine**: Deep Neural Network signal filter requiring high confluence across RSI, MACD crossovers, fundamental ROCE/PE metrics, sector cluster momentum, and macro sentiment before Maulik emits a Buy/Sell signal with target price, stop loss, expected return %, and holding period.

## Getting Started

1. **Initialize Database & Seed Virtual Office**:
   ```bash
   php bin/worker.php --init
   ```

2. **Run Initial AI Market Scan & Signal Tick**:
   ```bash
   php bin/worker.php --once
   ```

3. **Start the PHP Development Server**:
   ```bash
   php -S localhost:8000
   ```

4. **Launch 24/7 Background Live Daemon**:
   ```bash
   php bin/worker.php --daemon
   ```
