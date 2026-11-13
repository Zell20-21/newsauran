import Chart from 'chart.js/auto';

let barChartInstance = null;
let radarChartInstance = null;

export function createSauranDashboard(config) {
    const styles = getComputedStyle(document.documentElement);
    const color = token => styles.getPropertyValue(token).trim();

    return {
        currentView: config.currentView,
        cmode: config.cmode,
        userRole: config.userRole,
        isEntryModeOpen: config.isEntryModeOpen !== undefined ? Boolean(config.isEntryModeOpen) : true,
        isVerifikasiModeOpen: config.isVerifikasiModeOpen !== undefined ? Boolean(config.isVerifikasiModeOpen) : true,
        copiedItemId: null,
        savingItemId: null,
        activeFilter: 'all',
        activeKwarran: config.activeKwarran,
        kwarrans: config.kwarrans || [],
        kwarranModalOpen: false,
        kwarranSearch: '',
        kwarranZoneFilter: 'all',
        mobileNavOpen: false,
        activeBidangScope: 'all',
        bidangGroups: config.bidangGroups || {
            all: { id: 'all', name: 'KESELURUHAN (100%)', weight: 100 },
            bidang_1: { id: 'bidang_1', name: 'KEP. KWARNAS 179/2013 (60%)', weight: 60 },
            bidang_2: { id: 'bidang_2', name: 'PETIK PH2530 (40%)', weight: 40 }
        },
        assessmentType: config.cmode === '2026_final' ? 'akhir' : 'mandiri',
        assessmentYear: config.assessmentYear,
        categories: config.categories,
        activeTab: config.defaultTab,
        categoryScores: config.initialCategoryScores,
        indicators: config.indicators,
        modesData: config.modesData || {},
        evidenData: config.evidenData,
        openAccordions: {},
        resizeHandler: null,
        initialized: false,
        chartColors: {
            green: color('--color-sauran-green') || '#5D866C',
            greenSoft: color('--chart-green-soft') || 'rgba(93, 134, 108, 0.25)',
            brown: color('--color-sauran-brown') || '#C2A68C',
            brownSoft: color('--chart-brown-soft') || 'rgba(194, 166, 140, 0.28)',
            canvas: color('--chart-canvas') || '#FFFFFF',
            grid: color('--color-chart-grid') || '#E7E5E4',
            muted: color('--color-chart-muted') || '#78716C',
            text: color('--color-chart-text') || '#1C1917',
        },
        chartAnimationDuration: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 250,

        toastMessage: '',
        toastType: 'success',
        toastVisible: false,
        toastTimeout: null,

        init() {
            this.initDashboard();
            if (config && config.initialToast) {
                this.showToast(config.initialToast, 'success');
            }
        },

        initDashboard() {
            if (this.initialized) return;
            this.initialized = true;
            if (!this.hasBidang2) {
                this.activeBidangScope = 'bidang_1';
            } else {
                this.activeBidangScope = 'all';
            }
            if (this.currentEvidenList && this.currentEvidenList[0]) {
                this.openAccordions[this.currentEvidenList[0].id] = true;
            }

            this.$nextTick(() => {
                this.initCharts();
            });

            this.$watch('currentView', (view) => {
                if (view === 'dashboard') {
                    this.$nextTick(() => {
                        this.updateCharts();
                        barChartInstance?.resize();
                        radarChartInstance?.resize();
                    });
                }
            });

            this.resizeHandler = () => {
                barChartInstance?.resize();
                radarChartInstance?.resize();
            };
            window.addEventListener('resize', this.resizeHandler);
        },

        destroy() {
            if (this.resizeHandler) {
                window.removeEventListener('resize', this.resizeHandler);
            }
            if (barChartInstance) {
                barChartInstance.destroy();
                barChartInstance = null;
            }
            if (radarChartInstance) {
                radarChartInstance.destroy();
                radarChartInstance = null;
            }
        },

        cleanIndicatorName(name) {
            if (!name) return '';
            return String(name).replace(/^\d+\s*[-.]\s*/, '');
        },

        get hasBidang2() {
            return (this.categories || []).some(c => (c.bidang_group || 'bidang_1') === 'bidang_2');
        },

        get totalMaxWeight() {
            return (this.categories || []).reduce((acc, c) => acc + (parseFloat(c.weight) || 0), 0) || 100;
        },

        get currentCategories() {
            if (!this.hasBidang2 || this.activeBidangScope === 'all') {
                return this.categories || [];
            }
            return (this.categories || []).filter(c => (c.bidang_group || 'bidang_1') === this.activeBidangScope);
        },

        get activeBidangScopeName() {
            if (!this.hasBidang2) {
                return 'Bidang Penilaian Kwarcab';
            }
            if (this.activeBidangScope === 'bidang_1') {
                return 'KEP. KWARNAS 179/2013 (60%)';
            }
            if (this.activeBidangScope === 'bidang_2') {
                return 'PETIK PH2530 (40%)';
            }
            return 'KESELURUHAN (100%)';
        },

        setBidangScope(scope) {
            if (!this.hasBidang2) {
                this.activeBidangScope = 'bidang_1';
                return;
            }
            if (this.activeBidangScope === scope) return;
            this.activeBidangScope = scope;
            const cats = this.currentCategories;
            if (cats.length > 0 && !cats.some(c => c.id === this.activeTab)) {
                this.activeTab = cats[0].id;
                if (this.currentEvidenList && this.currentEvidenList[0]) {
                    this.openAccordions = { [this.currentEvidenList[0].id]: true };
                }
            }
            this.$nextTick(() => {
                this.updateCharts();
            });
        },

        get currentCategoryTitle() {
            const cat = this.categories.find(c => c.id === this.activeTab);
            return cat ? cat.full_name : '';
        },
        get currentCategorySubtitle() {
            const cat = this.categories.find(c => c.id === this.activeTab);
            return cat ? cat.subtitle : '';
        },

        get currentIndicators() {
            return this.indicators[this.activeTab] || [];
        },

        get currentEvidenList() {
            const cat = this.categories.find(c => c.id === this.activeTab);
            const tabName = cat ? cat.tab_name : this.activeTab;
            return this.evidenData[this.activeTab] || this.evidenData[tabName] || [];
        },

        get currentProgress() {
            const list = this.currentEvidenList;
            const total = list.length;
            if (total === 0) return { filled: 0, unfilled: 0, total: 0, percent: 0 };
            const isAsesor = (this.userRole === 'asesor');
            const filled = list.filter(item => {
                if (isAsesor) {
                    return (parseInt(item.vol_asesor) > 0) || (item.note_asesor && item.note_asesor.trim().length > 0);
                } else {
                    return (parseInt(item.vol_mandiri) > 0) && Boolean(item.url_mandiri && item.url_mandiri.trim().length > 0);
                }
            }).length;
            const unfilled = total - filled;
            const percent = Math.round((filled / total) * 100);
            return { filled, unfilled, total, percent };
        },

        get filteredEvidenList() {
            const list = this.currentEvidenList;
            const isAsesor = (this.userRole === 'asesor');
            if (this.activeFilter === 'unfilled') {
                return list.filter(item => {
                    if (isAsesor) {
                        return !(parseInt(item.vol_asesor) > 0) && !(item.note_asesor && item.note_asesor.trim().length > 0);
                    } else {
                        return !(parseInt(item.vol_mandiri) > 0 && item.url_mandiri && item.url_mandiri.trim().length > 0);
                    }
                });
            }
            if (this.activeFilter === 'filled') {
                return list.filter(item => {
                    if (isAsesor) {
                        return (parseInt(item.vol_asesor) > 0) || (item.note_asesor && item.note_asesor.trim().length > 0);
                    } else {
                        return (parseInt(item.vol_mandiri) > 0) && Boolean(item.url_mandiri && item.url_mandiri.trim().length > 0);
                    }
                });
            }
            return list;
        },

        getCategoryRawTotal(catId) {
            const list = this.indicators[catId] || [];
            const sum = list.reduce((acc, ind) => acc + (parseFloat(ind.nilai) || 0), 0);
            return parseFloat(sum.toFixed(2));
        },

        getCategoryFinalScore(catId) {
            const cat = this.categories.find(c => c.id === catId);
            const weight = cat ? (cat.weight / 100) : 0.10;
            return parseFloat((this.getCategoryRawTotal(catId) * weight).toFixed(2));
        },

        get currentCategoryRawTotal() {
            return this.getCategoryRawTotal(this.activeTab);
        },

        get currentCategoryFinalScore() {
            return this.getCategoryFinalScore(this.activeTab);
        },

        get currentDateFormatted() {
            const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            const now = new Date();
            return `${now.getDate()} ${months[now.getMonth()]} ${now.getFullYear()}`;
        },

        get totalScoreBidang1() {
            let sum = 0;
            this.categories.forEach(cat => {
                if ((cat.bidang_group || 'bidang_1') === 'bidang_1') {
                    sum += (parseFloat(this.categoryScores[cat.id]) || 0);
                }
            });
            return parseFloat(sum.toFixed(2));
        },

        get totalScoreBidang2() {
            let sum = 0;
            this.categories.forEach(cat => {
                if ((cat.bidang_group || 'bidang_1') === 'bidang_2') {
                    sum += (parseFloat(this.categoryScores[cat.id]) || 0);
                }
            });
            return parseFloat(sum.toFixed(2));
        },

        get totalScore() {
            const vals = Object.values(this.categoryScores);
            const sum = vals.reduce((acc, curr) => acc + (parseFloat(curr) || 0), 0);
            return parseFloat(sum.toFixed(2));
        },

        get scopedTotalScore() {
            if (this.activeBidangScope === 'bidang_1') {
                return this.totalScoreBidang1;
            }
            if (this.activeBidangScope === 'bidang_2') {
                return this.totalScoreBidang2;
            }
            return this.totalScore;
        },

        get scopedMaxWeight() {
            if (this.activeBidangScope === 'bidang_1') {
                return 60;
            }
            if (this.activeBidangScope === 'bidang_2') {
                return 40;
            }
            return this.totalMaxWeight;
        },

        get totalScoreMandiri() {
            if (!this.modesData || !this.modesData.mandiri || !this.modesData.mandiri.categoryScores) {
                return parseFloat(Object.values(this.categoryScores).reduce((a, b) => a + (parseFloat(b) || 0), 0).toFixed(2));
            }
            const vals = Object.values(this.modesData.mandiri.categoryScores);
            return parseFloat(vals.reduce((a, b) => a + (parseFloat(b) || 0), 0).toFixed(2));
        },

        get scopedScoreMandiri() {
            if (this.activeBidangScope === 'all') {
                return this.totalScoreMandiri;
            }
            let sum = 0;
            const scores = (this.modesData && this.modesData.mandiri && this.modesData.mandiri.categoryScores)
                ? this.modesData.mandiri.categoryScores
                : this.categoryScores;
            this.currentCategories.forEach(cat => {
                sum += (parseFloat(scores[cat.id]) || 0);
            });
            return parseFloat(sum.toFixed(2));
        },

        get totalScoreAkhir() {
            if (!this.modesData || !this.modesData.akhir || !this.modesData.akhir.categoryScores) {
                return 0.00;
            }
            const vals = Object.values(this.modesData.akhir.categoryScores);
            return parseFloat(vals.reduce((a, b) => a + (parseFloat(b) || 0), 0).toFixed(2));
        },

        get scopedScoreAkhir() {
            if (this.activeBidangScope === 'all') {
                return this.totalScoreAkhir;
            }
            if (!this.modesData || !this.modesData.akhir || !this.modesData.akhir.categoryScores) {
                return 0.00;
            }
            let sum = 0;
            const scores = this.modesData.akhir.categoryScores;
            this.currentCategories.forEach(cat => {
                sum += (parseFloat(scores[cat.id]) || 0);
            });
            return parseFloat(sum.toFixed(2));
        },

        get scopedScoreGap() {
            return parseFloat((this.scopedScoreAkhir - this.scopedScoreMandiri).toFixed(2));
        },

        get allEvidenProgress() {
            let total = 0;
            let filled = 0;
            const isAsesor = (this.userRole === 'asesor');
            if (this.evidenData) {
                Object.values(this.evidenData).forEach(list => {
                    if (Array.isArray(list)) {
                        total += list.length;
                        list.forEach(item => {
                            if (isAsesor) {
                                if ((parseInt(item.vol_asesor) > 0) || (item.note_asesor && item.note_asesor.trim().length > 0)) {
                                    filled++;
                                }
                            } else {
                                if ((parseInt(item.vol_mandiri) > 0) && (item.url_mandiri && item.url_mandiri.trim().length > 0)) {
                                    filled++;
                                }
                            }
                        });
                    }
                });
            }
            const unfilled = Math.max(0, total - filled);
            const percent = total > 0 ? Math.round((filled / total) * 100) : 0;
            return { filled, unfilled, total, percent };
        },

        get scopedEvidenProgress() {
            let total = 0;
            let filled = 0;
            const isAsesor = (this.userRole === 'asesor');
            const targetCats = this.currentCategories;
            if (this.evidenData && targetCats) {
                targetCats.forEach(cat => {
                    const list = this.evidenData[cat.id] || this.evidenData[cat.tab_name] || [];
                    if (Array.isArray(list)) {
                        total += list.length;
                        list.forEach(item => {
                            if (isAsesor) {
                                if ((parseInt(item.vol_asesor) > 0) || (item.note_asesor && item.note_asesor.trim().length > 0)) {
                                    filled++;
                                }
                            } else {
                                if ((parseInt(item.vol_mandiri) > 0) && (item.url_mandiri && item.url_mandiri.trim().length > 0)) {
                                    filled++;
                                }
                            }
                        });
                    }
                });
            }
            const unfilled = Math.max(0, total - filled);
            const percent = total > 0 ? Math.round((filled / total) * 100) : 0;
            return { filled, unfilled, total, percent };
        },

        get topBidang() {
            let bestCat = { id: 'organisasi', name: 'ORGANISASI', score: 0 };
            if (!this.categories || !this.categoryScores) return bestCat;
            this.categories.forEach(cat => {
                const score = parseFloat(this.categoryScores[cat.id]) || 0;
                if (score >= bestCat.score) {
                    bestCat = { id: cat.id, name: cat.tab_name, score: score };
                }
            });
            return bestCat;
        },

        get scopedTopBidang() {
            const cats = this.currentCategories;
            if (!cats || cats.length === 0) {
                return { id: '', name: '-', score: 0 };
            }
            let bestCat = { id: cats[0].id, name: cats[0].tab_name, score: parseFloat(this.categoryScores[cats[0].id]) || 0 };
            cats.forEach(cat => {
                const score = parseFloat(this.categoryScores[cat.id]) || 0;
                if (score >= bestCat.score) {
                    bestCat = { id: cat.id, name: cat.tab_name, score: score };
                }
            });
            return bestCat;
        },

        scrollToAspek() {
            const el = document.getElementById('aspekSection');
            if (el) {
                el.scrollIntoView({ behavior: 'smooth' });
            }
        },

        openEntryEvidenForIndicator(catId, indNo) {
            if (catId) {
                this.activeTab = catId;
            }
            this.currentView = 'entry_eviden';
            this.$nextTick(() => {
                if (indNo && this.evidenData && this.evidenData[this.activeTab]) {
                    const item = this.evidenData[this.activeTab].find(it => String(it.no) === String(indNo) || String(it.id) === String(indNo));
                    if (item) {
                        this.openAccordions[item.id] = true;
                        this.openAccordions = { ...this.openAccordions };
                    }
                }
            });
        },

        formatScore(val) {
            return (parseFloat(val) || 0).toFixed(2);
        },

        setActiveTab(tabId) {
            const cat = this.categories.find(c => c.id === tabId);
            if (cat && cat.bidang_group && cat.bidang_group !== this.activeBidangScope) {
                this.activeBidangScope = cat.bidang_group;
            }
            this.activeTab = tabId;
            if (this.currentEvidenList && this.currentEvidenList[0]) {
                this.openAccordions[this.currentEvidenList[0].id] = true;
                this.openAccordions = { ...this.openAccordions };
            }
            this.updateCharts();
        },

        setAssessmentType(type) {
            this.assessmentType = type;
            this.cmode = (type === 'mandiri') ? '2026_self' : '2026_final';
            
            if (this.modesData && this.modesData[type]) {
                this.indicators = JSON.parse(JSON.stringify(this.modesData[type].indicators));
                this.categoryScores = JSON.parse(JSON.stringify(this.modesData[type].categoryScores));
            }

            this.showToast('Mode beralih ke ' + (type === 'mandiri' ? 'Penilaian Mandiri (2026)' : 'Penilaian Akhir (2026)'));
            this.updateCharts();
        },

        openKwarranModal() {
            this.kwarranModalOpen = true;
            this.kwarranSearch = '';
            this.kwarranZoneFilter = 'all';
            this.$nextTick(() => {
                const searchInput = document.getElementById('kwarran-modal-search');
                if (searchInput) searchInput.focus();
            });
        },

        closeKwarranModal() {
            this.kwarranModalOpen = false;
        },

        get filteredKwarrans() {
            const q = (this.kwarranSearch || '').toLowerCase().trim();
            const z = this.kwarranZoneFilter || 'all';
            return (this.kwarrans || []).filter(k => {
                const matchZone = (z === 'all') || 
                    (k.zone && k.zone === z) || 
                    (k.zone_label && k.zone_label.toLowerCase().includes(z.replace('_', ' ')));
                if (!matchZone) return false;
                if (!q) return true;
                const name = (k.name || '').toLowerCase();
                const dist = (k.district || '').toLowerCase();
                const code = (k.code || '').toLowerCase();
                const zoneLabel = (k.zone_label || '').toLowerCase();
                return name.includes(q) || dist.includes(q) || code.includes(q) || zoneLabel.includes(q);
            });
        },

        switchKwarran(kwarran) {
            if (!kwarran || kwarran.id_instansi === this.activeKwarran.id_instansi) {
                this.closeKwarranModal();
                return;
            }
            const safeParam = encodeURIComponent(String(kwarran.code || kwarran.id_instansi || '').replace(/[^a-zA-Z0-9_.-]/g, ''));
            if (!safeParam) return;

            this.showToast('Beralih ke penilaian ' + kwarran.name + '...', 'info');
            const targetUrl = new URL(window.location.href);
            targetUrl.searchParams.set('kwarran', safeParam);
            window.location.assign(targetUrl.pathname + targetUrl.search);
        },

        toggleAccordion(id) {
            this.openAccordions[id] = !this.openAccordions[id];
            this.openAccordions = { ...this.openAccordions };
        },

        isAccordionOpen(id) {
            return !!this.openAccordions[id];
        },

        getItemStatusLabel(item) {
            if (this.userRole === 'asesor') {
                const hasAsesor = (parseInt(item.vol_asesor) > 0) || (item.note_asesor && item.note_asesor.trim().length > 0);
                return hasAsesor ? 'Terverifikasi' : 'Belum Diverifikasi';
            }
            const hasVol = (parseInt(item.vol_mandiri) > 0);
            const hasUrl = Boolean(item.url_mandiri && item.url_mandiri.trim().length > 0);
            if (hasVol && hasUrl) return 'Sudah Diisi';
            if (hasVol || hasUrl) return 'Belum Lengkap';
            return 'Belum Diisi';
        },

        getItemStatusBadgeClass(item) {
            if (this.userRole === 'asesor') {
                const hasAsesor = (parseInt(item.vol_asesor) > 0) || (item.note_asesor && item.note_asesor.trim().length > 0);
                return hasAsesor ? 'bg-amber-50 text-sauran-brown border-amber-200' : 'bg-stone-100 text-stone-600 border-stone-200';
            }
            const hasVol = (parseInt(item.vol_mandiri) > 0);
            const hasUrl = Boolean(item.url_mandiri && item.url_mandiri.trim().length > 0);
            if (hasVol && hasUrl) return 'bg-emerald-50 text-sauran-green border-emerald-200';
            if (hasVol || hasUrl) return 'bg-amber-50 text-amber-700 border-amber-200';
            return 'bg-stone-100 text-stone-600 border-stone-200';
        },

        copyUrl(url, itemId) {
            if (!url) return;
            const onSuccess = () => {
                this.copiedItemId = itemId;
                this.showToast('Link Google Drive berhasil disalin');
                setTimeout(() => {
                    if (this.copiedItemId === itemId) {
                        this.copiedItemId = null;
                    }
                }, 2000);
            };

            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(url).then(onSuccess).catch(() => {
                    this.fallbackCopy(url, onSuccess);
                });
            } else {
                this.fallbackCopy(url, onSuccess);
            }
        },

        fallbackCopy(text, cb) {
            const el = document.createElement('textarea');
            el.value = text;
            el.setAttribute('readonly', '');
            el.style.position = 'fixed';
            el.style.left = '-9999px';
            document.body.appendChild(el);
            el.select();
            try {
                document.execCommand('copy');
                cb();
            } catch (err) {
                this.showToast('Gagal menyalin link', 'error');
            }
            document.body.removeChild(el);
        },

        recalculateScores() {
            const isAsesor = (this.userRole === 'asesor');
            if (this.currentEvidenList && this.indicators[this.activeTab]) {
                this.currentEvidenList.forEach(item => {
                    const volVal = isAsesor
                        ? Math.max(0, Math.min(100, parseInt(item.vol_asesor) || 0))
                        : Math.max(0, Math.min(100, parseInt(item.vol_mandiri) || 0));
                    const calcNilai = parseFloat(((item.bobot * volVal) / 100).toFixed(2));

                    const curInd = this.indicators[this.activeTab].find(i => String(i.id) === String(item.id_indikator) || String(i.no) === String(item.no));
                    if (curInd) {
                        curInd.volume = volVal;
                        curInd.nilai = calcNilai;
                    }
                });
                this.recalcCategoryScores();
            }

            this.$nextTick(() => {
                this.updateCharts();
            });
        },

        saveEvidenItem(item, mode, callback = null) {
            if (mode === 'mandiri') {
                if (!this.isEntryModeOpen) {
                    this.showToast('Mode Entry Eviden sedang ditutup oleh Administrator Kwarcab.', 'warning');
                    return;
                }

                const rawVol = item.vol_mandiri;
                const vol = parseInt(rawVol);
                let url = (item.url_mandiri || '').trim();

                if (url && !/^https?:\/\//i.test(url)) {
                    url = 'https://' + url;
                    item.url_mandiri = url;
                }

                const isVolEmpty = (rawVol === null || rawVol === undefined || rawVol === '' || isNaN(vol) || vol <= 0);
                const isUrlEmpty = !url;

                if (isVolEmpty && isUrlEmpty) {
                    this.showToast('Data eviden belum diisi. Masukkan volume (1 - 100) dan tautan Google Drive eviden terlebih dahulu.', 'warning');
                    return;
                }

                if (isVolEmpty) {
                    this.showToast('Volume / frekuensi harus diisi dengan angka antara 1 sampai 100.', 'warning');
                    return;
                }

                if (isUrlEmpty) {
                    this.showToast('Mohon masukkan tautan (link Google Drive) bukti dokumen eviden.', 'warning');
                    return;
                }

                if (!/^https?:\/\/.+/i.test(url)) {
                    this.showToast('Tautan bukti eviden harus diawali dengan http:// atau https://', 'warning');
                    return;
                }
            } else if (mode === 'akhir' || mode === 'asesor') {
                if (!this.isVerifikasiModeOpen) {
                    this.showToast('Mode Verifikasi Asesor sedang ditutup oleh Administrator Kwarcab.', 'warning');
                    return;
                }

                const volAsesor = parseInt(item.vol_asesor);
                const noteAsesor = (item.note_asesor || '').trim();
                const isVolEmpty = (item.vol_asesor === null || item.vol_asesor === undefined || item.vol_asesor === '' || isNaN(volAsesor) || volAsesor < 0);
                const isNoteEmpty = !noteAsesor;

                if (isVolEmpty && isNoteEmpty) {
                    this.showToast('Mohon masukkan volume evaluasi (0 - 100) atau catatan verifikasi asesor.', 'warning');
                    return;
                }
            }

            const saveKey = item.id + '-' + mode;
            this.savingItemId = saveKey;
            const tokenEl = document.querySelector('meta[name="csrf-token"]');
            const csrfToken = tokenEl ? tokenEl.getAttribute('content') : '';

            fetch(config.evidenceUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    tab: this.activeTab,
                    indicator_id: item.id_indikator || item.no,
                    val_jum: Math.max(0, Math.min(100, parseInt(item.vol_mandiri) || 0)),
                    val_url: item.url_mandiri,
                    val_note: item.note_mandiri,
                    val_jum1: Math.max(0, Math.min(100, parseInt(item.vol_asesor) || 0)),
                    val_note1: item.note_asesor,
                    mode: mode,
                    kwarran_id: this.activeKwarran.id_instansi
                })
            })
            .then(async res => {
                const data = await res.json().catch(() => null);
                if (!res.ok || !data || !data.success) {
                    const firstError = data?.errors ? Object.values(data.errors).flat()[0] : null;
                    const errorDetail = data?.detail || data?.message || firstError || 'Gagal menyimpan data ke basis data.';
                    this.showToast(errorDetail, 'error');
                    return;
                }

                if (mode === 'mandiri') {
                    item.status = (item.vol_mandiri > 0 && item.url_mandiri) ? 'Lengkap' : (item.vol_mandiri > 0 ? 'Sebagian' : 'Belum Lengkap');
                }

                const targetMode = (mode === 'mandiri') ? 'mandiri' : 'akhir';
                const volVal = (mode === 'mandiri') ? parseInt(item.vol_mandiri || 0) : parseInt(item.vol_asesor || 0);
                const calcNilai = parseFloat(((item.bobot * volVal) / 100).toFixed(2));

                if (this.modesData && this.modesData[targetMode] && this.modesData[targetMode].indicators[this.activeTab]) {
                    const dInd = this.modesData[targetMode].indicators[this.activeTab].find(i => i.no === item.no);
                    if (dInd) {
                        dInd.volume = volVal;
                        dInd.nilai = calcNilai;
                    }
                }

                if (this.assessmentType === targetMode && this.indicators[this.activeTab]) {
                    const curInd = this.indicators[this.activeTab].find(i => i.no === item.no);
                    if (curInd) {
                        curInd.volume = volVal;
                        curInd.nilai = calcNilai;
                    }
                    this.recalcCategoryScores();
                }

                this.recalculateScores();
                this.showToast('Data eviden berhasil disimpan!', 'success');
                if (typeof callback === 'function') {
                    callback();
                }
            })
            .catch(() => {
                this.showToast('Gagal menghubungi peladen. Periksa sambungan jaringan Anda.', 'error');
            })
            .finally(() => {
                if (this.savingItemId === saveKey) {
                    this.savingItemId = null;
                }
            });
        },

        saveAndNext(item, mode) {
            this.saveEvidenItem(item, mode, () => {
                const list = this.filteredEvidenList;
                const currentIndex = list.findIndex(i => i.id === item.id);
                if (currentIndex !== -1 && currentIndex + 1 < list.length) {
                    const nextItem = list[currentIndex + 1];
                    this.openAccordions = { [nextItem.id]: true };
                    this.$nextTick(() => {
                        const el = document.getElementById('item-card-' + nextItem.id);
                        if (el) {
                            el.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                        }
                    });
                } else {
                    this.showToast('Seluruh indikator pada filter ini telah selesai!');
                }
            });
        },

        recalcCategoryScores() {
            this.categories.forEach(cat => {
                const list = this.indicators[cat.id];
                if (list && list.length) {
                    const rawSum = list.reduce((acc, item) => acc + (parseFloat(item.nilai) || 0), 0);
                    const totalPoints = list.reduce((acc, item) => acc + (parseFloat(item.bobot) || 0), 0);
                    const percent = totalPoints > 0 ? (rawSum / totalPoints) : 0;
                    this.categoryScores[cat.id] = parseFloat((percent * cat.weight).toFixed(2));
                }
            });
        },

        renderBarChart() {
            const canvas = document.getElementById('barChartCanvas');
            if (!canvas || typeof Chart === 'undefined') return;

            if (barChartInstance) {
                barChartInstance.destroy();
                barChartInstance = null;
            }
            const existing = Chart.getChart(canvas);
            if (existing) {
                existing.destroy();
            }

            const kwarranLabel = (this.activeKwarran && this.activeKwarran.name)
                ? this.activeKwarran.name.toUpperCase()
                : 'KWARRAN';

            const scoreB1 = this.totalScoreBidang1;
            const scoreB2 = this.totalScoreBidang2;
            const scope = this.activeBidangScope;

            let datasets = [];
            let maxScale = 100;
            let stepSize = 20;

            if (scope === 'bidang_1') {
                maxScale = 60;
                stepSize = 10;
                datasets = [{
                    label: 'KEP. KWARNAS 179/2013 (60%)',
                    data: [scoreB1],
                    backgroundColor: '#5D866C',
                    hoverBackgroundColor: '#5D866C',
                    borderWidth: 1,
                    borderColor: '#ffffff',
                    borderRadius: 6,
                    barThickness: 42
                }];
            } else if (scope === 'bidang_2') {
                maxScale = 40;
                stepSize = 10;
                datasets = [{
                    label: 'PETIK PH2530 (40%)',
                    data: [scoreB2],
                    backgroundColor: '#C2A68C',
                    hoverBackgroundColor: '#C2A68C',
                    borderWidth: 1,
                    borderColor: '#ffffff',
                    borderRadius: 6,
                    barThickness: 42
                }];
            } else {
                maxScale = 100;
                stepSize = 20;
                datasets = [
                    {
                        label: 'KEP. KWARNAS 179/2013 (60%)',
                        data: [scoreB1],
                        backgroundColor: '#5D866C',
                        hoverBackgroundColor: '#5D866C',
                        borderWidth: 1,
                        borderColor: '#ffffff',
                        borderRadius: scoreB2 > 0 ? { topLeft: 6, bottomLeft: 6, topRight: 0, bottomRight: 0 } : 6,
                        barThickness: 42
                    },
                    {
                        label: 'PETIK PH2530 (40%)',
                        data: [scoreB2],
                        backgroundColor: '#C2A68C',
                        hoverBackgroundColor: '#C2A68C',
                        borderWidth: 1,
                        borderColor: '#ffffff',
                        borderRadius: { topLeft: 0, bottomLeft: 0, topRight: 6, bottomRight: 6 },
                        barThickness: 42
                    }
                ];
            }

            barChartInstance = new Chart(canvas, {
                type: 'bar',
                data: {
                    labels: [kwarranLabel],
                    datasets: datasets
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: false,
                    scales: {
                        x: {
                            stacked: true,
                            beginAtZero: true,
                            min: 0,
                            max: maxScale,
                            grid: { color: this.chartColors.grid },
                            ticks: {
                                stepSize: stepSize,
                                color: this.chartColors.muted,
                                font: { size: 11, family: 'Inter' },
                                callback: (val) => val + '%'
                            }
                        },
                        y: {
                            stacked: true,
                            grid: { display: false },
                            ticks: {
                                color: this.chartColors.text,
                                font: { weight: 'bold', size: 11, family: 'Inter' }
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: true,
                            position: 'bottom',
                            labels: {
                                boxWidth: 12,
                                boxHeight: 12,
                                color: this.chartColors.text,
                                font: { size: 11, weight: 'bold', family: 'Inter' }
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: (ctx) => ` ${ctx.dataset.label}: ${parseFloat(ctx.raw || 0).toFixed(2)} Poin`,
                                footer: () => ` Total: ${this.scopedTotalScore.toFixed(2)} / ${this.scopedMaxWeight} Poin`
                            }
                        }
                    }
                }
            });
        },

        renderRadarChart() {
            const canvas = document.getElementById('radarChartCanvas');
            if (!canvas || typeof Chart === 'undefined') return;

            if (radarChartInstance) {
                radarChartInstance.destroy();
                radarChartInstance = null;
            }
            const existing = Chart.getChart(canvas);
            if (existing) {
                existing.destroy();
            }

            const targetCategories = this.currentCategories;
            const radarPcts = targetCategories.map(cat => {
                const score = parseFloat(this.categoryScores[cat.id]) || 0;
                const weight = parseFloat(cat.weight) || 1;
                return Math.min(100, parseFloat(((score / weight) * 100).toFixed(1)));
            });
            const isAll = this.activeBidangScope === 'all';
            const isB1 = this.activeBidangScope === 'bidang_1';
            const isB2 = this.activeBidangScope === 'bidang_2';

            // 60% KEP. KWARNAS = Coklat (#C2A68C), 40% PETIK PH2530 = Hijau (#5D866C)
            const defaultColor = isB1 ? '#C2A68C' : (isB2 ? '#5D866C' : '#C2A68C');
            const pointColors = targetCategories.map(c => 
                (c.bidang_group || 'bidang_1') === 'bidang_1' ? '#C2A68C' : '#5D866C'
            );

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

            radarChartInstance = new Chart(canvas, {
                type: 'radar',
                data: {
                    labels: targetCategories.map(category => category.tab_name),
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
                                font: { size: targetCategories.length > 10 ? 8 : 9, weight: 'bold', family: 'Inter' },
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
                                    const score = parseFloat(this.categoryScores[cat.id] || 0).toFixed(2);
                                    const weight = parseFloat(cat.weight || 0).toFixed(2);
                                    const badge = (cat.bidang_group || 'bidang_1') === 'bidang_1' ? '[60% KEP. KWARNAS]' : '[40% PETIK PH2530]';
                                    return ` ${badge} Capaian: ${ctx.raw}% (${score} / ${weight} Poin)`;
                                }
                            }
                        }
                    }
                }
            });
        },

        initCharts() {
            this.renderBarChart();
            this.renderRadarChart();
        },

        updateCharts() {
            this.renderBarChart();
            this.renderRadarChart();
        },

        reloadData() {
            window.location.reload();
        },

        exportPdf() {
            window.print();
        },

        showToast(msg, type = 'success') {
            this.toastMessage = msg;
            this.toastType = type;
            this.toastVisible = true;
            clearTimeout(this.toastTimeout);
            this.toastTimeout = setTimeout(() => {
                this.toastVisible = false;
            }, 2000);
        }
    };
}
