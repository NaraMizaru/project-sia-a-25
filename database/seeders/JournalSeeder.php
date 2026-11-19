<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\JournalEntry;
use Illuminate\Database\Seeder;

class JournalSeeder extends Seeder
{
    public function run()
    {
        if (JournalEntry::count() > 0) {
            return;
        }

        $accounts = Account::pluck('id', 'code');

        $entries = [
            [
                'date' => '2026-11-01',
                'reference' => 'JU-001',
                'description' => 'Setoran modal awal pemilik ke kas perusahaan',
                'details' => [
                    ['code' => '101', 'debit' => 25000000, 'credit' => 0],
                    ['code' => '301', 'debit' => 0, 'credit' => 25000000],
                ],
            ],
            [
                'date' => '2026-11-02',
                'reference' => 'JU-002',
                'description' => 'Pembelian perlengkapan kantor secara tunai',
                'details' => [
                    ['code' => '103', 'debit' => 1500000, 'credit' => 0],
                    ['code' => '101', 'debit' => 0, 'credit' => 1500000],
                ],
            ],
            [
                'date' => '2026-11-03',
                'reference' => 'JU-003',
                'description' => 'Pembelian perlengkapan tambahan secara kredit',
                'details' => [
                    ['code' => '103', 'debit' => 2000000, 'credit' => 0],
                    ['code' => '201', 'debit' => 0, 'credit' => 2000000],
                ],
            ],
            [
                'date' => '2026-11-05',
                'reference' => 'JU-004',
                'description' => 'Penerimaan pendapatan jasa konsultasi tunai',
                'details' => [
                    ['code' => '101', 'debit' => 6500000, 'credit' => 0],
                    ['code' => '401', 'debit' => 0, 'credit' => 6500000],
                ],
            ],
            [
                'date' => '2026-11-07',
                'reference' => 'JU-005',
                'description' => 'Penyelesaian jasa kepada klien secara kredit',
                'details' => [
                    ['code' => '102', 'debit' => 3000000, 'credit' => 0],
                    ['code' => '401', 'debit' => 0, 'credit' => 3000000],
                ],
            ],
            [
                'date' => '2026-11-10',
                'reference' => 'JU-006',
                'description' => 'Pembayaran tagihan beban listrik bulan berjalan',
                'details' => [
                    ['code' => '502', 'debit' => 450000, 'credit' => 0],
                    ['code' => '101', 'debit' => 0, 'credit' => 450000],
                ],
            ],
            [
                'date' => '2026-11-12',
                'reference' => 'JU-007',
                'description' => 'Pembayaran sebagian utang usaha kepada pemasok',
                'details' => [
                    ['code' => '201', 'debit' => 1000000, 'credit' => 0],
                    ['code' => '101', 'debit' => 0, 'credit' => 1000000],
                ],
            ],
            [
                'date' => '2026-11-15',
                'reference' => 'JU-008',
                'description' => 'Pembayaran beban gaji karyawan',
                'details' => [
                    ['code' => '501', 'debit' => 2500000, 'credit' => 0],
                    ['code' => '101', 'debit' => 0, 'credit' => 2500000],
                ],
            ],
            [
                'date' => '2026-11-18',
                'reference' => 'JU-009',
                'description' => 'Pengambilan prive oleh pemilik untuk keperluan pribadi',
                'details' => [
                    ['code' => '302', 'debit' => 500000, 'credit' => 0],
                    ['code' => '101', 'debit' => 0, 'credit' => 500000],
                ],
            ],
        ];

        foreach ($entries as $entryData) {
            $entry = JournalEntry::create([
                'date' => $entryData['date'],
                'reference' => $entryData['reference'],
                'description' => $entryData['description'],
            ]);

            foreach ($entryData['details'] as $detail) {
                $entry->details()->create([
                    'account_id' => $accounts[$detail['code']],
                    'debit' => $detail['debit'],
                    'credit' => $detail['credit'],
                ]);
            }
        }
    }
}
