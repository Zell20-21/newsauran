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
        isScopedAsesor: Boolean(config.isScopedAsesor),
        isEntryModeOpen: config.isEntryModeOpen !== undefined ? Boolean(config.isEntryModeOpen) : true,
        isVerifikasiModeOpen: config.isVerifikasiModeOpen !== undefined ? Boolean(config.isVerifikasiModeOpen) : true,
        copiedItemId: null,
        savingItemId: null,
        isPeriodLoading: false,
        activeFilter: 'all',
        activeKwarran: config.activeKwarran,
        kwarrans: config.kwarrans || [],
        asesorLeaderboard: config.asesorLeaderboard || [],
        predikatRules: config.predikatRules || [],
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
        activeAssessmentYear: config.activeAssessmentYear || config.assessmentYear,
        periods: config.periods || [],
        categories: config.categories,
        activeTab: config.defaultTab,
        categoryScores: config.initialCategoryScores,
        categoryPoints: config.initialCategoryPoints || {},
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
            this.openAccordions = {};

            try {
                const url = new URL(window.location.href);
                let dirty = false;
                if (this.userRole === 'kwarran' && url.searchParams.has('kwarran')) {
                    url.searchParams.delete('kwarran');
                    dirty = true;
                }
                const cform = url.searchParams.get('cform');
                if (cform !== null && cform !== 'dashboard' && cform !== 'entry_eviden') {
                    url.searchParams.set('cform', this.currentView === 'entry_eviden' ? 'entry_eviden' : 'dashboard');
                    dirty = true;
                }
                const cmode = url.searchParams.get('cmode');
                if (cmode !== null && cmode !== '2026_self' && cmode !== '2026_final') {
                    url.searchParams.delete('cmode');
                    dirty = true;
                }
                if (dirty) {
                    window.history.replaceState({}, '', url.pathname + url.search);
                }
            } catch (e) { }

            this.$nextTick(() => {
                this.initCharts();
            });

            this.$watch('currentView', (view) => {
                try {
                    const url = new URL(window.location.href);
                    url.searchParams.set('cform', view === 'entry_eviden' ? 'entry_eviden' : 'dashboard');
                    window.history.replaceState({}, '', url.pathname + url.search);
                } catch (e) { }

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
            const sum = (this.categories || []).reduce((acc, c) => acc + (parseFloat(c.weight) || 0), 0);
            return Math.round((sum || 100) * 100) / 100;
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
                this.openAccordions = {};
            }
            if (this.currentView === 'dashboard') {
                this.$nextTick(() => {
                    this.updateCharts();
                });
            }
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

        isItemFilled(item, isAsesor) {
            if (!item) return false;
            if (isAsesor) {
                return (parseFloat(item.nilai_asesor) > 0)
                    || (parseFloat(item.vol_asesor) > 0)
                    || Boolean(item.note_asesor && item.note_asesor.trim().length > 0);
            }
            const hasPoints = (parseFloat(item.nilai_mandiri) > 0) || (parseFloat(item.vol_mandiri) > 0);
            return hasPoints && Boolean(item.url_mandiri && item.url_mandiri.trim().length > 0);
        },

        get currentProgress() {
            const list = this.currentEvidenList;
            const total = list.length;
            if (total === 0) return { filled: 0, unfilled: 0, total: 0, percent: 0 };
            const isAsesor = (this.userRole === 'asesor');
            const filled = list.filter(item => this.isItemFilled(item, isAsesor)).length;
            const unfilled = total - filled;
            const percent = Math.round((filled / total) * 100);
            return { filled, unfilled, total, percent };
        },

        get filteredEvidenList() {
            const list = this.currentEvidenList;
            const isAsesor = (this.userRole === 'asesor');
            if (this.activeFilter === 'unfilled') {
                return list.filter(item => !this.isItemFilled(item, isAsesor));
            }
            if (this.activeFilter === 'filled') {
                return list.filter(item => this.isItemFilled(item, isAsesor));
            }
            return list;
        },

        getCategoryRawTotal(catId) {
            const list = this.indicators[catId] || [];
            const sum = list.reduce((acc, ind) => acc + (parseFloat(ind.nilai) || 0), 0);
            return parseFloat(sum.toFixed(2));
        },

        getCategoryMaxPoints(catId) {
            const cat = (this.categories || []).find(c => c.id === catId);
            if (cat && cat.max_points !== undefined && cat.max_points !== null) {
                return parseFloat(Number(cat.max_points).toFixed(2));
            }
            const list = this.indicators[catId] || [];
            const sum = list.reduce((acc, ind) => acc + (parseFloat(ind.bobot) || 0), 0);
            return parseFloat(sum.toFixed(2));
        },

        getCategoryEffectivePeak(catId, modeKey = null) {
            const cat = (this.categories || []).find(c => c.id === catId);
            const activeMode = modeKey || (this.assessmentType === 'akhir' ? 'akhir' : 'mandiri');
            const serverPeak = activeMode === 'akhir'
                ? (parseFloat(cat?.peak_points_akhir) || 0)
                : (parseFloat(cat?.peak_points_mandiri) || 0);
            const raw = this.getCategoryRawTotal(catId);
            return parseFloat(Math.max(serverPeak, raw).toFixed(2));
        },

        getCategoryPercent(catId) {
            const effectivePeak = this.getCategoryEffectivePeak(catId);
            if (effectivePeak <= 0) return 0;
            const raw = this.getCategoryRawTotal(catId);
            return parseFloat(Math.min(100, (raw / effectivePeak) * 100).toFixed(1));
        },

        getCategoryFinalScore(catId) {
            const raw = this.getCategoryRawTotal(catId);
            const cat = (this.categories || []).find(c => c.id === catId);
            const weight = cat ? (parseFloat(cat.weight) || 0) : 0;
            if (raw <= 0 || weight <= 0) return 0;
            return parseFloat((raw * (weight / 100)).toFixed(2));
        },

        get currentCategoryRawTotal() {
            return this.getCategoryRawTotal(this.activeTab);
        },

        get currentCategoryMaxPoints() {
            return this.getCategoryMaxPoints(this.activeTab);
        },

        get currentCategoryPercent() {
            return this.getCategoryPercent(this.activeTab);
        },

        get currentCategoryFinalScore() {
            return this.getCategoryFinalScore(this.activeTab);
        },

        get currentCategoryWeight() {
            const cat = (this.categories || []).find(c => c.id === this.activeTab);
            return cat ? (parseFloat(cat.weight) || 0) : 0;
        },

        sumGroupMaxPoints(groupKey) {
            let sum = 0;
            (this.categories || []).forEach(cat => {
                if ((cat.bidang_group || 'bidang_1') === groupKey) {
                    sum += this.getCategoryMaxPoints(cat.id);
                }
            });
            return parseFloat(sum.toFixed(2));
        },

        get maxPointsBidang1() {
            return this.sumGroupMaxPoints('bidang_1');
        },

        get maxPointsBidang2() {
            return this.sumGroupMaxPoints('bidang_2');
        },

        get totalMaxPoints() {
            return parseFloat((this.categories || []).reduce((acc, cat) => acc + this.getCategoryMaxPoints(cat.id), 0).toFixed(2));
        },

        get scopedMaxPoints() {
            if (this.activeBidangScope === 'bidang_1') {
                return this.maxPointsBidang1;
            }
            if (this.activeBidangScope === 'bidang_2') {
                return this.maxPointsBidang2;
            }
            return this.totalMaxPoints;
        },

        get scopedTotalPercent() {
            const maxPts = this.scopedMaxPoints;
            if (maxPts <= 0) return 0;
            return parseFloat(Math.min(100, (this.scopedTotalPoints / maxPts) * 100).toFixed(1));
        },

        computeCategoryPointsMap(indicatorsMap) {
            const ptsMap = {};
            (this.categories || []).forEach(cat => {
                const list = (indicatorsMap && indicatorsMap[cat.id]) || [];
                const sum = list.reduce((acc, ind) => acc + (parseFloat(ind.nilai) || 0), 0);
                ptsMap[cat.id] = parseFloat(sum.toFixed(2));
            });
            return ptsMap;
        },

        resolveActivePointsMap() {
            if (this.categoryPoints && Object.keys(this.categoryPoints).length > 0) {
                return this.categoryPoints;
            }
            return this.computeCategoryPointsMap(this.indicators);
        },

        sumGroupPoints(groupKey, ptsMap = null) {
            const map = ptsMap || this.resolveActivePointsMap();
            let sum = 0;
            (this.categories || []).forEach(cat => {
                if ((cat.bidang_group || 'bidang_1') === groupKey) {
                    sum += (parseFloat(map[cat.id]) || 0);
                }
            });
            return parseFloat(sum.toFixed(2));
        },

        get totalPointsBidang1() {
            return this.sumGroupPoints('bidang_1');
        },

        get totalPointsBidang2() {
            return this.sumGroupPoints('bidang_2');
        },

        get totalPoints() {
            const map = this.resolveActivePointsMap();
            const sum = (this.categories || []).reduce((acc, cat) => acc + (parseFloat(map[cat.id]) || 0), 0);
            return parseFloat(sum.toFixed(2));
        },

        get scopedTotalPoints() {
            if (this.activeBidangScope === 'bidang_1') {
                return this.totalPointsBidang1;
            }
            if (this.activeBidangScope === 'bidang_2') {
                return this.totalPointsBidang2;
            }
            return this.totalPoints;
        },

        get pointShareBidang1() {
            if (this.totalPoints <= 0) return 0;
            return parseFloat(((this.totalPointsBidang1 / this.totalPoints) * 100).toFixed(1));
        },

        get pointShareBidang2() {
            if (this.totalPoints <= 0) return 0;
            return parseFloat(((this.totalPointsBidang2 / this.totalPoints) * 100).toFixed(1));
        },

        get scoreShareBidang1() {
            if (this.totalScore <= 0) return 0;
            return parseFloat(((this.totalScoreBidang1 / this.totalScore) * 100).toFixed(1));
        },

        get scoreShareBidang2() {
            if (this.totalScore <= 0) return 0;
            return parseFloat(((this.totalScoreBidang2 / this.totalScore) * 100).toFixed(1));
        },

        resolveModePointsForScope(modeKey) {
            const modeData = this.modesData && this.modesData[modeKey];
            const ptsMap = (modeData && modeData.categoryPoints && Object.keys(modeData.categoryPoints).length > 0)
                ? modeData.categoryPoints
                : this.computeCategoryPointsMap(modeData ? modeData.indicators : this.indicators);
            const targetCats = this.activeBidangScope === 'all' ? (this.categories || []) : this.currentCategories;
            const sum = targetCats.reduce((acc, cat) => acc + (parseFloat(ptsMap[cat.id]) || 0), 0);
            return parseFloat(sum.toFixed(2));
        },

        get scopedPointsMandiri() {
            return this.resolveModePointsForScope('mandiri');
        },

        get scopedPointsAkhir() {
            return this.resolveModePointsForScope('akhir');
        },

        get scopedPointsGap() {
            return parseFloat((this.scopedPointsAkhir - this.scopedPointsMandiri).toFixed(2));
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

        sumGroupWeight(groupKey) {
            return parseFloat((this.categories || [])
                .filter(c => (c.bidang_group || 'bidang_1') === groupKey)
                .reduce((acc, c) => acc + (parseFloat(c.weight) || 0), 0)
                .toFixed(2));
        },

        get weightBidang1() {
            const w = parseFloat(this.bidangGroups?.bidang_1?.weight);
            return !Number.isNaN(w) && w > 0 ? w : (this.sumGroupWeight('bidang_1') || 60);
        },

        get weightBidang2() {
            const w = parseFloat(this.bidangGroups?.bidang_2?.weight);
            return !Number.isNaN(w) && w > 0 ? w : (this.sumGroupWeight('bidang_2') || 40);
        },

        get scopedMaxWeight() {
            if (this.activeBidangScope === 'bidang_1') {
                return this.weightBidang1;
            }
            if (this.activeBidangScope === 'bidang_2') {
                return this.weightBidang2;
            }
            return this.totalMaxWeight;
        },

        async setAssessmentYear(year) {
            const targetYear = String(year || '').trim();
            if (!targetYear || String(this.assessmentYear) === targetYear || this.isPeriodLoading) return;

            this.isPeriodLoading = true;
            try {
                const url = new URL(window.location.pathname, window.location.origin);
                url.searchParams.set('periode', targetYear);
                if (this.activeKwarran && (this.activeKwarran.code || this.activeKwarran.id_instansi)) {
                    url.searchParams.set('kwarran', String(this.activeKwarran.code || this.activeKwarran.id_instansi));
                }
                url.searchParams.set('cform', this.currentView === 'entry_eviden' ? 'entry_eviden' : 'dashboard');
                url.searchParams.set('cmode', this.assessmentType === 'akhir' ? '2026_final' : '2026_self');

                const res = await fetch(url.toString(), {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    cache: 'no-store'
                });
                const json = await res.json().catch(() => null);
                if (!res.ok || !json?.success || !json.data) {
                    throw new Error(json?.message || 'Gagal memuat data periode ' + targetYear + '.');
                }

                const d = json.data;
                this.assessmentYear = d.assessmentYear;
                this.activeAssessmentYear = d.activeAssessmentYear || d.assessmentYear;
                this.periods = d.periods || this.periods;
                this.categories = d.categories || this.categories;
                this.bidangGroups = d.bidangGroups || this.bidangGroups;
                this.activeKwarran = d.activeKwarran || this.activeKwarran;
                if (Array.isArray(d.asesorLeaderboard)) {
                    this.asesorLeaderboard = d.asesorLeaderboard;
                }
                if (Array.isArray(d.predikatRules)) {
                    this.predikatRules = d.predikatRules;
                }
                this.modesData = d.modesData || this.modesData;
                this.evidenData = d.evidenData || this.evidenData;

                const activeModeKey = this.assessmentType === 'akhir' ? 'akhir' : 'mandiri';
                if (this.modesData && this.modesData[activeModeKey]) {
                    this.indicators = JSON.parse(JSON.stringify(this.modesData[activeModeKey].indicators));
                    this.categoryScores = JSON.parse(JSON.stringify(this.modesData[activeModeKey].categoryScores));
                    this.categoryPoints = JSON.parse(JSON.stringify(this.modesData[activeModeKey].categoryPoints || {}));
                } else {
                    this.indicators = d.indicators || this.indicators;
                    this.categoryScores = d.initialCategoryScores || this.categoryScores;
                    this.categoryPoints = d.initialCategoryPoints || this.categoryPoints;
                }

                this.openAccordions = {};
                try {
                    window.history.replaceState({}, '', url.pathname + url.search);
                } catch (e) { }

                if (this.currentView === 'dashboard') {
                    this.$nextTick(() => this.updateCharts());
                }
                this.showToast('Menampilkan data periode ' + d.assessmentYear, 'success');
            } catch (err) {
                this.showToast(err.message || 'Gagal memuat data periode.', 'error');
            } finally {
                this.isPeriodLoading = false;
            }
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

        sumEvidenProgress(targetCats) {
            let total = 0;
            let filled = 0;
            const isAsesor = (this.userRole === 'asesor');
            if (this.evidenData && targetCats) {
                targetCats.forEach(cat => {
                    const list = this.evidenData[cat.id] || this.evidenData[cat.tab_name] || [];
                    if (Array.isArray(list)) {
                        total += list.length;
                        list.forEach(item => {
                            if (this.isItemFilled(item, isAsesor)) {
                                filled++;
                            }
                        });
                    }
                });
            }
            const unfilled = Math.max(0, total - filled);
            const percent = total > 0 ? Math.round((filled / total) * 100) : 0;
            return { filled, unfilled, total, percent };
        },

        get allEvidenProgress() {
            return this.sumEvidenProgress(this.categories || []);
        },

        get scopedEvidenProgress() {
            return this.sumEvidenProgress(this.currentCategories || []);
        },

        pickBestCategory(cats) {
            const fallback = { id: 'organisasi', name: 'ORGANISASI', score: 0, points: 0, maxPoints: 0, percent: 0, weight: 10 };
            if (!cats || cats.length === 0 || !this.categoryScores) return fallback;
            const ptsMap = this.resolveActivePointsMap();
            let best = null;
            cats.forEach(cat => {
                const points = parseFloat(ptsMap[cat.id]) || 0;
                const score = parseFloat(this.categoryScores[cat.id]) || 0;
                const weight = parseFloat(cat.weight) || 0;
                const effectivePeak = Math.max(this.getCategoryEffectivePeak(cat.id), points);
                const percent = effectivePeak > 0 ? parseFloat(Math.min(100, (points / effectivePeak) * 100).toFixed(1)) : 0;
                const candidate = {
                    id: cat.id,
                    name: cat.tab_name,
                    score,
                    points,
                    maxPoints: effectivePeak,
                    percent,
                    weight,
                };
                if (!best
                    || candidate.score > best.score
                    || (candidate.score === best.score && candidate.points > best.points)
                    || (candidate.score === best.score && candidate.points === best.points && candidate.percent > best.percent)) {
                    best = candidate;
                }
            });
            return best || fallback;
        },

        get topBidang() {
            return this.pickBestCategory(this.categories || []);
        },

        get scopedTopBidang() {
            return this.pickBestCategory(this.currentCategories || []);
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
                        this.openAccordions = { [item.id]: true };
                    }
                }
            });
        },

        formatScore(val) {
            return (parseFloat(val) || 0).toFixed(2);
        },

        formatVolume(val) {
            const n = Math.round((parseFloat(val) || 0) * 100) / 100;
            return String(n);
        },

        setActiveTab(tabId) {
            if (this.activeTab === tabId) return;
            const cat = this.categories.find(c => c.id === tabId);
            if (this.activeBidangScope !== 'all' && cat && cat.bidang_group && cat.bidang_group !== this.activeBidangScope) {
                this.activeBidangScope = cat.bidang_group;
            }
            this.activeTab = tabId;
            this.openAccordions = {};
        },

        setAssessmentType(type) {
            this.assessmentType = type;
            this.cmode = (type === 'mandiri') ? '2026_self' : '2026_final';

            if (this.modesData && this.modesData[type]) {
                this.indicators = JSON.parse(JSON.stringify(this.modesData[type].indicators));
                this.categoryScores = JSON.parse(JSON.stringify(this.modesData[type].categoryScores));
                this.categoryPoints = JSON.parse(JSON.stringify(this.modesData[type].categoryPoints || this.computeCategoryPointsMap(this.indicators)));
            }

            const yr = this.assessmentYear || new Date().getFullYear();
            this.showToast('Mode beralih ke ' + (type === 'mandiri' ? `Penilaian Mandiri (${yr})` : `Penilaian Akhir (${yr})`));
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

        resolveAsesorPredikat(total) {
            const score = Math.round(Number(total || 0) * 100) / 100;
            if (score < 0) {
                return { predikat: 'Belum Dinilai', has_predikat: false };
            }
            const rules = [...(Array.isArray(this.predikatRules) ? this.predikatRules : [])].sort((a, b) => {
                const aOpen = a.max_nilai === null || a.max_nilai === undefined ? 1 : 0;
                const bOpen = b.max_nilai === null || b.max_nilai === undefined ? 1 : 0;
                if (aOpen !== bOpen) return bOpen - aOpen;
                const maxDiff = Number(b.max_nilai ?? 0) - Number(a.max_nilai ?? 0);
                return Math.abs(maxDiff) > 0.0001 ? maxDiff : Number(b.min_nilai ?? 0) - Number(a.min_nilai ?? 0);
            });
            const scoreBp = Math.round(score * 100);
            for (const rule of rules) {
                const minBp = Math.round(Number(rule.min_nilai || 0) * 100);
                const maxBp = (rule.max_nilai !== null && rule.max_nilai !== undefined && rule.max_nilai !== '')
                    ? Math.round(Number(rule.max_nilai) * 100)
                    : Number.MAX_SAFE_INTEGER;
                if (scoreBp >= minBp && scoreBp <= maxBp) {
                    return { predikat: String(rule.name || 'Belum Dinilai'), has_predikat: true };
                }
            }
            return { predikat: 'Belum Dinilai', has_predikat: false };
        },

        get sortedAsesorLeaderboard() {
            if (this.userRole !== 'asesor' || !Array.isArray(this.asesorLeaderboard)) {
                return [];
            }
            const isMandiri = this.assessmentType === 'mandiri';
            const activeInstansiId = Number(this.activeKwarran?.id_instansi || 0);

            const projected = this.asesorLeaderboard.map(row => {
                const isCurrent = Number(row.id_instansi) === activeInstansiId;
                let sub1 = Number(isMandiri ? row.subtotal_bidang_1_mandiri : row.subtotal_bidang_1_akhir) || 0;
                let sub2 = Number(isMandiri ? row.subtotal_bidang_2_mandiri : row.subtotal_bidang_2_akhir) || 0;
                let total = Number(isMandiri ? row.skor_mandiri : row.skor_akhir) || 0;

                if (isCurrent) {
                    sub1 = Number(this.totalScoreBidang1 || 0);
                    sub2 = Number(this.totalScoreBidang2 || 0);
                    total = Math.round((sub1 + sub2) * 100) / 100;
                }

                const meta = this.predikatRules && this.predikatRules.length > 0
                    ? this.resolveAsesorPredikat(total)
                    : {
                        predikat: isMandiri ? (row.predikat_mandiri || 'Belum Dinilai') : (row.predikat_akhir || 'Belum Dinilai'),
                        has_predikat: Boolean(isMandiri ? row.has_predikat_mandiri : row.has_predikat_akhir),
                    };

                return {
                    ...row,
                    subtotal_bidang_1: sub1,
                    subtotal_bidang_2: sub2,
                    skor_total: total,
                    predikat: meta.predikat,
                    has_predikat: meta.has_predikat,
                };
            });

            projected.sort((a, b) => {
                const diff = Number(b.skor_total || 0) - Number(a.skor_total || 0);
                if (Math.abs(diff) > 0.0001) return diff;
                const progDiff = Number(b.progress_filled || 0) - Number(a.progress_filled || 0);
                if (progDiff !== 0) return progDiff;
                return String(a.name || '').localeCompare(String(b.name || ''));
            });

            return projected.map((row, idx) => ({
                ...row,
                rank: idx + 1,
            }));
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
            if (this.assessmentYear) {
                targetUrl.searchParams.set('periode', String(this.assessmentYear));
            }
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
                const hasAsesor = (parseFloat(item.nilai_asesor) > 0) || (parseFloat(item.vol_asesor) > 0) || (item.note_asesor && item.note_asesor.trim().length > 0);
                return hasAsesor ? 'Terverifikasi' : 'Belum Diverifikasi';
            }
            const hasPoints = (parseFloat(item.nilai_mandiri) > 0) || (parseFloat(item.vol_mandiri) > 0);
            const hasUrl = Boolean(item.url_mandiri && item.url_mandiri.trim().length > 0);
            if (hasPoints && hasUrl) return 'Sudah Diisi';
            if (hasPoints || hasUrl) return 'Belum Lengkap';
            return 'Belum Diisi';
        },

        getItemStatusBadgeClass(item) {
            if (this.userRole === 'asesor') {
                const hasAsesor = (parseFloat(item.nilai_asesor) > 0) || (parseFloat(item.vol_asesor) > 0) || (item.note_asesor && item.note_asesor.trim().length > 0);
                return hasAsesor ? 'bg-amber-50 text-sauran-brown border-amber-200' : 'bg-stone-100 text-stone-600 border-stone-200';
            }
            const hasPoints = (parseFloat(item.nilai_mandiri) > 0) || (parseFloat(item.vol_mandiri) > 0);
            const hasUrl = Boolean(item.url_mandiri && item.url_mandiri.trim().length > 0);
            if (hasPoints && hasUrl) return 'bg-emerald-50 text-sauran-green border-emerald-200';
            if (hasPoints || hasUrl) return 'bg-amber-50 text-amber-700 border-amber-200';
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
            const editMode = isAsesor ? 'akhir' : 'mandiri';
            const modeIndicators = this.modesData?.[editMode]?.indicators?.[this.activeTab];
            const activeIndicators = (this.assessmentType === editMode) ? this.indicators[this.activeTab] : null;

            if (this.currentEvidenList) {
                this.currentEvidenList.forEach(item => {
                    const bobot = Math.max(0, parseFloat(item.bobot) || 0);
                    const rawInput = isAsesor ? item.vol_asesor : item.vol_mandiri;
                    const volVal = parseFloat(Math.max(0, parseFloat(rawInput) || 0).toFixed(2));
                    const ptsVal = parseFloat((volVal * (bobot / 100)).toFixed(2));

                    if (isAsesor) {
                        item.vol_asesor = volVal;
                        item.nilai_asesor = ptsVal;
                    } else {
                        item.vol_mandiri = volVal;
                        item.nilai_mandiri = ptsVal;
                    }

                    if (modeIndicators) {
                        const modeInd = modeIndicators.find(i => String(i.id) === String(item.id_indikator) || String(i.no) === String(item.no));
                        if (modeInd) {
                            modeInd.volume = volVal;
                            modeInd.nilai = ptsVal;
                        }
                    }

                    if (activeIndicators) {
                        const curInd = activeIndicators.find(i => String(i.id) === String(item.id_indikator) || String(i.no) === String(item.no));
                        if (curInd) {
                            curInd.volume = volVal;
                            curInd.nilai = ptsVal;
                        }
                    }
                });

                if (this.modesData?.[editMode]) {
                    this.recalcCategoryScoresFor(this.modesData[editMode].indicators, this.modesData[editMode].categoryScores, this.modesData[editMode].categoryPoints);
                }
                if (this.assessmentType === editMode) {
                    this.recalcCategoryScores();
                }
            }

            if (this.currentView === 'dashboard') {
                this.$nextTick(() => {
                    this.updateCharts();
                });
            }
        },

        saveEvidenItem(item, mode, callback = null) {
            const bobot = Math.max(0, parseFloat(item.bobot) || 0);

            if (mode === 'mandiri') {
                if (!this.isEntryModeOpen) {
                    this.showToast('Mode Entry Eviden sedang ditutup oleh Administrator Kwarcab.', 'warning');
                    return;
                }

                const rawVol = item.vol_mandiri;
                const vol = parseFloat(rawVol);
                let url = (item.url_mandiri || '').trim();

                if (url && !/^https?:\/\//i.test(url)) {
                    url = 'https://' + url;
                    item.url_mandiri = url;
                }

                const isVolEmpty = (rawVol === null || rawVol === undefined || rawVol === '' || Number.isNaN(vol) || vol < 0);
                const isUrlEmpty = !url;

                if ((isVolEmpty || vol === 0) && isUrlEmpty) {
                    this.showToast('Data eviden belum diisi. Masukkan jumlah volume atau frekuensi kegiatan serta tautan Google Drive terlebih dahulu.', 'warning');
                    return;
                }

                if (isVolEmpty) {
                    this.showToast('Jumlah volume atau frekuensi minimal bernilai 0.', 'warning');
                    return;
                }

                if (isUrlEmpty) {
                    this.showToast('Mohon masukkan tautan Google Drive bukti dokumen eviden.', 'warning');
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

                const rawVolAsesor = item.vol_asesor;
                const volAsesor = parseFloat(rawVolAsesor);
                const noteAsesor = (item.note_asesor || '').trim();
                const isVolEmpty = (rawVolAsesor === null || rawVolAsesor === undefined || rawVolAsesor === '' || Number.isNaN(volAsesor) || volAsesor < 0);
                const isNoteEmpty = !noteAsesor;

                if (isVolEmpty && isNoteEmpty) {
                    this.showToast('Mohon masukkan jumlah volume terverifikasi atau catatan verifikasi asesor.', 'warning');
                    return;
                }

                if (!Number.isNaN(volAsesor) && volAsesor < 0) {
                    this.showToast('Jumlah volume terverifikasi minimal bernilai 0.', 'warning');
                    return;
                }
            }

            const volMandiri = parseFloat(Math.max(0, parseFloat(item.vol_mandiri) || 0).toFixed(2));
            const volAsesor = parseFloat(Math.max(0, parseFloat(item.vol_asesor) || 0).toFixed(2));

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
                    val_jum: volMandiri,
                    val_url: item.url_mandiri,
                    val_note: item.note_mandiri,
                    val_jum1: volAsesor,
                    val_note1: item.note_asesor,
                    mode: mode,
                    periode: this.assessmentYear,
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
                        item.vol_mandiri = Number(data?.data?.volume ?? volMandiri);
                        item.nilai_mandiri = Number(data?.data?.nilai ?? parseFloat((volMandiri * (bobot / 100)).toFixed(2)));
                        item.status = ((item.nilai_mandiri > 0 || item.vol_mandiri > 0) && item.url_mandiri) ? 'Lengkap' : ((item.nilai_mandiri > 0 || item.vol_mandiri > 0) ? 'Sebagian' : 'Belum Lengkap');
                    } else {
                        item.vol_asesor = Number(data?.data?.volume ?? volAsesor);
                        item.nilai_asesor = Number(data?.data?.nilai ?? parseFloat((volAsesor * (bobot / 100)).toFixed(2)));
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

        recalcCategoryScoresFor(indicatorsMap, scoresMap, pointsMap = null) {
            if (!indicatorsMap || !scoresMap) return;
            this.categories.forEach(cat => {
                const list = indicatorsMap[cat.id];
                if (list && list.length) {
                    const rawSum = list.reduce((acc, item) => acc + (parseFloat(item.nilai) || 0), 0);
                    const weight = parseFloat(cat.weight) || 0;
                    scoresMap[cat.id] = (rawSum > 0 && weight > 0)
                        ? parseFloat((rawSum * (weight / 100)).toFixed(2))
                        : 0;
                    if (pointsMap) {
                        pointsMap[cat.id] = parseFloat(rawSum.toFixed(2));
                    }
                }
            });
        },

        recalcCategoryScores() {
            this.recalcCategoryScoresFor(this.indicators, this.categoryScores, this.categoryPoints);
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
            const ptsB1 = this.totalPointsBidang1;
            const ptsB2 = this.totalPointsBidang2;
            const maxPtsB1 = this.maxPointsBidang1;
            const maxPtsB2 = this.maxPointsBidang2;
            const scope = this.activeBidangScope;

            let datasets = [];
            let activeTotal = scoreB1 + scoreB2;
            let scopeMaxScore = this.scopedMaxWeight || 100;
            const w1 = this.weightBidang1;
            const w2 = this.weightBidang2;

            if (scope === 'bidang_1') {
                activeTotal = scoreB1;
                scopeMaxScore = w1;
                datasets = [{
                    label: 'KEP. KWARNAS 179/2013',
                    data: [scoreB1],
                    rawPoints: ptsB1,
                    maxPoints: maxPtsB1,
                    backgroundColor: '#5D866C',
                    hoverBackgroundColor: '#5D866C',
                    borderWidth: 1,
                    borderColor: '#ffffff',
                    borderRadius: 6,
                    barThickness: 42
                }];
            } else if (scope === 'bidang_2') {
                activeTotal = scoreB2;
                scopeMaxScore = w2;
                datasets = [{
                    label: 'PETIK PH2530',
                    data: [scoreB2],
                    rawPoints: ptsB2,
                    maxPoints: maxPtsB2,
                    backgroundColor: '#C2A68C',
                    hoverBackgroundColor: '#C2A68C',
                    borderWidth: 1,
                    borderColor: '#ffffff',
                    borderRadius: 6,
                    barThickness: 42
                }];
            } else {
                datasets = [
                    {
                        label: 'KEP. KWARNAS 179/2013',
                        data: [scoreB1],
                        rawPoints: ptsB1,
                        maxPoints: maxPtsB1,
                        backgroundColor: '#5D866C',
                        hoverBackgroundColor: '#5D866C',
                        borderWidth: 1,
                        borderColor: '#ffffff',
                        borderRadius: scoreB2 > 0 ? { topLeft: 6, bottomLeft: 6, topRight: 0, bottomRight: 0 } : 6,
                        barThickness: 42
                    },
                    {
                        label: 'PETIK PH2530',
                        data: [scoreB2],
                        rawPoints: ptsB2,
                        maxPoints: maxPtsB2,
                        backgroundColor: '#C2A68C',
                        hoverBackgroundColor: '#C2A68C',
                        borderWidth: 1,
                        borderColor: '#ffffff',
                        borderRadius: { topLeft: 0, bottomLeft: 0, topRight: 6, bottomRight: 6 },
                        barThickness: 42
                    }
                ];
            }

            let maxScale = Math.max(scopeMaxScore, activeTotal > 0 ? Math.ceil(activeTotal * 1.15) : scopeMaxScore);
            if (activeTotal > 0 && activeTotal < 10) {
                const padded = activeTotal * 1.6;
                maxScale = Math.min(scopeMaxScore, Math.max(1, Math.ceil(padded)));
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
                                maxTicksLimit: 6,
                                color: this.chartColors.muted,
                                font: { size: 11, family: 'Inter' },
                                callback: (val) => {
                                    const num = Number(val);
                                    return (maxScale <= 10 ? num.toFixed(1) : num.toFixed(0));
                                }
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
                                label: (ctx) => {
                                    const val = parseFloat(ctx.raw || 0).toFixed(2);
                                    const pts = parseFloat(ctx.dataset.rawPoints || 0).toFixed(2);
                                    return ` ${ctx.dataset.label}: ${val} (Jumlah Nilai: ${pts})`;
                                },
                                footer: () => ` Nilai Akhir: ${this.scopedTotalScore.toFixed(2)} (Jumlah Nilai: ${this.scopedTotalPoints.toFixed(2)})`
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
            const ptsMap = this.resolveActivePointsMap();
            const rawPoints = targetCategories.map(cat => parseFloat(ptsMap[cat.id]) || 0);
            const radarPcts = targetCategories.map((cat, idx) => {
                const effectivePeak = Math.max(this.getCategoryEffectivePeak(cat.id), rawPoints[idx]);
                return effectivePeak > 0 ? parseFloat(Math.min(100, (rawPoints[idx] / effectivePeak) * 100).toFixed(1)) : 0;
            });
            const maxPct = Math.max(...radarPcts, 0);
            let radarScaleMax = 100;
            let radarStepSize = 20;
            if (maxPct > 0 && maxPct <= 2) {
                radarScaleMax = 5;
                radarStepSize = 1;
            } else if (maxPct > 2 && maxPct <= 5) {
                radarScaleMax = 10;
                radarStepSize = 2;
            } else if (maxPct > 5 && maxPct <= 10) {
                radarScaleMax = 20;
                radarStepSize = 5;
            } else if (maxPct > 10 && maxPct <= 25) {
                radarScaleMax = 40;
                radarStepSize = 10;
            } else if (maxPct > 25 && maxPct <= 50) {
                radarScaleMax = 60;
                radarStepSize = 15;
            }

            const isAll = this.activeBidangScope === 'all';
            const isB1 = this.activeBidangScope === 'bidang_1';
            const isB2 = this.activeBidangScope === 'bidang_2';

            const defaultColor = isB1 ? '#5D866C' : (isB2 ? '#C2A68C' : '#5D866C');
            const pointColors = targetCategories.map(c =>
                (c.bidang_group || 'bidang_1') === 'bidang_1' ? '#5D866C' : '#C2A68C'
            );

            let datasets = [];

            if (isAll) {
                datasets = [{
                    label: 'Capaian 16 Bidang Penilaian (%)',
                    data: radarPcts,
                    fill: true,
                    spanGaps: true,
                    backgroundColor: 'rgba(93, 134, 108, 0.18)',
                    borderColor: '#5D866C',
                    borderWidth: 2.5,
                    pointBackgroundColor: pointColors,
                    pointBorderColor: '#FFFFFF',
                    pointHoverBackgroundColor: '#FFFFFF',
                    pointHoverBorderColor: pointColors,
                    pointRadius: radarPcts.map(pct => pct > 0 ? 6 : 3.5),
                    pointHoverRadius: 8,
                    pointBorderWidth: 2,
                    segment: {
                        borderColor: (ctx) => {
                            const g0 = targetCategories[ctx.p0DataIndex]?.bidang_group || 'bidang_1';
                            const g1 = targetCategories[ctx.p1DataIndex]?.bidang_group || 'bidang_1';
                            if (g0 === 'bidang_2' && g1 === 'bidang_2') return '#C2A68C';
                            return '#5D866C';
                        }
                    }
                }];
            } else {
                datasets = [{
                    label: isB1 ? 'KEP. KWARNAS 179/2013' : 'PETIK PH2530',
                    data: radarPcts,
                    fill: true,
                    spanGaps: true,
                    backgroundColor: isB1 ? 'rgba(93, 134, 108, 0.25)' : 'rgba(194, 166, 140, 0.30)',
                    borderColor: defaultColor,
                    pointBackgroundColor: defaultColor,
                    pointBorderColor: '#FFFFFF',
                    pointHoverBackgroundColor: '#FFFFFF',
                    pointHoverBorderColor: defaultColor,
                    pointRadius: radarPcts.map(pct => pct > 0 ? 6 : 3.5),
                    pointHoverRadius: 8,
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
                            max: radarScaleMax,
                            ticks: {
                                display: maxPct > 0,
                                stepSize: radarStepSize,
                                backdropColor: 'transparent',
                                color: '#78716C',
                                font: { size: 9, family: 'Inter' },
                                callback: (v) => v + '%'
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
                                    const ptsMap = this.resolveActivePointsMap();
                                    const pts = parseFloat(ptsMap[cat.id] || 0).toFixed(2);
                                    const pct = parseFloat(ctx.raw || 0).toFixed(1);
                                    const weighted = parseFloat(this.categoryScores[cat.id] || 0).toFixed(2);
                                    const badge = (cat.bidang_group || 'bidang_1') === 'bidang_1' ? '[KEP. KWARNAS]' : '[PETIK PH2530]';
                                    return ` ${badge} Capaian: ${pct}% (Jumlah Nilai: ${pts} · Nilai Akhir: ${weighted})`;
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
