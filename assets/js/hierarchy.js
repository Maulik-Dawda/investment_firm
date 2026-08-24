/**
 * Employee Inspection Modal & Hierarchy Explorer
 */

async function openEmployeeModal(empId) {
    const modal = document.getElementById('employee-modal');
    const modalContent = document.getElementById('employee-modal-body');
    if (!modal || !modalContent) return;

    modalContent.innerHTML = `<div class="p-8 text-center text-cyan-400"><i class="fas fa-spinner fa-spin text-3xl mb-3"></i><p>Loading Virtual Analyst Terminal Data...</p></div>`;
    modal.classList.remove('hidden');

    try {
        const res = await fetch(`api.php?action=get_employee_details&id=${empId}`);
        const data = await res.json();

        if (data.status !== 'SUCCESS') {
            modalContent.innerHTML = `<div class="p-6 text-rose-400">Failed to load employee details.</div>`;
            return;
        }

        const emp = data.employee;
        const parent = data.parent;
        const children = data.children || [];
        const reports = data.reports || [];

        modalContent.innerHTML = `
            <div class="space-y-6">
                <!-- Header -->
                <div class="flex items-start justify-between border-b border-slate-800 pb-4">
                    <div class="flex items-center space-x-4">
                        <div class="w-14 h-14 rounded-full bg-cyan-500/20 border border-cyan-400/50 flex items-center justify-center text-cyan-400 text-2xl font-bold">
                            <i class="fas ${emp.avatar_icon}"></i>
                        </div>
                        <div>
                            <div class="flex items-center space-x-2">
                                <h2 class="text-xl font-bold text-slate-100">${emp.name}</h2>
                                <span class="bg-cyan-950 text-cyan-400 text-xs px-2.5 py-0.5 rounded-full border border-cyan-800 font-semibold">${emp.role}</span>
                            </div>
                            <p class="text-xs text-slate-400">${emp.title}</p>
                            <p class="text-xs text-amber-400 mt-1 font-medium"><i class="fas fa-bullseye mr-1"></i>Assigned Focus: ${emp.assigned_target}</p>
                        </div>
                    </div>
                    <button onclick="closeEmployeeModal()" class="text-slate-400 hover:text-white text-xl p-2">&times;</button>
                </div>

                ${emp.role === 'COMPANY_ANALYST' && emp.comp_name ? `
                <!-- Stock & Screener/TradingView Metrics Grid -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3 bg-slate-900/90 p-4 rounded-xl border border-slate-800">
                    <div>
                        <span class="text-[11px] text-slate-400 block">Current Price</span>
                        <span class="text-base font-extrabold text-slate-100">₹${emp.price}</span>
                        <span class="text-xs font-semibold ${emp.change_pct >= 0 ? 'text-emerald-400' : 'text-rose-400'} ml-1">
                            (${emp.change_pct >= 0 ? '+' : ''}${emp.change_pct}%)
                        </span>
                    </div>
                    <div>
                        <span class="text-[11px] text-slate-400 block">TradingView RSI</span>
                        <span class="text-base font-bold text-amber-400">${emp.rsi}</span>
                    </div>
                    <div>
                        <span class="text-[11px] text-slate-400 block">MACD Histogram</span>
                        <span class="text-base font-bold text-cyan-400">${emp.macd}</span>
                    </div>
                    <div>
                        <span class="text-[11px] text-slate-400 block">Screener ROCE</span>
                        <span class="text-base font-bold text-emerald-400">${emp.roce}%</span>
                    </div>
                </div>

                <div class="flex items-center space-x-3">
                    <a href="${emp.source_screener}" target="_blank" class="flex-1 text-center bg-emerald-950/80 hover:bg-emerald-900 text-emerald-300 border border-emerald-700/50 text-xs py-2 px-3 rounded-lg font-medium transition">
                        <i class="fas fa-external-link-alt mr-1.5"></i>Inspect Screener.in Data
                    </a>
                    <a href="${emp.source_tradingview}" target="_blank" class="flex-1 text-center bg-blue-950/80 hover:bg-blue-900 text-blue-300 border border-blue-700/50 text-xs py-2 px-3 rounded-lg font-medium transition">
                        <i class="fas fa-chart-line mr-1.5"></i>TradingView Chart Analysis
                    </a>
                </div>
                ` : ''}

                <!-- Hierarchy Reporting Connection -->
                <div class="bg-slate-900/60 p-4 rounded-xl border border-slate-800 space-y-3">
                    <h4 class="text-xs font-bold text-slate-300 uppercase tracking-wider"><i class="fas fa-sitemap mr-1.5 text-cyan-400"></i>Organizational Reporting Chain</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-xs">
                        <div>
                            <span class="text-slate-400 block text-[11px]">Reports Upward To:</span>
                            ${parent ? `
                                <div class="mt-1 flex items-center space-x-2 text-slate-200 bg-slate-950 p-2 rounded border border-slate-800 cursor-pointer hover:border-cyan-500" onclick="openEmployeeModal(${parent.id})">
                                    <i class="fas ${parent.avatar_icon} text-cyan-400"></i>
                                    <span class="font-bold">${parent.name}</span>
                                    <span class="text-[10px] text-slate-400">(${parent.role})</span>
                                </div>
                            ` : '<span class="text-amber-400 font-bold">Top Executive (Maulik - CEO)</span>'}
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[11px]">Direct Subordinates (${children.length}):</span>
                            ${children.length > 0 ? `
                                <div class="mt-1 max-h-24 overflow-y-auto space-y-1">
                                    ${children.map(c => `
                                        <div class="flex items-center justify-between text-[11px] bg-slate-950 p-1.5 rounded border border-slate-800 cursor-pointer hover:border-cyan-500" onclick="openEmployeeModal(${c.id})">
                                            <span>${c.name}</span>
                                            <span class="text-slate-500">${c.assigned_target}</span>
                                        </div>
                                    `).join('')}
                                </div>
                            ` : '<span class="text-slate-500 italic">No direct subordinates (Base Analyst)</span>'}
                        </div>
                    </div>
                </div>

                <!-- Recent Submitted Intelligence Reports -->
                <div>
                    <h4 class="text-xs font-bold text-slate-300 uppercase tracking-wider mb-2"><i class="fas fa-file-alt mr-1.5 text-amber-400"></i>Data Transmission Logs</h4>
                    <div class="space-y-2 max-h-48 overflow-y-auto">
                        ${reports.length > 0 ? reports.map(r => `
                            <div class="bg-slate-950 p-3 rounded-lg border border-slate-800 text-xs">
                                <div class="flex justify-between items-center text-[10px] text-slate-500 mb-1">
                                    <span>Timestamp: ${r.timestamp}</span>
                                    <span class="text-cyan-400 font-semibold">ML Score: ${(r.ml_score * 100).toFixed(1)}%</span>
                                </div>
                                <p class="text-slate-300 text-[11px]">${r.summary}</p>
                            </div>
                        `).join('') : '<p class="text-xs text-slate-500">No reports logged yet.</p>'}
                    </div>
                </div>
            </div>
        `;
    } catch (err) {
        console.error('Modal load error:', err);
        modalContent.innerHTML = `<div class="p-6 text-rose-400">Error loading analyst details.</div>`;
    }
}

function closeEmployeeModal() {
    const modal = document.getElementById('employee-modal');
    if (modal) modal.classList.add('hidden');
}
