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
        activeNavTab: cfg.activeNavTab || 'verifikasi',
        activeCategory: (cfg.categories && cfg.categories[0] && cfg.categories[0].id) || 'organisasi',
        evidenceUrl: cfg.evidenceUrl || '/desk/eviden',
        rekapitulasiDataUrl: cfg.rekapitulasiDataUrl || '/admin/rekapitulasi/data',
        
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
        activeVerifikasiScope: 'all',
        verifikasiStatusFilter: 'all',
        verifikasiSearch: '',
        verificationModalOpen: false,
        activeVerificationItem: null,
        modalEditMandiriOpen: false,
        modalVolMandiri: 0,
        modalDriveUrl: '',
        modalNoteMandiri: '',
        modalVolAsesor: 0,
        modalNoteAsesor: '',
        globalSearch: '',
        rekapSearch: '',
        masterIndikatorSearch: '',
        
        // Async pending states
        isSaving: false,
        isRefreshingRekap: false,
        rekapLastUpdated: '',
        rekapRefreshError: '',
        rekapPollTimer: null,
        lastRekapFetchAt: 0,
        toast: { visible: false, message: '', type: 'success' },
        toastTimeout: null,

        init() {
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
                if (val === 'rekapitulasi') {
                    this.refreshLeaderboard(false);
                    this.startRekapPolling();
                } else {
                    this.stopRekapPolling();
                }
            });

            if (this.activeNavTab === 'rekapitulasi') {
                this.startRekapPolling();
            }

            if (typeof document !== 'undefined' && typeof document.addEventListener === 'function') {
                document.addEventListener('visibilitychange', () => {
                    if (!document.hidden && this.activeNavTab === 'rekapitulasi') {
                        this.refreshLeaderboard(false);
                    }
                });
            }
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
            let list = this.indicatorsByCategory[this.activeCategory] || this.indicators || [];
            if (this.activeNavTab === 'verifikasi' && this.verifikasiStatusFilter && this.verifikasiStatusFilter !== 'all') {
                list = list.filter(item => item.status === this.verifikasiStatusFilter);
            }
            const query = (this.activeNavTab === 'verifikasi' ? this.verifikasiSearch : this.globalSearch) || '';
            if (!query) {
                return list;
            }
            const q = query.toLowerCase().trim();
            return list.filter(item =>
                (item.name && item.name.toLowerCase().includes(q)) ||
                (item.eviden && item.eviden.toLowerCase().includes(q)) ||
                (item.notes && item.notes.toLowerCase().includes(q)) ||
                (item.evaluator?.review && item.evaluator.review.toLowerCase().includes(q)) ||
                (item.code && item.code.toLowerCase().includes(q))
            );
        },

        get top3Entries() {
            return (this.leaderboard || []).slice(0, 3);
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
            const normalizedTab = tab === 'input_eviden' ? 'verifikasi' : tab;
            const allowedTabs = ['dashboard', 'verifikasi', 'master_data', 'rekapitulasi'];
            this.activeNavTab = allowedTabs.includes(normalizedTab) ? normalizedTab : 'verifikasi';

            const activeCatObj = (this.categories || []).find(c => c.id === this.activeCategory);
            if (this.activeNavTab === 'verifikasi') {
                if (this.activeVerifikasiScope !== 'all' && activeCatObj && activeCatObj.bidang_group !== this.activeVerifikasiScope) {
                    this.activeVerifikasiScope = 'all';
                }
            }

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

        setVerifikasiScope(scope) {
            this.activeVerifikasiScope = scope;
            const valid = this.currentVerifikasiCategories;
            if (valid.length > 0 && !valid.some(c => c.id === this.activeCategory)) {
                this.activeCategory = valid[0].id;
                this.selectedIndicator = (this.indicatorsByCategory[this.activeCategory] || [])[0] || null;
            }
        },

        openVerificationModal(item) {
            this.activeVerificationItem = item;
            this.modalEditMandiriOpen = false;
            this.modalVolMandiri = Number(item.volume || 0);
            this.modalDriveUrl = item.drive_url || '';
            this.modalNoteMandiri = item.notes || '';
            this.modalVolAsesor = (item.evaluator && item.evaluator.vol_asesor !== undefined && item.evaluator.vol_asesor !== null)
                ? item.evaluator.vol_asesor
                : (item.volume || 0);
            this.modalNoteAsesor = (item.evaluator && item.evaluator.review)
                ? item.evaluator.review
                : '';
            this.verificationModalOpen = true;
        },

        closeVerificationModal() {
            this.verificationModalOpen = false;
            this.modalEditMandiriOpen = false;
            this.activeVerificationItem = null;
        },

        async saveModalVerification() {
            if (!this.activeVerificationItem || this.isSaving) return;

            const item = this.activeVerificationItem;
            if (this.modalEditMandiriOpen) {
                const volMandiri = Math.max(0, Math.min(100, parseInt(this.modalVolMandiri, 10) || 0));
                const driveUrl = (this.modalDriveUrl || '').trim();
                const noteMandiri = (this.modalNoteMandiri || '').trim();
                const mandiriSaved = await this.saveMandiriCorrection(item, volMandiri, driveUrl, noteMandiri);
                if (!mandiriSaved) return;
            }

            const volAsesor = Math.max(0, Math.min(100, parseInt(this.modalVolAsesor, 10) || 0));
            const noteAsesor = (this.modalNoteAsesor || '').trim();

            const saved = await this.saveAsesorVerification(item, volAsesor, noteAsesor);
            if (saved) {
                this.closeVerificationModal();
            }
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

            // 60% KEP. KWARNAS = Coklat (#C2A68C), 40% PETIK PH2530 = Hijau (#5D866C)
            const defaultColor = isB1 ? '#C2A68C' : (isB2 ? '#5D866C' : '#C2A68C');
            const pointColors = targetCategories.map(c => c.group === 'bidang_1' ? '#C2A68C' : '#5D866C');

            let datasets = [];

            if (isAll) {
                // Satu polygon utuh 16 sumbu (tidak terputus/kolaps ke tengah)
                // Garis Kwarnas (0..4) Coklat (#C2A68C), Garis Petik (5..15) Hijau (#5D866C)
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
                                    return ` ${badge} Capaian: ${ctx.raw}% (${score} / ${cat.weight} Poin)`;
                                }
                            }
                        }
                    }
                }
            });
        },

        switchKwarran(k, targetTab = null) {
            const allowedTabs = ['dashboard', 'verifikasi', 'master_data', 'rekapitulasi'];
            const desiredTab = (targetTab || this.activeNavTab) === 'input_eviden' ? 'verifikasi' : (targetTab || this.activeNavTab);
            const safeTab = allowedTabs.includes(desiredTab) ? desiredTab : 'verifikasi';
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

        safeUrl(url) {
            const raw = String(url || '').trim();
            return /^https?:\/\/.+/i.test(raw) ? raw : '#';
        },

        resolveActiveCategoryCode() {
            const catObj = (this.categories || []).find(c => c.id === this.activeCategory);
            return catObj?.code || this.activeCategory;
        },

        recalculateActiveKwarranTotals() {
            if (!this.activeKwarran) return;

            const scoreKeyByCatId = {
                'organisasi': 'organisasi',
                'keuangan': 'keuangan',
                'humas': 'humas',
                'bidang_4': 'pramuka',
                'pramuka': 'pramuka',
                'kepramukaan': 'pramuka',
                'bidang_5': 'diklat',
                'diklat': 'diklat',
                'petik_garuda': 'petik_garuda',
                'petik_teladan': 'petik_teladan',
                'petik_pembina': 'petik_pembina',
                'petik_akreditasi': 'petik_akreditasi',
                'petik_abdimas': 'petik_abdimas',
                'petik_kampung': 'petik_kampung',
                'petik_sinergitas': 'petik_sinergitas',
                'petik_digital': 'petik_digital',
                'petik_forum': 'petik_forum',
                'petik_dkr': 'petik_dkr',
                'petik_kelola': 'petik_kelola'
            };

            const scores = Object.assign({}, this.activeKwarran.scores || {});
            let subtotal1 = 0;
            let subtotal2 = 0;
            let filledCount = 0;
            let sahCount = 0;
            let revisiCount = 0;
            let totalCount = 0;

            (this.categories || []).forEach(cat => {
                const items = (this.indicatorsByCategory && this.indicatorsByCategory[cat.id]) || [];
                let maxPts = 0;
                let rawAsesor = 0;

                items.forEach(ind => {
                    totalCount++;
                    const bobot = Number(ind.bobot || 0);
                    maxPts += bobot;

                    const volAsesor = Number(ind.evaluator?.vol_asesor ?? 0);
                    rawAsesor += Math.round(((bobot * volAsesor) / 100) * 100) / 100;

                    const isFilled = Number(ind.volume || 0) > 0 || String(ind.drive_url || '').trim() !== '';
                    if (isFilled) filledCount++;

                    if (volAsesor > 0) {
                        sahCount++;
                    } else if (ind.evaluator?.status_pengesahan === 'Catatan Asesor') {
                        revisiCount++;
                    }
                });

                const weight = Number(cat.weight || 0);
                const weighted = maxPts > 0 ? Math.round(((rawAsesor / maxPts) * weight) * 100) / 100 : 0;
                const scoreKey = scoreKeyByCatId[cat.id] || cat.id;
                scores[scoreKey] = weighted;

                if ((cat.bidang_group || 'bidang_1') === 'bidang_1') {
                    subtotal1 += weighted;
                } else {
                    subtotal2 += weighted;
                }
            });

            subtotal1 = Math.round(subtotal1 * 100) / 100;
            subtotal2 = Math.round(subtotal2 * 100) / 100;
            const total = Math.round((subtotal1 + subtotal2) * 100) / 100;

            scores.subtotal_bidang_1 = subtotal1;
            scores.subtotal_bidang_2 = subtotal2;
            scores.total = total;

            const menungguCount = Math.max(0, filledCount - sahCount - revisiCount);
            const denominator = totalCount || this.activeKwarran.progress_total || 165;
            const pct = denominator > 0 ? Math.min(100, Math.round((filledCount / denominator) * 100)) : 0;

            this.activeKwarran.scores = scores;
            this.activeKwarran.subtotal_bidang_1 = subtotal1;
            this.activeKwarran.subtotal_bidang_2 = subtotal2;
            this.activeKwarran.skor_total = total;
            this.activeKwarran.total_bobot = Math.round(total * 10);
            this.activeKwarran.progress_filled = filledCount;
            this.activeKwarran.progress_total = denominator;
            this.activeKwarran.progress_percent = pct;
            this.activeKwarran.verifikasi = {
                approved: sahCount,
                sah: sahCount,
                revisi: revisiCount,
                menunggu: menungguCount
            };

            const leaderIdx = (this.leaderboard || []).findIndex(
                k => String(k.id_instansi || k.name) === String(this.activeKwarran.id_instansi || this.activeKwarran.name)
            );
            if (leaderIdx !== -1) {
                this.leaderboard[leaderIdx].scores = Object.assign({}, scores);
                this.leaderboard[leaderIdx].subtotal_bidang_1 = subtotal1;
                this.leaderboard[leaderIdx].subtotal_bidang_2 = subtotal2;
                this.leaderboard[leaderIdx].skor_total = total;
                this.leaderboard[leaderIdx].progress_filled = filledCount;
                this.syncLeaderboardRankings();
            }
            this.lastRekapFetchAt = 0;

            if (this.activeNavTab === 'dashboard') {
                this.$nextTick(() => this.renderRadarChart());
            }
        },

        formatShortWilayah(label) {
            if (!label || label === '-') {
                return '-';
            }
            return String(label)
                .replace(/^Wilayah\s+/i, 'Wil. ')
                .replace(/\s*\(([^)]+)\)/, ' · $1');
        },

        resolvePredikatClient(rank, total) {
            const score = Number(total || 0);
            if (score <= 0) {
                return { predikat: 'Belum Dinilai', badge_class: 'bg-stone-100 text-stone-600 border-stone-200' };
            }
            if (rank === 1) {
                return { predikat: 'Tergiat Utama (A)', badge_class: 'bg-emerald-100 text-emerald-800 border-emerald-200' };
            }
            if (rank === 2) {
                return { predikat: 'Tergiat Madya (A)', badge_class: 'bg-emerald-100 text-emerald-800 border-emerald-200' };
            }
            if (rank === 3) {
                return { predikat: 'Tergiat Pratama (A)', badge_class: 'bg-emerald-100 text-emerald-800 border-emerald-200' };
            }
            if (score >= 70) {
                return { predikat: 'Akreditasi A', badge_class: 'bg-emerald-50 text-emerald-700 border-emerald-200' };
            }
            if (score >= 55) {
                return { predikat: 'Akreditasi B', badge_class: 'bg-amber-50 text-amber-800 border-amber-200' };
            }
            return { predikat: 'Akreditasi C', badge_class: 'bg-stone-100 text-stone-700 border-stone-200' };
        },

        syncLeaderboardRankings() {
            if (!Array.isArray(this.leaderboard) || this.leaderboard.length === 0) {
                return;
            }
            this.leaderboard.sort((a, b) => {
                const scoreDiff = Number(b.skor_total ?? b.scores?.total ?? 0) - Number(a.skor_total ?? a.scores?.total ?? 0);
                if (Math.abs(scoreDiff) > 0.0001) {
                    return scoreDiff;
                }
                const progDiff = Number(b.progress_filled ?? 0) - Number(a.progress_filled ?? 0);
                if (progDiff !== 0) {
                    return progDiff;
                }
                return String(a.name || '').localeCompare(String(b.name || ''));
            });

            let prevScore = null;
            this.leaderboard.forEach((row, index) => {
                const rank = index + 1;
                const score = Number(row.skor_total ?? row.scores?.total ?? 0);
                const meta = this.resolvePredikatClient(rank, score);
                row.rank = rank;
                row.predikat = meta.predikat;
                row.badge_class = meta.badge_class;
                row.gap_to_prev = prevScore !== null ? Number((prevScore - score).toFixed(2)) : 0;
                prevScore = score;
            });
        },

        async refreshLeaderboard(force = false) {
            if (this.isRefreshingRekap) {
                return false;
            }
            const now = Date.now();
            if (!force && this.lastRekapFetchAt > 0 && (now - this.lastRekapFetchAt) < 10000) {
                return true;
            }

            this.isRefreshingRekap = true;
            try {
                const res = await fetch(this.rekapitulasiDataUrl, {
                    headers: { 'Accept': 'application/json' },
                    cache: 'no-store'
                });
                const data = await res.json().catch(() => null);
                if (!res.ok || !data || !data.success || !Array.isArray(data.leaderboard)) {
                    const detail = data?.message || 'Gagal memuat pembaruan rekapitulasi.';
                    this.rekapRefreshError = detail;
                    if (force) {
                        this.showNotificationToast(detail, 'error');
                    }
                    return false;
                }

                this.leaderboard = data.leaderboard;
                if (data.statCards) {
                    this.statCards = data.statCards;
                }
                this.rekapRefreshError = '';
                this.lastRekapFetchAt = Date.now();
                this.rekapLastUpdated = new Date().toLocaleTimeString('id-ID', {
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit'
                });
                return true;
            } catch (err) {
                this.rekapRefreshError = 'Koneksi terganggu saat menyegarkan rekapitulasi.';
                if (force) {
                    this.showNotificationToast(this.rekapRefreshError, 'error');
                }
                return false;
            } finally {
                this.isRefreshingRekap = false;
            }
        },

        startRekapPolling() {
            this.stopRekapPolling();
            this.rekapPollTimer = setInterval(() => {
                const isVisible = typeof document === 'undefined' || !document.hidden;
                if (this.activeNavTab === 'rekapitulasi' && isVisible) {
                    this.refreshLeaderboard(false);
                }
            }, 30000);
        },

        stopRekapPolling() {
            if (this.rekapPollTimer !== null) {
                clearInterval(this.rekapPollTimer);
                this.rekapPollTimer = null;
            }
        },

        // =====================================================================
        // DATA MUTATION
        // =====================================================================

        applyMandiriState(item, vol, driveUrl, notes) {
            item.volume = vol;
            item.drive_url = driveUrl;
            item.notes = notes;
            const hasUrl = driveUrl !== '';
            item.status = (vol > 0 && hasUrl) ? 'lengkap' : (vol > 0 ? 'sebagian' : 'belum');
            item.status_label = (vol > 0 && hasUrl) ? 'Lengkap' : (vol > 0 ? 'Sebagian' : 'Belum Lengkap');
            item.status_class = (vol > 0 && hasUrl)
                ? 'bg-emerald-100 text-emerald-800 border border-emerald-200'
                : (vol > 0 ? 'bg-amber-100 text-amber-800 border border-amber-200' : 'bg-rose-50 text-rose-700 border border-rose-200');
            if (item.evaluator) {
                const volAsesor = Number(item.evaluator.vol_asesor ?? 0);
                item.evaluator.volume_diakui = volAsesor + ' dari ' + vol + ' diajukan';
            }
        },

        async postEvidencePayload(payload, fallbackErrorMessage) {
            const tokenEl = document.querySelector('meta[name="csrf-token"]');
            const csrfToken = tokenEl ? tokenEl.getAttribute('content') : '';

            this.isSaving = true;
            try {
                const res = await fetch(this.evidenceUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });

                const data = await res.json().catch(() => null);
                if (!res.ok || !data || !data.success) {
                    const firstError = data?.errors ? Object.values(data.errors).flat()[0] : null;
                    const errorDetail = data?.detail || data?.message || firstError || fallbackErrorMessage;
                    this.showNotificationToast(errorDetail, 'error');
                    return null;
                }

                return data;
            } catch (err) {
                this.showNotificationToast('Gangguan koneksi: ' + (err.message || 'Gagal menghubungi server.'), 'error');
                return null;
            } finally {
                this.isSaving = false;
            }
        },

        async saveMandiriCorrection(targetItem, vol, driveUrl, notes) {
            const item = targetItem || this.selectedIndicator;
            if (!item || this.isSaving) return false;

            const kwarranId = this.activeKwarran ? (this.activeKwarran.id_instansi || this.activeKwarran.id) : null;
            if (!kwarranId) {
                this.showNotificationToast('Pilih Kwartir Ranting terlebih dahulu.', 'error');
                return false;
            }

            const data = await this.postEvidencePayload({
                tab: this.resolveActiveCategoryCode(),
                indicator_id: item.id_indikator || item.no,
                val_jum: vol,
                val_url: driveUrl,
                val_note: notes,
                mode: 'mandiri',
                kwarran_id: parseInt(kwarranId, 10)
            }, 'Gagal menyimpan koreksi data ranting.');

            if (!data) return false;

            this.applyMandiriState(item, vol, driveUrl, notes);
            this.recalculateActiveKwarranTotals();
            return true;
        },

        async saveAsesorVerification(targetItem, overrideVol = null, overrideNote = null) {
            const item = targetItem || this.selectedIndicator;
            if (!item || this.isSaving) return false;

            const kwarranId = this.activeKwarran ? (this.activeKwarran.id_instansi || this.activeKwarran.id) : null;
            if (!kwarranId) {
                this.showNotificationToast('Pilih Kwartir Ranting terlebih dahulu.', 'error');
                return false;
            }

            const volAsesor = Math.max(0, Math.min(100, parseInt(overrideVol !== null ? overrideVol : (item.evaluator?.vol_asesor ?? item.volume), 10) || 0));
            const noteAsesor = (overrideNote !== null ? overrideNote : (item.evaluator?.review ?? 'Validasi asesor')).trim();

            const data = await this.postEvidencePayload({
                tab: this.resolveActiveCategoryCode(),
                indicator_id: item.id_indikator || item.no,
                val_jum1: volAsesor,
                val_note1: noteAsesor,
                mode: 'asesor',
                kwarran_id: parseInt(kwarranId, 10)
            }, 'Gagal menyimpan penilaian asesor.');

            if (!data) return false;

            if (!item.evaluator) {
                item.evaluator = {};
            }
            const bobot = Number(item.bobot || 0);
            const valAsesor = Number(data?.data?.nilai ?? ((bobot * volAsesor) / 100));
            item.evaluator.vol_asesor = volAsesor;
            item.evaluator.review = noteAsesor || (Number(item.volume || 0) > 0 ? 'Berkas sedang dalam antrean verifikasi tim penilai.' : 'Belum ada berkas pendukung yang dapat dinilai.');
            item.evaluator.volume_diakui = volAsesor + ' dari ' + Number(item.volume || 0) + ' diajukan';
            item.evaluator.skor_final = valAsesor.toFixed(1) + ' / ' + bobot.toFixed(0) + ' Poin';
            item.evaluator.status_pengesahan = volAsesor > 0
                ? 'Terverifikasi'
                : (noteAsesor !== '' ? 'Catatan Asesor' : (Number(item.volume || 0) > 0 ? 'Belum Dinilai' : 'Belum Ada Eviden'));

            this.recalculateActiveKwarranTotals();
            this.showNotificationToast('Penilaian asesor butir #' + (item.code || item.no) + ' berhasil disimpan.', 'success');
            return true;
        },

        // =====================================================================
        // EXPORT & PRINT
        // =====================================================================

        escapeCsvCell(val) {
            let str = String(val ?? '');
            if (/^[=+\-@\t\r]/.test(str)) {
                str = "'" + str;
            }
            return `"${str.replace(/"/g, '""')}"`;
        },

        downloadCsv(csv, filename) {
            const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.setAttribute('href', url);
            link.setAttribute('download', filename);
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            URL.revokeObjectURL(url);
        },

        exportCsv() {
            let csv = 'Rank,Kwarran,Wilayah,Organisasi (10%),Keuangan (10%),Humas (10%),Pramuka (15%),Diklat (15%),Subtotal Kwarnas (60%),PETIK PH2530 (40%),Skor Total,Predikat\n';
            (this.leaderboard || []).forEach(r => {
                const org = Number(r.scores?.organisasi ?? r.organisasi ?? 0).toFixed(2);
                const keu = Number(r.scores?.keuangan ?? r.keuangan ?? 0).toFixed(2);
                const hum = Number(r.scores?.humas ?? r.humas ?? 0).toFixed(2);
                const pram = Number(r.scores?.pramuka ?? r.pramuka ?? 0).toFixed(2);
                const dik = Number(r.scores?.diklat ?? r.diklat ?? 0).toFixed(2);
                const sub1 = Number(r.scores?.subtotal_bidang_1 ?? r.subtotal_bidang_1 ?? 0).toFixed(2);
                const sub2 = Number(r.scores?.subtotal_bidang_2 ?? r.subtotal_bidang_2 ?? 0).toFixed(2);
                const total = Number(r.scores?.total ?? r.skor_total ?? 0).toFixed(2);
                csv += [r.rank, r.name, r.wilayah, org, keu, hum, pram, dik, sub1, sub2, total, r.predikat]
                    .map(v => this.escapeCsvCell(v))
                    .join(',') + '\n';
            });

            this.downloadCsv(csv, 'Rekapitulasi_Nilai_SAURAN_Kwarcab_Bogor_2026.csv');
            this.showNotificationToast('Berkas CSV Rekapitulasi 40 Kwarran berhasil diunduh.', 'success');
        },

        exportActiveKwarranSummary() {
            const kName = this.activeKwarran?.name || 'Kwarran';
            let csv = `Rincian Penilaian - ${kName}\n`;
            csv += 'No,Bidang,Indikator,Maks Poin,Vol Mandiri,Vol Asesor,Catatan Eviden,Catatan Asesor,Status\n';

            Object.entries(this.indicatorsByCategory || {}).forEach(([catKey, items]) => {
                items.forEach(i => {
                    const vol0 = i.volume || 0;
                    const vol1 = i.evaluator?.vol_asesor || 0;
                    csv += [i.code || i.no, catKey.toUpperCase(), i.name, i.bobot, vol0, vol1, i.notes || '', i.evaluator?.review || '', i.status_label]
                        .map(v => this.escapeCsvCell(v))
                        .join(',') + '\n';
                });
            });

            this.downloadCsv(csv, `Ringkasan_${kName.replace(/\s+/g, '_')}_2026.csv`);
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
