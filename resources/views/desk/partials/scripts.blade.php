    <script>
        function sauranDashboard() {
            return {
                currentView: '{{ $cform === "entry_eviden" ? "entry_eviden" : "dashboard" }}',
                cmode: '{{ $cmode ?? "2026_self" }}',
                userRole: '{{ $userRole ?? "kwarran" }}',
                copiedItemId: null,
                savingItemId: null,
                activeFilter: 'all',
                activeKwarran: @js($activeKwarran),
                mobileNavOpen: false,
                assessmentType: '{{ $cmode === "2026_final" ? "akhir" : "mandiri" }}',
                assessmentYear: {{ $assessmentYear }},
                categories: @js($categories),
                activeTab: '{{ $defaultTab }}',
                selectedRowNo: 4,
                categoryScores: @js($initialCategoryScores),
                indicators: @js($indicators),
                modesData: @js($modesData ?? []),
                evidenData: @js($evidenData),
                openAccordions: {},

                toastMessage: '',
                toastVisible: false,
                toastTimeout: null,

                init() {
                    this.initDashboard();
                },

                initDashboard() {
                    // Open first accordion item by default in active tab if in entry eviden view
                    if (this.currentEvidenList && this.currentEvidenList[0]) {
                        this.openAccordions[this.currentEvidenList[0].id] = true;
                    }

                    this.$nextTick(() => {
                        this.initCharts();
                    });

                    // Auto resize charts on window resize
                    window.addEventListener('resize', () => {
                        if (window._sauranBarChart) window._sauranBarChart.resize();
                        if (window._sauranRadarChart) window._sauranRadarChart.resize();
                    });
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
                    if (hasAsesor) return 'bg-[#F5EDE4] text-[#61381E] border-[#DECFC2]';
                    if (hasMandiri) return 'bg-[#EAF3ED] text-[#1E5631] border-[#C4DFCC]';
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
                    this.$nextTick(() => {
                        this.updateCharts();
                    });
                },

                saveEvidenItem(item, mode, callback = null) {
                    const saveKey = item.id + '-' + mode;
                    this.savingItemId = saveKey;
                    const tokenEl = document.querySelector('meta[name="csrf-token"]');
                    const csrfToken = tokenEl ? tokenEl.getAttribute('content') : '';

                    fetch('{{ route("desk.eviden") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            tab: this.activeTab,
                            indicator_id: item.id_indikator || item.no,
                            val_jum: item.vol_mandiri,
                            val_url: item.url_mandiri,
                            val_note: item.note_mandiri,
                            val_jum1: item.vol_asesor,
                            val_note1: item.note_asesor,
                            mode: mode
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

                        // Synchronize updated volume to dashboard indicators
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

                openEntryEvidenModal() {
                    this.currentView = 'entry_eviden';
                },

                stepVolume(idx, step) {
                    const list = this.indicators[this.activeTab];
                    if (!list || !list[idx]) return;
                    
                    const newVol = Math.max(0, (list[idx].volume || 0) + step);
                    list[idx].volume = newVol;
                    this.calculateIndicatorScore(idx);
                },

                calculateIndicatorScore(idx) {
                    const list = this.indicators[this.activeTab];
                    if (!list || !list[idx]) return;

                    const ind = list[idx];
                    const vol = Math.max(0, parseInt(ind.volume) || 0);
                    
                    if (vol > 0) {
                        ind.nilai = parseFloat(((ind.bobot * vol) / 100).toFixed(2));
                    } else {
                        ind.nilai = 0.00;
                    }

                    this.recalcCategoryScores();
                    this.updateCharts();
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

                    if (window._sauranBarChart) {
                        try { window._sauranBarChart.destroy(); } catch (e) {}
                        window._sauranBarChart = null;
                    }

                    const isMandiri = (this.assessmentType === 'mandiri');
                    const barColor = isMandiri ? '#1E5631' : '#61381E';

                    window._sauranBarChart = new Chart(canvas.getContext('2d'), {
                        type: 'bar',
                        data: {
                            labels: [this.activeKwarran.name.toUpperCase()],
                            datasets: [{
                                label: 'Nilai',
                                data: [this.totalScore],
                                backgroundColor: barColor,
                                borderWidth: 1,
                                borderColor: '#ffffff',
                                borderRadius: 4,
                                barThickness: 44
                            }]
                        },
                        options: {
                            indexAxis: 'y',
                            responsive: true,
                            maintainAspectRatio: false,
                            animation: { duration: 250 },
                            scales: {
                                x: {
                                    beginAtZero: true,
                                    suggestedMax: Math.max(5.0, Math.ceil(this.totalScore)),
                                    grid: { color: '#E7E5E4' },
                                    ticks: {
                                        stepSize: 1,
                                        color: '#78716C',
                                        font: { size: 11, family: 'Inter' }
                                    }
                                },
                                y: {
                                    grid: { display: false },
                                    ticks: {
                                        color: '#1C1917',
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

                    if (window._sauranRadarChart) {
                        try { window._sauranRadarChart.destroy(); } catch (e) {}
                        window._sauranRadarChart = null;
                    }

                    const isMandiri = (this.assessmentType === 'mandiri');
                    const radarScores = [
                        parseFloat(this.categoryScores.organisasi) || 0,
                        parseFloat(this.categoryScores.keuangan) || 0,
                        parseFloat(this.categoryScores.humas) || 0,
                        parseFloat(this.categoryScores.kepramukaan) || 0,
                        parseFloat(this.categoryScores.diklat) || 0
                    ];
                    const themeColor = isMandiri ? '#1E5631' : '#61381E';
                    const themeBg = isMandiri ? 'rgba(30, 86, 49, 0.20)' : 'rgba(97, 56, 30, 0.20)';

                    window._sauranRadarChart = new Chart(canvas.getContext('2d'), {
                        type: 'radar',
                        data: {
                            labels: ['ORGANISASI', 'KEU-ADM-SAR', 'HUMAS-ABDIMAS', 'PRAMUKA', 'DIKLAT'],
                            datasets: [{
                                label: this.activeKwarran.name.toUpperCase(),
                                data: radarScores,
                                backgroundColor: themeBg,
                                borderColor: themeColor,
                                pointBackgroundColor: themeColor,
                                pointBorderColor: '#ffffff',
                                pointHoverBackgroundColor: '#ffffff',
                                pointHoverBorderColor: themeColor,
                                pointRadius: 4,
                                borderWidth: 2
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            animation: { duration: 250 },
                            scales: {
                                r: {
                                    min: 0,
                                    max: Math.max(5.0, ...radarScores),
                                    ticks: { display: false, stepSize: 5 },
                                    grid: { color: '#E7E5E4' },
                                    angleLines: { color: '#E7E5E4' },
                                    pointLabels: {
                                        font: { size: 9, weight: 'bold', family: 'Inter' },
                                        color: '#44403C'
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

        if (window.Alpine) {
            Alpine.data('sauranDashboard', sauranDashboard);
        } else {
            document.addEventListener('alpine:init', () => {
                Alpine.data('sauranDashboard', sauranDashboard);
            });
        }
    </script>
