<?php
require_once __DIR__ . '/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APP_NAME; ?> - Large, Mid & Small Cap Virtual Office</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome Icons CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <!-- Office CSS -->
    <link rel="stylesheet" href="assets/css/office.css">
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex flex-col">

    <!-- Top Navigation Bar -->
    <header class="border-b border-slate-800 bg-slate-900/90 backdrop-blur sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 py-3 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-xl bg-amber-500/20 border border-amber-400 flex items-center justify-center text-amber-400 text-xl font-bold shadow-lg shadow-amber-500/10">
                    <i class="fas fa-building-columns"></i>
                </div>
                <div>
                    <h1 class="font-black text-lg text-white tracking-tight flex items-center gap-2">
                        MAULIK CAPITAL <span class="text-amber-400 text-xs px-2 py-0.5 rounded bg-amber-500/20 border border-amber-400/40">LARGE, MID & SMALL CAP AI FIRM</span>
                    </h1>
                    <p class="text-xs text-slate-400">24/7 Live Autonomous Virtual Office (615 Staff | 500 Company Analysts)</p>
                </div>
            </div>

            <!-- Stats Bar -->
            <div class="hidden lg:flex items-center space-x-6 text-xs bg-slate-950 px-4 py-2 rounded-xl border border-slate-800">
                <div>
                    <span class="text-slate-400 block text-[10px]">Total Staff</span>
                    <span id="stat-total-emp" class="font-extrabold text-slate-200 text-sm">615</span>
                </div>
                <div class="border-l border-slate-800 pl-4">
                    <span class="text-slate-400 block text-[10px]">Companies Tracked</span>
                    <span id="stat-companies" class="font-extrabold text-cyan-400 text-sm">500</span>
                </div>
                <div class="border-l border-slate-800 pl-4">
                    <span class="text-slate-400 block text-[10px]">Active Tips</span>
                    <span id="stat-active-tips" class="font-extrabold text-amber-400 text-sm">0</span>
                </div>
                <div class="border-l border-slate-800 pl-4">
                    <span class="text-slate-400 block text-[10px]">Target Model Accuracy</span>
                    <span id="stat-win-prob" class="font-extrabold text-emerald-400 text-sm">>=95.0%</span>
                </div>
            </div>

            <!-- Live Badge & Action Button -->
            <div class="flex items-center space-x-3">
                <div class="flex items-center space-x-2 bg-emerald-950/80 border border-emerald-500/40 px-3 py-1.5 rounded-full text-xs font-semibold text-emerald-400">
                    <span class="live-pulse"></span>
                    <span>24/7 LIVE OFFICE ACTIVE</span>
                </div>
                <button id="btn-trigger-scan" class="bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-xs px-4 py-2 rounded-xl transition shadow-lg shadow-amber-500/20 flex items-center">
                    <i class="fas fa-microchip mr-2"></i>Trigger Live AI Market Scan
                </button>
            </div>
        </div>
    </header>

    <!-- Main Content Container -->
    <main class="max-w-7xl mx-auto px-4 py-6 space-y-6 flex-1 w-full">

        <!-- Featured Stock Tip Banner (Maulik 95%+ Target) -->
        <section id="featured-tip-banner">
            <!-- Rendered by tips.js -->
        </section>

        <!-- Macro Markets Ticker Bar -->
        <section class="grid grid-cols-1 md:grid-cols-4 gap-4 text-xs">
            <div class="bg-slate-900/80 p-3.5 rounded-xl border border-slate-800 flex items-center justify-between">
                <div>
                    <span class="text-slate-400 block text-[10px]"><i class="fas fa-dollar-sign text-emerald-400 mr-1"></i>American Share Market</span>
                    <span class="font-extrabold text-slate-200">S&P 500: 5,642.80</span>
                    <span class="text-emerald-400 font-bold ml-1.5">+0.92%</span>
                </div>
                <span class="text-xs bg-slate-950 text-cyan-400 px-2 py-1 rounded font-bold">Analyst Active</span>
            </div>

            <div class="bg-slate-900/80 p-3.5 rounded-xl border border-slate-800 flex items-center justify-between">
                <div>
                    <span class="text-slate-400 block text-[10px]"><i class="fas fa-chart-line text-blue-400 mr-1"></i>Singapore Share Market</span>
                    <span class="font-extrabold text-slate-200">STI Index: 3,395.20</span>
                    <span class="text-emerald-400 font-bold ml-1.5">+0.58%</span>
                </div>
                <span class="text-xs bg-slate-950 text-cyan-400 px-2 py-1 rounded font-bold">Analyst Active</span>
            </div>

            <div class="bg-slate-900/80 p-3.5 rounded-xl border border-slate-800 flex items-center justify-between">
                <div>
                    <span class="text-slate-400 block text-[10px]"><i class="fas fa-newspaper text-amber-400 mr-1"></i>Global News & Geopolitics</span>
                    <span class="font-semibold text-slate-300 truncate max-w-[150px] inline-block">Central Bank Inflows</span>
                </div>
                <span class="text-xs bg-emerald-950 text-emerald-400 px-2 py-1 rounded font-bold">Positive</span>
            </div>

            <div class="bg-slate-900/80 p-3.5 rounded-xl border border-slate-800 flex items-center justify-between">
                <div>
                    <span class="text-slate-400 block text-[10px]"><i class="fas fa-flag text-rose-400 mr-1"></i>Indian Stock Market Macro</span>
                    <span class="font-extrabold text-slate-200">NIFTY 50: 24,920.40</span>
                    <span class="text-emerald-400 font-bold ml-1.5">+1.28%</span>
                </div>
                <span class="text-xs bg-emerald-950 text-emerald-400 px-2 py-1 rounded font-bold">Bullish</span>
            </div>
        </section>

        <!-- Animated Virtual Office Workspace -->
        <section id="office-floorplan-container" class="office-floorplan space-y-6 relative overflow-hidden">
            
            <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-layer-group text-amber-400"></i>
                    <h2 class="font-extrabold text-base text-slate-200">24/7 ANIMATED VIRTUAL OFFICE FLOORPLAN (LARGE, MID & SMALL CAP)</h2>
                </div>
                <span class="text-xs text-slate-400"><i class="fas fa-mouse-pointer mr-1"></i>Click any desk or employee to inspect real-time AI analytics</span>
            </div>

            <!-- 1. Executive Suite (Maulik CEO & 10 Senior Department Bosses) -->
            <div>
                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3"><i class="fas fa-crown text-amber-400 mr-1.5"></i>Executive Suite & 10 Department Bosses</h3>
                <div id="executive-suite">
                    <!-- Rendered by office.js -->
                </div>
            </div>

            <!-- 2. Macro Specialists Wing -->
            <div>
                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3"><i class="fas fa-globe text-cyan-400 mr-1.5"></i>Global Macro & News Analysts Wing</h3>
                <div id="macro-suite" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                    <!-- Rendered by office.js -->
                </div>
            </div>

            <!-- 3. Team Heads Management Pods (100 Team Heads) -->
            <div>
                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3"><i class="fas fa-user-shield text-blue-400 mr-1.5"></i>Level 2 Sector Cluster Team Heads (100 Team Heads - 5 Analysts Per Head)</h3>
                <div id="team-heads-floor" class="grid grid-cols-2 sm:grid-cols-5 lg:grid-cols-10 gap-2">
                    <!-- Rendered by office.js -->
                </div>
            </div>

            <!-- 4. Indian Stock Market Listed Company Analysts (500 Company Analysts - Large, Mid & Small Caps) -->
            <div>
                <div class="flex flex-wrap items-center justify-between gap-3 mb-3">
                    <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider"><i class="fas fa-building text-emerald-400 mr-1.5"></i>Indian Listed Company Analysts (Large Cap, Mid Cap & Small Cap)</h3>
                    
                    <!-- Search & Filter Controls -->
                    <div class="flex flex-wrap items-center gap-3 text-xs">
                        <select id="cap-filter" class="bg-slate-900 border border-slate-800 rounded-lg px-3 py-1.5 text-amber-300 focus:outline-none focus:border-amber-400 font-semibold">
                            <option value="ALL">All Market Caps (Large, Mid & Small Cap)</option>
                            <option value="LARGE_CAP">Large Cap Companies</option>
                            <option value="MID_CAP">Mid Cap Companies</option>
                            <option value="SMALL_CAP">Small Cap Companies</option>
                        </select>

                        <select id="sector-filter" class="bg-slate-900 border border-slate-800 rounded-lg px-3 py-1.5 text-slate-300 focus:outline-none focus:border-amber-400">
                            <option value="ALL">All Sectors (500 Companies)</option>
                            <option value="Banking & Finance">Banking & Finance</option>
                            <option value="IT & Software">IT & Software</option>
                            <option value="Automotive & Components">Automotive & Components</option>
                            <option value="Pharmaceuticals & Healthcare">Pharmaceuticals & Healthcare</option>
                            <option value="Energy, Oil & Gas">Energy, Oil & Gas</option>
                            <option value="FMCG & Consumer Goods">FMCG & Consumer Goods</option>
                            <option value="Metals & Mining">Metals & Mining</option>
                            <option value="Infrastructure & Defense">Infrastructure & Defense</option>
                            <option value="Chemicals & Fertilizers">Chemicals & Fertilizers</option>
                            <option value="Consumer Durables & Retail">Consumer Durables & Retail</option>
                            <option value="Real Estate & Building Materials">Real Estate & Building Materials</option>
                            <option value="Textiles & Agriculture">Textiles & Agriculture</option>
                        </select>
                        <input id="company-search" type="text" placeholder="Search company or symbol..." class="bg-slate-900 border border-slate-800 rounded-lg px-3 py-1.5 text-slate-300 placeholder-slate-500 focus:outline-none focus:border-amber-400 w-48">
                    </div>
                </div>

                <div id="analyst-floor" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 lg:grid-cols-10 gap-2.5">
                    <!-- Rendered by office.js -->
                </div>

                <!-- Analyst Floor Pagination -->
                <div id="analyst-pagination" class="mt-4">
                    <!-- Rendered by office.js -->
                </div>
            </div>

        </section>

    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-800 bg-slate-950 py-4 text-center text-xs text-slate-500">
        <p>Maulik Capital & AI Investment Firm &copy; <?php echo date('Y'); ?>. 24/7 Live Stock Analysis powered by Screener, TradingView, NSE/BSE feeds & Deep Learning Models.</p>
    </footer>

    <!-- MODAL 1: Maulik's Master AI Stock Tips Terminal -->
    <div id="tips-modal" class="fixed inset-0 modal-backdrop z-50 flex items-center justify-center p-4 hidden">
        <div class="glass-panel max-w-4xl w-full max-h-[90vh] flex flex-col rounded-2xl border border-amber-500/40 overflow-hidden shadow-2xl">
            <div class="p-5 border-b border-slate-800 flex items-center justify-between bg-slate-900/90">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-full bg-amber-500/20 border border-amber-400 flex items-center justify-center text-amber-400 text-lg">
                        <i class="fas fa-brain"></i>
                    </div>
                    <div>
                        <h3 class="font-extrabold text-lg text-white">MAULIK'S MASTER AI STOCK TIPS TERMINAL</h3>
                        <p class="text-xs text-amber-400 font-semibold">95%+ Probability Target Engine (Large, Mid & Small Caps)</p>
                    </div>
                </div>
                <button onclick="closeTipsModal()" class="text-slate-400 hover:text-white text-2xl p-1">&times;</button>
            </div>
            
            <div id="tips-modal-list" class="p-6 overflow-y-auto space-y-4 flex-1">
                <!-- Rendered by tips.js -->
            </div>
        </div>
    </div>

    <!-- MODAL 2: Virtual Employee Inspection Terminal -->
    <div id="employee-modal" class="fixed inset-0 modal-backdrop z-50 flex items-center justify-center p-4 hidden">
        <div class="glass-panel max-w-2xl w-full max-h-[90vh] flex flex-col rounded-2xl border border-cyan-500/40 overflow-hidden shadow-2xl">
            <div id="employee-modal-body" class="p-6 overflow-y-auto flex-1">
                <!-- Rendered by hierarchy.js -->
            </div>
        </div>
    </div>

    <!-- JavaScript Dependencies -->
    <script src="assets/js/office.js"></script>
    <script src="assets/js/hierarchy.js"></script>
    <script src="assets/js/tips.js"></script>
</body>
</html>
