/**
 * Investment Firm Virtual Office Renderer & 24/7 Animation System (Large, Mid & Small Cap Support)
 */

let officeData = null;
let currentSectorFilter = 'ALL';
let currentCapFilter = 'ALL';
let currentSearchQuery = '';
let currentAnalystPage = 1;
const ANALYSTS_PER_PAGE = 50;

document.addEventListener('DOMContentLoaded', () => {
    fetchOfficeState();
    // Poll office state every 4 seconds
    setInterval(fetchOfficeState, 4000);

    // Setup filter & search handlers
    document.getElementById('sector-filter')?.addEventListener('change', (e) => {
        currentSectorFilter = e.target.value;
        currentAnalystPage = 1;
        renderAnalystFloor();
    });

    document.getElementById('cap-filter')?.addEventListener('change', (e) => {
        currentCapFilter = e.target.value;
        currentAnalystPage = 1;
        renderAnalystFloor();
    });

    document.getElementById('company-search')?.addEventListener('input', (e) => {
        currentSearchQuery = e.target.value.toLowerCase();
        currentAnalystPage = 1;
        renderAnalystFloor();
    });

    document.getElementById('btn-trigger-scan')?.addEventListener('click', async () => {
        const btn = document.getElementById('btn-trigger-scan');
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Running Large, Mid & Small Cap AI Scan...';
        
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
    const bosses = officeData.employees.filter(e => e.role === 'BOSS');

    const container = document.getElementById('executive-suite');
    if (!container || !ceo) return;

    container.innerHTML = `
        <div class="space-y-4">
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
                                <span class="bg-amber-500/30 text-amber-300 text-xs px-2.5 py-0.5 rounded-full border border-amber-400/40">HEAD OF OFFICE & CEO</span>
                            </h3>
                            <p class="text-xs text-slate-400">Directly receiving neural matrices from 10 Department Bosses (Large Cap, Mid Cap & Small Cap)</p>
                        </div>
                    </div>
                    <span class="live-pulse" title="24/7 AI Engine Running"></span>
                </div>
                <div class="mt-3 bg-slate-900/80 p-3 rounded-lg border border-amber-500/30 text-xs">
                    <div class="flex justify-between items-center text-slate-300 mb-1">
                        <span class="font-semibold text-amber-400"><i class="fas fa-brain mr-1"></i> Large, Mid & Small Cap Deep Learning Core:</span>
                        <span class="text-emerald-400 font-bold"><i class="fas fa-check-circle mr-1"></i> Target Accuracy >= 95%</span>
                    </div>
                    <p class="text-slate-400 text-[11px] truncate">${ceo.latest_report ? ceo.latest_report.summary : 'Synthesizing 500 company feeds...'}</p>
                </div>
            </div>

            <!-- 10 Department Bosses Grid -->
            <div>
                <h4 class="text-xs font-bold text-cyan-400 mb-2 uppercase tracking-wider"><i class="fas fa-user-tie mr-1"></i> 10 Senior Department Bosses (Each Managing 10 Team Heads / 50 Analysts)</h4>
                <div class="grid grid-cols-2 sm:grid-cols-5 lg:grid-cols-10 gap-2">
                    ${bosses.map(b => `
                        <div class="desk-card boss-desk p-2.5 rounded-lg text-center cursor-pointer" onclick="openEmployeeModal(${b.id})">
                            <div class="w-8 h-8 mx-auto rounded-full bg-cyan-500/20 border border-cyan-400/50 flex items-center justify-center text-cyan-400 text-xs mb-1">
                                <i class="fas ${b.avatar_icon}"></i>
                            </div>
                            <div class="font-extrabold text-[11px] text-slate-100 truncate">${b.name}</div>
                            <div class="text-[9px] text-cyan-400 font-semibold truncate">10 Team Heads</div>
                        </div>
                    `).join('')}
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

    const displayed = teamHeads.slice(0, 20);

    container.innerHTML = `
        <div class="col-span-full mb-1 text-xs text-slate-400 flex justify-between items-center">
            <span>Showing 100 Sector Cluster Team Heads (1 Team Head for every 5 Analysts)</span>
            <span class="text-blue-400 font-semibold">Total: 100 Team Heads</span>
        </div>
        ${displayed.map(th => `
            <div class="desk-card team-head-desk p-2 rounded-lg bg-slate-900/80 border border-blue-900/50" onclick="openEmployeeModal(${th.id})">
                <div class="flex items-center justify-between mb-1">
                    <span class="text-[9px] font-bold text-blue-400 bg-blue-950 px-1.5 py-0.5 rounded border border-blue-800">L2 HEAD</span>
                    <span class="status-dot status-transmitting"></span>
                </div>
                <h4 class="font-bold text-[11px] text-slate-200 truncate">${th.name}</h4>
                <p class="text-[9px] text-slate-400 truncate">5 Analysts</p>
            </div>
        `).join('')}
    `;
}

function renderAnalystFloor() {
    const analysts = officeData.employees.filter(e => e.role === 'COMPANY_ANALYST');
    const container = document.getElementById('analyst-floor');
    const paginationContainer = document.getElementById('analyst-pagination');
    if (!container) return;

    const filtered = analysts.filter(a => {
        const matchesSector = (currentSectorFilter === 'ALL') || (a.sector === currentSectorFilter);
        const matchesCap = (currentCapFilter === 'ALL') || (a.cap_category === currentCapFilter);
        const matchesSearch = (currentSearchQuery === '') || 
            (a.name.toLowerCase().includes(currentSearchQuery)) || 
            (a.assigned_target.toLowerCase().includes(currentSearchQuery)) ||
            (a.comp_name && a.comp_name.toLowerCase().includes(currentSearchQuery));
        return matchesSector && matchesCap && matchesSearch;
    });

    const totalPages = Math.ceil(filtered.length / ANALYSTS_PER_PAGE) || 1;
    if (currentAnalystPage > totalPages) currentAnalystPage = 1;

    const startIndex = (currentAnalystPage - 1) * ANALYSTS_PER_PAGE;
    const pageItems = filtered.slice(startIndex, startIndex + ANALYSTS_PER_PAGE);

    if (filtered.length === 0) {
        container.innerHTML = `<div class="col-span-full text-center py-8 text-slate-500 text-sm">No company analysts matched search/filter.</div>`;
        if (paginationContainer) paginationContainer.innerHTML = '';
        return;
    }

    container.innerHTML = pageItems.map(a => {
        const priceChangeClass = (a.change_pct >= 0) ? 'text-emerald-400' : 'text-rose-400';
        const rsiColor = (a.rsi >= 70) ? 'text-rose-400' : ((a.rsi <= 35) ? 'text-emerald-400' : 'text-amber-400');

        let capBadge = `<span class="bg-blue-950 text-blue-400 border border-blue-800 text-[8px] px-1.5 py-0.5 rounded font-bold">LARGE</span>`;
        if (a.cap_category === 'MID_CAP') {
            capBadge = `<span class="bg-purple-950 text-purple-400 border border-purple-800 text-[8px] px-1.5 py-0.5 rounded font-bold">MID CAP</span>`;
        } else if (a.cap_category === 'SMALL_CAP') {
            capBadge = `<span class="bg-amber-950 text-amber-400 border border-amber-800 text-[8px] px-1.5 py-0.5 rounded font-bold">SMALL CAP</span>`;
        }

        return `
            <div class="desk-card p-2.5 rounded-lg border border-slate-800 bg-slate-900/60" onclick="openEmployeeModal(${a.id})">
                <div class="flex items-center justify-between mb-1">
                    <span class="font-extrabold text-[11px] text-slate-100 truncate max-w-[65%]">${a.assigned_target.replace('NSE:', '')}</span>
                    <span class="text-[9px] font-bold ${priceChangeClass}">${a.change_pct >= 0 ? '+' : ''}${a.change_pct}%</span>
                </div>
                <div class="flex items-center justify-between gap-1 mb-1">
                    <div class="text-[10px] text-slate-300 font-medium truncate flex-1" title="${a.comp_name}">${a.comp_name || a.name}</div>
                    ${capBadge}
                </div>

                <div class="grid grid-cols-2 gap-1 text-[9px] bg-slate-950 p-1 rounded border border-slate-800/80 mb-1.5">
                    <div><span class="text-slate-500">RSI:</span> <span class="font-bold ${rsiColor}">${a.rsi || '50'}</span></div>
                    <div><span class="text-slate-500">ROCE:</span> <span class="font-bold text-cyan-400">${a.roce || '18'}%</span></div>
                </div>

                <div class="flex items-center justify-between text-[8px] text-slate-500">
                    <span class="truncate"><i class="fas fa-user-circle mr-1 text-slate-400"></i>${a.name}</span>
                    <span class="status-dot status-analyzing"></span>
                </div>
            </div>
        `;
    }).join('');

    // Pagination controls
    if (paginationContainer) {
        paginationContainer.innerHTML = `
            <div class="flex items-center justify-between w-full text-xs text-slate-400 pt-2 border-t border-slate-800">
                <div>Showing ${startIndex + 1} to ${Math.min(startIndex + ANALYSTS_PER_PAGE, filtered.length)} of <span class="text-emerald-400 font-bold">${filtered.length} Listed Companies</span></div>
                <div class="flex items-center space-x-2">
                    <button ${currentAnalystPage === 1 ? 'disabled' : ''} onclick="changeAnalystPage(-1)" class="px-3 py-1 bg-slate-900 border border-slate-800 rounded text-slate-300 disabled:opacity-40 hover:bg-slate-800">&larr; Prev</button>
                    <span class="font-bold text-slate-200">Page ${currentAnalystPage} of ${totalPages}</span>
                    <button ${currentAnalystPage >= totalPages ? 'disabled' : ''} onclick="changeAnalystPage(1)" class="px-3 py-1 bg-slate-900 border border-slate-800 rounded text-slate-300 disabled:opacity-40 hover:bg-slate-800">Next &rarr;</button>
                </div>
            </div>
        `;
    }
}

function changeAnalystPage(delta) {
    currentAnalystPage += delta;
    renderAnalystFloor();
}

function triggerDataPacketFlowAnimation() {
    const floor = document.getElementById('office-floorplan-container');
    if (!floor) return;

    for (let i = 0; i < 20; i++) {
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
        }, i * 120);
    }
}
