<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\MstAction;
use App\Models\MstTag;
use App\Models\Privilege\MstPrivilege;
use App\Models\Privilege\MstRole;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    private $DEV,
        $SPA,
        $EXT,
        $MKH,
        $PKG,
        $KEX,
        $AFO,
        $CSV,
        $BLT,
        $ADM;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        $gender = rand(0, 1);
        User::insert([
            'username' => Fake('id_ID')->name($gender ? 'male' : 'female'),
            'name' => Fake('id_ID')->name($gender ? 'male' : 'female'),
            'email' => Fake()->email(),
            'password' => Hash::make('@password123'),
        ]);

        $this->addActions();
        $this->addRoles();
        $this->mapRoles();

        // $this->executive();
        $this->superAdmin();
        $this->krsMkh();
        $this->krsPkg();
        $this->krsExp();
        $this->fo();
        $this->ukmData();
        $this->blut();
        $this->administrative();
        $this->tags();
    }

    private function addActions():void{
        MstAction::insert(
            [
                [
                    'name'  => 'Create',
                    'detail' => '[insert] any data and/or file to database and user file directory'
                ],
                [
                    'name'  => 'Read',
                    'detail' => '[read] any data and/or file from database and user file directory'
                ],
                [
                    'name'  => 'Update',
                    'detail' => '[update] any data and/or file from database and user file directory'
                ],
                [
                    'name'  => 'Delete',
                    'detail' => '[delete] any data and/or file from database and user file directory'
                ],
            ]
        );
    }

    private function addRoles(): void
    {
        MstRole::insert(
            [
                [
                    'name'  => 'developer',
                    'detail' => 'semua hak akses untuk keperluan pengembangan'
                ],
                [
                    'name'  => 'superadmin',
                    'detail' => 'mengonfigurasi data semua pegawai'
                ],
                [
                    'name'  => 'eksekutif',
                    'detail' => 'melihat data dan statistik untuk kepentingan informasi'
                ],
                [
                    'name'  => 'kurator markethub',
                    'detail' => 'mengurasi produk Markethub'
                ],
                [
                    'name'  => 'kurator PKGYIA',
                    'detail' => 'mengurasi produk PKGYIA'
                ],
                [
                    'name'  => 'kurator ekspor',
                    'detail' => 'mengurasi produk Ekspor'
                ],
                [
                    'name'  => 'admin free ongkir',
                    'detail' => 'mengurus permintaan free ongkir'
                ],
                [
                    'name'  => 'olah data umkm',
                    'detail' => 'mengakses data ukm dan data-data yang akan dibutuhkan untuk melayani UKM'
                ],
                [
                    'name'  => 'BLUT',
                    'detail' => 'layanan usaha terpadu UKM'
                ],
                [
                    'name'  => 'Administratif',
                    'detail' => 'administratif dinas'
                ],
            ]
        );
    }

    private function mapRoles() : void {
        $this->DEV = MstRole::select('id')->where('name', '=', 'developer')->pluck('id')->first();
        $this->SPA = MstRole::select('id')->where('name', '=', 'superadmin')->pluck('id')->first();
        $this->EXT = MstRole::select('id')->where('name', '=', 'eksekutif')->pluck('id')->first();
        $this->MKH = MstRole::select('id')->where('name', '=', 'kurator markethub')->pluck('id')->first();
        $this->PKG = MstRole::select('id')->where('name', '=', 'kurator PKGYIA')->pluck('id')->first();
        $this->KEX = MstRole::select('id')->where('name', '=', 'Kurator Ekspor')->pluck('id')->first();
        $this->AFO = MstRole::select('id')->where('name', '=', 'Admin Free Ongkir')->pluck('id')->first();
        $this->CSV = MstRole::select('id')->where('name', '=', 'olah data umkm')->pluck('id')->first();
        $this->BLT = MstRole::select('id')->where('name', '=', 'BLUT')->pluck('id')->first();
        $this->ADM = MstRole::select('id')->where('name', '=', 'Administratif')->pluck('id')->first();
    }

    private function executive(): void
    {
        MstPrivilege::insert(
            [ // eksekutif
                [
                    'mst_role_id'   => $this->EXT,
                    'mst_action_id' => 2,
                    'name'          => 'lihat kinerja kurasi MKH',
                    'detail'        => 'melihat statistik kinerja kurasi MKH'
                ],
                [
                    'mst_role_id'   => $this->EXT,
                    'mst_action_id' => 2,
                    'name'          => 'lihat kinerja kurasi PKG',
                    'detail'        => 'melihat statistik kinerja kurasi PKGYIA'
                ],
                [
                    'mst_role_id'   => $this->EXT,
                    'mst_action_id' => 2,
                    'name'          => 'lihat kinerja kurasi Ekspor',
                    'detail'        => 'melihat statistik kinerja kurasi ekspor'
                ],
            ]
        );
    }

    private function superAdmin(): void
    {
        MstPrivilege::insert(
            [ // dev & spa
                [
                    'mst_role_id'   => $this->SPA,
                    'name'          => 'data pegawai',
                    'detail'        => 'data umum pegawai'
                ],
            ]
        );
    }

    private function krsMkh(): void
    {
        MstPrivilege::insert(
            [ // MKH
                [
                    'mst_role_id'   => $this->MKH,
                    'name'          => 'produk kurasi markethub',
                    'detail'        => 'mengajukan produk untuk kurasi markethub',
                    'deleted_at'    => null
                ],
                [
                    'mst_role_id'   => $this->EXT,
                    'name'          => 'statistik markethub',
                    'detail'        => 'data statistik markethub',
                    'deleted_at'    => null
                ]
            ]
        );
    }

    private function krsPkg(): void
    {
        MstPrivilege::insert(
            [ // PKGYIA
                [
                    'mst_role_id'   => $this->PKG,
                    'name'          => 'produk verifikasi PKGYIA',
                    'detail'        => 'data produk verifikasi PKGYIA',
                    'deleted_at'    => null
                ],
                [
                    'mst_role_id'   => $this->PKG,
                    'name'          => 'Produk Kurasi PKGYIA',
                    'detail'        => 'data produk kurasi PKGYIA',
                    'deleted_at'    => null
                ],
                [
                    'mst_role_id'   => $this->PKG,
                    'name'          => 'Produk qc PKGYIA',
                    'detail'        => 'data produk qc PKGYIA',
                    'deleted_at'    => null
                ],
                [
                    'mst_role_id'   => $this->EXT,
                    'name'          => 'Statistik PKGYIA',
                    'detail'        => 'data statistik PKGYIA',
                    'deleted_at'    => null
                ]
            ]
        );
    }


    private function krsExp(): void
    {
        MstPrivilege::insert(
            [ // Ekspor
                [
                    'mst_role_id'   => $this->KEX,
                    'name'          => 'produk kurasi ekspor',
                    'detail'        => 'data produk kurasi ekspor',
                    'deleted_at'    => null
                ],
                [
                    'mst_role_id'   => $this->EXT,
                    'name'          => 'statistik ekspor',
                    'detail'        => 'data statistik ekspor',
                    'deleted_at'    => null
                ]
            ]
        );
    }

    private function fo(): void
    {
        MstPrivilege::insert(
            [ // AFO
                [
                    'mst_role_id'   => $this->AFO,
                    'name'          => 'order free ongkir',
                    'detail'        => 'Data order Free Ongkir',
                    'deleted_at'    => null
                ],
                [
                    'mst_role_id'   => $this->EXT,
                    'name'          => 'statistik order free ongkir',
                    'detail'        => 'data statistik free ongkir',
                    'deleted_at'    => null
                ],
            ]
        );
    }

    private function ukmData(): void
    {
        MstPrivilege::insert(
            [ // CSV
                [
                    'mst_role_id'   => $this->CSV,
                    'name'          => 'pengajuan lupa password',
                    'detail'        => 'daftar pengajuan lupa password',
                    'deleted_at'    => null
                ],
                [
                    'mst_role_id'   => $this->CSV,
                    'name'          => 'data umkm',
                    'detail'        => 'akses data tertentu dari UMKM',
                    'deleted_at'    => null
                ]
            ]
        );
    }

    private function blut(): void
    {
        MstPrivilege::insert(
            [ // BLT
                [
                    'mst_role_id'   => $this->BLT,
                    'name'          => 'statistik BLUT',
                    'detail'        => 'data statistik BLUT',
                    'deleted_at'    => null
                ],
                [
                    'mst_role_id'   => $this->BLT,
                    'name'          => 'Pendampingan BLUT',
                    'detail'        => 'data Pendampingan BLUT', // untuk kegiatan kumkm tunggal
                    'deleted_at'    => null
                ],
                // [
                //     'mst_role_id'   => $this->BLT,
                //     'name'          => 'kegiatan BLUT',
                //     'detail'        => 'data kegiatan BLUT', // untuk kegiatan banyak kumkm
                //     'deleted_at'    => null
                // ],
                // [
                //     'mst_role_id'   => $this->BLT,
                //     'name'          => 'jadwal kegiatan BLUT',
                //     'detail'        => 'data jadwal kegiatan BLUT', // untuk kegiatan banyak kumkm
                //     'deleted_at'    => null
                // ],
            ]
        );
    }

    private function administrative(): void
    {
        MstPrivilege::insert(
            [ // BLT
                [
                    'mst_role_id'   => $this->ADM,
                    'name'          => 'data kegiatan',
                    'detail'        => 'data daftar kegiatan',
                    'deleted_at'    => null
                ],
                [
                    'mst_role_id'   => $this->ADM,
                    'name'          => 'data jadwal kegiatan',
                    'detail'        => 'penjadwalan kegiatan',
                    'deleted_at'    => null
                ],
            ]
        );
    }

    private function tags(): void
    {
        MstTag::insert(
            [
                [
                    'name' => 'test',
                    'default_color' => null,
                    'system_tag_since' => Carbon::now()
                ],
                [
                    'name' => 'proses kurasi markethub',
                    'default_color' => "#0000ff",
                    'system_tag_since' => Carbon::now()
                ],
                [
                    'name' => 'lolos kurasi markethub',
                    'default_color' => "#00ff00",
                    'system_tag_since' => Carbon::now()
                ],
                [
                    'name' => 'belum lolos kurasi markethub',
                    'default_color' => "#ff0000",
                    'system_tag_since' => Carbon::now()
                ],
                [
                    'name' => 'proses verifikasi pkgyia',
                    'default_color' => "#0000ff",
                    'system_tag_since' => Carbon::now()
                ],
                [
                    'name' => 'lolos verifikasi pkgyia',
                    'default_color' => "#00ff00",
                    'system_tag_since' => Carbon::now()
                ],
                [
                    'name' => 'belum lolos verifikasi pkgyia',
                    'default_color' => "#ff0000",
                    'system_tag_since' => Carbon::now()
                ],
                [
                    'name' => 'proses kurasi pkgyia',
                    'default_color' => "#0000ff",
                    'system_tag_since' => Carbon::now()
                ],
                [
                    'name' => 'lolos kurasi pkgyia',
                    'default_color' => "#00ff00",
                    'system_tag_since' => Carbon::now()
                ],
                [
                    'name' => 'belum lolos kurasi pkgyia',
                    'default_color' => "#ff0000",
                    'system_tag_since' => Carbon::now()
                ],
                [
                    'name' => 'proses QC pkgyia',
                    'default_color' => "#0000ff",
                    'system_tag_since' => Carbon::now()
                ],
                [
                    'name' => 'lolos QC pkgyia',
                    'default_color' => "#00ff00",
                    'system_tag_since' => Carbon::now()
                ],
                [
                    'name' => 'belum lolos QC pkgyia',
                    'default_color' => "#ff0000",
                    'system_tag_since' => Carbon::now()
                ],
                [
                    'name' => 'proses kurasi ekspor',
                    'default_color' => "#0000ff",
                    'system_tag_since' => Carbon::now()
                ],
                [
                    'name' => 'lolos kurasi ekspor',
                    'default_color' => "#00ff00",
                    'system_tag_since' => Carbon::now()
                ],
                [
                    'name' => 'belum lolos kurasi ekspor',
                    'default_color' => "#ff0000",
                    'system_tag_since' => Carbon::now()
                ],
            ]
        );
    }
}
