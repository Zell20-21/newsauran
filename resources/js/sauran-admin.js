/**
 * SAURAN Admin Portal - Alpine.js Store & View Controller
 * Clean, reactive, modular component for /admin
 */

import Chart from 'chart.js/auto';
import { createDashboardModule } from './admin/dashboard-module';

let adminRadarChartInstance = null;

export function createSauranAdmin(initialConfig = {}) {
    const cfg = initialConfig || window.adminPortalConfig || {};
    const currentPath = typeof window !== 'undefined' ? (window.location.pathname || '') : '';
    const adminPathIdx = currentPath.indexOf('/admin');
    const inferredPrefix = adminPathIdx > 0 ? currentPath.slice(0, adminPathIdx) : '';
    const defaultAdminBaseUrl = cfg.adminBaseUrl || `${inferredPrefix}/admin`;
    const defaultAssetBaseUrl = cfg.assetBaseUrl !== undefined ? cfg.assetBaseUrl : inferredPrefix;

    return {
        // Active view states
        activeNavTab: cfg.activeNavTab || 'verifikasi',
        activeCategory: (cfg.categories && cfg.categories[0] && cfg.categories[0].id) || 'organisasi',
        adminBaseUrl: defaultAdminBaseUrl,
        assetBaseUrl: defaultAssetBaseUrl,
        evidenceUrl: cfg.evidenceUrl || `${inferredPrefix}/desk/eviden`,
        rekapitulasiDataUrl: cfg.rekapitulasiDataUrl || `${defaultAdminBaseUrl}/rekapitulasi/data`,

        // Datasets passed from AdminController
        categories: cfg.categories || [],
        allKwarrans: cfg.allKwarrans || [],
        activeKwarran: cfg.activeKwarran || {},
        selectedKwarranName: (cfg.activeKwarran && cfg.activeKwarran.name) || (cfg.leaderboard && cfg.leaderboard[0] && cfg.leaderboard[0].name) || '',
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

        // Tab 1: Dashboard Module Composition
        ...createDashboardModule(cfg),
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
        rekapWilayahFilter: 'all',
        masterIndikatorSearch: '',
        masterIndikatorBidangFilter: 'all',
        masterIndikatorGroupFilter: 'all',
        masterBidangSearch: '',
        modalBidangOpen: false,
        modalBidangMode: 'create',
        modalBidangForm: { id: null, name: '', code: '', group: 'bidang_1', bobot: 10, order: 1 },
        modalConfirmSaveBidangOpen: false,
        modalDeleteBidangOpen: false,
        bidangToDelete: null,
        isSavingBidang: false,
        modalIndikatorOpen: false,
        modalIndikatorMode: 'create',
        modalIndikatorForm: { id: null, id_bidang: 1, name: '', eviden: '', bobot: 100, order: 1 },
        modalConfirmSaveIndikatorOpen: false,
        modalDeleteIndikatorOpen: false,
        indikatorToDelete: null,
        isSavingIndikator: false,

        masterAsesorSearch: '',
        kwarranSearchQuery: '',
        modalAsesorOpen: false,
        modalAsesorMode: 'create',
        modalAsesorForm: { id: null, name: '', wilayah: '', kwarrans: '', order: 1, id_asesor_user: '', selectedKwarrans: [] },
        modalConfirmSaveAsesorOpen: false,
        modalDeleteAsesorOpen: false,
        asesorToDelete: null,
        isSavingAsesor: false,

        masterUserSearch: '',
        masterUserRoleFilter: 'all',
        userKwarranSearchQuery: '',
        modalUserOpen: false,
        modalUserMode: 'create',
        modalUserForm: { id: null, name_user: '', login_user: '', role_type: 'asesor', password: '', show_password: false, assigned_instansi_ids: [] },
        modalDeleteUserOpen: false,
        userToDelete: null,
        isSavingUser: false,

        masterConfigSearch: '',
        modalConfigOpen: false,
        modalConfigMode: 'create',
        modalConfigForm: { id: null, code: '', name: '', value: '1' },
        modalConfirmSaveConfigOpen: false,
        modalDeleteConfigOpen: false,
        configToDelete: null,
        isSavingConfig: false,

        masterFaqSearch: '',
        modalFaqOpen: false,
        modalFaqMode: 'create',
        modalFaqForm: { id: null, order: 1, q: '', a: '' },
        modalDeleteFaqOpen: false,
        faqToDelete: null,
        isSavingFaq: false,

        masterPredikatSearch: '',
        modalPredikatOpen: false,
        modalPredikatMode: 'create',
        modalPredikatForm: { id: null, name: '', min_nilai: '', max_nilai: '', keterangan: '' },
        predikatFormError: '',
        modalDeletePredikatOpen: false,
        predikatToDelete: null,
        isSavingPredikat: false,

        masterKomisiSearch: '',
        modalKomisiOpen: false,
        modalKomisiMode: 'create',
        modalKomisiForm: { id: null, name: '', jabatan: '', tugas: '', foto: null, foto_preview: null, foto_file: null, remove_foto: false },
        modalConfirmSaveKomisiOpen: false,
        modalDeleteKomisiOpen: false,
        komisiToDelete: null,
        isSavingKomisi: false,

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

        get rekapSourceLeaderboard() {
            if (Array.isArray(this.dashboardLeaderboard) && this.dashboardLeaderboard.length > 0) {
                return this.dashboardLeaderboard;
            }
            return this.leaderboard || [];
        },

        get top3Entries() {
            return this.rekapSourceLeaderboard.slice(0, 3);
        },

        get rekapWilayahOptions() {
            const seen = new Set();
            this.rekapSourceLeaderboard.forEach(item => {
                if (item.wilayah && item.wilayah !== '-') {
                    seen.add(item.wilayah);
                }
            });
            return Array.from(seen).sort();
        },

        get rekapSummary() {
            const list = this.rekapSourceLeaderboard;
            const totalCount = list.length;
            if (totalCount === 0) {
                return { total: 0, assessedCount: 0, verifiedCompleteCount: 0, averageScore: 0, topEntry: null };
            }

            let assessedCount = 0;
            let verifiedCompleteCount = 0;
            let sumScore = 0;

            list.forEach(item => {
                const score = Number(item.scores?.total ?? item.skor_total ?? 0);
                sumScore += score;
                if (score > 0) {
                    assessedCount++;
                }
                const sah = Number(item.verifikasi?.sah ?? 0);
                const totalItems = Number(item.progress?.total ?? item.progress_total ?? 165);
                if (totalItems > 0 && sah >= totalItems) {
                    verifiedCompleteCount++;
                }
            });

            return {
                total: totalCount,
                assessedCount,
                verifiedCompleteCount,
                averageScore: sumScore / totalCount,
                topEntry: list[0] || null,
            };
        },

        get filteredLeaderboard() {
            let list = this.rekapSourceLeaderboard;
            if (this.rekapWilayahFilter && this.rekapWilayahFilter !== 'all') {
                list = list.filter(item => item.wilayah === this.rekapWilayahFilter);
            }
            if (!this.rekapSearch) {
                return list;
            }
            const q = this.rekapSearch.toLowerCase().trim();
            return list.filter(item =>
                (item.name && item.name.toLowerCase().includes(q)) ||
                (item.wilayah && item.wilayah.toLowerCase().includes(q)) ||
                (item.predikat && item.predikat.toLowerCase().includes(q))
            );
        },

        get filteredMasterIndikators() {
            let list = (this.masterData && this.masterData.indikators) || [];

            if (this.masterIndikatorGroupFilter && this.masterIndikatorGroupFilter !== 'all') {
                list = list.filter(item => item.group === this.masterIndikatorGroupFilter);
            }

            if (this.masterIndikatorBidangFilter && this.masterIndikatorBidangFilter !== 'all') {
                const bidangId = Number(this.masterIndikatorBidangFilter);
                list = list.filter(item => Number(item.id_bidang) === bidangId);
            }

            if (this.masterIndikatorSearch && this.masterIndikatorSearch.trim()) {
                const q = this.masterIndikatorSearch.toLowerCase().trim();
                list = list.filter(item =>
                    (item.indikator && item.indikator.toLowerCase().includes(q)) ||
                    (item.bidang && item.bidang.toLowerCase().includes(q)) ||
                    (item.bidang_code && item.bidang_code.toLowerCase().includes(q)) ||
                    (item.eviden && item.eviden.toLowerCase().includes(q)) ||
                    (item.jenis && item.jenis.toLowerCase().includes(q))
                );
            }

            return [...list].sort((a, b) =>
                (Number(a.bidang_order || a.id_bidang || 0) - Number(b.bidang_order || b.id_bidang || 0)) ||
                (Number(a.order || 0) - Number(b.order || 0)) ||
                (Number(a.id || 0) - Number(b.id || 0))
            );
        },

        get filteredMasterBidangs() {
            let list = (this.masterData && this.masterData.bidangs) || [];
            if (this.masterBidangSearch && this.masterBidangSearch.trim()) {
                const q = this.masterBidangSearch.toLowerCase().trim();
                list = list.filter(b =>
                    (b.name && b.name.toLowerCase().includes(q)) ||
                    (b.code && b.code.toLowerCase().includes(q)) ||
                    (b.jenis && b.jenis.toLowerCase().includes(q)) ||
                    (b.jenis_label && b.jenis_label.toLowerCase().includes(q))
                );
            }
            return [...list].sort((a, b) => Number(a.order) - Number(b.order));
        },

        get filteredMasterAsesors() {
            let list = (this.masterData && this.masterData.asesors) || [];
            if (this.masterAsesorSearch && this.masterAsesorSearch.trim()) {
                const q = this.masterAsesorSearch.toLowerCase().trim();
                list = list.filter(a =>
                    (a.name && a.name.toLowerCase().includes(q)) ||
                    (a.wilayah && a.wilayah.toLowerCase().includes(q)) ||
                    (a.kwarrans && a.kwarrans.toLowerCase().includes(q)) ||
                    (a.asesor_username && a.asesor_username.toLowerCase().includes(q))
                );
            }
            return [...list].sort((a, b) => Number(a.order || a.id) - Number(b.order || b.id));
        },

        get filteredMasterUsers() {
            let list = (this.masterData && this.masterData.users) || [];
            const roleFilter = this.masterUserRoleFilter || 'all';
            if (roleFilter !== 'all') {
                list = list.filter(u => u.role_key === roleFilter);
            }
            const q = (this.masterUserSearch || '').trim().toLowerCase();
            if (!q) return list;
            return list.filter(u =>
                (u.name && u.name.toLowerCase().includes(q)) ||
                (u.username && u.username.toLowerCase().includes(q)) ||
                (u.role_label && u.role_label.toLowerCase().includes(q)) ||
                (u.instansi_name && u.instansi_name.toLowerCase().includes(q))
            );
        },

        get filteredUserKwarranOptions() {
            const q = (this.userKwarranSearchQuery || '').trim().toLowerCase();
            const list = (this.masterData && this.masterData.all_kwarran_options) || [];
            if (!q) return list;
            return list.filter(k => k.name && k.name.toLowerCase().includes(q));
        },

        get filteredMasterKomisi() {
            let list = (this.masterData && this.masterData.komisi) || [];
            if (this.masterKomisiSearch && this.masterKomisiSearch.trim()) {
                const q = this.masterKomisiSearch.toLowerCase().trim();
                list = list.filter(k =>
                    (k.name && k.name.toLowerCase().includes(q)) ||
                    (k.jabatan && k.jabatan.toLowerCase().includes(q)) ||
                    (k.tugas && k.tugas.toLowerCase().includes(q))
                );
            }
            return list;
        },

        get filteredKwarransList() {
            const q = (this.kwarranSearchQuery || '').trim().toLowerCase();
            const list = (this.masterData && this.masterData.all_kwarrans) || [];
            if (!q) return list;
            return list.filter(k => String(k).toLowerCase().includes(q));
        },

        get filteredMasterConfigs() {
            const list = (this.masterData && this.masterData.configs) || [];
            const q = (this.masterConfigSearch || '').trim().toLowerCase();
            if (!q) return list;
            return list.filter(c =>
                (c.code && c.code.toLowerCase().includes(q)) ||
                (c.name && c.name.toLowerCase().includes(q)) ||
                (c.value && String(c.value).toLowerCase().includes(q)) ||
                (c.status && c.status.toLowerCase().includes(q))
            );
        },

        get filteredMasterFaqs() {
            const list = (this.masterData && this.masterData.faqs) || [];
            const sorted = [...list].sort((a, b) => ((a.order || 0) - (b.order || 0)) || ((a.id || 0) - (b.id || 0)));
            const q = (this.masterFaqSearch || '').trim().toLowerCase();
            if (!q) return sorted;
            return sorted.filter(f =>
                (f.q && f.q.toLowerCase().includes(q)) ||
                (f.a && f.a.toLowerCase().includes(q))
            );
        },

        sortPredikatRules(list) {
            return [...(Array.isArray(list) ? list : [])].sort((a, b) => {
                const aOpen = a.max_nilai === null || a.max_nilai === undefined ? 1 : 0;
                const bOpen = b.max_nilai === null || b.max_nilai === undefined ? 1 : 0;
                if (aOpen !== bOpen) return bOpen - aOpen;
                const maxDiff = Number(b.max_nilai ?? 0) - Number(a.max_nilai ?? 0);
                return Math.abs(maxDiff) > 0.0001 ? maxDiff : Number(b.min_nilai ?? 0) - Number(a.min_nilai ?? 0);
            });
        },

        get filteredMasterPredikats() {
            const sorted = this.sortPredikatRules(this.masterData?.predikats);
            const q = (this.masterPredikatSearch || '').trim().toLowerCase();
            if (!q) return sorted;
            return sorted.filter(p =>
                (p.name && p.name.toLowerCase().includes(q)) ||
                (p.range_label && p.range_label.toLowerCase().includes(q)) ||
                (p.keterangan && p.keterangan.toLowerCase().includes(q))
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
            let normalizedTab = tab === 'input_eviden' ? 'verifikasi' : tab;
            const allowedTabs = ['dashboard', 'verifikasi', 'master_data', 'rekapitulasi'];

            if (normalizedTab === 'verifikasi' && this.dashboardIsKwarcab) {
                normalizedTab = 'dashboard';
            }

            this.activeNavTab = allowedTabs.includes(normalizedTab) ? normalizedTab : 'dashboard';

            const activeCatObj = (this.categories || []).find(c => c.id === this.activeCategory);
            if (this.activeNavTab === 'verifikasi') {
                if (this.activeVerifikasiScope !== 'all' && activeCatObj && activeCatObj.bidang_group !== this.activeVerifikasiScope) {
                    this.activeVerifikasiScope = 'all';
                }
            }

            try {
                const currentUrl = new URL(window.location.href);
                const url = new URL(this.adminUrl(this.activeNavTab), window.location.origin);
                url.search = currentUrl.search;

                if (this.activeNavTab === 'verifikasi') {
                    url.searchParams.delete('kwartir');
                    if (this.activeKwarran && this.activeKwarran.name) {
                        url.searchParams.set('kwarran', this.activeKwarran.name);
                    }
                } else if (this.activeNavTab === 'dashboard') {
                    url.searchParams.delete('kwarran');
                    if (this.dashboardKwartir && this.dashboardKwartir !== 'kwarcab') {
                        url.searchParams.set('kwartir', this.dashboardKwartir);
                    } else {
                        url.searchParams.delete('kwartir');
                    }
                } else {
                    url.searchParams.delete('kwarran');
                    url.searchParams.delete('kwartir');
                }

                window.history.replaceState({}, '', url.pathname + url.search);
            } catch (e) {
                console.warn('Navigation URL sync failed:', e);
            }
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

        adminUrl(subPath = '') {
            const base = String(this.adminBaseUrl || '/admin').replace(/\/+$/, '');
            const clean = String(subPath || '').replace(/^\/+/, '');
            return clean ? `${base}/${clean}` : base;
        },

        resolveAssetUrl(path) {
            if (!path) return '';
            const raw = String(path).trim();
            if (/^(https?:|blob:|data:)/i.test(raw)) {
                return raw;
            }
            const base = String(this.assetBaseUrl || '').replace(/\/+$/, '');
            const clean = raw.replace(/^\/+/, '');
            return base ? `${base}/${clean}` : `/${clean}`;
        },

        formatVolume(val) {
            const n = Math.round((parseFloat(val) || 0) * 100) / 100;
            return String(n);
        },

        getBidangWeightLabel(key, fallback = '') {
            const cat = (this.categories || []).find(c => c.id === key || c.key === key);
            if (cat && cat.weight !== undefined) {
                return `${this.formatVolume(cat.weight)}%`;
            }
            return fallback;
        },

        openVerificationModal(item) {
            this.activeVerificationItem = item;
            this.modalEditMandiriOpen = false;
            this.modalVolMandiri = Number(item.volume ?? 0);
            this.modalDriveUrl = item.drive_url || '';
            this.modalNoteMandiri = item.notes || '';
            const hasAsesorEntry = item.evaluator && (
                Number(item.nilai_akhir ?? 0) > 0 ||
                Number(item.evaluator.vol_asesor ?? 0) > 0 ||
                item.evaluator.status_pengesahan === 'Terverifikasi' ||
                item.evaluator.status_pengesahan === 'Catatan Asesor'
            );
            this.modalVolAsesor = hasAsesorEntry
                ? Number(item.evaluator.vol_asesor ?? 0)
                : Number(item.volume ?? 0);
            this.modalNoteAsesor = (item.evaluator && item.evaluator.raw_note !== undefined)
                ? String(item.evaluator.raw_note || '')
                : ((item.evaluator && item.evaluator.review && !item.evaluator.review.startsWith('Belum ada berkas') && !item.evaluator.review.startsWith('Berkas sedang dalam antrean'))
                    ? item.evaluator.review
                    : '');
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
                const rawMandiri = Number(this.modalVolMandiri);
                if (Number.isNaN(rawMandiri) || rawMandiri < 0) {
                    this.showNotificationToast('Jumlah volume atau frekuensi mandiri minimal bernilai 0.', 'error');
                    return;
                }
                const volMandiri = Math.round(rawMandiri * 100) / 100;
                const driveUrl = (this.modalDriveUrl || '').trim();
                const noteMandiri = (this.modalNoteMandiri || '').trim();
                const mandiriSaved = await this.saveMandiriCorrection(item, volMandiri, driveUrl, noteMandiri);
                if (!mandiriSaved) return;
            }

            const rawAsesor = Number(this.modalVolAsesor);
            if (Number.isNaN(rawAsesor) || rawAsesor < 0) {
                this.showNotificationToast('Jumlah volume terverifikasi minimal bernilai 0.', 'error');
                return;
            }
            const volAsesor = Math.round(rawAsesor * 100) / 100;
            const noteAsesor = (this.modalNoteAsesor || '').trim();

            const saved = await this.saveAsesorVerification(item, volAsesor, noteAsesor);
            if (saved) {
                this.closeVerificationModal();
            }
        },

        switchKwarran(k, targetTab = null) {
            const allowedTabs = ['dashboard', 'verifikasi', 'master_data', 'rekapitulasi'];
            const desiredTab = (targetTab || this.activeNavTab) === 'input_eviden' ? 'verifikasi' : (targetTab || this.activeNavTab);
            const safeTab = allowedTabs.includes(desiredTab) ? desiredTab : 'verifikasi';
            const kwarranName = String(k?.name || k || '').trim();
            this.selectedKwarranName = kwarranName;
            this.closeKwarranModal();
            const url = new URL(this.adminUrl(safeTab), window.location.origin);
            url.searchParams.set('kwarran', kwarranName);
            if (this.dashboardPeriod) {
                url.searchParams.set('periode', this.dashboardPeriod);
            }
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
                let rawAsesor = 0;

                items.forEach(ind => {
                    totalCount++;
                    const ptsAsesor = Math.max(0, Number(ind.nilai_akhir ?? 0));
                    const volAsesor = Number(ind.evaluator?.vol_asesor ?? 0);
                    rawAsesor += ptsAsesor;

                    const isFilled = Number(ind.nilai_mandiri ?? 0) > 0 || Number(ind.volume || 0) > 0 || String(ind.drive_url || '').trim() !== '';
                    if (isFilled) filledCount++;

                    if (ptsAsesor > 0 || volAsesor > 0) {
                        sahCount++;
                    } else if (ind.evaluator?.status_pengesahan === 'Catatan Asesor') {
                        revisiCount++;
                    }
                });

                const weight = Number(cat.weight || 0);
                const weighted = (rawAsesor > 0 && weight > 0)
                    ? Math.round((rawAsesor * (weight / 100)) * 100) / 100
                    : 0;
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

        badgeClassForPredikatMin(minNilai) {
            const min = Number(minNilai || 0);
            if (min >= 85) return 'bg-emerald-100 text-emerald-800 border-emerald-200';
            if (min >= 70) return 'bg-emerald-50 text-emerald-700 border-emerald-200';
            if (min >= 55) return 'bg-amber-50 text-amber-800 border-amber-200';
            return 'bg-stone-100 text-stone-700 border-stone-200';
        },

        resolvePredikatClient(rank, total) {
            const score = Math.round(Number(total || 0) * 100) / 100;
            if (score < 0) {
                return {
                    predikat: 'Belum Dinilai',
                    predikat_short: 'Belum Dinilai',
                    badge_class: 'bg-stone-100 text-stone-600 border-stone-200',
                    has_predikat: false,
                };
            }

            const rules = this.sortPredikatRules(this.masterData?.predikats);

            const scoreBp = Math.round(score * 100);
            for (const rule of rules) {
                const minBp = Math.round(Number(rule.min_nilai || 0) * 100);
                const maxBp = (rule.max_nilai !== null && rule.max_nilai !== undefined && rule.max_nilai !== '')
                    ? Math.round(Number(rule.max_nilai) * 100)
                    : Number.MAX_SAFE_INTEGER;
                if (scoreBp >= minBp && scoreBp <= maxBp) {
                    const label = String(rule.name || 'Belum Dinilai');
                    return {
                        predikat: label,
                        predikat_short: label,
                        badge_class: rule.badge_class || this.badgeClassForPredikatMin(rule.min_nilai),
                        has_predikat: true,
                    };
                }
            }

            return {
                predikat: 'Belum Dinilai',
                predikat_short: 'Belum Dinilai',
                badge_class: 'bg-stone-100 text-stone-600 border-stone-200',
                has_predikat: false,
            };
        },

        reapplyPredikatRulesClient() {
            const applyToList = (rows) => {
                if (!Array.isArray(rows)) return;
                rows.forEach((row, idx) => {
                    const rank = Number(row.rank || (idx + 1));
                    const score = Number(row.skor_total ?? row.scores?.total ?? 0);
                    const meta = this.resolvePredikatClient(rank, score);
                    row.predikat = meta.predikat;
                    row.predikat_short = meta.predikat_short;
                    row.badge_class = meta.badge_class;
                    row.has_predikat = meta.has_predikat;
                });
            };

            applyToList(this.leaderboard);
            applyToList(this.dashboardLeaderboard);

            if (this.activeKwarran && !this.activeKwarran.is_kwarcab) {
                const score = Number(this.activeKwarran.skor_total ?? this.activeKwarran.scores?.total ?? 0);
                const meta = this.resolvePredikatClient(Number(this.activeKwarran.rank || 1), score);
                this.activeKwarran.predikat = meta.predikat;
                this.activeKwarran.predikat_short = meta.predikat_short;
                this.activeKwarran.badge_class = meta.badge_class;
                this.activeKwarran.has_predikat = meta.has_predikat;
            }

            if (!this.dashboardIsKwarcab && this.dashboardActiveProfile) {
                const score = Number(this.dashboardActiveProfile.skor_total ?? this.dashboardActiveProfile.scores?.total ?? 0);
                const meta = this.resolvePredikatClient(Number(this.dashboardActiveProfile.rank || 1), score);
                this.dashboardActiveProfile.predikat = meta.predikat;
                this.dashboardActiveProfile.predikat_short = meta.predikat_short;
                this.dashboardActiveProfile.badge_class = meta.badge_class;
                this.dashboardActiveProfile.has_predikat = meta.has_predikat;
            }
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
                row.predikat_short = meta.predikat_short;
                row.badge_class = meta.badge_class;
                row.has_predikat = meta.has_predikat;
                row.gap_to_prev = prevScore !== null ? Number((prevScore - score).toFixed(2)) : 0;
                prevScore = score;
            });
        },

        async openKwarranProfileFromRekap(kwarranName) {
            if (!kwarranName) return;
            await this.selectDashboardKwartir(kwarranName);
            this.setNavTab('dashboard');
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
                const url = new URL(this.rekapitulasiDataUrl, window.location.origin);
                if (this.dashboardPeriod) {
                    url.searchParams.set('periode', this.dashboardPeriod);
                }
                if (this.dashboardScoreType) {
                    url.searchParams.set('score_type', this.dashboardScoreType);
                }

                const res = await fetch(url.toString(), {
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
                this.dashboardLeaderboard = data.leaderboard;
                if (data.kwarcabProfile) {
                    this.dashboardKwarcabProfile = data.kwarcabProfile;
                    if (this.dashboardIsKwarcab) {
                        this.dashboardActiveProfile = data.kwarcabProfile;
                    }
                }
                if (data.scoreType) {
                    this.dashboardScoreType = data.scoreType;
                }
                if (data.selectedYear) {
                    this.dashboardPeriod = data.selectedYear;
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

        syncIndicatorStatus(item) {
            if (!item) return;
            const hasUrl = Boolean(item.drive_url && String(item.drive_url).trim() !== '');
            const hasSelfPoints = Number(item.nilai_mandiri ?? 0) > 0 || Number(item.volume ?? 0) > 0;
            const hasSelfAny = hasSelfPoints || hasUrl || Boolean(item.notes && String(item.notes).trim() !== '');
            const hasSelfComplete = hasSelfPoints && hasUrl;
            const rawNoteAsesor = item.evaluator?.raw_note !== undefined
                ? String(item.evaluator.raw_note || '').trim()
                : '';
            const hasAsesorFilled = Number(item.nilai_akhir ?? 0) > 0
                || Number(item.evaluator?.vol_asesor ?? 0) > 0
                || rawNoteAsesor !== '';

            if (!hasSelfAny && !hasAsesorFilled) {
                item.status = 'belum_isi';
                item.status_label = 'Belum Isi';
                item.status_class = 'bg-stone-100 text-stone-600 border border-stone-200';
            } else if (hasSelfComplete && hasAsesorFilled) {
                item.status = 'lengkap';
                item.status_label = 'Lengkap';
                item.status_class = 'bg-emerald-100 text-emerald-800 border border-emerald-200';
            } else {
                item.status = 'belum_lengkap';
                item.status_label = 'Belum Lengkap';
                item.status_class = 'bg-amber-100 text-amber-800 border border-amber-200';
            }
        },

        applyMandiriState(item, vol, pts, driveUrl, notes) {
            const bobot = Math.max(0, Number(item.bobot || 0));
            const cleanVol = Math.round(Math.max(0, Number(vol) || 0) * 100) / 100;
            const cleanPts = Math.round(Math.max(0, Number(pts) || 0) * 100) / 100;

            item.volume = cleanVol;
            item.nilai_mandiri = cleanPts;
            item.percent = bobot > 0 ? Math.round((cleanPts / bobot) * 100) : 0;
            item.drive_url = driveUrl;
            item.notes = notes;
            this.syncIndicatorStatus(item);
            if (item.evaluator) {
                const ptsAsesor = Number(item.nilai_akhir ?? 0);
                item.evaluator.volume_diakui = ptsAsesor.toFixed(2) + ' dari ' + cleanPts.toFixed(2) + ' diajukan';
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

            const bobot = Math.max(0, Number(item.bobot || 0));
            const cleanVol = Math.round(Math.max(0, Number(vol) || 0) * 100) / 100;

            const data = await this.postEvidencePayload({
                tab: this.resolveActiveCategoryCode(),
                indicator_id: item.id_indikator || item.no,
                val_jum: cleanVol,
                val_url: driveUrl,
                val_note: notes,
                mode: 'mandiri',
                periode: this.dashboardPeriod,
                kwarran_id: parseInt(kwarranId, 10)
            }, 'Gagal menyimpan koreksi data ranting.');

            if (!data) return false;

            const savedVol = Number(data?.data?.volume ?? cleanVol);
            const savedPts = Number(data?.data?.nilai ?? Math.round((savedVol * (bobot / 100)) * 100) / 100);
            this.applyMandiriState(item, savedVol, savedPts, driveUrl, notes);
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

            const bobot = Math.max(0, Number(item.bobot || 0));
            const fallbackVol = Number(item.evaluator?.vol_asesor ?? item.volume ?? 0);
            const rawVol = Number(overrideVol !== null ? overrideVol : fallbackVol);
            if (Number.isNaN(rawVol) || rawVol < 0) {
                this.showNotificationToast('Jumlah volume terverifikasi minimal bernilai 0.', 'error');
                return false;
            }
            const volAsesor = Math.round(rawVol * 100) / 100;
            const noteAsesor = (overrideNote !== null ? overrideNote : (item.evaluator?.raw_note ?? '')).trim();

            const data = await this.postEvidencePayload({
                tab: this.resolveActiveCategoryCode(),
                indicator_id: item.id_indikator || item.no,
                val_jum1: volAsesor,
                val_note1: noteAsesor,
                mode: 'asesor',
                periode: this.dashboardPeriod,
                kwarran_id: parseInt(kwarranId, 10)
            }, 'Gagal menyimpan penilaian asesor.');

            if (!data) return false;

            if (!item.evaluator) {
                item.evaluator = {};
            }
            const savedVol = Number(data?.data?.volume ?? volAsesor);
            const valAsesor = Number(data?.data?.nilai ?? Math.round((savedVol * (bobot / 100)) * 100) / 100);
            const ptsMandiri = Number(item.nilai_mandiri ?? 0);
            item.nilai_akhir = valAsesor;
            item.evaluator.vol_asesor = savedVol;
            item.evaluator.raw_note = noteAsesor;
            item.evaluator.review = noteAsesor || (ptsMandiri > 0 ? 'Berkas sedang dalam antrean verifikasi tim penilai.' : 'Belum ada berkas pendukung yang dapat dinilai.');
            item.evaluator.volume_diakui = valAsesor.toFixed(2) + ' dari ' + ptsMandiri.toFixed(2) + ' diajukan';
            item.evaluator.skor_final = valAsesor.toFixed(2);
            item.evaluator.status_pengesahan = (valAsesor > 0 || savedVol > 0)
                ? 'Terverifikasi'
                : (noteAsesor !== '' ? 'Catatan Asesor' : (ptsMandiri > 0 ? 'Belum Dinilai' : 'Belum Ada Eviden'));
            this.syncIndicatorStatus(item);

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
            const isMandiri = this.dashboardScoreType === 'mandiri';
            const year = this.dashboardPeriod || new Date().getFullYear();
            const basisSlug = isMandiri ? 'Nilai_Mandiri' : 'Nilai_Akhir';
            let csv = 'Rank,Kwarran,Wilayah,Progres Verifikasi,Organisasi (10%),Keuangan (10%),Humas (10%),Pramuka (15%),Diklat (15%),Subtotal Kwarnas (60%),PETIK PH2530 (40%),Skor Akhir,Skor Mandiri,Predikat\n';
            (this.filteredLeaderboard || []).forEach(r => {
                const org = Number(r.scores?.organisasi ?? r.organisasi ?? 0).toFixed(2);
                const keu = Number(r.scores?.keuangan ?? r.keuangan ?? 0).toFixed(2);
                const hum = Number(r.scores?.humas ?? r.humas ?? 0).toFixed(2);
                const pram = Number(r.scores?.pramuka ?? r.pramuka ?? 0).toFixed(2);
                const dik = Number(r.scores?.diklat ?? r.diklat ?? 0).toFixed(2);
                const sub1 = Number(r.scores?.subtotal_bidang_1 ?? r.subtotal_bidang_1 ?? 0).toFixed(2);
                const sub2 = Number(r.scores?.subtotal_bidang_2 ?? r.subtotal_bidang_2 ?? 0).toFixed(2);
                const verifScore = Number(r.skor_verifikasi ?? r.scores?.total ?? r.skor_total ?? 0).toFixed(2);
                const mandiriScore = Number(r.skor_mandiri ?? r.scores?.total ?? r.skor_total ?? 0).toFixed(2);
                const sah = Number(r.verifikasi?.sah ?? 0);
                const totalButir = Number(r.progress?.total ?? r.progress_total ?? 165);
                csv += [r.rank, r.name, r.wilayah, `${sah}/${totalButir}`, org, keu, hum, pram, dik, sub1, sub2, verifScore, mandiriScore, r.predikat]
                    .map(v => this.escapeCsvCell(v))
                    .join(',') + '\n';
            });

            this.downloadCsv(csv, `Rekapitulasi_${basisSlug}_SAURAN_Kwarcab_Bogor_${year}.csv`);
            this.showNotificationToast(`Berkas CSV Rekapitulasi (${isMandiri ? 'Nilai Mandiri' : 'Nilai Akhir'} ${year}) berhasil diunduh.`, 'success');
        },

        exportActiveKwarranSummary() {
            const kName = this.activeKwarran?.name || 'Kwarran';
            const year = this.dashboardPeriod || new Date().getFullYear();
            let csv = `Rincian Penilaian (${year}) - ${kName}\n`;
            csv += 'No,Bidang,Indikator,Bobot Indikator (%),Vol Mandiri,Vol Asesor,Catatan Eviden,Catatan Asesor,Status\n';

            Object.entries(this.indicatorsByCategory || {}).forEach(([catKey, items]) => {
                items.forEach(i => {
                    const vol0 = i.volume || 0;
                    const vol1 = i.evaluator?.vol_asesor || 0;
                    csv += [i.code || i.no, catKey.toUpperCase(), i.name, `${this.formatVolume(i.bobot)}%`, vol0, vol1, i.notes || '', i.evaluator?.review || '', i.status_label]
                        .map(v => this.escapeCsvCell(v))
                        .join(',') + '\n';
                });
            });

            this.downloadCsv(csv, `Ringkasan_${kName.replace(/\s+/g, '_')}_${year}.csv`);
            this.showNotificationToast('Ringkasan berkas ' + kName + ' berhasil diunduh.', 'success');
        },

        printReport() {
            window.print();
        },

        openCreateBidangModal() {
            const list = (this.masterData && this.masterData.bidangs) || [];
            const maxOrder = list.reduce((m, b) => Math.max(m, Number(b.order) || 0), 0);
            this.modalBidangMode = 'create';
            this.modalBidangForm = { id: null, name: '', code: '', group: 'bidang_1', bobot: 10, order: maxOrder + 1 };
            this.modalBidangOpen = true;
        },

        openEditBidangModal(b) {
            this.modalBidangMode = 'edit';
            this.modalBidangForm = {
                id: b.id,
                name: b.name || '',
                code: b.code || '',
                group: b.group || (b.jenis === '40%' ? 'bidang_2' : 'bidang_1'),
                bobot: b.bobot_raw !== undefined ? b.bobot_raw : parseFloat(b.bobot) || 0,
                order: Number(b.order) || 1,
            };
            this.modalBidangOpen = true;
        },

        promptSaveBidang() {
            const f = this.modalBidangForm;
            if (!f.name?.trim() || !f.code?.trim()) {
                this.showNotificationToast('Nama dan kode bidang wajib diisi.', 'error');
                return;
            }
            this.modalConfirmSaveBidangOpen = true;
        },

        async saveBidang() {
            if (this.isSavingBidang) return;
            const f = this.modalBidangForm;
            if (!f.name?.trim() || !f.code?.trim()) {
                this.showNotificationToast('Nama dan kode bidang wajib diisi.', 'error');
                return;
            }
            this.isSavingBidang = true;
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const isCreate = (this.modalBidangMode === 'create');
            const url = isCreate ? this.adminUrl('master-data/bidang') : this.adminUrl(`master-data/bidang/${f.id}`);
            try {
                const res = await fetch(url, {
                    method: isCreate ? 'POST' : 'PUT',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                    body: JSON.stringify({
                        name_bidang: f.name.trim(),
                        code_bidang: f.code.trim(),
                        group_bidang: f.group,
                        bobot_bidang: parseFloat(f.bobot) || 0,
                        order_bidang: parseInt(f.order, 10) || 1,
                    })
                });
                const data = await res.json().catch(() => null);
                if (!res.ok || !data?.success) throw new Error(data?.message || 'Gagal menyimpan bidang.');
                if (!this.masterData.bidangs) this.masterData.bidangs = [];
                if (isCreate && data.data) {
                    this.masterData.bidangs.push(data.data);
                } else if (data.data) {
                    const idx = this.masterData.bidangs.findIndex(b => b.id === data.data.id);
                    if (idx !== -1) this.masterData.bidangs[idx] = data.data;
                }
                this.modalConfirmSaveBidangOpen = false;
                this.modalBidangOpen = false;
                this.showNotificationToast(data.message, 'success');
            } catch (err) {
                this.showNotificationToast(err.message, 'error');
            } finally {
                this.isSavingBidang = false;
            }
        },

        confirmDeleteBidang(b) {
            this.bidangToDelete = b;
            this.modalDeleteBidangOpen = true;
        },

        confirmDeleteBidangFromModal() {
            if (!this.modalBidangForm.id) return;
            this.bidangToDelete = {
                id: this.modalBidangForm.id,
                name: this.modalBidangForm.name,
            };
            this.modalDeleteBidangOpen = true;
        },

        async deleteBidang() {
            if (!this.bidangToDelete || this.isSavingBidang) return;
            this.isSavingBidang = true;
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const id = this.bidangToDelete.id;
            try {
                const res = await fetch(this.adminUrl(`master-data/bidang/${id}`), {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }
                });
                const data = await res.json().catch(() => null);
                if (!res.ok || !data?.success) throw new Error(data?.message || 'Gagal menghapus bidang.');
                if (this.masterData.bidangs) {
                    this.masterData.bidangs = this.masterData.bidangs.filter(b => b.id !== id);
                }
                this.modalDeleteBidangOpen = false;
                this.modalBidangOpen = false;
                this.bidangToDelete = null;
                this.showNotificationToast(data.message, 'success');
            } catch (err) {
                this.showNotificationToast(err.message, 'error');
            } finally {
                this.isSavingBidang = false;
            }
        },

        nextOrderForBidang(bidangId) {
            const list = (this.masterData && this.masterData.indikators) || [];
            const maxOrder = list
                .filter(i => Number(i.id_bidang) === Number(bidangId))
                .reduce((m, i) => Math.max(m, Number(i.order) || 0), 0);
            return maxOrder + 1;
        },

        onCreateIndikatorBidangChange() {
            if (this.modalIndikatorMode !== 'create') return;
            this.modalIndikatorForm.order = this.nextOrderForBidang(this.modalIndikatorForm.id_bidang);
        },

        openCreateIndikatorModal() {
            const bidangs = (this.masterData && this.masterData.bidangs) || [];
            const selectedFilter = this.masterIndikatorBidangFilter;
            const defaultBidangId = (selectedFilter && selectedFilter !== 'all')
                ? Number(selectedFilter)
                : (bidangs.length > 0 ? bidangs[0].id : 1);
            this.modalIndikatorMode = 'create';
            this.modalIndikatorForm = {
                id: null,
                id_bidang: defaultBidangId,
                name: '',
                eviden: '',
                bobot: 100,
                order: this.nextOrderForBidang(defaultBidangId),
            };
            this.modalIndikatorOpen = true;
        },

        openEditIndikatorModal(item) {
            this.modalIndikatorMode = 'edit';
            this.modalIndikatorForm = {
                id: item.id,
                id_bidang: item.id_bidang || 1,
                name: item.indikator || '',
                eviden: item.eviden || '',
                bobot: item.bobot_raw !== undefined ? item.bobot_raw : parseFloat(item.bobot) || 0,
                order: Number(item.order) || 1,
            };
            this.modalIndikatorOpen = true;
        },

        promptSaveIndikator() {
            const f = this.modalIndikatorForm;
            if (!f.name?.trim()) {
                this.showNotificationToast('Nama indikator penilaian wajib diisi.', 'error');
                return;
            }
            this.modalConfirmSaveIndikatorOpen = true;
        },

        async saveIndikator() {
            if (this.isSavingIndikator) return;
            const f = this.modalIndikatorForm;
            if (!f.name?.trim()) {
                this.showNotificationToast('Nama indikator penilaian wajib diisi.', 'error');
                return;
            }
            this.isSavingIndikator = true;
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const isCreate = (this.modalIndikatorMode === 'create');
            const url = isCreate ? this.adminUrl('master-data/indikator') : this.adminUrl(`master-data/indikator/${f.id}`);
            try {
                const res = await fetch(url, {
                    method: isCreate ? 'POST' : 'PUT',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                    body: JSON.stringify({
                        id_bidang: parseInt(f.id_bidang, 10),
                        name_indikator: f.name.trim(),
                        note_indikator: f.eviden?.trim() || '',
                        bobot_indikator: parseFloat(f.bobot) || 0,
                        order_indikator: parseInt(f.order, 10) || 1,
                    })
                });
                const data = await res.json().catch(() => null);
                if (!res.ok || !data?.success) throw new Error(data?.message || 'Gagal menyimpan indikator.');
                if (!this.masterData.indikators) this.masterData.indikators = [];
                if (isCreate && data.data) {
                    this.masterData.indikators.push(data.data);
                } else if (data.data) {
                    const idx = this.masterData.indikators.findIndex(i => i.id === data.data.id);
                    if (idx !== -1) this.masterData.indikators[idx] = data.data;
                }
                this.modalConfirmSaveIndikatorOpen = false;
                this.modalIndikatorOpen = false;
                this.showNotificationToast(data.message, 'success');
            } catch (err) {
                this.showNotificationToast(err.message, 'error');
            } finally {
                this.isSavingIndikator = false;
            }
        },

        confirmDeleteIndikator(item) {
            this.indikatorToDelete = item;
            this.modalDeleteIndikatorOpen = true;
        },

        confirmDeleteIndikatorFromModal() {
            if (!this.modalIndikatorForm.id) return;
            this.indikatorToDelete = {
                id: this.modalIndikatorForm.id,
                indikator: this.modalIndikatorForm.name,
            };
            this.modalDeleteIndikatorOpen = true;
        },

        async deleteIndikator() {
            if (!this.indikatorToDelete || this.isSavingIndikator) return;
            this.isSavingIndikator = true;
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const id = this.indikatorToDelete.id;
            try {
                const res = await fetch(this.adminUrl(`master-data/indikator/${id}`), {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }
                });
                const data = await res.json().catch(() => null);
                if (!res.ok || !data?.success) throw new Error(data?.message || 'Gagal menghapus indikator.');
                if (this.masterData.indikators) {
                    this.masterData.indikators = this.masterData.indikators.filter(i => i.id !== id);
                }
                this.modalDeleteIndikatorOpen = false;
                this.modalIndikatorOpen = false;
                this.indikatorToDelete = null;
                this.showNotificationToast(data.message, 'success');
            } catch (err) {
                this.showNotificationToast(err.message, 'error');
            } finally {
                this.isSavingIndikator = false;
            }
        },

        // --- PENUGASAN ASESOR (TERRITORIES) ---
        isKwarranSelected(kw) {
            if (!this.modalAsesorForm.selectedKwarrans) return false;
            const cleanKw = String(kw).replace(/^KWARRAN\s+/i, '').trim().toUpperCase();
            return this.modalAsesorForm.selectedKwarrans.some(item => {
                const cleanItem = String(item).replace(/^KWARRAN\s+/i, '').trim().toUpperCase();
                return cleanItem === cleanKw;
            });
        },

        toggleKwarranSelection(kw) {
            if (!this.modalAsesorForm.selectedKwarrans) {
                this.modalAsesorForm.selectedKwarrans = [];
            }
            const cleanKw = String(kw).replace(/^KWARRAN\s+/i, '').trim().toUpperCase();
            const idx = this.modalAsesorForm.selectedKwarrans.findIndex(item => {
                const cleanItem = String(item).replace(/^KWARRAN\s+/i, '').trim().toUpperCase();
                return cleanItem === cleanKw;
            });
            if (idx >= 0) {
                this.modalAsesorForm.selectedKwarrans.splice(idx, 1);
            } else {
                this.modalAsesorForm.selectedKwarrans.push(kw);
            }
            this.modalAsesorForm.kwarrans = this.modalAsesorForm.selectedKwarrans.join(', ');
        },

        selectAllKwarrans() {
            const all = (this.masterData && this.masterData.all_kwarrans) || [];
            this.modalAsesorForm.selectedKwarrans = [...all];
            this.modalAsesorForm.kwarrans = this.modalAsesorForm.selectedKwarrans.join(', ');
        },

        clearAllKwarrans() {
            this.modalAsesorForm.selectedKwarrans = [];
            this.modalAsesorForm.kwarrans = '';
        },

        openCreateAsesorModal() {
            const list = (this.masterData && this.masterData.asesors) || [];
            const maxOrder = list.reduce((m, a) => Math.max(m, Number(a.order) || 0), 0);
            this.modalAsesorMode = 'create';
            this.modalAsesorForm = {
                id: null,
                name: 'Asesor #' + (maxOrder + 1),
                wilayah: 'Wilayah Penugasan ' + (maxOrder + 1),
                kwarrans: '',
                selectedKwarrans: [],
                id_asesor_user: '',
                order: maxOrder + 1,
            };
            this.kwarranSearchQuery = '';
            this.modalAsesorOpen = true;
        },

        openEditAsesorModal(a) {
            this.modalAsesorMode = 'edit';
            const rawKwarrans = (a.kwarrans || '').split(',').map(s => s.trim()).filter(Boolean);
            const all = (this.masterData && this.masterData.all_kwarrans) || [];
            const matched = rawKwarrans.map(raw => {
                const cleanRaw = raw.replace(/^KWARRAN\s+/i, '').trim().toUpperCase();
                const found = all.find(k => k.replace(/^KWARRAN\s+/i, '').trim().toUpperCase() === cleanRaw);
                return found || raw;
            });

            this.modalAsesorForm = {
                id: a.id,
                name: a.name || '',
                wilayah: a.wilayah || '',
                kwarrans: a.kwarrans || '',
                selectedKwarrans: matched,
                id_asesor_user: a.id_asesor_user ? String(a.id_asesor_user) : '',
                order: Number(a.order || a.id) || 1,
            };
            this.kwarranSearchQuery = '';
            this.modalAsesorOpen = true;
        },

        promptSaveAsesor() {
            const f = this.modalAsesorForm;
            if (!f.name?.trim() || !f.wilayah?.trim()) {
                this.showNotificationToast('Nama tim dan wilayah tugas wajib diisi.', 'error');
                return;
            }
            if (!f.selectedKwarrans || f.selectedKwarrans.length === 0) {
                this.showNotificationToast('Pilih minimal satu Kwartir Ranting binaan.', 'error');
                return;
            }
            f.kwarrans = f.selectedKwarrans.join(', ');
            this.modalConfirmSaveAsesorOpen = true;
        },

        async saveAsesor() {
            if (this.isSavingAsesor) return;
            const f = this.modalAsesorForm;
            if (!f.name?.trim() || !f.wilayah?.trim()) {
                this.showNotificationToast('Nama tim dan wilayah tugas wajib diisi.', 'error');
                return;
            }
            if (!f.selectedKwarrans || f.selectedKwarrans.length === 0) {
                this.showNotificationToast('Pilih minimal satu Kwartir Ranting binaan.', 'error');
                return;
            }
            f.kwarrans = f.selectedKwarrans.join(', ');
            this.isSavingAsesor = true;
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const isCreate = (this.modalAsesorMode === 'create');
            const url = isCreate ? this.adminUrl('master-data/penugasan-asesor') : this.adminUrl(`master-data/penugasan-asesor/${f.id}`);
            try {
                const res = await fetch(url, {
                    method: isCreate ? 'POST' : 'PUT',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                    body: JSON.stringify({
                        name_tim: f.name.trim(),
                        wilayah_tugas: f.wilayah.trim(),
                        kwarrans: f.kwarrans.trim(),
                        order_penugasan: parseInt(f.order, 10) || 1,
                        id_asesor_user: f.id_asesor_user ? parseInt(f.id_asesor_user, 10) : null,
                    })
                });
                const data = await res.json().catch(() => null);
                if (!res.ok || !data?.success) throw new Error(data?.message || 'Gagal menyimpan penugasan asesor.');
                if (!this.masterData.asesors) this.masterData.asesors = [];
                if (isCreate && data.data) {
                    this.masterData.asesors.push(data.data);
                } else if (data.data) {
                    const idx = this.masterData.asesors.findIndex(a => a.id === data.data.id);
                    if (idx !== -1) this.masterData.asesors[idx] = data.data;
                }
                this.modalConfirmSaveAsesorOpen = false;
                this.modalAsesorOpen = false;
                this.showNotificationToast(data.message, 'success');
            } catch (err) {
                this.showNotificationToast(err.message, 'error');
            } finally {
                this.isSavingAsesor = false;
            }
        },

        confirmDeleteAsesorFromModal() {
            if (!this.modalAsesorForm.id) return;
            this.asesorToDelete = {
                id: this.modalAsesorForm.id,
                name: this.modalAsesorForm.name,
                wilayah: this.modalAsesorForm.wilayah,
            };
            this.modalDeleteAsesorOpen = true;
        },

        async deleteAsesor() {
            if (!this.asesorToDelete || this.isSavingAsesor) return;
            this.isSavingAsesor = true;
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const id = this.asesorToDelete.id;
            try {
                const res = await fetch(this.adminUrl(`master-data/penugasan-asesor/${id}`), {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }
                });
                const data = await res.json().catch(() => null);
                if (!res.ok || !data?.success) throw new Error(data?.message || 'Gagal menghapus penugasan asesor.');
                if (this.masterData.asesors) {
                    this.masterData.asesors = this.masterData.asesors.filter(a => a.id !== id);
                }
                this.modalDeleteAsesorOpen = false;
                this.modalAsesorOpen = false;
                this.asesorToDelete = null;
                this.showNotificationToast(data.message, 'success');
            } catch (err) {
                this.showNotificationToast(err.message, 'error');
            } finally {
                this.isSavingAsesor = false;
            }
        },

        // --- PIMPINAN & KOMISI EVALUASI ---
        revokeKomisiPreviewBlob() {
            const current = this.modalKomisiForm?.foto_preview;
            if (typeof current === 'string' && current.startsWith('blob:')) {
                URL.revokeObjectURL(current);
            }
        },

        openCreateKomisiModal() {
            this.revokeKomisiPreviewBlob();
            this.modalKomisiMode = 'create';
            this.modalKomisiForm = {
                id: null,
                name: '',
                jabatan: '',
                tugas: '',
                foto: null,
                foto_preview: null,
                foto_file: null,
                remove_foto: false,
            };
            const input = document.getElementById('komisi-foto-input');
            if (input) input.value = '';
            this.modalKomisiOpen = true;
        },

        openEditKomisiModal(km) {
            this.revokeKomisiPreviewBlob();
            this.modalKomisiMode = 'edit';
            this.modalKomisiForm = {
                id: km.id,
                name: km.name || '',
                jabatan: km.jabatan || '',
                tugas: km.tugas || '',
                foto: km.foto || null,
                foto_preview: km.foto || null,
                foto_file: null,
                remove_foto: false,
            };
            const input = document.getElementById('komisi-foto-input');
            if (input) input.value = '';
            this.modalKomisiOpen = true;
        },

        handleKomisiFotoUpload(event) {
            const file = event.target.files && event.target.files[0];
            if (!file) return;
            if (file.size > 5 * 1024 * 1024) {
                this.showNotificationToast('Ukuran foto maksimal 5MB.', 'error');
                event.target.value = '';
                return;
            }
            this.revokeKomisiPreviewBlob();
            this.modalKomisiForm.foto_file = file;
            this.modalKomisiForm.foto_preview = URL.createObjectURL(file);
            this.modalKomisiForm.remove_foto = false;
        },

        removeKomisiFoto() {
            this.revokeKomisiPreviewBlob();
            this.modalKomisiForm.foto = null;
            this.modalKomisiForm.foto_preview = null;
            this.modalKomisiForm.foto_file = null;
            this.modalKomisiForm.remove_foto = true;
            const input = document.getElementById('komisi-foto-input');
            if (input) input.value = '';
        },

        promptSaveKomisi() {
            const f = this.modalKomisiForm;
            if (!f.name?.trim() || !f.jabatan?.trim()) {
                this.showNotificationToast('Nama dan jabatan komisi wajib diisi.', 'error');
                return;
            }
            this.modalConfirmSaveKomisiOpen = true;
        },

        async saveKomisi() {
            if (this.isSavingKomisi) return;
            const f = this.modalKomisiForm;
            if (!f.name?.trim() || !f.jabatan?.trim()) {
                this.showNotificationToast('Nama dan jabatan komisi wajib diisi.', 'error');
                return;
            }
            this.isSavingKomisi = true;
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const isCreate = (this.modalKomisiMode === 'create');
            const url = isCreate ? this.adminUrl('master-data/komisi-asesor') : this.adminUrl(`master-data/komisi-asesor/${f.id}`);

            const formData = new FormData();
            formData.append('name_asesor', f.name.trim());
            formData.append('jab_asesor', f.jabatan.trim());
            formData.append('note_asesor', f.tugas?.trim() || '');
            if (f.foto_file) {
                formData.append('foto_file', f.foto_file);
            }
            if (f.remove_foto) {
                formData.append('remove_foto', '1');
            }
            if (!isCreate) {
                formData.append('_method', 'PUT');
            }

            try {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                    body: formData,
                });
                const data = await res.json().catch(() => null);
                if (!res.ok || !data?.success) throw new Error(data?.message || 'Gagal menyimpan anggota komisi.');
                if (!this.masterData.komisi) this.masterData.komisi = [];
                if (isCreate && data.data) {
                    this.masterData.komisi.push(data.data);
                } else if (data.data) {
                    const idx = this.masterData.komisi.findIndex(k => k.id === data.data.id);
                    if (idx !== -1) this.masterData.komisi[idx] = data.data;
                }
                this.revokeKomisiPreviewBlob();
                this.modalConfirmSaveKomisiOpen = false;
                this.modalKomisiOpen = false;
                this.showNotificationToast(data.message, 'success');
            } catch (err) {
                this.showNotificationToast(err.message, 'error');
            } finally {
                this.isSavingKomisi = false;
            }
        },

        confirmDeleteKomisiFromModal() {
            if (!this.modalKomisiForm.id) return;
            this.komisiToDelete = {
                id: this.modalKomisiForm.id,
                name: this.modalKomisiForm.name,
                jabatan: this.modalKomisiForm.jabatan,
            };
            this.modalDeleteKomisiOpen = true;
        },

        async deleteKomisi() {
            if (!this.komisiToDelete || this.isSavingKomisi) return;
            this.isSavingKomisi = true;
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const id = this.komisiToDelete.id;
            try {
                const res = await fetch(this.adminUrl(`master-data/komisi-asesor/${id}`), {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }
                });
                const data = await res.json().catch(() => null);
                if (!res.ok || !data?.success) throw new Error(data?.message || 'Gagal menghapus anggota komisi.');
                if (this.masterData.komisi) {
                    this.masterData.komisi = this.masterData.komisi.filter(k => k.id !== id);
                }
                this.modalDeleteKomisiOpen = false;
                this.modalKomisiOpen = false;
                this.komisiToDelete = null;
                this.showNotificationToast(data.message, 'success');
            } catch (err) {
                this.showNotificationToast(err.message, 'error');
            } finally {
                this.isSavingKomisi = false;
            }
        },

        // --- MASTER DATA CONFIGURATION CRUD ---
        openCreateConfigModal() {
            this.modalConfigMode = 'create';
            this.modalConfigForm = {
                id: null,
                code: '',
                name: '',
                value: '1',
            };
            this.modalConfigOpen = true;
        },

        openEditConfigModal(cfg) {
            this.modalConfigMode = 'edit';
            this.modalConfigForm = {
                id: cfg.id,
                code: cfg.code,
                name: cfg.name,
                value: String(cfg.value),
            };
            this.modalConfigOpen = true;
        },

        promptSaveConfig() {
            const f = this.modalConfigForm;
            if (!f.code?.trim() || !f.name?.trim() || f.value === undefined || f.value === null || f.value === '') {
                this.showNotificationToast('Kode, nama, dan nilai konfigurasi wajib diisi.', 'error');
                return;
            }
            this.modalConfirmSaveConfigOpen = true;
        },

        async saveConfig() {
            if (this.isSavingConfig) return;
            const f = this.modalConfigForm;
            if (!f.code?.trim() || !f.name?.trim() || f.value === undefined || f.value === null || f.value === '') {
                this.showNotificationToast('Kode, nama, dan nilai konfigurasi wajib diisi.', 'error');
                return;
            }
            this.isSavingConfig = true;
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const isCreate = (this.modalConfigMode === 'create');
            const url = isCreate ? this.adminUrl('master-data/config') : this.adminUrl(`master-data/config/${f.id}`);

            try {
                const res = await fetch(url, {
                    method: isCreate ? 'POST' : 'PUT',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                    body: JSON.stringify({
                        name_config: f.code.trim().toUpperCase(),
                        comt_config: f.name.trim(),
                        value_config: String(f.value).trim(),
                    }),
                });
                const data = await res.json();
                if (!res.ok || !data?.success) throw new Error(data?.message || 'Gagal menyimpan konfigurasi.');

                if (!this.masterData.configs) this.masterData.configs = [];
                if (isCreate && data.data) {
                    this.masterData.configs.push(data.data);
                } else if (data.data) {
                    const idx = this.masterData.configs.findIndex(c => c.id === data.data.id || c.code === data.data.code);
                    if (idx !== -1) {
                        this.masterData.configs[idx] = data.data;
                    }
                }
                if (data.data && data.data.code === 'TH_PERIODE') {
                    if (Array.isArray(data.periods)) {
                        this.dashboardPeriods = data.periods;
                    }
                    const nextYear = parseInt(data.data.value, 10);
                    if (!Number.isNaN(nextYear) && nextYear >= 2000) {
                        this.dashboardPeriod = nextYear;
                        try {
                            const urlObj = new URL(window.location.href);
                            if (urlObj.searchParams.has('periode')) {
                                urlObj.searchParams.set('periode', String(nextYear));
                                window.history.replaceState({}, '', urlObj.pathname + urlObj.search);
                            }
                        } catch (e) { }
                        await this.loadDashboardData();
                    }
                }
                this.modalConfirmSaveConfigOpen = false;
                this.modalConfigOpen = false;
                this.showNotificationToast(data.message, 'success');
            } catch (err) {
                this.showNotificationToast(err.message, 'error');
            } finally {
                this.isSavingConfig = false;
            }
        },

        confirmDeleteConfigFromModal() {
            if (!this.modalConfigForm.id) return;
            if (['ENTRY_MODE', 'VERIFIKASI_MODE', 'TH_PERIODE'].includes(this.modalConfigForm.code)) {
                this.showNotificationToast('Konfigurasi sistem inti tidak boleh dihapus.', 'warning');
                return;
            }
            this.configToDelete = {
                id: this.modalConfigForm.id,
                code: this.modalConfigForm.code,
                name: this.modalConfigForm.name,
            };
            this.modalDeleteConfigOpen = true;
        },

        async deleteConfig() {
            if (this.isSavingConfig || !this.configToDelete) return;
            this.isSavingConfig = true;
            const id = this.configToDelete.id;
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            try {
                const res = await fetch(this.adminUrl(`master-data/config/${id}`), {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                });
                const data = await res.json();
                if (!res.ok || !data?.success) throw new Error(data?.message || 'Gagal menghapus konfigurasi.');
                if (this.masterData.configs) {
                    this.masterData.configs = this.masterData.configs.filter(c => c.id !== id);
                }
                this.modalDeleteConfigOpen = false;
                this.modalConfigOpen = false;
                this.configToDelete = null;
                this.showNotificationToast(data.message, 'success');
            } catch (err) {
                this.showNotificationToast(err.message, 'error');
            } finally {
                this.isSavingConfig = false;
            }
        },

        openCreateFaqModal() {
            const existing = (this.masterData && this.masterData.faqs) || [];
            if (existing.length >= 10) {
                this.showNotificationToast('Maksimal 10 pertanyaan FAQ yang dapat ditampilkan.', 'warning');
                return;
            }
            const nextOrder = Math.min(existing.length + 1, 10);
            this.modalFaqMode = 'create';
            this.modalFaqForm = { id: null, order: nextOrder, q: '', a: '' };
            this.modalFaqOpen = true;
        },

        openEditFaqModal(faq) {
            this.modalFaqMode = 'edit';
            this.modalFaqForm = {
                id: faq.id,
                order: faq.order || 1,
                q: faq.q || '',
                a: faq.a || '',
            };
            this.modalFaqOpen = true;
        },

        async saveFaq() {
            if (this.isSavingFaq) return;
            const f = this.modalFaqForm;
            const q = (f.q || '').trim();
            const a = (f.a || '').trim();
            const order = Number(f.order) || 1;
            if (q.length < 5 || a.length < 5) {
                this.showNotificationToast('Pertanyaan dan jawaban minimal 5 karakter.', 'error');
                return;
            }
            this.isSavingFaq = true;
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const isCreate = (this.modalFaqMode === 'create');
            const url = isCreate ? this.adminUrl('master-data/faq') : this.adminUrl(`master-data/faq/${f.id}`);
            try {
                const res = await fetch(url, {
                    method: isCreate ? 'POST' : 'PUT',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                    body: JSON.stringify({
                        order_faq: Math.min(Math.max(order, 1), 10),
                        question_faq: q,
                        answer_faq: a,
                    }),
                });
                const data = await res.json();
                if (!res.ok || !data?.success) throw new Error(data?.message || 'Gagal menyimpan FAQ.');

                if (!this.masterData.faqs) this.masterData.faqs = [];
                if (isCreate && data.data) {
                    this.masterData.faqs.push(data.data);
                } else if (data.data) {
                    const idx = this.masterData.faqs.findIndex(item => item.id === data.data.id);
                    if (idx !== -1) {
                        this.masterData.faqs[idx] = data.data;
                    }
                }
                this.modalFaqOpen = false;
                this.showNotificationToast(data.message, 'success');
            } catch (err) {
                this.showNotificationToast(err.message, 'error');
            } finally {
                this.isSavingFaq = false;
            }
        },

        confirmDeleteFaq(faq) {
            this.faqToDelete = faq;
            this.modalDeleteFaqOpen = true;
        },

        async deleteFaq() {
            if (this.isSavingFaq || !this.faqToDelete) return;
            this.isSavingFaq = true;
            const id = this.faqToDelete.id;
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            try {
                const res = await fetch(this.adminUrl(`master-data/faq/${id}`), {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                });
                const data = await res.json();
                if (!res.ok || !data?.success) throw new Error(data?.message || 'Gagal menghapus FAQ.');
                if (this.masterData.faqs) {
                    this.masterData.faqs = this.masterData.faqs.filter(item => item.id !== id);
                }
                this.modalDeleteFaqOpen = false;
                this.faqToDelete = null;
                this.showNotificationToast(data.message, 'success');
            } catch (err) {
                this.showNotificationToast(err.message, 'error');
            } finally {
                this.isSavingFaq = false;
            }
        },

        openCreatePredikatModal() {
            this.modalPredikatMode = 'create';
            this.predikatFormError = '';
            this.modalPredikatForm = {
                id: null,
                name: '',
                min_nilai: '',
                max_nilai: '',
                keterangan: '',
            };
            this.modalPredikatOpen = true;
        },

        openEditPredikatModal(item) {
            this.modalPredikatMode = 'edit';
            this.predikatFormError = '';
            this.modalPredikatForm = {
                id: item.id,
                name: item.name || '',
                min_nilai: item.min_formatted !== undefined ? item.min_formatted : String(item.min_nilai ?? ''),
                max_nilai: item.max_nilai !== null && item.max_nilai !== undefined
                    ? (item.max_formatted || String(item.max_nilai))
                    : '',
                keterangan: item.keterangan || '',
            };
            this.modalPredikatOpen = true;
        },

        async savePredikat() {
            if (this.isSavingPredikat) return;
            this.predikatFormError = '';
            const f = this.modalPredikatForm;
            const name = String(f.name || '').trim();
            const rawMin = String(f.min_nilai ?? '').trim();
            const rawMax = String(f.max_nilai ?? '').trim();
            const ket = String(f.keterangan || '').trim();

            if (name.length < 2) {
                this.predikatFormError = 'Nama predikat minimal 2 karakter.';
                return;
            }
            if (rawMin === '' || Number.isNaN(Number(rawMin)) || Number(rawMin) < 0) {
                this.predikatFormError = 'Nilai minimum wajib diisi angka 0 atau lebih.';
                return;
            }
            if (rawMax !== '' && (Number.isNaN(Number(rawMax)) || Number(rawMax) < Number(rawMin))) {
                this.predikatFormError = 'Nilai maksimum harus lebih besar atau sama dengan nilai minimum.';
                return;
            }

            this.isSavingPredikat = true;
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const isCreate = this.modalPredikatMode === 'create';
            const url = isCreate
                ? this.adminUrl('master-data/predikat')
                : this.adminUrl(`master-data/predikat/${f.id}`);

            try {
                const res = await fetch(url, {
                    method: isCreate ? 'POST' : 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        name_predikat: name,
                        min_nilai: Number(rawMin),
                        max_nilai: rawMax === '' ? null : Number(rawMax),
                        ket_predikat: ket || null,
                    }),
                });
                const data = await res.json().catch(() => null);
                if (!res.ok || !data?.success) {
                    const firstFieldError = data?.errors
                        ? Object.values(data.errors).flat()[0]
                        : null;
                    throw new Error(firstFieldError || data?.message || 'Gagal menyimpan aturan predikat.');
                }

                if (!this.masterData) this.masterData = {};
                if (Array.isArray(data.predikats)) {
                    this.masterData.predikats = data.predikats;
                } else if (data.data) {
                    if (!Array.isArray(this.masterData.predikats)) this.masterData.predikats = [];
                    if (isCreate) {
                        this.masterData.predikats.push(data.data);
                    } else {
                        const idx = this.masterData.predikats.findIndex(p => p.id === data.data.id);
                        if (idx !== -1) this.masterData.predikats[idx] = data.data;
                    }
                }

                this.reapplyPredikatRulesClient();
                this.modalPredikatOpen = false;
                this.predikatFormError = '';
                this.showNotificationToast(data.message, 'success');
            } catch (err) {
                this.predikatFormError = err.message || 'Gagal menyimpan aturan predikat.';
                this.showNotificationToast(this.predikatFormError, 'error');
            } finally {
                this.isSavingPredikat = false;
            }
        },

        confirmDeletePredikat(item) {
            this.predikatToDelete = item;
            this.modalDeletePredikatOpen = true;
        },

        async deletePredikat() {
            if (this.isSavingPredikat || !this.predikatToDelete) return;
            this.isSavingPredikat = true;
            const id = this.predikatToDelete.id;
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            try {
                const res = await fetch(this.adminUrl(`master-data/predikat/${id}`), {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'application/json',
                    },
                });
                const data = await res.json().catch(() => null);
                if (!res.ok || !data?.success) {
                    throw new Error(data?.message || 'Gagal menghapus aturan predikat.');
                }
                if (Array.isArray(data.predikats)) {
                    this.masterData.predikats = data.predikats;
                } else if (this.masterData?.predikats) {
                    this.masterData.predikats = this.masterData.predikats.filter(p => p.id !== id);
                }
                this.reapplyPredikatRulesClient();
                this.modalDeletePredikatOpen = false;
                this.predikatToDelete = null;
                this.showNotificationToast(data.message, 'success');
            } catch (err) {
                this.showNotificationToast(err.message || 'Gagal menghapus aturan predikat.', 'error');
            } finally {
                this.isSavingPredikat = false;
            }
        },

        // --- MANAJEMEN AKUN PENGGUNA ---
        openCreateUserModal() {
            this.modalUserMode = 'create';
            this.modalUserForm = {
                id: null,
                name_user: '',
                login_user: '',
                role_type: 'asesor',
                password: '',
                show_password: false,
                assigned_instansi_ids: [],
            };
            this.userKwarranSearchQuery = '';
            this.modalUserOpen = true;
        },

        openEditUserModal(u) {
            this.modalUserMode = 'edit';
            this.modalUserForm = {
                id: u.id,
                name_user: u.name || '',
                login_user: u.username || '',
                role_type: u.role_key || 'asesor',
                password: '',
                show_password: false,
                assigned_instansi_ids: Array.isArray(u.assigned_ids) ? [...u.assigned_ids] : [],
            };
            this.userKwarranSearchQuery = '';
            this.modalUserOpen = true;
        },

        generateRandomSecretForUserModal() {
            if (this.modalUserForm.role_type === 'kwarran') {
                const arr = new Uint32Array(1);
                window.crypto.getRandomValues(arr);
                this.modalUserForm.password = String(100000 + (arr[0] % 900000));
            } else {
                const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz23456789';
                const arr = new Uint32Array(10);
                window.crypto.getRandomValues(arr);
                this.modalUserForm.password = Array.from(arr, n => chars[n % chars.length]).join('');
            }
            this.modalUserForm.show_password = true;
        },

        isUserKwarranSelected(id) {
            return (this.modalUserForm.assigned_instansi_ids || []).includes(Number(id));
        },

        toggleUserKwarranSelection(id) {
            const numId = Number(id);
            const list = this.modalUserForm.assigned_instansi_ids || [];
            if (list.includes(numId)) {
                this.modalUserForm.assigned_instansi_ids = list.filter(x => x !== numId);
            } else {
                this.modalUserForm.assigned_instansi_ids = [...list, numId];
            }
        },

        async saveUser() {
            if (this.isSavingUser) return;
            const f = this.modalUserForm;
            if (!f.name_user?.trim() || !f.login_user?.trim()) {
                this.showNotificationToast('Nama lengkap dan username wajib diisi.', 'error');
                return;
            }
            const isCreate = (this.modalUserMode === 'create');
            if (isCreate && (!f.password || f.password.length < 6)) {
                this.showNotificationToast('Kata sandi minimal 6 karakter.', 'error');
                return;
            }
            this.isSavingUser = true;
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const url = isCreate ? this.adminUrl('master-data/users') : this.adminUrl(`master-data/users/${f.id}`);
            const payload = {
                name_user: f.name_user.trim(),
                login_user: f.login_user.trim(),
                role_type: f.role_type,
            };
            if (f.password && f.password.length > 0) {
                payload.password = f.password;
            }
            if (f.role_type === 'asesor') {
                payload.assigned_instansi_ids = f.assigned_instansi_ids || [];
            }

            try {
                const res = await fetch(url, {
                    method: isCreate ? 'POST' : 'PUT',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                    body: JSON.stringify(payload),
                });
                const data = await res.json().catch(() => null);
                if (!res.ok || !data?.success) {
                    const firstErr = data?.errors ? Object.values(data.errors).flat()[0] : null;
                    throw new Error(firstErr || data?.message || 'Gagal menyimpan akun pengguna.');
                }

                if (!this.masterData.users) this.masterData.users = [];
                if (isCreate && data.data) {
                    this.masterData.users.push(data.data);
                } else if (data.data) {
                    const idx = this.masterData.users.findIndex(u => u.id === data.data.id);
                    if (idx !== -1) this.masterData.users[idx] = data.data;
                }
                if (data.data && data.data.role_key === 'asesor') {
                    if (!this.masterData.asesor_users) this.masterData.asesor_users = [];
                    const aIdx = this.masterData.asesor_users.findIndex(a => a.id === data.data.id);
                    const asesorOpt = { id: data.data.id, username: data.data.username, name: data.data.name, filter3: data.data.filter3 };
                    if (aIdx !== -1) this.masterData.asesor_users[aIdx] = asesorOpt;
                    else this.masterData.asesor_users.push(asesorOpt);
                }

                this.modalUserOpen = false;
                this.showNotificationToast(data.message, 'success');
            } catch (err) {
                this.showNotificationToast(err.message, 'error');
            } finally {
                this.isSavingUser = false;
            }
        },

        confirmDeleteUser(u) {
            this.userToDelete = u;
            this.modalDeleteUserOpen = true;
        },

        async deleteUser() {
            if (this.isSavingUser || !this.userToDelete) return;
            this.isSavingUser = true;
            const id = this.userToDelete.id;
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            try {
                const res = await fetch(this.adminUrl(`master-data/users/${id}`), {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                });
                const data = await res.json().catch(() => null);
                if (!res.ok || !data?.success) throw new Error(data?.message || 'Gagal menonaktifkan akun.');
                if (this.masterData.users) {
                    this.masterData.users = this.masterData.users.filter(u => u.id !== id);
                }
                if (this.masterData.asesor_users) {
                    this.masterData.asesor_users = this.masterData.asesor_users.filter(a => a.id !== id);
                }
                this.modalDeleteUserOpen = false;
                this.userToDelete = null;
                this.showNotificationToast(data.message, 'success');
            } catch (err) {
                this.showNotificationToast(err.message, 'error');
            } finally {
                this.isSavingUser = false;
            }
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
