<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Privilege\MstPrivilege;
use App\Models\Privilege\MstSector;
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

        MstSector::insert(
            [
                [
                    'name'  => 'Developer',
                    'detail' => 'semua hak akses untuk keperluan pengembangan'
                ],
                [
                    'name'  => 'Superadmin',
                    'detail' => 'mengonfigurasi data semua pegawai'
                ],
                [
                    'name'  => 'Eksekutif',
                    'detail' => 'melihat data dan statistik untuk kepentingan informasi'
                ],
                [
                    'name'  => 'Kurator Markethub',
                    'detail' => 'mengurasi produk Markethub'
                ],
                [
                    'name'  => 'Kurator PKGYIA',
                    'detail' => 'mengurasi produk PKGYIA'
                ],
                [
                    'name'  => 'Kurator Ekspor',
                    'detail' => 'mengurasi produk Ekspor'
                ],
                [
                    'name'  => 'Admin Free Ongkir',
                    'detail' => 'Mengurus permintaan free ongkir'
                ],
                [
                    'name'  => 'Customer Service',
                    'detail' => 'Mengakses data ukm dan data-data yang akan dibutuhkan untuk melayani UKM'
                ],
            ]
        );

        $DEV = MstSector::select('id')->where('name', '=', 'Developer')->pluck('id')->first();

        $SPA = MstSector::select('id')->where('name', '=', 'Superadmin')->pluck('id')->first();
        MstPrivilege::insert(
            [ // dev & spa
                [ // 1
                    'mst_sector_id' => $SPA,
                    'mst_action_id' => 2,
                    'name'          => 'edit data pegawai',
                    'detail'        => 'mengedit data umum pegawai'
                ],
                [ // 2
                    'mst_sector_id' => $SPA,
                    'mst_action_id' => 2,
                    'name'          => 'lihat data pegawai',
                    'detail'        => 'melihat data umum pegawai'
                ],
            ]
        );

        $EXT = MstSector::select('id')->where('name', '=', 'Superadmin')->pluck('id')->first();
        MstPrivilege::insert(
            [ // eksekutif
                [
                    'mst_sector_id' => $EXT,
                    'mst_action_id' => 2,
                    'name'          => 'lihat kinerja kurasi MKH',
                    'detail'        => 'melihat statistik kinerja kurasi MKH'
                ],
                [
                    'mst_sector_id' => $EXT,
                    'mst_action_id' => 2,
                    'name'          => 'lihat kinerja kurasi PKG',
                    'detail'        => 'melihat statistik kinerja kurasi PKGYIA'
                ],
                [
                    'mst_sector_id' => $EXT,
                    'mst_action_id' => 2,
                    'name'          => 'lihat kinerja kurasi Ekspor',
                    'detail'        => 'melihat statistik kinerja kurasi ekspor'
                ],
            ]
        );

        $MKH = MstSector::select('id')->where('name', '=', 'Kurator Markethub')->pluck('id')->first();
        MstPrivilege::insert(
            [ // MKH
                [
                    'mst_sector_id' => $MKH,
                    'mst_action_id' => 1, // create
                    'name'          => 'Ajukan Produk Kurasi MKH',
                    'detail'        => 'Mengajukan produk untuk kurasi MKH',
                    'deleted_at'    => Carbon::now()
                ],
                [
                    'mst_sector_id' => $MKH,
                    'mst_action_id' => 2, // read
                    'name'          => 'Lihat Produk Kurasi MKH',
                    'detail'        => 'Melihat daftar produk diajukan kurasi MKH',
                    'deleted_at'    => null
                ],
                [
                    'mst_sector_id' => $MKH,
                    'mst_action_id' => 3, // update
                    'name'          => 'Update Produk Kurasi MKH',
                    'detail'        => 'Mengupdate produk diajukan kurasi MKH',
                    'deleted_at'    => null
                ],
                [
                    'mst_sector_id' => $MKH,
                    'mst_action_id' => 4, // delete
                    'name'          => 'Hapus Produk Kurasi MKH',
                    'detail'        => 'Menghapus produk diajukan kurasi MKH',
                    'deleted_at'    => Carbon::now()
                ],
            ]
        );

        $PKG = MstSector::select('id')->where('name', '=', 'Kurator PKGYIA')->pluck('id')->first();
        MstPrivilege::insert(
            [ // PKGYIA
                [
                    'mst_sector_id' => $PKG,
                    'mst_action_id' => 1, // create
                    'name'          => 'Ajukan Produk Kurasi PKG',
                    'detail'        => 'Mengajukan produk untuk kurasi PKG',
                    'deleted_at'    => Carbon::now()
                ],
                [
                    'mst_sector_id' => $PKG,
                    'mst_action_id' => 2, // read
                    'name'          => 'Lihat Produk Verifikasi PKG',
                    'detail'        => 'Melihat daftar produk diajukan verifikasi PKG',
                    'deleted_at'    => null
                ],
                [
                    'mst_sector_id' => $PKG,
                    'mst_action_id' => 2, // read
                    'name'          => 'Lihat Produk Kurasi PKG',
                    'detail'        => 'Melihat daftar produk diajukan kurasi PKG',
                    'deleted_at'    => null
                ],
                [
                    'mst_sector_id' => $PKG,
                    'mst_action_id' => 2, // read
                    'name'          => 'Lihat Produk QC PKG',
                    'detail'        => 'Melihat daftar produk diajukan QC PKG',
                    'deleted_at'    => null
                ],
                [
                    'mst_sector_id' => $PKG,
                    'mst_action_id' => 3, // update
                    'name'          => 'Update Produk Verifikasi PKG',
                    'detail'        => 'Mengupdate produk diajukan verifikasi PKG',
                    'deleted_at'    => null
                ],
                [
                    'mst_sector_id' => $PKG,
                    'mst_action_id' => 3, // update
                    'name'          => 'Update Produk Kurasi PKG',
                    'detail'        => 'Mengupdate produk diajukan kurasi PKG',
                    'deleted_at'    => null
                ],
                [
                    'mst_sector_id' => $PKG,
                    'mst_action_id' => 3, // update
                    'name'          => 'Update Produk QC PKG',
                    'detail'        => 'Mengupdate produk diajukan QC PKG',
                    'deleted_at'    => null
                ],
                [
                    'mst_sector_id' => $PKG,
                    'mst_action_id' => 4, // delete
                    'name'          => 'Hapus Produk Verifikasi PKG',
                    'detail'        => 'Menghapus produk diajukan verifikasi PKG',
                    'deleted_at'    => Carbon::now()
                ],
                [
                    'mst_sector_id' => $PKG,
                    'mst_action_id' => 4, // delete
                    'name'          => 'Hapus Produk Kurasi PKG',
                    'detail'        => 'Menghapus produk diajukan kurasi PKG',
                    'deleted_at'    => Carbon::now()
                ],
                [
                    'mst_sector_id' => $PKG,
                    'mst_action_id' => 4, // delete
                    'name'          => 'Hapus Produk QC PKG',
                    'detail'        => 'Menghapus produk diajukan QC PKG',
                    'deleted_at'    => Carbon::now()
                ],
            ]
        );

        $KEX = MstSector::select('id')->where('name', '=', 'Kurator Ekspor')->pluck('id')->first();
        MstPrivilege::insert(
            [ // Ekspor
                [
                    'mst_sector_id' => $KEX,
                    'mst_action_id' => 1, // create
                    'name'          => 'Ajukan Produk Kurasi ekspor',
                    'detail'        => 'Mengajukan produk untuk kurasi ekspor',
                    'deleted_at'    => Carbon::now()
                ],
                [
                    'mst_sector_id' => $KEX,
                    'mst_action_id' => 2, // read
                    'name'          => 'Lihat Produk Kurasi ekspor',
                    'detail'        => 'Melihat daftar produk diajukan kurasi ekspor',
                    'deleted_at'    => null
                ],
                [
                    'mst_sector_id' => $KEX,
                    'mst_action_id' => 3, // update
                    'name'          => 'Update Produk Kurasi ekspor',
                    'detail'        => 'Mengupdate produk diajukan kurasi ekspor',
                    'deleted_at'    => null
                ],
                [
                    'mst_sector_id' => $KEX,
                    'mst_action_id' => 4, // delete
                    'name'          => 'Hapus Produk Kurasi ekspor',
                    'detail'        => 'Menghapus produk diajukan kurasi ekspor',
                    'deleted_at'    => Carbon::now()
                ],
            ]
        );

        $AFO = MstSector::select('id')->where('name', '=', 'Admin Free Ongkir')->pluck('id')->first();
        MstPrivilege::insert(
            [ // AFO
                [
                    'mst_sector_id' => $AFO,
                    'mst_action_id' => 1, // create
                    'name'          => 'Ajukan Order Free Ongkir',
                    'detail'        => 'Mengajukan order Free Ongkir',
                    'deleted_at'    => Carbon::now()
                ],
                [
                    'mst_sector_id' => $AFO,
                    'mst_action_id' => 2, // read
                    'name'          => 'Lihat Order Free Ongkir',
                    'detail'        => 'Melihat daftar order Free Ongkir',
                    'deleted_at'    => null
                ],
                [
                    'mst_sector_id' => $AFO,
                    'mst_action_id' => 3, // update
                    'name'          => 'Update Order Free Ongkir',
                    'detail'        => 'Mengupdate order Free Ongkir',
                    'deleted_at'    => null
                ],
                [
                    'mst_sector_id' => $AFO,
                    'mst_action_id' => 4, // delete
                    'name'          => 'Hapus Order Free Ongkir',
                    'detail'        => 'Menghapus order Free Ongkir',
                    'deleted_at'    => Carbon::now()
                ],
            ]
        );

        $CSV = MstSector::select('id')->where('name', '=', 'Customer Service')->pluck('id')->first();
        MstPrivilege::insert(
            [ // CSV
                [
                    'mst_sector_id' => $CSV,
                    'mst_action_id' => 2, // read
                    'name'          => 'Lihat Lupa Password',
                    'detail'        => 'Melihat daftar pengajuan lupa password',
                    'deleted_at'    => null
                ],
                [
                    'mst_sector_id' => $CSV,
                    'mst_action_id' => 3, // update
                    'name'          => 'Update Data UKM',
                    'detail'        => 'Mengupdate Data Tertentu dari UKM',
                    'deleted_at'    => null
                ]
            ]
        );
    }
}
