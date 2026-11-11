/**
 * SAURAN Admin Portal - Alpine.js Store & View Controller
 * Clean, reactive, modular component for /admin
 */

import Chart from 'chart.js/auto';

let adminRadarChartInstance = null;

export function createSauranAdmin(initialConfig = {}) {
    const cfg = initialConfig || window.adminPortalConfig || {};

    return {
        // Active view states
        activeNavTab: cfg.activeNavTab || 'input_eviden',
        activeCategory: (cfg.categories && cfg.categories[0] && cfg.categories[0].id) || 'organisasi',
        evidenceUrl: cfg.evidenceUrl || '/desk/eviden',
        
        // Datasets passed from AdminController
        categories: cfg.categories || [],
        allKwarrans: cfg.allKwarrans || [],
        activeKwarran: cfg.activeKwarran || {},
        selectedKwarranName: (cfg.activeKwarran && cfg.activeKwarran.name) || 'Kwarran Babakan Madang',
        indicatorsByCategory: cfg.indicatorsByCategory || {},
        indicators: cfg.indicators || [],
        selectedIndicator: (cfg.indicators && cfg.indicators[0]) || {},
        leaderboard: cfg.leaderboard || [],
        statCards: cfg.statCards || {},
        user: cfg.user || {},
        masterData: cfg.masterData || {},
        
        // Modal & Search States
        kwarranModalOpen: false,
        kwarranSearch: '',
        kwarranZoneFilter: 'all',
        masterSubTab: 'bidang',
        dashboardMode: '2026_final',
        kwarranScope: 'all',
        inputEvidenScope: 'bidang_1',
        activeVerifikasiScope: 'all',
        verifikasiSearch: '',
        verificationModalOpen: false,
        activeVerificationItem: null,
        modalVolAsesor: 0,
        modalNoteAsesor: '',
        globalSearch: '',
        rekapSearch: '',
        masterIndikatorSearch: '',
        
        // Async pending states
        isSaving: false,
        toast: { visible: false, message: '', type: 'success' },
        toastTimeout: null,

        init() {
            // Ensure inputEvidenScope aligns with initial category
            const initialCatObj = (this.categories || []).find(c => c.id === this.activeCategory);
            if (initialCatObj && initialCatObj.bidang_group) {
                this.inputEvidenScope = initialCatObj.bidang_group;
            }

            // Ensure first indicator is selected
            if ((!this.selectedIndicator || !this.selectedIndicator.name) && this.currentIndicators.length > 0) {
                this.selectedIndicator = this.currentIndicators[0];
            }
            if (cfg && cfg.initialToast) {
                this.showNotificationToast(cfg.initialToast, 'success');
            }

            // Radar Chart Synchronization with Kwarran Dashboard style
            this.$nextTick(() => {
                this.renderRadarChart();
            });
            this.$watch('kwarranScope', () => {
                this.$nextTick(() => this.renderRadarChart());
            });
            this.$watch('activeNavTab', (val) => {
                if (val === 'dashboard') {
                    this.$nextTick(() => {
                        adminRadarChartInstance?.resize();
                        this.renderRadarChart();
                    });
                }
            });
            this.$watch('activeKwarran', () => {
                this.$nextTick(() => this.renderRadarChart());
            });
            this.$watch('dashboardMode', () => {
                this.$nextTick(() => this.renderRadarChart());
            });
            window.addEventListener('resize', () => {
                adminRadarChartInstance?.resize();
            });
        },

        // =====================================================================
        // COMPUTED GETTERS
        // =====================================================================

        get filteredKwarrans() {
            const query = (this.kwarranSearch || '').toLowerCase().trim();
            const zone = this.kwarranZoneFilter;

            return (this.allKwarrans || []).filter(k => {
                const matchQuery = !query || 
                    (k.name && k.name.toLowerCase().includes(query)) ||
                    (k.district && k.district.toLowerCase().includes(query));

                const matchZone = zone === 'all' || 
                    (k.zone === zone) || 
                    (String(k.id_panduwil) === zone.replace('wilayah_', ''));

                return matchQuery && matchZone;
            });
        },

        get currentInputEvidenCategories() {
            if (this.inputEvidenScope === 'bidang_2') {
                return (this.categories || []).filter(c => (c.bidang_group || 'bidang_1') === 'bidang_2');
            }
            return (this.categories || []).filter(c => (c.bidang_group || 'bidang_1') === 'bidang_1');
        },

        get currentVerifikasiCategories() {
            if (this.activeVerifikasiScope === 'bidang_1') {
                return (this.categories || []).filter(c => (c.bidang_group || 'bidang_1') === 'bidang_1');
            }
            if (this.activeVerifikasiScope === 'bidang_2') {
                return (this.categories || []).filter(c => (c.bidang_group || 'bidang_1') === 'bidang_2');
            }
            return this.categories || [];
        },

        get currentIndicators() {
            const list = this.indicatorsByCategory[this.activeCategory] || this.indicators || [];
            const query = (this.activeNavTab === 'verifikasi' ? this.verifikasiSearch : this.globalSearch) || '';
            if (!query) {
                return list;
            }
            const q = query.toLowerCase().trim();
            return list.filter(item => 
                (item.name && item.name.toLowerCase().includes(q)) || 
                (item.eviden && item.eviden.toLowerCase().includes(q)) || 
                (item.code && item.code.toLowerCase().includes(q))
            );
        },

        get filteredLeaderboard() {
            if (!this.rekapSearch) {
                return this.leaderboard || [];
            }
            const q = this.rekapSearch.toLowerCase().trim();
            return (this.leaderboard || []).filter(item => 
                (item.name && item.name.toLowerCase().includes(q)) || 
                (item.wilayah && item.wilayah.toLowerCase().includes(q)) ||
                (item.predikat && item.predikat.toLowerCase().includes(q))
            );
        },

        get filteredMasterIndikators() {
            const list = (this.masterData && this.masterData.indikators) || [];
            if (!this.masterIndikatorSearch) {
                return list;
            }
            const q = this.masterIndikatorSearch.toLowerCase().trim();
            return list.filter(item => 
                (item.indikator && item.indikator.toLowerCase().includes(q)) || 
                (item.bidang && item.bidang.toLowerCase().includes(q)) || 
                (item.eviden && item.eviden.toLowerCase().includes(q))
            );
        },

        get radarPoints() {
            const scores = (this.activeKwarran && this.activeKwarran.radar_percents) || { organisasi: 88, keuangan: 90, humas: 74, pramuka: 82, diklat: 85 };
            const pOrg = (scores.organisasi || 50) / 100;
            const pKeu = (scores.keuangan || 50) / 100;
            const pHum = (scores.humas || 50) / 100;
            const pPram = (scores.pramuka || 50) / 100;
            const pDik = (scores.diklat || 50) / 100;

            const cx = 100, cy = 100, maxR = 75;
            const toRad = Math.PI / 180;

            const x1 = Math.round(cx + maxR * pOrg * Math.cos(-90 * toRad));
            const y1 = Math.round(cy + maxR * pOrg * Math.sin(-90 * toRad));

            const x2 = Math.round(cx + maxR * pKeu * Math.cos(-18 * toRad));
            const y2 = Math.round(cy + maxR * pKeu * Math.sin(-18 * toRad));

            const x3 = Math.round(cx + maxR * pHum * Math.cos(54 * toRad));
            const y3 = Math.round(cy + maxR * pHum * Math.sin(54 * toRad));

            const x4 = Math.round(cx + maxR * pPram * Math.cos(126 * toRad));
            const y4 = Math.round(cy + maxR * pPram * Math.sin(126 * toRad));

            const x5 = Math.round(cx + maxR * pDik * Math.cos(198 * toRad));
            const y5 = Math.round(cy + maxR * pDik * Math.sin(198 * toRad));

            return `${x1},${y1} ${x2},${y2} ${x3},${y3} ${x4},${y4} ${x5},${y5}`;
        },

        getRadarPoint(idx) {
            const scores = (this.activeKwarran && this.activeKwarran.radar_percents) || { organisasi: 88, keuangan: 90, humas: 74, pramuka: 82, diklat: 85 };
            const percents = [scores.organisasi, scores.keuangan, scores.humas, scores.pramuka, scores.diklat];
            const angles = [-90, -18, 54, 126, 198];
            const p = (percents[idx] || 50) / 100;
            const cx = 100, cy = 100, maxR = 75;
            const toRad = Math.PI / 180;
            return {
                x: Math.round(cx + maxR * p * Math.cos(angles[idx] * toRad)),
                y: Math.round(cy + maxR * p * Math.sin(angles[idx] * toRad))
            };
        },

        get radarPetikPoints() {
            const scores = (this.activeKwarran && this.activeKwarran.scores) || {};
            const petikConfig = [
                { key: 'petik_garuda', max: 4.0, fallback: 3.4 },
                { key: 'petik_teladan', max: 4.0, fallback: 3.3 },
                { key: 'petik_pembina', max: 2.5, fallback: 2.1 },
                { key: 'petik_akreditasi', max: 4.0, fallback: 3.5 },
                { key: 'petik_abdimas', max: 4.0, fallback: 3.6 },
                { key: 'petik_kampung', max: 4.0, fallback: 3.2 },
                { key: 'petik_sinergitas', max: 2.5, fallback: 2.1 },
                { key: 'petik_digital', max: 3.5, fallback: 3.0 },
                { key: 'petik_forum', max: 3.5, fallback: 2.9 },
                { key: 'petik_dkr', max: 4.0, fallback: 3.4 },
                { key: 'petik_kelola', max: 4.0, fallback: 3.3 },
            ];

            const cx = 100, cy = 100, maxR = 68;
            const toRad = Math.PI / 180;

            return petikConfig.map((item, idx) => {
                const val = Number(scores[item.key] ?? item.fallback);
                const p = Math.max(0.18, Math.min(1.0, val / item.max));
                const angle = -90 + (idx * 360 / 11);
                const x = Math.round(cx + maxR * p * Math.cos(angle * toRad));
                const y = Math.round(cy + maxR * p * Math.sin(angle * toRad));
                return `${x},${y}`;
            }).join(' ');
        },

        getRadarPetikPoint(idx) {
            const scores = (this.activeKwarran && this.activeKwarran.scores) || {};
            const petikConfig = [
                { key: 'petik_garuda', max: 4.0, fallback: 3.4 },
                { key: 'petik_teladan', max: 4.0, fallback: 3.3 },
                { key: 'petik_pembina', max: 2.5, fallback: 2.1 },
                { key: 'petik_akreditasi', max: 4.0, fallback: 3.5 },
                { key: 'petik_abdimas', max: 4.0, fallback: 3.6 },
                { key: 'petik_kampung', max: 4.0, fallback: 3.2 },
                { key: 'petik_sinergitas', max: 2.5, fallback: 2.1 },
                { key: 'petik_digital', max: 3.5, fallback: 3.0 },
                { key: 'petik_forum', max: 3.5, fallback: 2.9 },
                { key: 'petik_dkr', max: 4.0, fallback: 3.4 },
                { key: 'petik_kelola', max: 4.0, fallback: 3.3 },
            ];
            const item = petikConfig[idx] || petikConfig[0];
            const val = Number(scores[item.key] ?? item.fallback);
            const p = Math.max(0.18, Math.min(1.0, val / item.max));
            const cx = 100, cy = 100, maxR = 68;
            const toRad = Math.PI / 180;
            const angle = -90 + (idx * 360 / 11);
            return {
                x: Math.round(cx + maxR * p * Math.cos(angle * toRad)),
                y: Math.round(cy + maxR * p * Math.sin(angle * toRad)),
                val: val.toFixed(2),
                pct: Math.round(p * 100),
            };
        },

        // =====================================================================
        // ACTIONS & NAVIGATION
        // =====================================================================

        setNavTab(tab) {
            const allowedTabs = ['dashboard', 'input_eviden', 'verifikasi', 'master_data', 'rekapitulasi'];
            this.activeNavTab = allowedTabs.includes(tab) ? tab : 'dashboard';
            const kwarranParam = this.activeKwarran?.name ? '?kwarran=' + encodeURIComponent(this.activeKwarran.name) : '';
            window.history.replaceState({}, '', '/admin/' + this.activeNavTab + kwarranParam);
        },

        openKwarranModal() {
            this.kwarranModalOpen = true;
            this.kwarranSearch = '';
        },

        closeKwarranModal() {
            this.kwarranModalOpen = false;
        },

        setInputEvidenScope(scope) {
            this.inputEvidenScope = scope;
            const valid = this.currentInputEvidenCategories;
            if (valid.length > 0) {
                this.activeCategory = valid[0].id;
                const list = this.indicatorsByCategory[this.activeCategory] || this.indicators || [];
                this.selectedIndicator = list[0] || {};
            }
        },

        setVerifikasiScope(scope) {
            this.activeVerifikasiScope = scope;
            const valid = this.currentVerifikasiCategories;
            if (valid.length > 0) {
                this.activeCategory = valid[0].id;
                this.selectedIndicator = (this.indicatorsByCategory[this.activeCategory] || [])[0] || null;
            }
            this.$nextTick(() => {
                const container = document.getElementById('verifikasiCategoryPills');
                if (container) {
                    container.scrollLeft = 0;
                }
            });
        },

        openVerificationModal(item) {
            this.activeVerificationItem = item;
            this.modalVolAsesor = (item.evaluator && item.evaluator.vol_asesor !== undefined && item.evaluator.vol_asesor !== null)
                ? item.evaluator.vol_asesor
                : (item.volume || 0);
            this.modalNoteAsesor = (item.evaluator && item.evaluator.review)
                ? item.evaluator.review
                : (item.notes || 'Berkas fisik dan eviden digital terverifikasi');
            this.verificationModalOpen = true;
        },

        closeVerificationModal() {
            this.verificationModalOpen = false;
            this.activeVerificationItem = null;
        },

        async saveModalVerification() {
            if (!this.activeVerificationItem || this.isSaving) return;

            const item = this.activeVerificationItem;
            const volAsesor = Math.max(0, Math.min(100, parseInt(this.modalVolAsesor, 10) || 0));
            const noteAsesor = (this.modalNoteAsesor || '').trim();

            if (!item.evaluator) {
                item.evaluator = {};
            }
            item.evaluator.vol_asesor = volAsesor;
            item.evaluator.review = noteAsesor;

            await this.saveAsesorVerification(item);
            this.closeVerificationModal();
        },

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

            const scores = (this.activeKwarran && this.activeKwarran.scores) || {};
            const radarPcts = targetCategories.map(cat => {
                const score = parseFloat(scores[cat.key] ?? (this.activeKwarran?.[cat.key] ?? 0));
                return Math.min(100, Math.max(0, parseFloat(((score / cat.weight) * 100).toFixed(1))));
            });

            const isAll = this.kwarranScope === 'all';
            const isB1 = this.kwarranScope === 'bidang_1';
            const isB2 = this.kwarranScope === 'bidang_2';

            // 60% KEP. KWARNAS = Coklat (#844F24), 40% PETIK PH2530 = Hijau (#065F46)
            const defaultColor = isB1 ? '#844F24' : (isB2 ? '#065F46' : '#844F24');
            const pointColors = targetCategories.map(c => c.group === 'bidang_1' ? '#844F24' : '#065F46');

            let datasets = [];

            if (isAll) {
                // Satu polygon utuh 16 sumbu (tidak terputus/kolaps ke tengah)
                // Garis Kwarnas (0..4) Coklat (#844F24), Garis Petik (5..15) Hijau (#065F46)
                datasets = [{
                    label: 'Capaian 16 Bidang & Indikator',
                    data: radarPcts,
                    backgroundColor: 'rgba(132, 79, 36, 0.08)',
                    borderColor: '#844F24',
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
                            if (i0 < 5 && i1 < 5) return '#844F24';
                            if (i0 >= 5 && i1 >= 5) return '#065F46';
                            return '#844F24';
                        }
                    }
                }];
            } else {
                datasets = [{
                    label: isB1 ? '60%: KEP. KWARNAS 179/2013' : '40%: PETIK PH2530',
                    data: radarPcts,
                    backgroundColor: isB1 ? 'rgba(132, 79, 36, 0.16)' : 'rgba(6, 95, 70, 0.16)',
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
                                    return ` ${badge} Capaian: ${ctx.raw}% (${score} / ${cat.weight} Poin)`;
                                }
                            }
                        }
                    }
                }
            });
        },

        switchKwarran(k) {
            const allowedTabs = ['dashboard', 'input_eviden', 'verifikasi', 'master_data', 'rekapitulasi'];
            const safeTab = allowedTabs.includes(this.activeNavTab) ? this.activeNavTab : 'dashboard';
            const kwarranName = String(k?.name || k || '').trim();
            this.selectedKwarranName = kwarranName;
            this.closeKwarranModal();
            const url = new URL('/admin/' + safeTab, window.location.origin);
            url.searchParams.set('kwarran', kwarranName);
            window.location.assign(url.pathname + url.search);
        },

        selectNextIndicator() {
            const list = this.currentIndicators;
            const idx = list.findIndex(i => i.no === this.selectedIndicator.no);
            if (idx !== -1 && idx < list.length - 1) {
                this.selectedIndicator = list[idx + 1];
            } else if (list.length > 0) {
                this.selectedIndicator = list[0];
            }
        },

        // =====================================================================
        // DATA MUTATION
        // =====================================================================

        async saveIndicator() {
            if (!this.selectedIndicator || this.isSaving) return;

            const tokenEl = document.querySelector('meta[name="csrf-token"]');
            const csrfToken = tokenEl ? tokenEl.getAttribute('content') : '';

            const categoryMap = {
                'organisasi': 'ORGANISASI',
                'keuangan': 'KEU-ADM-SAR',
                'humas': 'HUMAS-ABDIMAS',
                'pramuka': 'PRAMUKA',
                'diklat': 'DIKLAT',
                'petik_garuda': 'PRAMUKA-GARUDA',
                'petik_teladan': 'PRAMUKA-TELADAN',
                'petik_pembina': 'PEMBINA-PELATIH',
                'petik_akreditasi': 'AKREDITASI-GUDEP',
                'petik_abdimas': 'PENGABDIAN-MASYARAKAT',
                'petik_kampung': 'KAMPUNG-PRAMUKA',
                'petik_sinergitas': 'SINERGITAS-KEMITRAAN',
                'petik_digital': 'DOKUMEN-DIGITAL',
                'petik_forum': 'FORUM-KOMUNIKASI',
                'petik_dkr': 'DEWAN-KERJA-RANTING',
                'petik_kelola': 'TATA-KELOLA'
            };

            const tabCode = categoryMap[this.activeCategory] || this.activeCategory;
            const kwarranId = this.activeKwarran ? (this.activeKwarran.id_instansi || this.activeKwarran.id) : null;

            if (!kwarranId) {
                this.showNotificationToast('Pilih Kwartir Ranting terlebih dahulu.', 'error');
                return;
            }

            const indicatorId = this.selectedIndicator.id_indikator || this.selectedIndicator.no;
            const vol = Math.max(0, Math.min(100, parseInt(this.selectedIndicator.volume, 10) || 0));
            const driveUrl = (this.selectedIndicator.drive_url || '').trim();
            const notes = (this.selectedIndicator.notes || '').trim();

            this.isSaving = true;

            try {
                const res = await fetch(this.evidenceUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        tab: tabCode,
                        indicator_id: indicatorId,
                        val_jum: vol,
                        val_url: driveUrl,
                        val_note: notes,
                        mode: 'mandiri',
                        kwarran_id: parseInt(kwarranId, 10)
                    })
                });

                const data = await res.json().catch(() => null);

                if (!res.ok || !data || !data.success) {
                    const firstError = data?.errors ? Object.values(data.errors).flat()[0] : null;
                    const errorDetail = data?.detail || data?.message || firstError || 'Gagal menyimpan perubahan eviden.';
                    this.showNotificationToast(errorDetail, 'error');
                    return;
                }

                // Update local model state
                this.selectedIndicator.volume = vol;
                this.selectedIndicator.drive_url = driveUrl;
                this.selectedIndicator.notes = notes;
                const hasUrl = driveUrl !== '';
                this.selectedIndicator.status = (vol > 0 && hasUrl) ? 'lengkap' : (vol > 0 ? 'sebagian' : 'belum');
                this.selectedIndicator.status_label = (vol > 0 && hasUrl) ? 'Lengkap' : (vol > 0 ? 'Sebagian' : 'Belum Input');
                this.selectedIndicator.status_class = (vol > 0 && hasUrl)
                    ? 'bg-emerald-100 text-emerald-800 border border-emerald-200'
                    : (vol > 0 ? 'bg-amber-100 text-amber-800 border border-amber-200' : 'bg-rose-50 text-rose-700 border border-rose-200');

                this.showNotificationToast('Data eviden butir #' + (this.selectedIndicator.code || this.selectedIndicator.no) + ' berhasil disimpan.', 'success');
            } catch (err) {
                this.showNotificationToast('Gangguan koneksi: ' + (err.message || 'Gagal menghubungi server.'), 'error');
            } finally {
                this.isSaving = false;
            }
        },

        async saveAsesorVerification(targetItem) {
            const item = targetItem || this.selectedIndicator;
            if (!item || this.isSaving) return;

            const tokenEl = document.querySelector('meta[name="csrf-token"]');
            const csrfToken = tokenEl ? tokenEl.getAttribute('content') : '';

            const categoryMap = {
                'organisasi': 'ORGANISASI',
                'keuangan': 'KEU-ADM-SAR',
                'humas': 'HUMAS-ABDIMAS',
                'pramuka': 'PRAMUKA',
                'diklat': 'DIKLAT',
                'petik_garuda': 'PRAMUKA-GARUDA',
                'petik_teladan': 'PRAMUKA-TELADAN',
                'petik_pembina': 'PEMBINA-PELATIH',
                'petik_akreditasi': 'AKREDITASI-GUDEP',
                'petik_abdimas': 'PENGABDIAN-MASYARAKAT',
                'petik_kampung': 'KAMPUNG-PRAMUKA',
                'petik_sinergitas': 'SINERGITAS-KEMITRAAN',
                'petik_digital': 'DOKUMEN-DIGITAL',
                'petik_forum': 'FORUM-KOMUNIKASI',
                'petik_dkr': 'DEWAN-KERJA-RANTING',
                'petik_kelola': 'TATA-KELOLA'
            };

            const tabCode = categoryMap[this.activeCategory] || this.activeCategory;
            const kwarranId = this.activeKwarran ? (this.activeKwarran.id_instansi || this.activeKwarran.id) : null;

            if (!kwarranId) {
                this.showNotificationToast('Pilih Kwartir Ranting terlebih dahulu.', 'error');
                return;
            }

            const indicatorId = item.id_indikator || item.no;
            const volAsesor = Math.max(0, Math.min(100, parseInt(item.evaluator?.vol_asesor ?? item.volume, 10) || 0));
            const noteAsesor = (item.evaluator?.review ?? 'Validasi asesor').trim();

            this.isSaving = true;

            try {
                const res = await fetch(this.evidenceUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        tab: tabCode,
                        indicator_id: indicatorId,
                        val_jum1: volAsesor,
                        val_note1: noteAsesor,
                        mode: 'asesor',
                        kwarran_id: parseInt(kwarranId, 10)
                    })
                });

                const data = await res.json().catch(() => null);

                if (!res.ok || !data || !data.success) {
                    const firstError = data?.errors ? Object.values(data.errors).flat()[0] : null;
                    const errorDetail = data?.detail || data?.message || firstError || 'Gagal menyimpan penilaian asesor.';
                    this.showNotificationToast(errorDetail, 'error');
                    return;
                }

                this.showNotificationToast('Penilaian asesor butir #' + (item.code || item.no) + ' berhasil disimpan.', 'success');
            } catch (err) {
                this.showNotificationToast('Gangguan koneksi: ' + (err.message || 'Gagal menghubungi server.'), 'error');
            } finally {
                this.isSaving = false;
            }
        },

        // =====================================================================
        // EXPORT & PRINT
        // =====================================================================

        exportCsv() {
            let csv = 'Rank,Kwarran,Wilayah,Organisasi,Keuangan,Humas,Pramuka,Diklat,Skor Total,Predikat\n';
            (this.leaderboard || []).forEach(r => {
                const org = r.scores ? r.scores.organisasi : r.organisasi;
                const keu = r.scores ? r.scores.keuangan : r.keuangan;
                const hum = r.scores ? r.scores.humas : r.humas;
                const pram = r.scores ? r.scores.pramuka : r.pramuka;
                const dik = r.scores ? r.scores.diklat : r.diklat;
                const total = r.scores ? r.scores.total : r.skor_total;
                csv += `"${r.rank}","${r.name}","${r.wilayah}","${org}","${keu}","${hum}","${pram}","${dik}","${total}","${r.predikat}"\n`;
            });

            const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.setAttribute('href', url);
            link.setAttribute('download', 'Rekapitulasi_Nilai_SAURAN_Kwarcab_Bogor_2026.csv');
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            URL.revokeObjectURL(url);
            this.showNotificationToast('Berkas CSV Rekapitulasi 40 Kwarran berhasil diunduh.', 'success');
        },

        exportActiveKwarranSummary() {
            const kName = this.activeKwarran?.name || 'Kwarran';
            let csv = `Rincian Penilaian - ${kName}\n`;
            csv += 'No,Bidang,Indikator,Bobot,Vol Mandiri,Vol Asesor,Catatan Eviden,Catatan Asesor,Status\n';

            Object.entries(this.indicatorsByCategory || {}).forEach(([catKey, items]) => {
                items.forEach(i => {
                    const vol0 = i.volume || 0;
                    const vol1 = i.evaluator?.vol_asesor || 0;
                    const note0 = (i.notes || '').replace(/"/g, '""');
                    const note1 = (i.evaluator?.review || '').replace(/"/g, '""');
                    csv += `"${i.code || i.no}","${catKey.toUpperCase()}","${i.name}","${i.bobot}","${vol0}","${vol1}","${note0}","${note1}","${i.status_label}"\n`;
                });
            });

            const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.setAttribute('href', url);
            link.setAttribute('download', `Ringkasan_${kName.replace(/\s+/g, '_')}_2026.csv`);
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            URL.revokeObjectURL(url);
            this.showNotificationToast('Ringkasan berkas ' + kName + ' berhasil diunduh.', 'success');
        },

        printReport() {
            window.print();
        },

        showNotificationToast(msg, type = 'success') {
            this.toast.message = msg;
            this.toast.type = type;
            this.toast.visible = true;
            clearTimeout(this.toastTimeout);
            this.toastTimeout = setTimeout(() => {
                this.toast.visible = false;
            }, 2000);
        }
    };
}

// Make accessible to global window if needed
if (typeof window !== 'undefined') {
    window.createSauranAdmin = createSauranAdmin;
    window.adminPortalApp = () => createSauranAdmin(window.adminPortalConfig);
}
