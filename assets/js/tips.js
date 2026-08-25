/**
 * Maulik's Master AI Stock Tips Terminal & 1-Month Positional Swing Engine
 */

let activeTips = [];
let countdownSeconds = 300; // 5-minute countdown (300s)

document.addEventListener('DOMContentLoaded', () => {
    fetchTips();
    
    // Poll tips every 10 seconds to catch live updates
    setInterval(fetchTips, 10000);

    // 1-Second Countdown Timer Tick
    setInterval(tickCountdownTimer, 1000);
});

async function fetchTips() {
    try {
        const res = await fetch('api.php?action=get_tips');
        const data = await res.json();
        if (data.status === 'SUCCESS') {
            activeTips = data.tips;
            renderFeaturedBannerTip();
        }
    } catch (err) {
        console.error('Error fetching tips:', err);
    }
}

function tickCountdownTimer() {
    countdownSeconds--;
    if (countdownSeconds <= 0) {
        countdownSeconds = 300; // Reset to 5 minutes
        fetchTips();
        if (typeof fetchOfficeState === 'function') fetchOfficeState();
    }

    const minutes = Math.floor(countdownSeconds / 60);
    const seconds = countdownSeconds % 60;
    const formatted = `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;

    const timerEl = document.getElementById('scan-countdown-timer');
    if (timerEl) {
        timerEl.innerText = formatted;
    }
}

function renderFeaturedBannerTip() {
    const banner = document.getElementById('featured-tip-banner');
    if (!banner) return;

    if (!activeTips || activeTips.length === 0) {
        banner.innerHTML = `
            <div class="glass-panel p-4 rounded-xl text-center text-slate-400 text-sm">
                <i class="fas fa-microchip animate-pulse mr-2 text-amber-400"></i>
                Maulik Deep Learning Core scanning for 1-Month Positional Swing Targets... Next Scan in <span id="scan-countdown-timer" class="font-mono text-amber-400 font-bold">04:59</span>
            </div>
        `;
        return;
    }

    const tip = activeTips[0]; // Top latest live tip
    const probPct = (tip.win_probability * 100).toFixed(1);

    banner.innerHTML = `
        <div class="glass-panel-gold p-5 rounded-2xl relative overflow-hidden">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        <span class="bg-amber-500 text-slate-950 font-black text-xs px-3 py-1 rounded-full uppercase tracking-wider">
                            <i class="fas fa-calendar-check mr-1"></i>MAULIK 1-MONTH POSITIONAL SWING TIP
                        </span>
                        <span class="bg-emerald-500/20 text-emerald-300 border border-emerald-500/40 text-xs px-3 py-0.5 rounded-full font-bold">
                            <i class="fas fa-shield-alt mr-1"></i>${probPct}% WIN PROBABILITY
                        </span>
                        <span class="text-xs text-amber-400 bg-amber-950/80 px-2.5 py-0.5 rounded border border-amber-500/40 font-mono">
                            <i class="far fa-clock mr-1"></i>Next Scan: <span id="scan-countdown-timer" class="font-bold">04:59</span>
                        </span>
                    </div>
                    <h2 class="text-2xl font-extrabold text-white flex items-center gap-3 mt-2">
                        ${tip.company_name} <span class="text-amber-400">(${tip.stock_symbol})</span>
                        <span class="text-xs px-2.5 py-1 rounded bg-emerald-600 text-white font-extrabold">${tip.action}</span>
                    </h2>
                    <p class="text-xs text-slate-300 mt-2 max-w-3xl leading-relaxed">${tip.rationale}</p>
                </div>

                <div class="flex items-center space-x-4 bg-slate-950/80 p-4 rounded-xl border border-amber-500/40 min-w-[320px] justify-between shadow-lg">
                    <div>
                        <span class="text-[10px] text-slate-400 block uppercase">Live Entry Price</span>
                        <span class="text-lg font-black text-white">₹${tip.buy_price}</span>
                    </div>
                    <div class="text-right">
                        <span class="text-[10px] text-emerald-400 block uppercase font-bold">1-Mo Target (+${tip.expected_return_pct}%)</span>
                        <span class="text-lg font-black text-emerald-400">₹${tip.target_price}</span>
                    </div>
                    <div class="border-l border-slate-800 pl-3 text-right">
                        <span class="text-[10px] text-rose-400 block uppercase font-bold">Stop Loss</span>
                        <span class="text-sm font-extrabold text-rose-400">₹${tip.stop_loss}</span>
                    </div>
                </div>
            </div>
        </div>
    `;
}

function openTipsTerminal() {
    const modal = document.getElementById('tips-modal');
    const container = document.getElementById('tips-modal-list');
    if (!modal || !container) return;

    modal.classList.remove('hidden');

    if (!activeTips || activeTips.length === 0) {
        container.innerHTML = `<div class="p-8 text-center text-slate-400">No stock tips logged yet. Running 1-month swing analysis scan...</div>`;
        return;
    }

    container.innerHTML = activeTips.map(t => {
        const probPct = (t.win_probability * 100).toFixed(1);
        return `
            <div class="bg-slate-900/90 p-5 rounded-xl border border-amber-500/30 hover:border-amber-400 transition space-y-3">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <span class="text-lg font-black text-amber-400">${t.stock_symbol}</span>
                        <span class="text-xs text-slate-300 font-semibold">${t.company_name}</span>
                        <span class="bg-emerald-950 text-emerald-300 text-xs px-2.5 py-0.5 rounded border border-emerald-700 font-bold">${t.action}</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="bg-amber-500/20 text-amber-300 border border-amber-400/40 text-xs px-3 py-1 rounded-full font-bold">
                            <i class="fas fa-brain mr-1"></i>Win Probability: ${probPct}%
                        </span>
                        <span class="text-[11px] text-slate-400"><i class="far fa-clock mr-1"></i>${t.timestamp}</span>
                    </div>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-5 gap-3 bg-slate-950 p-3 rounded-lg border border-slate-800 text-xs">
                    <div>
                        <span class="text-slate-400 block text-[10px]">Live Entry Price</span>
                        <span class="font-extrabold text-white text-sm">₹${t.buy_price}</span>
                    </div>
                    <div>
                        <span class="text-emerald-400 font-bold block text-[10px]">1-Month Target (+${t.expected_return_pct}%)</span>
                        <span class="font-extrabold text-emerald-400 text-sm">₹${t.target_price}</span>
                    </div>
                    <div>
                        <span class="text-rose-400 font-bold block text-[10px]">Stop Loss</span>
                        <span class="font-extrabold text-rose-400 text-sm">₹${t.stop_loss}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[10px]">Target Time Horizon</span>
                        <span class="font-bold text-amber-300">1 Month (30 Days)</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[10px]">Target Probability</span>
                        <span class="font-extrabold text-amber-400">>= 95.0%</span>
                    </div>
                </div>

                <div class="text-xs text-slate-300 bg-slate-950/60 p-3 rounded border border-slate-800/80">
                    <span class="text-amber-400 font-bold mr-1"><i class="fas fa-robot mr-1"></i>Maulik AI 1-Month Model Rationale:</span> ${t.rationale}
                </div>
            </div>
        `;
    }).join('');
}

function closeTipsModal() {
    const modal = document.getElementById('tips-modal');
    if (modal) modal.classList.add('hidden');
}
