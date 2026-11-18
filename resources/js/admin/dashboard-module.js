/**
 * Dashboard Module for SAURAN Admin Portal (Tab 1: Dashboard)
 * Handles Chart.js 16-axis radar, county averages, period filters, and kwartir focus.
 */

import Chart from 'chart.js/auto';

let adminRadarChartInstance = null;

export function createDashboardModule(cfg = {}) {
    const currentYear = new Date().getFullYear();

    return {
        // Tab 1: Reactive Dashboard States
        dashboardDataUrl: cfg.dashboardDataUrl || '/admin/dashboard/data',
        dashboardPeriod: (cfg.dashboardData && cfg.dashboardData.selectedYear) || (cfg.assessmentYear ? parseInt(cfg.assessmentYear, 10) : currentYear),
        dashboardPeriods: (cfg.dashboardData && cfg.dashboardData.periods) || [
            { id_periode: 1, th_periode: currentYear, name_periode: 'Evaluasi ' + currentYear, is_active: true, is_selected: true },
        ],
        dashboardKwartir: (cfg.dashboardData && cfg.dashboardData.isKwarcab)
            ? 'kwarcab'
            : ((cfg.dashboardData && cfg.dashboardData.activeProfile && cfg.dashboardData.activeProfile.name) || 'kwarcab'),
        dashboardScoreType: (cfg.dashboardData && cfg.dashboardData.scoreType) || 'verifikasi',
        dashboardLeaderboard: (cfg.dashboardData && cfg.dashboardData.leaderboard) || cfg.leaderboard || [],
        dashboardKwarcabProfile: (cfg.dashboardData && cfg.dashboardData.kwarcabProfile) || {
            name: 'Kwarcab Kabupaten Bogor',
            wilayah: 'Rata-rata 40 Kwarran',
            skor_total: 0,
            subtotal_bidang_1: 0,
            subtotal_bidang_2: 0,
            scores: {},
        },
        dashboardActiveProfile: (cfg.dashboardData && cfg.dashboardData.activeProfile) || (cfg.dashboardData && cfg.dashboardData.kwarcabProfile) || {},
        dashboardIsKwarcab: cfg.dashboardData ? (cfg.dashboardData.isKwarcab ?? true) : true,
        dashboardIndicatorDetails: (cfg.dashboardData && cfg.dashboardData.kwarranIndicatorDetails) || {},
        dashboardSearch: '',
        dashboardExpandedBidangs: {},
        isDashboardLoading: false,
        kwarranScope: 'all',
        dashboardMode: '2026_final',

        renderRadarChart() {
            const canvas = document.getElementById('adminRadarChartCanvas');
            if (!canvas || typeof Chart === 'undefined') return;

            if (adminRadarChartInstance) {
                adminRadarChartInstance.destroy();
                adminRadarChartInstance = null;
            }
            const existing = Chart.getChart(canvas);
            if (existing) {
                existing.destroy();
            }

            const allCategories = [
                // 60% Kwarnas (5 Bidang)
                { id: 'organisasi', label: 'ORGANISASI', weight: 10.0, group: 'bidang_1', key: 'organisasi' },
                { id: 'keuangan', label: 'KEU-ADM-SAR', weight: 10.0, group: 'bidang_1', key: 'keuangan' },
                { id: 'humas', label: 'HUMAS-ABDIMAS', weight: 10.0, group: 'bidang_1', key: 'humas' },
                { id: 'pramuka', label: 'PRAMUKA', weight: 15.0, group: 'bidang_1', key: 'pramuka' },
                { id: 'diklat', label: 'DIKLAT', weight: 15.0, group: 'bidang_1', key: 'diklat' },
                // 40% Petik PH2530 (11 Indikator)
                { id: 'petik_garuda', label: 'PRAMUKA-GARUDA', weight: 4.0, group: 'bidang_2', key: 'petik_garuda' },
                { id: 'petik_teladan', label: 'PRAMUKA-TELADAN', weight: 4.0, group: 'bidang_2', key: 'petik_teladan' },
                { id: 'petik_pembina', label: 'PEMBINA-PELATIH', weight: 2.5, group: 'bidang_2', key: 'petik_pembina' },
                { id: 'petik_akreditasi', label: 'AKREDITASI-GUDEP', weight: 4.0, group: 'bidang_2', key: 'petik_akreditasi' },
                { id: 'petik_abdimas', label: 'PENGABDIAN-MASYARAKAT', weight: 4.0, group: 'bidang_2', key: 'petik_abdimas' },
                { id: 'petik_kampung', label: 'KAMPUNG-PRAMUKA', weight: 4.0, group: 'bidang_2', key: 'petik_kampung' },
                { id: 'petik_sinergitas', label: 'SINERGITAS-KEMITRAAN', weight: 2.5, group: 'bidang_2', key: 'petik_sinergitas' },
                { id: 'petik_digital', label: 'DOKUMEN-DIGITAL', weight: 3.5, group: 'bidang_2', key: 'petik_digital' },
                { id: 'petik_forum', label: 'FORUM-KOMUNIKASI', weight: 3.5, group: 'bidang_2', key: 'petik_forum' },
                { id: 'petik_dkr', label: 'DEWAN-KERJA-RANTING', weight: 4.0, group: 'bidang_2', key: 'petik_dkr' },
                { id: 'petik_kelola', label: 'TATA-KELOLA', weight: 4.0, group: 'bidang_2', key: 'petik_kelola' },
            ];

            const targetCategories = this.kwarranScope === 'bidang_1'
                ? allCategories.filter(c => c.group === 'bidang_1')
                : (this.kwarranScope === 'bidang_2'
                    ? allCategories.filter(c => c.group === 'bidang_2')
                    : allCategories);

            const profile = (this.activeNavTab === 'dashboard' && this.dashboardActiveProfile)
                ? this.dashboardActiveProfile
                : (this.activeKwarran || {});
            const scores = (profile && profile.scores) || {};
            const radarPcts = targetCategories.map(cat => {
                const score = parseFloat(scores[cat.key] ?? (profile?.[cat.key] ?? 0));
                return Math.min(100, Math.max(0, parseFloat(((score / cat.weight) * 100).toFixed(1))));
            });

            const isAll = this.kwarranScope === 'all';
            const isB1 = this.kwarranScope === 'bidang_1';
            const isB2 = this.kwarranScope === 'bidang_2';

            const defaultColor = isB1 ? '#C2A68C' : (isB2 ? '#5D866C' : '#C2A68C');
            const pointColors = targetCategories.map(c => c.group === 'bidang_1' ? '#C2A68C' : '#5D866C');

            let datasets = [];

            if (isAll) {
                datasets = [{
                    label: 'Capaian 16 Bidang & Indikator',
                    data: radarPcts,
                    backgroundColor: 'rgba(194, 166, 140, 0.20)',
                    borderColor: '#C2A68C',
                    borderWidth: 2.5,
                    pointBackgroundColor: pointColors,
                    pointBorderColor: '#FFFFFF',
                    pointHoverBackgroundColor: '#FFFFFF',
                    pointHoverBorderColor: pointColors,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    pointBorderWidth: 2,
                    segment: {
                        borderColor: (ctx) => {
                            const i0 = ctx.p0DataIndex;
                            const i1 = ctx.p1DataIndex;
                            if (i0 < 5 && i1 < 5) return '#C2A68C';
                            if (i0 >= 5 && i1 >= 5) return '#5D866C';
                            return '#C2A68C';
                        }
                    }
                }];
            } else {
                datasets = [{
                    label: isB1 ? '60%: KEP. KWARNAS 179/2013' : '40%: PETIK PH2530',
                    data: radarPcts,
                    backgroundColor: isB1 ? 'rgba(194, 166, 140, 0.30)' : 'rgba(93, 134, 108, 0.25)',
                    borderColor: defaultColor,
                    pointBackgroundColor: defaultColor,
                    pointBorderColor: '#FFFFFF',
                    pointHoverBackgroundColor: '#FFFFFF',
                    pointHoverBorderColor: defaultColor,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    pointBorderWidth: 2,
                    borderWidth: 2.5,
                }];
            }

            adminRadarChartInstance = new Chart(canvas, {
                type: 'radar',
                data: {
                    labels: targetCategories.map(category => category.label),
                    datasets: datasets
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: false,
                    scales: {
                        r: {
                            min: 0,
                            max: 100,
                            ticks: {
                                display: false,
                                stepSize: 20
                            },
                            grid: {
                                color: 'rgba(0, 0, 0, 0.16)',
                                lineWidth: 1.2
                            },
                            angleLines: {
                                color: 'rgba(0, 0, 0, 0.16)',
                                lineWidth: 1.2
                            },
                            pointLabels: {
                                font: { size: targetCategories.length > 10 ? 8 : 9, weight: 'bold', family: 'Inter, system-ui, sans-serif' },
                                color: isAll ? pointColors : defaultColor
                            }
                        }
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: (ctx) => {
                                    if (ctx.raw === null || ctx.raw === undefined) return '';
                                    const cat = targetCategories[ctx.dataIndex];
                                    if (!cat) return '';
                                    const score = parseFloat(scores[cat.key] || 0).toFixed(2);
                                    const badge = cat.group === 'bidang_1' ? '[60% KEP. KWARNAS]' : '[40% PETIK PH2530]';
                                    return ` ${badge} Capaian: ${ctx.raw}% (Nilai Akhir: ${score})`;
                                }
                            }
                        }
                    }
                }
            });
        },

        async setDashboardScoreType(type) {
            if (this.dashboardScoreType === type) return;
            this.dashboardScoreType = type;
            try {
                const url = new URL(window.location.href);
                url.searchParams.set('score_type', type);
                window.history.replaceState({}, '', url.pathname + url.search);
            } catch (e) { }
            await this.loadDashboardData();
        },

        async setDashboardPeriod(year) {
            const yr = parseInt(year, 10);
            if (this.dashboardPeriod === yr) return;
            this.dashboardPeriod = yr;
            try {
                const url = new URL(window.location.href);
                url.searchParams.set('periode', yr);
                window.history.replaceState({}, '', url.pathname + url.search);
            } catch (e) { }
            await this.loadDashboardData();
        },

        async selectDashboardKwartir(kwartirKey) {
            this.dashboardKwartir = kwartirKey;
            if (kwartirKey === 'kwarcab') {
                this.dashboardIsKwarcab = true;
                if (this.activeNavTab === 'verifikasi') {
                    this.setNavTab('dashboard');
                }
            } else {
                this.dashboardIsKwarcab = false;
                const found = (this.allKwarrans || []).find(k => k.name === kwartirKey || String(k.id_instansi) === String(kwartirKey));
                if (found) {
                    this.activeKwarran = found;
                    this.selectedKwarranName = found.name;
                }
            }
            try {
                const url = new URL(window.location.href);
                if (kwartirKey === 'kwarcab') {
                    url.searchParams.delete('kwartir');
                } else {
                    url.searchParams.set('kwartir', kwartirKey);
                }
                url.searchParams.delete('kwarran');
                window.history.replaceState({}, '', url.pathname + url.search);
            } catch (e) { }
            await this.loadDashboardData();
        },

        toggleBidangAccordion(bidangId) {
            this.dashboardExpandedBidangs[bidangId] = !this.dashboardExpandedBidangs[bidangId];
        },

        async loadDashboardData() {
            this.isDashboardLoading = true;
            try {
                const url = new URL(this.dashboardDataUrl, window.location.origin);
                url.searchParams.set('periode', this.dashboardPeriod);
                url.searchParams.set('kwartir', this.dashboardKwartir);
                url.searchParams.set('score_type', this.dashboardScoreType);
                if (this.activeKwarran && (this.activeKwarran.id_instansi || this.activeKwarran.name)) {
                    url.searchParams.set('verifikasi_kwarran', String(this.activeKwarran.id_instansi || this.activeKwarran.name));
                }

                const response = await fetch(url.toString(), {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    }
                });

                if (!response.ok) {
                    throw new Error(`Gagal memuat data dashboard (HTTP ${response.status})`);
                }

                const json = await response.json();
                if (json.success && json.data) {
                    const d = json.data;
                    if (Array.isArray(d.predikatRules) && this.masterData) {
                        this.masterData.predikats = d.predikatRules;
                    }
                    this.dashboardLeaderboard = d.leaderboard || [];
                    if (Array.isArray(d.leaderboard)) {
                        this.leaderboard = d.leaderboard;
                    }
                    this.dashboardKwarcabProfile = d.kwarcabProfile || {};
                    this.dashboardActiveProfile = d.activeProfile || d.kwarcabProfile || {};
                    this.dashboardIsKwarcab = d.isKwarcab ?? true;
                    if (this.dashboardIsKwarcab && this.activeNavTab === 'verifikasi') {
                        this.setNavTab('dashboard');
                    }
                    this.dashboardIndicatorDetails = d.kwarranIndicatorDetails || {};
                    this.dashboardPeriods = d.periods || this.dashboardPeriods;
                    this.dashboardScoreType = d.scoreType || this.dashboardScoreType;
                    this.dashboardPeriod = d.selectedYear || this.dashboardPeriod;
                    if (d.activeKwarran) {
                        this.activeKwarran = d.activeKwarran;
                    }
                    if (d.indicatorsByCategory) {
                        this.indicatorsByCategory = d.indicatorsByCategory;
                        const activeList = d.indicatorsByCategory[this.activeCategory] || [];
                        this.indicators = activeList;
                        this.selectedIndicator = activeList[0] || this.selectedIndicator;
                    }
                    this.lastRekapFetchAt = 0;
                }
            } catch (err) {
                console.error('loadDashboardData error:', err);
                if (typeof this.showNotificationToast === 'function') {
                    this.showNotificationToast(err.message || 'Gagal memperbarui data dashboard.', 'error');
                }
            } finally {
                this.isDashboardLoading = false;
                this.$nextTick(() => {
                    this.renderRadarChart();
                });
            }
        },

        getFilteredDashboardLeaderboard() {
            const list = this.dashboardLeaderboard || [];
            const q = (this.dashboardSearch || '').trim().toLowerCase();
            if (!q) return list;
            return list.filter(item => {
                const name = (item.name || '').toLowerCase();
                const dist = (item.district || '').toLowerCase();
                const wil = (item.wilayah || '').toLowerCase();
                return name.includes(q) || dist.includes(q) || wil.includes(q);
            });
        },
    };
}

