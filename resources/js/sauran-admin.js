/**
 * SAURAN Admin Portal - Alpine.js Store & View Controller
 * Clean, reactive, modular component for /admin
 */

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
        globalSearch: '',
        rekapSearch: '',
        masterIndikatorSearch: '',
        
        // Async pending states
        isSaving: false,
        toast: { visible: false, message: '', type: 'success' },

        init() {
            // Ensure first indicator is selected
            if ((!this.selectedIndicator || !this.selectedIndicator.name) && this.currentIndicators.length > 0) {
                this.selectedIndicator = this.currentIndicators[0];
            }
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

        get currentIndicators() {
            const list = this.indicatorsByCategory[this.activeCategory] || this.indicators || [];
            if (!this.globalSearch) {
                return list;
            }
            const q = this.globalSearch.toLowerCase().trim();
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
                'diklat': 'DIKLAT'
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
                'diklat': 'DIKLAT'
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
            setTimeout(() => {
                this.toast.visible = false;
            }, 3200);
        }
    };
}

// Make accessible to global window if needed
if (typeof window !== 'undefined') {
    window.createSauranAdmin = createSauranAdmin;
    window.adminPortalApp = () => createSauranAdmin(window.adminPortalConfig);
}
