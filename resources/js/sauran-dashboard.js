import Chart from 'chart.js/auto';

export function createSauranDashboard(config) {
    const styles = getComputedStyle(document.documentElement);
    const color = token => styles.getPropertyValue(token).trim();

    return {
        currentView: config.currentView,
        cmode: config.cmode,
        userRole: config.userRole,
        copiedItemId: null,
        savingItemId: null,
        activeFilter: 'all',
        activeKwarran: config.activeKwarran,
        mobileNavOpen: false,
        assessmentType: config.cmode === '2026_final' ? 'akhir' : 'mandiri',
        assessmentYear: config.assessmentYear,
        categories: config.categories,
        activeTab: config.defaultTab,
        categoryScores: config.initialCategoryScores,
        indicators: config.indicators,
        modesData: config.modesData || {},
        evidenData: config.evidenData,
        openAccordions: {},
        barChart: null,
        radarChart: null,
        resizeHandler: null,
        initialized: false,
        chartColors: {
            green: color('--color-sauran-green') || '#1E5631',
            greenSoft: color('--chart-green-soft') || 'rgba(30, 86, 49, 0.2)',
            brown: color('--color-sauran-brown') || '#61381E',
            brownSoft: color('--chart-brown-soft') || 'rgba(97, 56, 30, 0.2)',
            canvas: color('--chart-canvas') || '#FFFFFF',
            grid: color('--color-chart-grid') || '#E7E5E4',
            muted: color('--color-chart-muted') || '#78716C',
            text: color('--color-chart-text') || '#1C1917',
        },
        chartAnimationDuration: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 250,

        toastMessage: '',
        toastVisible: false,
        toastTimeout: null,

        init() {
            this.initDashboard();
        },

        initDashboard() {
            if (this.initialized) return;
            this.initialized = true;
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
                        this.barChart?.resize();
                        this.radarChart?.resize();
                    });
                }
            });

            this.resizeHandler = () => {
                this.barChart?.resize();
                this.radarChart?.resize();
            };
            window.addEventListener('resize', this.resizeHandler);
        },

        destroy() {
            if (this.resizeHandler) {
                window.removeEventListener('resize', this.resizeHandler);
            }
            if (this.barChart) {
                this.barChart.destroy();
                this.barChart = null;
            }
            if (this.radarChart) {
                this.radarChart.destroy();
                this.radarChart = null;
            }
        },

        cleanIndicatorName(name) {
            if (!name) return '';
            return String(name).replace(/^\d+\s*[-.]\s*/, '');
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
                    return (parseInt(item.vol_mandiri) > 0) || (item.url_mandiri && item.url_mandiri.trim().length > 0);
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
                        return !(parseInt(item.vol_mandiri) > 0) && !(item.url_mandiri && item.url_mandiri.trim().length > 0);
                    }
                });
            }
            if (this.activeFilter === 'filled') {
                return list.filter(item => {
                    if (isAsesor) {
                        return (parseInt(item.vol_asesor) > 0) || (item.note_asesor && item.note_asesor.trim().length > 0);
                    } else {
                        return (parseInt(item.vol_mandiri) > 0) || (item.url_mandiri && item.url_mandiri.trim().length > 0);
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

        get totalScore() {
            const vals = Object.values(this.categoryScores);
            const sum = vals.reduce((acc, curr) => acc + (parseFloat(curr) || 0), 0);
            return parseFloat(sum.toFixed(2));
        },

        get totalScoreMandiri() {
            if (!this.modesData || !this.modesData.mandiri || !this.modesData.mandiri.categoryScores) {
                return parseFloat(Object.values(this.categoryScores).reduce((a, b) => a + (parseFloat(b) || 0), 0).toFixed(2));
            }
            const vals = Object.values(this.modesData.mandiri.categoryScores);
            return parseFloat(vals.reduce((a, b) => a + (parseFloat(b) || 0), 0).toFixed(2));
        },

        get totalScoreAkhir() {
            if (!this.modesData || !this.modesData.akhir || !this.modesData.akhir.categoryScores) {
                return 0.00;
            }
            const vals = Object.values(this.modesData.akhir.categoryScores);
            return parseFloat(vals.reduce((a, b) => a + (parseFloat(b) || 0), 0).toFixed(2));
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
                                if ((parseInt(item.vol_mandiri) > 0) || (item.url_mandiri && item.url_mandiri.trim().length > 0)) {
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
            this.activeTab = tabId;
            if (this.currentEvidenList && this.currentEvidenList[0]) {
                this.openAccordions[this.currentEvidenList[0].id] = true;
                this.openAccordions = { ...this.openAccordions };
            }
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

        toggleAccordion(id) {
            this.openAccordions[id] = !this.openAccordions[id];
            this.openAccordions = { ...this.openAccordions };
        },

        isAccordionOpen(id) {
            return !!this.openAccordions[id];
        },

        getItemStatusLabel(item) {
            const hasAsesor = (parseInt(item.vol_asesor) > 0) || (item.note_asesor && item.note_asesor.trim().length > 0);
            const hasMandiri = (parseInt(item.vol_mandiri) > 0) || (item.url_mandiri && item.url_mandiri.trim().length > 0);
            if (hasAsesor) return 'Terverifikasi';
            if (hasMandiri) return 'Sudah Diisi';
            return 'Belum Diisi';
        },

        getItemStatusBadgeClass(item) {
            const hasAsesor = (parseInt(item.vol_asesor) > 0) || (item.note_asesor && item.note_asesor.trim().length > 0);
            const hasMandiri = (parseInt(item.vol_mandiri) > 0) || (item.url_mandiri && item.url_mandiri.trim().length > 0);
            if (hasAsesor) return 'bg-amber-50 text-sauran-brown border-amber-200';
            if (hasMandiri) return 'bg-emerald-50 text-sauran-green border-emerald-200';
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
                this.showToast('Gagal menyalin link');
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
            .then(res => res.json())
            .then(data => {
                if (!data || !data.success) {
                    this.showToast((data && data.message) ? data.message : 'Gagal menyimpan data ke peladen.');
                    return;
                }

                if (mode === 'mandiri') {
                    item.status = (item.vol_mandiri > 0 && item.url_mandiri) ? 'Lengkap' : (item.vol_mandiri > 0 ? 'Sebagian' : 'Belum Input');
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
                this.showToast('Data eviden berhasil disimpan!');
                if (typeof callback === 'function') {
                    callback();
                }
            })
            .catch(() => {
                this.showToast('Gagal menghubungi peladen. Periksa sambungan jaringan Anda.');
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
                    this.categoryScores[cat.id] = parseFloat((rawSum * (cat.weight / 100)).toFixed(2));
                }
            });
        },

        renderBarChart() {
            const canvas = document.getElementById('barChartCanvas');
            if (!canvas || typeof Chart === 'undefined') return;

            const isMandiri = (this.assessmentType === 'mandiri');
            const barColor = isMandiri ? this.chartColors.green : this.chartColors.brown;
            const kwarranLabel = (this.activeKwarran && this.activeKwarran.name)
                ? this.activeKwarran.name.toUpperCase()
                : 'KWARRAN';

            if (this.barChart) {
                this.barChart.data.labels = [kwarranLabel];
                this.barChart.data.datasets[0].data = [this.totalScore];
                this.barChart.data.datasets[0].backgroundColor = barColor;
                this.barChart.options.scales.x.max = 100;
                this.barChart.update('none');
                return;
            }

            const existing = Chart.getChart(canvas);
            if (existing) {
                existing.destroy();
            }

            this.barChart = new Chart(canvas, {
                type: 'bar',
                data: {
                    labels: [kwarranLabel],
                    datasets: [{
                        label: 'Nilai',
                        data: [this.totalScore],
                        backgroundColor: barColor,
                        borderWidth: 1,
                        borderColor: this.chartColors.canvas,
                        borderRadius: 4,
                        barThickness: 44
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: false,
                    scales: {
                        x: {
                            beginAtZero: true,
                            min: 0,
                            max: 100,
                            grid: { color: this.chartColors.grid },
                            ticks: {
                                stepSize: 20,
                                color: this.chartColors.muted,
                                font: { size: 11, family: 'Inter' }
                            }
                        },
                        y: {
                            grid: { display: false },
                            ticks: {
                                color: this.chartColors.text,
                                font: { weight: 'bold', size: 11, family: 'Inter' }
                            }
                        }
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: (ctx) => ' Nilai: ' + (parseFloat(ctx.raw) || 0).toFixed(2) + ' Poin'
                            }
                        }
                    }
                }
            });
        },

        renderRadarChart() {
            const canvas = document.getElementById('radarChartCanvas');
            if (!canvas || typeof Chart === 'undefined') return;

            const isMandiri = (this.assessmentType === 'mandiri');
            const radarScores = [
                parseFloat(this.categoryScores.organisasi) || 0,
                parseFloat(this.categoryScores.keuangan) || 0,
                parseFloat(this.categoryScores.humas) || 0,
                parseFloat(this.categoryScores.kepramukaan) || 0,
                parseFloat(this.categoryScores.diklat) || 0
            ];
            const themeColor = isMandiri ? this.chartColors.green : this.chartColors.brown;
            const themeBg = isMandiri ? this.chartColors.greenSoft : this.chartColors.brownSoft;
            const kwarranLabel = (this.activeKwarran && this.activeKwarran.name)
                ? this.activeKwarran.name.toUpperCase()
                : 'KWARRAN';

            if (this.radarChart) {
                this.radarChart.data.labels = this.categories.map(category => category.tab_name);
                this.radarChart.data.datasets[0].label = kwarranLabel;
                this.radarChart.data.datasets[0].data = radarScores;
                this.radarChart.data.datasets[0].backgroundColor = themeBg;
                this.radarChart.data.datasets[0].borderColor = themeColor;
                this.radarChart.data.datasets[0].pointBackgroundColor = themeColor;
                this.radarChart.data.datasets[0].pointHoverBorderColor = themeColor;
                this.radarChart.options.scales.r.max = Math.max(15, ...radarScores);
                this.radarChart.update('none');
                return;
            }

            const existing = Chart.getChart(canvas);
            if (existing) {
                existing.destroy();
            }

            this.radarChart = new Chart(canvas, {
                type: 'radar',
                data: {
                    labels: this.categories.map(category => category.tab_name),
                    datasets: [{
                        label: kwarranLabel,
                        data: radarScores,
                        backgroundColor: themeBg,
                        borderColor: themeColor,
                        pointBackgroundColor: themeColor,
                        pointBorderColor: this.chartColors.canvas,
                        pointHoverBackgroundColor: this.chartColors.canvas,
                        pointHoverBorderColor: themeColor,
                        pointRadius: 4,
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: false,
                    scales: {
                        r: {
                            min: 0,
                            max: Math.max(15, ...radarScores),
                            ticks: { display: false, stepSize: 5 },
                            grid: { color: this.chartColors.grid },
                            angleLines: { color: this.chartColors.grid },
                            pointLabels: {
                                font: { size: 9, weight: 'bold', family: 'Inter' },
                                color: this.chartColors.text
                            }
                        }
                    },
                    plugins: {
                        legend: { display: false }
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

        showToast(msg) {
            this.toastMessage = msg;
            this.toastVisible = true;
            clearTimeout(this.toastTimeout);
            this.toastTimeout = setTimeout(() => {
                this.toastVisible = false;
            }, 3500);
        }
    };
}
