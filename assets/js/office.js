/**
 * Investment Firm Virtual Office Renderer & 24/7 Animation System
 */

let officeData = null;
let currentSectorFilter = 'ALL';
let currentSearchQuery = '';

document.addEventListener('DOMContentLoaded', () => {
    fetchOfficeState();
    // Poll office state every 4 seconds
    setInterval(fetchOfficeState, 4000);

    // Setup filter & search handlers
    document.getElementById('sector-filter')?.addEventListener('change', (e) => {
        currentSectorFilter = e.target.value;
        renderAnalystFloor();
    });

    document.getElementById('company-search')?.addEventListener('input', (e) => {
        currentSearchQuery = e.target.value.toLowerCase();
        renderAnalystFloor();
    });

    document.getElementById('btn-trigger-scan')?.addEventListener('click', async () => {
        const btn = document.getElementById('btn-trigger-scan');
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Running AI Hierarchy Scan...';
        
        try {
            const res = await fetch('api.php?action=trigger_scan');
            const data = await res.json();
            await fetchOfficeState();
            triggerDataPacketFlowAnimation();
            if (typeof fetchTips === 'function') fetchTips();
        } catch (err) {
            console.error('Scan trigger error:', err);
        } finally {
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-microchip mr-2"></i>Trigger Live AI Market Scan';
        }
    });
});

async function fetchOfficeState() {
    try {
        const res = await fetch('api.php?action=get_office_state');
        officeData = await res.json();
        if (officeData.status === 'SUCCESS') {
            updateHeaderStats(officeData.stats);
            renderExecutiveSuite();
            renderMacroSuite();
            renderTeamHeadsFloor();
            renderAnalystFloor();
        }
    } catch (err) {
        console.error('Error fetching office state:', err);
    }
}

function updateHeaderStats(stats) {
    document.getElementById('stat-total-emp').innerText = stats.total_employees;
    document.getElementById('stat-companies').innerText = stats.total_companies_tracked;
    document.getElementById('stat-active-tips').innerText = stats.active_tips_count;
    document.getElementById('stat-win-prob').innerText = stats.avg_win_probability_pct + '%';
}

function renderExecutiveSuite() {
    const ceo = officeData.employees.find(e => e.role === 'CEO');
    const boss = officeData.employees.find(e => e.role === 'BOSS');

    const container = document.getElementById('executive-suite');
    if (!container || !ceo || !boss) return;

    container.innerHTML = `
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Maulik CEO Desk -->
            <div class="desk-card ceo-desk p-4 rounded-xl cursor-pointer" onclick="openTipsTerminal()">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 rounded-full bg-amber-500/20 border border-amber-400/50 flex items-center justify-center text-amber-400 text-xl font-bold">
                            <i class="fas ${ceo.avatar_icon}"></i>
                        </div>
                        <div>
                            <h3 class="font-extrabold text-lg text-amber-300 flex items-center gap-2">
                                ${ceo.name}
                                <span class="bg-amber-500/30 text-amber-300 text-xs px-2 py-0.5 rounded-full border border-amber-400/40">HEAD OF OFFICE</span>
                            </h3>
                            <p class="text-xs text-slate-400">${ceo.title}</p>
                        </div>
                    </div>
                    <span class="live-pulse" title="24/7 AI Engine Running"></span>
                </div>
                <div class="mt-3 bg-slate-900/80 p-3 rounded-lg border border-amber-500/30 text-xs">
                    <div class="flex justify-between items-center text-slate-300 mb-1">
                        <span class="font-semibold text-amber-400"><i class="fas fa-brain mr-1"></i> Deep Learning Core:</span>
                        <span class="text-emerald-400 font-bold"><i class="fas fa-check-circle mr-1"></i> Target >=95% Accuracy</span>
                    </div>
                    <p class="text-slate-400 text-[11px] truncate">${ceo.latest_report ? ceo.latest_report.summary : 'Synthesizing market feeds...'}</p>
                </div>
                <div class="mt-2 text-right">
                    <span class="text-[11px] text-amber-400 font-medium hover:underline"><i class="fas fa-terminal mr-1"></i> Open Maulik's Master Tips Terminal &rarr;</span>
                </div>
            </div>

            <!-- Senior Boss Desk -->
            <div class="desk-card boss-desk p-4 rounded-xl cursor-pointer" onclick="openEmployeeModal(${boss.id})">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-full bg-cyan-500/20 border border-cyan-400/50 flex items-center justify-center text-cyan-400 text-lg font-bold">
                            <i class="fas ${boss.avatar_icon}"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-slate-100 flex items-center gap-2">
                                ${boss.name}
                                <span class="bg-cyan-500/20 text-cyan-300 text-xs px-2 py-0.5 rounded-full border border-cyan-500/30">DEPARTMENT BOSS</span>
                            </h3>
                            <p class="text-xs text-slate-400">${boss.title}</p>
                        </div>
                    </div>
                    <span class="status-dot status-active" title="Active"></span>
                </div>
                <div class="mt-3 bg-slate-900/80 p-3 rounded-lg border border-slate-700 text-xs">
                    <div class="flex justify-between items-center text-slate-300 mb-1">
                        <span class="text-cyan-400 font-semibold"><i class="fas fa-network-wired mr-1"></i> Subordinate Network:</span>
                        <span class="text-slate-200 font-bold">10 Team Heads (50 Analysts)</span>
                    </div>
                    <p class="text-slate-400 text-[11px] truncate">${boss.latest_report ? boss.latest_report.summary : 'Aggregating cluster models...'}</p>
                </div>
            </div>
        </div>
    `;
}

