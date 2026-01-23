<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Privilege\MstPrivilege;
use App\Models\Privilege\MstRole;
use App\Models\MstAction;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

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

        MstAction::insert([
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
        ]);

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

        $DEV = MstRole::select('id')->where('name', '=', 'developer')->pluck('id')->first();

        $SPA = MstRole::select('id')->where('name', '=', 'superadmin')->pluck('id')->first();
        MstPrivilege::insert(
            [ // dev & spa
                [
                    'mst_role_id' => $SPA,
                    'name'          => 'data pegawai',
                    'detail'        => 'data umum pegawai'
                ],
            ]
        );

        $EXT = MstRole::select('id')->where('name', '=', 'eksekutif')->pluck('id')->first();
        // MstPrivilege::insert(
        //     [ // eksekutif
        //         [
        //             'mst_role_id' => $EXT,
        //             'mst_action_id' => 2,
        //             'name'          => 'lihat kinerja kurasi MKH',
        //             'detail'        => 'melihat statistik kinerja kurasi MKH'
        //         ],
        //         [
        //             'mst_role_id' => $EXT,
        //             'mst_action_id' => 2,
        //             'name'          => 'lihat kinerja kurasi PKG',
        //             'detail'        => 'melihat statistik kinerja kurasi PKGYIA'
        //         ],
        //         [
        //             'mst_role_id' => $EXT,
        //             'mst_action_id' => 2,
        //             'name'          => 'lihat kinerja kurasi Ekspor',
        //             'detail'        => 'melihat statistik kinerja kurasi ekspor'
        //         ],
        //     ]
        // );

        $MKH = MstRole::select('id')->where('name', '=', 'kurator markethub')->pluck('id')->first();
        MstPrivilege::insert(
            [ // MKH
                [
                    'mst_role_id' => $MKH,
                    'name'          => 'produk kurasi markethub',
                    'detail'        => 'mengajukan produk untuk kurasi markethub',
                    'deleted_at'    => null
                ],
                [
                    'mst_role_id'   => $EXT,
                    'name'          => 'statistik markethub',
                    'detail'        => 'data statistik markethub',
                    'deleted_at'    => null
                ]
            ]
        );

        $PKG = MstRole::select('id')->where('name', '=', 'kurator PKGYIA')->pluck('id')->first();
        MstPrivilege::insert(
            [ // PKGYIA
                [
                    'mst_role_id' => $PKG,
                    'name'          => 'produk verifikasi PKGYIA',
                    'detail'        => 'data produk verifikasi PKGYIA',
                    'deleted_at'    => null
                ],
                [
                    'mst_role_id' => $PKG,
                    'name'          => 'Produk Kurasi PKGYIA',
                    'detail'        => 'data produk kurasi PKGYIA',
                    'deleted_at'    => null
                ],
                [
                    'mst_role_id' => $PKG,
                    'name'          => 'Produk qc PKGYIA',
                    'detail'        => 'data produk qc PKGYIA',
                    'deleted_at'    => null
                ],
                [
                    'mst_role_id'   => $EXT,
                    'name'          => 'Statistik PKGYIA',
                    'detail'        => 'data statistik PKGYIA',
                    'deleted_at'    => null
                ]
            ]
        );

        $KEX = MstRole::select('id')->where('name', '=', 'Kurator Ekspor')->pluck('id')->first();
        MstPrivilege::insert(
            [ // Ekspor
                [
                    'mst_role_id' => $KEX,
                    'name'          => 'produk kurasi ekspor',
                    'detail'        => 'data produk kurasi ekspor',
                    'deleted_at'    => null
                ],
                [
                    'mst_role_id' => $EXT,
                    'name'          => 'statistik ekspor',
                    'detail'        => 'data statistik ekspor',
                    'deleted_at'    => null
                ]
            ]
        );

        $AFO = MstRole::select('id')->where('name', '=', 'Admin Free Ongkir')->pluck('id')->first();
        MstPrivilege::insert(
            [ // AFO
                [
                    'mst_role_id' => $AFO,
                    'name'          => 'order free ongkir',
                    'detail'        => 'Data order Free Ongkir',
                    'deleted_at'    => null
                ],
                [
                    'mst_role_id' => $EXT,
                    'name'          => 'statistik order free ongkir',
                    'detail'        => 'data statistik free ongkir',
                    'deleted_at'    => null
                ],
            ]
        );

        $CSV = MstRole::select('id')->where('name', '=', 'olah data umkm')->pluck('id')->first();
        MstPrivilege::insert(
            [ // CSV
                [
                    'mst_role_id' => $CSV,
                    'name'          => 'pengajuan lupa password',
                    'detail'        => 'daftar pengajuan lupa password',
                    'deleted_at'    => null
                ],
                [
                    'mst_role_id' => $CSV,
                    'name'          => 'data umkm',
                    'detail'        => 'akses data tertentu dari UMKM',
                    'deleted_at'    => null
                ]
            ]
        );

        $BLT = MstRole::select('id')->where('name', '=', 'BLUT')->pluck('id')->first();
        MstPrivilege::insert(
            [ // BLT
                [
                    'mst_role_id' => $BLT,
                    'name'          => 'statistik BLUT',
                    'detail'        => 'data statistik BLUT',
                    'deleted_at'    => null
                ],
                [
                    'mst_role_id' => $BLT,
                    'name'          => 'Pendampingan BLUT',
                    'detail'        => 'data Pendampingan BLUT', // untuk kegiatan kumkm tunggal
                    'deleted_at'    => null
                ],
                // [
                //     'mst_role_id' => $BLT,
                //     'name'          => 'kegiatan BLUT',
                //     'detail'        => 'data kegiatan BLUT', // untuk kegiatan banyak kumkm
                //     'deleted_at'    => null
                // ],
                // [
                //     'mst_role_id' => $BLT,
                //     'name'          => 'jadwal kegiatan BLUT',
                //     'detail'        => 'data jadwal kegiatan BLUT', // untuk kegiatan banyak kumkm
                //     'deleted_at'    => null
                // ],
            ]
        );

        $ADM = MstRole::select('id')->where('name', '=', 'Administratif')->pluck('id')->first();
        MstPrivilege::insert(
            [ // BLT
                [
                    'mst_role_id' => $ADM,
                    'name'          => 'data kegiatan',
                    'detail'        => 'data daftar kegiatan',
                    'deleted_at'    => null
                ],
                [
                    'mst_role_id' => $ADM,
                    'name'          => 'data jadwal kegiatan',
                    'detail'        => 'penjadwalan kegiatan',
                    'deleted_at'    => null
                ],
            ]
        );
    }
}
