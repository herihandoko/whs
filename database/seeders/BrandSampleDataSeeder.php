<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Brand;

class BrandSampleDataSeeder extends Seeder
{
    public function run()
    {
        $brands = [
            [
                'nama_brand' => 'Caterpillar',
                'keterangan' => 'Produsen peralatan konstruksi dan pertambangan terkemuka di dunia'
            ],
            [
                'nama_brand' => 'Komatsu',
                'keterangan' => 'Perusahaan Jepang yang memproduksi peralatan konstruksi dan pertambangan'
            ],
            [
                'nama_brand' => 'Hitachi',
                'keterangan' => 'Perusahaan teknologi Jepang yang memproduksi berbagai peralatan industri'
            ],
            [
                'nama_brand' => 'Volvo',
                'keterangan' => 'Produsen kendaraan komersial dan peralatan konstruksi dari Swedia'
            ],
            [
                'nama_brand' => 'Liebherr',
                'keterangan' => 'Perusahaan Jerman yang memproduksi crane dan peralatan konstruksi'
            ],
            [
                'nama_brand' => 'Doosan',
                'keterangan' => 'Perusahaan Korea Selatan yang memproduksi peralatan konstruksi'
            ],
            [
                'nama_brand' => 'Hyundai',
                'keterangan' => 'Produsen peralatan konstruksi dan kendaraan dari Korea Selatan'
            ],
            [
                'nama_brand' => 'JCB',
                'keterangan' => 'Produsen peralatan konstruksi dan pertanian dari Inggris'
            ],
            [
                'nama_brand' => 'Bobcat',
                'keterangan' => 'Produsen peralatan kompak untuk konstruksi dan pertanian'
            ],
            [
                'nama_brand' => 'Kubota',
                'keterangan' => 'Perusahaan Jepang yang memproduksi traktor dan peralatan pertanian'
            ],
            [
                'nama_brand' => 'Yanmar',
                'keterangan' => 'Produsen mesin diesel dan peralatan pertanian dari Jepang'
            ],
            [
                'nama_brand' => 'New Holland',
                'keterangan' => 'Produsen peralatan pertanian dan konstruksi'
            ],
            [
                'nama_brand' => 'Case',
                'keterangan' => 'Produsen peralatan pertanian dan konstruksi dari Amerika Serikat'
            ],
            [
                'nama_brand' => 'John Deere',
                'keterangan' => 'Produsen peralatan pertanian dan konstruksi terkemuka'
            ],
            [
                'nama_brand' => 'Mitsubishi',
                'keterangan' => 'Perusahaan Jepang yang memproduksi berbagai peralatan industri'
            ],
            [
                'nama_brand' => 'Sany',
                'keterangan' => 'Produsen peralatan konstruksi dari China'
            ],
            [
                'nama_brand' => 'XCMG',
                'keterangan' => 'Perusahaan China yang memproduksi peralatan konstruksi'
            ],
            [
                'nama_brand' => 'Zoomlion',
                'keterangan' => 'Produsen peralatan konstruksi dan pertanian dari China'
            ],
            [
                'nama_brand' => 'Terex',
                'keterangan' => 'Produsen peralatan pengangkat dan material handling'
            ],
            [
                'nama_brand' => 'Manitowoc',
                'keterangan' => 'Produsen crane dan peralatan pengangkat'
            ],
            [
                'nama_brand' => 'Grove',
                'keterangan' => 'Produsen mobile crane dan peralatan pengangkat'
            ],
            [
                'nama_brand' => 'Tadano',
                'keterangan' => 'Produsen crane dan peralatan pengangkat dari Jepang'
            ],
            [
                'nama_brand' => 'Kato',
                'keterangan' => 'Produsen crane dan peralatan pengangkat dari Jepang'
            ],
            [
                'nama_brand' => 'Kobelco',
                'keterangan' => 'Produsen excavator dan peralatan konstruksi dari Jepang'
            ]
        ];

        foreach ($brands as $brandData) {
            Brand::firstOrCreate(
                ['nama_brand' => $brandData['nama_brand']],
                $brandData
            );
        }

        $this->command->info('Sample brand data has been created successfully!');
        $this->command->info('Total brands created: ' . count($brands));
    }
} 