function renderMacroSuite() {
    const macros = officeData.employees.filter(e => e.role === 'MACRO_ANALYST');
    const container = document.getElementById('macro-suite');
    if (!container) return;

    container.innerHTML = macros.map(m => `
        <div class="desk-card p-3 rounded-lg border border-slate-800 bg-slate-900/70 hover:border-cyan-500/50" onclick="openEmployeeModal(${m.id})">
            <div class="flex items-center space-x-3 mb-2">
                <div class="w-8 h-8 rounded-full bg-slate-800 flex items-center justify-center text-cyan-400 text-sm">
                    <i class="fas ${m.avatar_icon}"></i>
                </div>
                <div class="overflow-hidden">
                    <h4 class="font-semibold text-xs text-slate-200 truncate">${m.name}</h4>
                    <p class="text-[10px] text-cyan-400 font-medium truncate">${m.title}</p>
                </div>
            </div>
            <div class="text-[11px] text-slate-400 bg-slate-950/60 p-2 rounded border border-slate-800 truncate">
                <span class="text-emerald-400 font-semibold">Feed:</span> ${m.assigned_target}
            </div>
        </div>
    `).join('');
}

function renderTeamHeadsFloor() {
    const teamHeads = officeData.employees.filter(e => e.role === 'TEAM_HEAD');
    const container = document.getElementById('team-heads-floor');
    if (!container) return;

    container.innerHTML = teamHeads.map(th => `
        <div class="desk-card team-head-desk p-3 rounded-lg bg-slate-900/80 border border-blue-900/50" onclick="openEmployeeModal(${th.id})">
            <div class="flex items-center justify-between mb-1">
                <span class="text-[10px] font-bold text-blue-400 bg-blue-950 px-2 py-0.5 rounded border border-blue-800">LEVEL 2 HEAD</span>
                <span class="status-dot status-transmitting"></span>
            </div>
            <h4 class="font-bold text-xs text-slate-200 truncate">${th.name}</h4>
            <p class="text-[10px] text-slate-400 mb-2 truncate">${th.assigned_target} (5 Analysts)</p>
            <div class="text-[10px] text-blue-300 bg-slate-950 p-1.5 rounded truncate">
                ${th.latest_report ? th.latest_report.summary : 'Aggregating metrics...'}
            </div>
        </div>
    `).join('');
}

function renderAnalystFloor() {
    const analysts = officeData.employees.filter(e => e.role === 'COMPANY_ANALYST');
    const container = document.getElementById('analyst-floor');
    if (!container) return;

    const filtered = analysts.filter(a => {
        const matchesSector = (currentSectorFilter === 'ALL') || (a.sector === currentSectorFilter);
        const matchesSearch = (currentSearchQuery === '') || 
            (a.name.toLowerCase().includes(currentSearchQuery)) || 
            (a.assigned_target.toLowerCase().includes(currentSearchQuery)) ||
            (a.comp_name && a.comp_name.toLowerCase().includes(currentSearchQuery));
        return matchesSector && matchesSearch;
    });

    if (filtered.length === 0) {
        container.innerHTML = `<div class="col-span-full text-center py-8 text-slate-500 text-sm">No company analysts matched search/filter.</div>`;
        return;
    }

    container.innerHTML = filtered.map(a => {
        const priceChangeClass = (a.change_pct >= 0) ? 'text-emerald-400' : 'text-rose-400';
        const rsiColor = (a.rsi >= 70) ? 'text-rose-400' : ((a.rsi <= 35) ? 'text-emerald-400' : 'text-amber-400');

        return `
            <div class="desk-card p-3 rounded-lg border border-slate-800 bg-slate-900/60" onclick="openEmployeeModal(${a.id})">
                <div class="flex items-center justify-between mb-1.5">
                    <span class="font-extrabold text-xs text-slate-100">${a.assigned_target.replace('NSE:', '')}</span>
                    <span class="text-[10px] font-bold ${priceChangeClass}">${a.change_pct >= 0 ? '+' : ''}${a.change_pct}%</span>
                </div>
                <div class="text-[11px] text-slate-300 font-medium truncate mb-1">${a.comp_name || a.name}</div>
                <div class="text-[10px] text-slate-400 mb-2 truncate">${a.sector || 'Indian Equity'}</div>

                <div class="grid grid-cols-2 gap-1 text-[10px] bg-slate-950 p-1.5 rounded border border-slate-800/80 mb-2">
                    <div><span class="text-slate-500">RSI:</span> <span class="font-bold ${rsiColor}">${a.rsi || '50'}</span></div>
                    <div><span class="text-slate-500">ROCE:</span> <span class="font-bold text-cyan-400">${a.roce || '18'}%</span></div>
                </div>

                <div class="flex items-center justify-between text-[9px] text-slate-500">
                    <span class="truncate"><i class="fas fa-user-circle mr-1 text-slate-400"></i>${a.name}</span>
                    <span class="status-dot status-analyzing"></span>
                </div>
            </div>
        `;
    }).join('');
}

function triggerDataPacketFlowAnimation() {
    const floor = document.getElementById('office-floorplan-container');
    if (!floor) return;

    for (let i = 0; i < 15; i++) {
        setTimeout(() => {
            const packet = document.createElement('div');
            packet.className = 'data-packet';
            packet.style.left = (Math.random() * 80 + 10) + '%';
            packet.style.top = (Math.random() * 60 + 30) + '%';
            floor.appendChild(packet);

            setTimeout(() => {
                packet.style.left = '50%';
                packet.style.top = '10%';
                packet.style.opacity = '0';
            }, 100);

            setTimeout(() => packet.remove(), 1400);
        }, i * 150);
    }
}
