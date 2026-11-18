<?php

namespace Database\Seeders;

use App\Actions\Assessment\ResolveAsesorScope;
use App\Models\Asesor;
use App\Models\Bidang;
use App\Models\Faq;
use App\Models\Indikator;
use App\Models\Instansi;
use App\Models\Periode;
use App\Models\Predikat;
use App\Support\SauranData;
use App\Support\SauranFallbackData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SauranDatabaseSeeder extends Seeder
{
    /**
     * Resolve per-account initial secret without falling back to weak defaults in production.
     */
    public static function resolveInitialSecret(?string $configuredSecret, bool $isProduction, bool $numericPin = false): string
    {
        if (is_string($configuredSecret) && $configuredSecret !== '') {
            return $configuredSecret;
        }

        if (! $isProduction) {
            return $numericPin ? '123456' : 'asesor2026';
        }

        return $numericPin
            ? (string) random_int(100000, 999999)
            : Str::password(12, symbols: false);
    }

    public function run(): void
    {
        $isProduction = app()->isProduction();
        $envKwarranPassword = env('SAURAN_KWARRAN_PASSWORD');
        $kwarranPassword = is_string($envKwarranPassword) && $envKwarranPassword !== '' ? $envKwarranPassword : null;

        $envAsesorPassword = env('SAURAN_ASESOR_PASSWORD');
        $asesorPassword = is_string($envAsesorPassword) && $envAsesorPassword !== '' ? $envAsesorPassword : null;

        $envAdminPassword = env('SAURAN_ADMIN_PASSWORD');
        $adminPassword = is_string($envAdminPassword) && $envAdminPassword !== ''
            ? $envAdminPassword
            : 'admin@bogor!2530';

        /** @var list<array{role: string, username: string, name: string, secret: string}> $generatedCredentials */
        $generatedCredentials = [];
        $periode = Periode::withoutGlobalScopes()->find(1);
        if ($periode) {
            $periode->update([
                'name_periode' => 'Evaluasi Kwartir Ranting Tergiat 2026',
                'th_periode' => 2026,
                'flag_del' => 0,
            ]);
        } else {
            Periode::withoutGlobalScopes()->create([
                'id_periode' => 1,
                'name_periode' => 'Evaluasi Kwartir Ranting Tergiat 2026',
                'th_periode' => 2026,
                'id_user' => 1,
                'tgl_data' => now(),
                'flag_del' => 0,
            ]);
        }
        $bidangDefinitions = collect(config('sauran.categories', []))
            ->mapWithKeys(fn (array $category): array => [
                $category['database_id'] => [
                    'code' => $category['code'],
                    'name' => $category['name'],
                    'weight' => $category['weight'],
                    'order' => $category['database_id'],
                ],
            ]);

        foreach ($bidangDefinitions as $id => $b) {
            $bidang = Bidang::withoutGlobalScopes()->find($id);
            if ($bidang) {
                $bidang->update([
                    'name_bidang' => $b['name'],
                    'code_bidang' => $b['code'],
                    'bobot_bidang' => $b['weight'],
                    'order_bidang' => $b['order'],
                    'flag_del' => 0,
                ]);
            } else {
                Bidang::withoutGlobalScopes()->create([
                    'id_bidang' => $id,
                    'name_bidang' => $b['name'],
                    'code_bidang' => $b['code'],
                    'bobot_bidang' => $b['weight'],
                    'order_bidang' => $b['order'],
                    'id_user' => 1,
                    'tgl_data' => now(),
                    'flag_del' => 0,
                ]);
            }
        }
        $indicators = SauranFallbackData::getIndicators();
        $catToBidangId = [
            'organisasi' => 1,
            'keuangan' => 2,
            'humas' => 3,
            'bidang_4' => 4,
            'bidang_5' => 5,
            'petik_garuda' => 6,
            'petik_teladan' => 7,
            'petik_pembina' => 8,
            'petik_akreditasi' => 9,
            'petik_abdimas' => 10,
            'petik_kampung' => 11,
            'petik_sinergitas' => 12,
            'petik_digital' => 13,
            'petik_forum' => 14,
            'petik_dkr' => 15,
            'petik_kelola' => 16,
        ];

        if (Indikator::withoutGlobalScopes()->whereIn('id_bidang', [1, 2, 3, 4, 5])->count() === 0) {
            $indId = 1;
            foreach ($indicators as $ind) {
                $bidangId = $catToBidangId[$ind['cat']] ?? 1;
                Indikator::withoutGlobalScopes()->create([
                    'id_indikator' => $indId,
                    'id_bidang' => $bidangId,
                    'order_indikator' => $ind['no'],
                    'name_indikator' => $ind['name'],
                    'note_indikator' => $ind['eviden'],
                    'bobot_indikator' => $ind['points'],
                    'id_user' => 1,
                    'tgl_data' => now(),
                    'flag_del' => 0,
                ]);
                $indId++;
            }
        }

        if (Indikator::withoutGlobalScopes()->whereIn('id_bidang', range(6, 16))->count() === 0) {
            $b2IndId = 201;
            foreach (SauranData::getBidang2Indicators() as $ind) {
                $bidangId = $catToBidangId[$ind['cat']] ?? 6;
                Indikator::withoutGlobalScopes()->create([
                    'id_indikator' => $b2IndId,
                    'id_bidang' => $bidangId,
                    'order_indikator' => $ind['no'],
                    'name_indikator' => $ind['name'],
                    'note_indikator' => $ind['eviden'],
                    'bobot_indikator' => $ind['points'],
                    'id_user' => 1,
                    'tgl_data' => now(),
                    'flag_del' => 0,
                ]);
                $b2IndId++;
            }
        }
        $kwarcab = Instansi::withoutGlobalScopes()
            ->where('code_instansi', 'kwarcab_bogor')
            ->first()
            ?? (Instansi::withoutGlobalScopes()->find(1)?->code_instansi === null ? Instansi::withoutGlobalScopes()->find(1) : null);
        $kwarcabPin = self::resolveInitialSecret($kwarranPassword, $isProduction, numericPin: true);
        if ($kwarcab) {
            $kwarcabUpdate = [
                'name_instansi' => 'Kwartir Cabang Gerakan Pramuka Kabupaten Bogor',
                'cat_instansi' => 'KWARCAB',
                'flag_del' => 0,
            ];
            if (empty($kwarcab->st_pswd)) {
                $kwarcabUpdate['st_pswd'] = Hash::make($kwarcabPin);
            }
            $kwarcab->update($kwarcabUpdate);
        } elseif (! Instansi::withoutGlobalScopes()->where('id_instansi', 1)->exists()) {
            Instansi::withoutGlobalScopes()->create([
                'id_instansi' => 1,
                'name_instansi' => 'Kwartir Cabang Gerakan Pramuka Kabupaten Bogor',
                'comt_instansi' => 'Sekretariat Kwarcab Bogor',
                'cat_instansi' => 'KWARCAB',
                'id_panduwil' => 1,
                'code_instansi' => 'kwarcab_bogor',
                'st_pswd' => Hash::make($kwarcabPin),
                'status_aktif' => 'AKTIF',
                'id_user' => 1,
                'tgl_data' => now(),
                'flag_del' => 0,
            ]);
        } else {
            $maxInstansiId = (int) Instansi::withoutGlobalScopes()->max('id_instansi');
            Instansi::withoutGlobalScopes()->create([
                'id_instansi' => $maxInstansiId + 1,
                'name_instansi' => 'Kwartir Cabang Gerakan Pramuka Kabupaten Bogor',
                'comt_instansi' => 'Sekretariat Kwarcab Bogor',
                'cat_instansi' => 'KWARCAB',
                'id_panduwil' => 1,
                'code_instansi' => 'kwarcab_bogor',
                'st_pswd' => Hash::make($kwarcabPin),
                'status_aktif' => 'AKTIF',
                'id_user' => 1,
                'tgl_data' => now(),
                'flag_del' => 0,
            ]);
        }

        $kwarrans = SauranFallbackData::getKwarranList();
        $zoneToPanduwil = [
            'wilayah_1' => 1,
            'wilayah_2' => 2,
            'wilayah_3' => 3,
            'wilayah_4' => 4,
            'wilayah_5' => 5,
        ];

        foreach ($kwarrans as $k) {
            $rawId = $k['id'];
            $code = str_replace('kwarran.', 'kwarran_', $rawId);
            $userCode = str_replace('kwarran.', 'kwarran_', $k['id']);
            $panduwil = $zoneToPanduwil[$k['zone']] ?? 1;

            $existing = Instansi::withoutGlobalScopes()
                ->where('code_instansi', $code)
                ->first();
            $existingUser = DB::table('app_md_user')
                ->whereIn('login_user', [$userCode, $rawId])
                ->first();

            $needsPinInit = ($existing === null || empty($existing->st_pswd))
                || ($existingUser === null || empty($existingUser->pswd));
            $plainKwarranPin = $needsPinInit
                ? self::resolveInitialSecret($kwarranPassword, $isProduction, numericPin: true)
                : null;
            $kwarranHash = $plainKwarranPin !== null ? Hash::make($plainKwarranPin) : null;

            if ($existing) {
                $payload = [
                    'name_instansi' => $k['name'],
                    'code_instansi' => $code,
                    'comt_instansi' => 'Kwartir Ranting '.$k['district'],
                    'cat_instansi' => 'KWARRAN',
                    'id_panduwil' => $panduwil,
                    'flag_del' => 0,
                ];
                if (empty($existing->st_pswd) && $kwarranHash !== null) {
                    $payload['st_pswd'] = $kwarranHash;
                }
                $existing->update($payload);
                $instId = (int) $existing->id_instansi;
            } else {
                $maxId = (int) Instansi::withoutGlobalScopes()->max('id_instansi');
                $instId = $maxId + 1;
                Instansi::withoutGlobalScopes()->create([
                    'id_instansi' => $instId,
                    'name_instansi' => $k['name'],
                    'code_instansi' => $code,
                    'comt_instansi' => 'Kwartir Ranting '.$k['district'],
                    'cat_instansi' => 'KWARRAN',
                    'id_panduwil' => $panduwil,
                    'addr_instansi' => 'Kantor Kwartir Ranting '.$k['district'].', Kabupaten Bogor',
                    'st_pswd' => $kwarranHash,
                    'status_aktif' => 'AKTIF',
                    'id_user' => 1,
                    'tgl_data' => now(),
                    'flag_del' => 0,
                ]);
            }

            // Sync corresponding Kwarran user in app_md_user
            $kwUserData = [
                'name_user' => 'Pengurus '.$k['name'],
                'gelar_dpn' => '',
                'gelar_blk' => '',
                'level_user' => 3,
                'id_company' => 1,
                'id_branch' => 1,
                'nip_user' => '-',
                'id_golongan' => 1,
                'telp_user' => '021-8750000',
                'email_user' => str_replace('kwarran.', '', $k['id']).'@kwarcabbogor.id',
                'id_jabatan' => 1,
                'id_instansi' => $instId,
                'id_bidang' => 1,
                'id_bidangsub' => 1,
                'comt_user' => 'Akun Resmi Kwartir Ranting '.$k['district'],
                'flag_del' => 0,
                'islogin' => 0,
            ];

            if ($existingUser) {
                if (empty($existingUser->pswd)) {
                    $kwUserData['pswd'] = ! empty($existing?->st_pswd) ? (string) $existing->st_pswd : $kwarranHash;
                }
                DB::table('app_md_user')->where('id_user', $existingUser->id_user)->update($kwUserData);
            } else {
                $maxUserId = (int) DB::table('app_md_user')->max('id_user');
                $kwUserData['id_user'] = max(10, $maxUserId + 1);
                $kwUserData['login_user'] = $userCode;
                $kwUserData['pswd'] = ! empty($existing?->st_pswd) ? (string) $existing->st_pswd : $kwarranHash;
                DB::table('app_md_user')->insert($kwUserData);
            }

            if ($isProduction && $plainKwarranPin !== null && $kwarranPassword === null) {
                $generatedCredentials[] = [
                    'role' => 'kwarran',
                    'username' => $userCode,
                    'name' => $k['name'],
                    'secret' => $plainKwarranPin,
                ];
            }
        }
        $committee = config('sauran.fallback_committee', []);
        foreach ($committee as $idx => $c) {
            $asesorId = $idx + 1;
            $existing = Asesor::withoutGlobalScopes()->find($asesorId);

            if ($existing) {
                $existing->update([
                    'name_asesor' => $c['name'],
                    'jab_asesor' => $c['position'] ?? $c['role'],
                    'note_asesor' => $c['bio'] ?? $c['duty'],
                    'flag_del' => 0,
                ]);
            } else {
                Asesor::withoutGlobalScopes()->create([
                    'id_asesor' => $asesorId,
                    'name_asesor' => $c['name'],
                    'jab_asesor' => $c['position'] ?? $c['role'],
                    'note_asesor' => $c['bio'] ?? $c['duty'],
                    'id_user' => 1,
                    'tgl_data' => now(),
                    'flag_del' => 0,
                ]);
            }
        }

        $defaultUsers = [
            [
                'id_user' => 1,
                'login_user' => 'adminkwarcab',
                'name_user' => 'Admin Kwarcab Bogor',
                'level_user' => 1,
                'comt_user' => 'Akun Admin Kwarcab',
                'is_admin' => true,
            ],
        ];

        if (app()->environment('local', 'testing')) {
            $defaultUsers[] = [
                'id_user' => 2,
                'login_user' => 'asesor_tergiat',
                'name_user' => 'Tim Penilai Kwarcab Tergiat',
                'level_user' => 2,
                'comt_user' => 'Akun Koordinator Asesor Tergiat',
                'is_admin' => false,
            ];
        }

        // Seed 10 wilayah assessor accounts matching app_md_penugasan_asesor
        for ($idx = 1; $idx <= 10; $idx++) {
            $defaultUsers[] = [
                'id_user' => $idx + 2,
                'login_user' => 'sauran.asesor'.$idx,
                'name_user' => 'Asesor #'.$idx,
                'level_user' => 4,
                'comt_user' => 'Akun Tim Penilai Wilayah '.$idx,
                'is_admin' => false,
                'penugasan_order' => $idx,
            ];
        }

        // Disable legacy placeholder admin logins replaced by adminkwarcab
        DB::table('app_md_user')
            ->whereIn('login_user', ['admin', 'superadmin'])
            ->update(['flag_del' => 1]);

        $scopeResolver = app(ResolveAsesorScope::class);
        $kwarcabInstansiId = (int) (Instansi::withoutGlobalScopes()
            ->where('code_instansi', 'kwarcab_bogor')
            ->value('id_instansi') ?? 1);

        foreach ($defaultUsers as $u) {
            $existing = DB::table('app_md_user')
                ->where('login_user', $u['login_user'])
                ->first();

            $userData = [
                'name_user' => $u['name_user'],
                'gelar_dpn' => '',
                'gelar_blk' => '',
                'level_user' => $u['level_user'],
                'id_company' => 1,
                'id_branch' => 1,
                'nip_user' => '-',
                'id_golongan' => 1,
                'telp_user' => '021-8750000',
                'email_user' => $u['login_user'].'@kwarcabbogor.id',
                'id_jabatan' => 1,
                'id_instansi' => $kwarcabInstansiId,
                'id_bidang' => 1,
                'id_bidangsub' => 1,
                'comt_user' => $u['comt_user'],
                'flag_del' => 0,
                'islogin' => 0,
            ];

            $isAdminUser = (bool) ($u['is_admin'] ?? false);
            $needsUserPassword = $existing === null
                || empty($existing->pswd)
                || ($u['login_user'] === 'adminkwarcab' && Hash::check('admin2026', (string) $existing->pswd));

            $passwordToUse = null;
            if ($needsUserPassword) {
                $passwordToUse = $isAdminUser
                    ? $adminPassword
                    : self::resolveInitialSecret($asesorPassword, $isProduction, numericPin: false);
            }

            if ($existing) {
                if ($passwordToUse !== null) {
                    $userData['pswd'] = Hash::make($passwordToUse);
                }
                DB::table('app_md_user')->where('id_user', $existing->id_user)->update($userData);
                $userId = (int) $existing->id_user;
            } else {
                $maxUserId = (int) DB::table('app_md_user')->max('id_user');
                $userId = max($u['id_user'], $maxUserId + 1);
                $userData['id_user'] = $userId;
                $userData['login_user'] = $u['login_user'];
                $userData['pswd'] = Hash::make((string) $passwordToUse);
                $userData['filter1'] = 'DB';
                $userData['filter2'] = 'SHOW';
                $userData['filter3'] = '';
                DB::table('app_md_user')->insert($userData);
            }

            if ($isProduction && ! $isAdminUser && $passwordToUse !== null && $asesorPassword === null) {
                $generatedCredentials[] = [
                    'role' => 'asesor',
                    'username' => $u['login_user'],
                    'name' => $u['name_user'],
                    'secret' => $passwordToUse,
                ];
            }

            if (isset($u['penugasan_order'])
                && Schema::hasTable('app_md_penugasan_asesor')
                && Schema::hasColumn('app_md_penugasan_asesor', 'id_asesor_user')) {
                $penugasan = DB::table('app_md_penugasan_asesor')
                    ->where('flag_del', 0)
                    ->where(function ($query) use ($u): void {
                        $query->where('order_penugasan', $u['penugasan_order'])
                            ->orWhere('name_tim', $u['name_user']);
                    })
                    ->first();

                if ($penugasan !== null) {
                    if ($penugasan->id_asesor_user === null) {
                        DB::table('app_md_penugasan_asesor')
                            ->where('id_penugasan', $penugasan->id_penugasan)
                            ->update(['id_asesor_user' => $userId]);
                    }
                    $scopeResolver->syncUserFilterFromAssignments($userId);
                }
            }
        }

        if (Faq::withoutGlobalScopes()->count() === 0) {
            $defaultFaqs = config('sauran.faqs', []);
            if (is_array($defaultFaqs) && $defaultFaqs !== []) {
                $now = now()->format('Y-m-d H:i:s');
                foreach (array_slice(array_values($defaultFaqs), 0, Faq::MAX_ACTIVE_FAQS) as $idx => $faq) {
                    $question = trim((string) ($faq['q'] ?? ''));
                    $answer = trim((string) ($faq['a'] ?? ''));
                    if ($question === '' || $answer === '') {
                        continue;
                    }
                    Faq::withoutGlobalScopes()->create([
                        'order_faq' => $idx + 1,
                        'question_faq' => $question,
                        'answer_faq' => $answer,
                        'id_user' => 1,
                        'tgl_data' => $now,
                        'flag_del' => 0,
                    ]);
                }
            }
        }

        Predikat::seedDefaultsIfEmpty();

        SauranData::clearLandingCache();

        if ($generatedCredentials !== []) {
            $dir = storage_path('app/private');
            if (! is_dir($dir)) {
                mkdir($dir, 0700, true);
            }
            $filePath = $dir.DIRECTORY_SEPARATOR.'initial-credentials.csv';
            $lines = ['role,username,name,secret'];
            foreach ($generatedCredentials as $entry) {
                $lines[] = implode(',', [
                    $entry['role'],
                    $entry['username'],
                    '"'.str_replace('"', '""', $entry['name']).'"',
                    $entry['secret'],
                ]);
            }
            file_put_contents($filePath, implode(PHP_EOL, $lines).PHP_EOL);
            @chmod($filePath, 0600);

            if ($this->command !== null) {
                $this->command->warn('Kredensial acak awal untuk production disimpan sementara di: storage/app/private/initial-credentials.csv');
                $this->command->warn('Segera bagikan lalu hapus berkas tersebut atau kelola ulang melalui Panel Admin -> Master Data -> AKUN.');
            }
        }
    }
}
