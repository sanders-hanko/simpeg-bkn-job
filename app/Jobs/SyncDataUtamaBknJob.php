<?php

namespace App\Jobs;

use App\Models\DataUtama;
use App\Services\BknDataUtamaService;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SyncDataUtamaBknJob implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public string $nip;
    public int $tries = 3;
    public int $timeout = 120;

    public function __construct(string $nip)
    {
        $this->nip = $nip;
    }

    // public function handle(BknDataUtamaService $service): void
    // {
    //     \Log::info('JOB MULAI', ['nip' => $this->nip]);

    //     $data = $service->getByNip($this->nip);

    //     DataUtama::updateOrCreate(
    //         ['nip_baru' => $data['nipBaru']],
    //         [
    //             'id'             => $data['id'],
    //             'nip_baru'       => $data['nipBaru'],
    //             'nip_lama'       => $data['nipLama'],
    //             'nama'           => $data['nama'],
    //             'gelar_depan'    => $data['gelarDepan'],
    //             'gelar_belakang' => $data['gelarBelakang'],
    //             'tempat_lahir' => $data['tempatLahir'],
    //                 'tempat_lahir_id' => $data['tempatLahirId'],
    //                 'tanggal_lahir' => $data['tglLahir'],
    //             'agama'          => $data['agama'],
    //             'agama_id'          => $data['agamaId'],
    //             'email'          => $data['email'],
    //             'nik'            => $data['nik'],
    //             'alamat'            => $data['alamat'],
    //             'no_hp'            => $data['noHp'],
    //             'no_telpon' => $data['noTelp'],
    //                 'jenis_pegawai_id' => $data['jenisPegawaiId'],
    //                 'status_pegawai' => $data['statusPegawai'],
    //                 'kedudukan_pns_id' => $data['kedudukanPnsId'],
    //                 'kedudukan_pns_nama' => $data['kedudukanPnsNama'],
    //                 'jenis_kelamin' => $data['jenisKelamin'],
    //                 'jenis_id_dokumen_id' => $data['jenisIdDokumenId'],
    //                 'jenis_id_dokumen_nama' => $data['jenisIdDokumenNama'],
    //                 'nomor_id_document' => $data['nomorIdDocument'],
    //                 'no_seri_karpeg' => $data['noSeriKarpeg'],
    //                 'tk_pendidikan_terakhir_id' => $data['tkPendidikanTerakhirId'],
    //                 'tk_pendidikan_terakhir' => $data['tkPendidikanTerakhir'],
    //                 'pendidikan_terakhir_id' => $data['pendidikanTerakhirId'],
    //                 'tahun_lulus' => $data['tahunLulus'],
    //                 'tmt_pns' => $data['tmtPns'],
    //                 'tanggal_sk_pns' => $data['tglSkPns'],
    //                 'tmt_cpns' => $data['tmtCpns'],
    //                 'tanggal_sk_cpns' => $data['tglSkCpns'],
    //                 'instansi_induk_id' => $data['instansiIndukId'],
    //                 'instansi_induk_nama' => $data['instansiIndukNama'],
    //                 'satuan_kerja_induk_id' => $data['satuanKerjaIndukId'],
    //                 'satuan_kerja_induk_nama' => $data['satuanKerjaIndukNama'],
    //                 'kanreg_id' => $data['kanregId'],
    //                 'kanreg_nama' => $data['kanregNama'],
    //                 'instansi_kerja_id' => $data['instansiKerjaId'],
    //                 'instansi_kerja_nama' => $data['instansiKerjaNama'],
    //                 'instansi_kerja_kode_cepat' => $data['instansiKerjaKodeCepat'],
    //                 'satuan_kerja_kerja_id' => $data['satuanKerjaKerjaId'],
    //                 'satuan_kerja_kerja_nama' => $data['satuanKerjaKerjaNama'],
    //                 'unor_id' => $data['unorId'],
    //                 'unor_nama' => $data['unorNama'],
    //                 'unor_induk_id' => $data['unorIndukId'],
    //                 'unor_induk_nama' => $data['unorIndukNama'],
    //                 'jenis_jabatan_id' => $data['jenisJabatanId'],
    //                 'jenis_jabatan' => $data['jenisJabatan'],
    //                 'jabatan_nama' => $data['jabatanNama'],
    //                 'jabatan_struktural_id' => $data['jabatanStrukturalId'],
    //                 'jabatan_struktural_nama' => $data['jabatanStrukturalNama'],
    //                 'jabatan_fungsional_id' => $data['jabatanFungsionalId'],
    //                 'jabatan_fungsional_nama' => $data['jabatanFungsionalNama'],
    //                 'jabatan_fungsional_umum_id' => $data['jabatanFungsionalUmumId'],
    //                 'jabatan_fungsional_umum_nama' => $data['jabatanFungsionalUmumNama'],
    //                 'tmt_jabatan' => $data['tmtJabatan'],
    //                 'lokasi_kerja_id' => $data['lokasiKerjaId'],
    //                 'lokasi_kerja' => $data['lokasiKerja'],
    //                 'gol_ruang_awal_id' => $data['golRuangAwalId'],
    //                 'gol_ruang_awal' => $data['golRuangAwal'],
    //                 'gol_ruang_akhir_id' => $data['golRuangAkhirId'],
    //                 'gol_ruang_akhir' => $data['golRuangAkhir'],
    //                 'tmt_gol_akhir' => $data['tmtGolAkhir'],
    //                 'masa_kerja' => $data['masaKerja'],
    //                 'eselon' => $data['eselon'],
    //                 'eselon_id' => $data['eselonId'],
    //                 'eselon_level' => $data['eselonLevel'],
    //                 'tmt_eselon' => $data['tmtEselon'],
    //                 'gaji_pokok' => $data['gajiPokok'],
    //                 'kpkn_id' => $data['kpknId'],
    //                 'kpkn_nama' => $data['kpknNama'],
    //                 'ktua_id' => $data['ktuaId'],
    //                 'taspen_id' => $data['taspenId'],
    //                 'taspen_nama' => $data['taspenNama'],
    //                 'jenis_kawin_id' => $data['jenisKawinId'],
    //                 'status_perkawinan' => $data['statusPerkawinan'],
    //                 'status_hidup' => $data['statusHidup'],
    //                 'tanggal_surat_keterangan_dokter' => $data['tglSuratKeteranganDokter'],
    //                 'no_surat_keterangan_dokter' => $data['noSuratKeteranganDokter'],
    //                 'jumlah_istri_suami' => $data['jumlahIstriSuami'],
    //                 'jumlah_anak' => $data['jumlahAnak'],
    //                 'no_surat_keterangan_bebas_narkoba' => $data['noSuratKeteranganBebasNarkoba'],
    //                 'tanggal_surat_keterangan_bebas_narkoba' => $data['tglSuratKeteranganBebasNarkoba'],
    //                 'skck' => $data['skck'],
    //                 'tanggal_skck' => $data['tglSkck'],
    //                 'akte_kelahiran' => $data['akteKelahiran'],
    //                 'akte_meninggal' => $data['akteMeninggal'],
    //                 'tanggal_meninggal' => $data['tglMeninggal'],
    //                 'no_npwp' => $data['noNpwp'],
    //                 'tanggal_npwp' => $data['tglNpwp'],
    //                 'no_askes' => $data['noAskes'],
    //                 'bpjs' => $data['bpjs'],
    //                 'kode_pos' => $data['kodePos'],
    //                 'no_spmt' => $data['noSpmt'],
    //                 'no_taspen' => $data['noTaspen'],
    //                 'bahasa' => $data['bahasa'],
    //                 'kppn_id' => $data['kppnId'],
    //                 'kppn_nama' => $data['kppnNama'],
    //                 'pangkat_akhir' => $data['pangkatAkhir'],
    //                 'tanggal_sttpl' => $data['tglSttpl'],
    //                 'no_sttpl' => $data['nomorSttpl'],
    //                 'no_sk_cpns' => $data['nomorSkCpns'],
    //                 'no_sk_pns' => $data['nomorSkPns'],
    //                 'jenjang' => $data['jenjang'],
    //                 'jabatan_asn' => $data['jabatanAsn'],
    //                 'kartu_asn' => $data['kartuAsn'],
    //         ]
    //     );
    // }

    public function handle(BknDataUtamaService $service, \App\Services\TelegramService $telegram): void
    {
        if ($this->batch() && $this->batch()->cancelled()) {
            return;
        }

        // 1️⃣ LOG MULAI
        Log::info('[BKN] MULAI SYNC', [
            'nip' => $this->nip
        ]);

        try {
            // 2️⃣ HIT API BKN
            $data = $service->getByNip($this->nip);

            // VALIDASI WAJIB
            if (empty($data['nipBaru'])) {
                throw new \Exception('nipBaru kosong dari API BKN');
            }

            // 3️⃣ SIMPAN / UPDATE DB
            DataUtama::updateOrCreate(
                ['nip_baru' => $data['nipBaru']],
                [
                    'id'             => $data['id'],
                    'nip_baru'       => $data['nipBaru'],
                    'nip_lama'       => $data['nipLama'],
                    'nama'           => $data['nama'],
                    'gelar_depan'    => $data['gelarDepan'],
                    'gelar_belakang' => $data['gelarBelakang'],
                    'tempat_lahir' => $data['tempatLahir'],
                    'tempat_lahir_id' => $data['tempatLahirId'],
                    'tanggal_lahir' => $data['tglLahir'],
                    'agama'          => $data['agama'],
                    'agama_id'          => $data['agamaId'],
                    'email'          => $data['email'],
                    'nik'            => $data['nik'],
                    'alamat'            => $data['alamat'],
                    'no_hp'            => $data['noHp'],
                    'no_telpon' => $data['noTelp'],
                    'jenis_pegawai_id' => $data['jenisPegawaiId'],
                    'status_pegawai' => $data['statusPegawai'],
                    'kedudukan_pns_id' => $data['kedudukanPnsId'],
                    'kedudukan_pns_nama' => $data['kedudukanPnsNama'],
                    'jenis_kelamin' => $data['jenisKelamin'],
                    'jenis_id_dokumen_id' => $data['jenisIdDokumenId'],
                    'jenis_id_dokumen_nama' => $data['jenisIdDokumenNama'],
                    'nomor_id_document' => $data['nomorIdDocument'],
                    'no_seri_karpeg' => $data['noSeriKarpeg'],
                    'tk_pendidikan_terakhir_id' => $data['tkPendidikanTerakhirId'],
                    'tk_pendidikan_terakhir' => $data['tkPendidikanTerakhir'],
                    'pendidikan_terakhir_id' => $data['pendidikanTerakhirId'],
                    'tahun_lulus' => $data['tahunLulus'],
                    'tmt_pns' => $data['tmtPns'],
                    'tanggal_sk_pns' => $data['tglSkPns'],
                    'tmt_cpns' => $data['tmtCpns'],
                    'tanggal_sk_cpns' => $data['tglSkCpns'],
                    'instansi_induk_id' => $data['instansiIndukId'],
                    'instansi_induk_nama' => $data['instansiIndukNama'],
                    'satuan_kerja_induk_id' => $data['satuanKerjaIndukId'],
                    'satuan_kerja_induk_nama' => $data['satuanKerjaIndukNama'],
                    'kanreg_id' => $data['kanregId'],
                    'kanreg_nama' => $data['kanregNama'],
                    'instansi_kerja_id' => $data['instansiKerjaId'],
                    'instansi_kerja_nama' => $data['instansiKerjaNama'],
                    'instansi_kerja_kode_cepat' => $data['instansiKerjaKodeCepat'],
                    'satuan_kerja_kerja_id' => $data['satuanKerjaKerjaId'],
                    'satuan_kerja_kerja_nama' => $data['satuanKerjaKerjaNama'],
                    'unor_id' => $data['unorId'],
                    'unor_nama' => $data['unorNama'],
                    'unor_induk_id' => $data['unorIndukId'],
                    'unor_induk_nama' => $data['unorIndukNama'],
                    'jenis_jabatan_id' => $data['jenisJabatanId'],
                    'jenis_jabatan' => $data['jenisJabatan'],
                    'jabatan_nama' => $data['jabatanNama'],
                    'jabatan_struktural_id' => $data['jabatanStrukturalId'],
                    'jabatan_struktural_nama' => $data['jabatanStrukturalNama'],
                    'jabatan_fungsional_id' => $data['jabatanFungsionalId'],
                    'jabatan_fungsional_nama' => $data['jabatanFungsionalNama'],
                    'jabatan_fungsional_umum_id' => $data['jabatanFungsionalUmumId'],
                    'jabatan_fungsional_umum_nama' => $data['jabatanFungsionalUmumNama'],
                    'tmt_jabatan' => $data['tmtJabatan'],
                    'lokasi_kerja_id' => $data['lokasiKerjaId'],
                    'lokasi_kerja' => $data['lokasiKerja'],
                    'gol_ruang_awal_id' => $data['golRuangAwalId'],
                    'gol_ruang_awal' => $data['golRuangAwal'],
                    'gol_ruang_akhir_id' => $data['golRuangAkhirId'],
                    'gol_ruang_akhir' => $data['golRuangAkhir'],
                    'tmt_gol_akhir' => $data['tmtGolAkhir'],
                    'masa_kerja' => $data['masaKerja'],
                    'eselon' => $data['eselon'],
                    'eselon_id' => $data['eselonId'],
                    'eselon_level' => $data['eselonLevel'],
                    'tmt_eselon' => $data['tmtEselon'],
                    'gaji_pokok' => $data['gajiPokok'],
                    'kpkn_id' => $data['kpknId'],
                    'kpkn_nama' => $data['kpknNama'],
                    'ktua_id' => $data['ktuaId'],
                    'taspen_id' => $data['taspenId'],
                    'taspen_nama' => $data['taspenNama'],
                    'jenis_kawin_id' => $data['jenisKawinId'],
                    'status_perkawinan' => $data['statusPerkawinan'],
                    'status_hidup' => $data['statusHidup'],
                    'tanggal_surat_keterangan_dokter' => $data['tglSuratKeteranganDokter'],
                    'no_surat_keterangan_dokter' => $data['noSuratKeteranganDokter'],
                    'jumlah_istri_suami' => $data['jumlahIstriSuami'],
                    'jumlah_anak' => $data['jumlahAnak'],
                    'no_surat_keterangan_bebas_narkoba' => $data['noSuratKeteranganBebasNarkoba'],
                    'tanggal_surat_keterangan_bebas_narkoba' => $data['tglSuratKeteranganBebasNarkoba'],
                    'skck' => $data['skck'],
                    'tanggal_skck' => $data['tglSkck'],
                    'akte_kelahiran' => $data['akteKelahiran'],
                    'akte_meninggal' => $data['akteMeninggal'],
                    'tanggal_meninggal' => $data['tglMeninggal'],
                    'no_npwp' => $data['noNpwp'],
                    'tanggal_npwp' => $data['tglNpwp'],
                    'no_askes' => $data['noAskes'],
                    'bpjs' => $data['bpjs'],
                    'kode_pos' => $data['kodePos'],
                    'no_spmt' => $data['noSpmt'],
                    'no_taspen' => $data['noTaspen'],
                    'bahasa' => $data['bahasa'],
                    'kppn_id' => $data['kppnId'],
                    'kppn_nama' => $data['kppnNama'],
                    'pangkat_akhir' => $data['pangkatAkhir'],
                    'tanggal_sttpl' => $data['tglSttpl'],
                    'no_sttpl' => $data['nomorSttpl'],
                    'no_sk_cpns' => $data['nomorSkCpns'],
                    'no_sk_pns' => $data['nomorSkPns'],
                    'jenjang' => $data['jenjang'],
                    'jabatan_asn' => $data['jabatanAsn'],
                    'kartu_asn' => $data['kartuAsn'],
                ]
            );

            // 4️⃣ LOG SUKSES
            Log::info('[BKN] SUKSES SYNC', [
                'nip' => $this->nip
            ]);

            // UPDATE LAST SYNCED
            DataUtama::where('nip_baru', $this->nip)->update(['last_synced_at' => now()]);
        } catch (\Throwable $e) {

            // 5️⃣ LOG GAGAL
            Log::error('[BKN] GAGAL SYNC', [
                'nip'   => $this->nip,
                'error' => $e->getMessage()
            ]);

            $telegram->sendMessage("❌ *GAGAL SYNC BKN* \nNIP: `{$this->nip}`\nError: {$e->getMessage()}");

            // WAJIB dilempar agar masuk failed_jobs
            throw $e;
        }
    }

    private function formatTanggal(?string $tgl): ?string
    {
        if (!$tgl) return null;
        return \Carbon\Carbon::createFromFormat('d-m-Y', $tgl)->format('Y-m-d');
        Log::info('SIAP SIMPAN DB');
    }
}
