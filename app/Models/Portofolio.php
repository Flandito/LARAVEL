<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Portofolio extends Model
{
    public static function allDummy()

    {

        return [

            [

                'id' => 1,

                'title' => 'Company Profile Website',

                'slug' => 'company-profile-website',

                'short_description' => 'Website profesional untuk meningkatkan citra dan kredibilitas perusahaan.',

                'description' => 'Project ini bertujuan untuk membangun website company profile yang modern, responsif, dan mudah dikelola. Website menampilkan informasi perusahaan, layanan, portofolio, dan kontak.',

                'thumbnail' => 'assets/download.jpg',

                'images' => [

                    'assets/download-(1).jpg',

                    'assets/download-(2).jpg',

                    'assets/download-(3).jpg',

                ],

                'tech_stack' => [

                    'HTML',

                    'Tailwind CSS',

                    'JavaScript',

                ],

                'features' => [

                    'Responsive Design',

                    'SEO Friendly',

                    'Fast Loading',

                    'Contact Form',

                ],

                'client' => 'PT Contoh Sejahtera',

                'year' => 2024,

                'category' => 'Company Website',

                'url' => null,

            ],


            [

                'id' => 2,

                'title' => 'Landing Page Produk',

                'slug' => 'landing-page-produk',

                'short_description' => 'Landing page fokus konversi untuk campaign marketing.',

                'description' => 'Landing page ini dirancang untuk meningkatkan conversion rate dengan struktur copywriting yang jelas, CTA yang kuat, dan desain yang menarik.',

                'thumbnail' => 'assets/download_2.jpg',

                'images' => [

                    'assets/download_1.jpg',

                    'assets/download_3.jpg',

                ],

                'tech_stack' => [

                    'HTML',

                    'Tailwind CSS',

                ],

                'features' => [

                    'High Conversion CTA',

                    'Responsive Layout',

                    'Optimized Performance',

                ],

                'client' => 'Startup Digital',

                'year' => 2024,

                'category' => 'Landing Page',

                'url' => null,

            ],


            [

                'id' => 3,

                'title' => 'Web Application',

                'slug' => 'web-application',

                'short_description' => 'Aplikasi berbasis web untuk sistem internal perusahaan.',

                'description' => 'Aplikasi web ini digunakan untuk pengelolaan data internal seperti user management, laporan, dan integrasi API.',

                'thumbnail' => 'assets/down.jpg',

                'images' => [

                    'assets/down-2.jpg',

                    'assets/down-3.jpg',

                ],

                'tech_stack' => [

                    'JavaScript',

                    'REST API',

                    'Backend System',

                ],

                'features' => [

                    'Authentication',

                    'Role Management',

                    'API Integration',

                ],

                'client' => 'Internal Company',

                'year' => 2023,

                'category' => 'Web App',

                'url' => null,

            ],


            [

                'id' => 4,

                'title' => 'Dashboard Admin',

                'slug' => 'dashboard-admin',

                'short_description' => 'Dashboard interaktif untuk monitoring data bisnis.',

                'description' => 'Dashboard admin ini menampilkan data statistik, grafik, dan laporan untuk membantu pengambilan keputusan.',

                'thumbnail' => 'assets/admin.jpg',

                'images' => [

                    'assets/admin-2.jpg',

                ],

                'tech_stack' => [

                    'Tailwind CSS',

                    'Chart',

                    'REST API',

                ],

                'features' => [

                    'Data Visualization',

                    'Realtime Data',

                    'User Friendly UI',

                ],

                'client' => 'Business Owner',

                'year' => 2024,

                'category' => 'Dashboard',

                'url' => null,

            ],


            [

                'id' => 5,

                'title' => 'Website UMKM',

                'slug' => 'website-umkm',

                'short_description' => 'Website sederhana untuk membantu UMKM menjangkau pelanggan.',

                'description' => 'Website ini dibuat dengan fokus pada kemudahan penggunaan dan informasi produk UMKM.',

                'thumbnail' => 'assets/umkm.jpg',

                'images' => [

                    'assets/umkm-2.jpg',

                ],

                'tech_stack' => [

                    'HTML',

                    'CSS',

                    'Responsive Design',

                ],

                'features' => [

                    'Simple UI',

                    'Mobile Friendly',

                    'Easy Content',

                ],

                'client' => 'UMKM Lokal',

                'year' => 2023,

                'category' => 'UMKM Website',

                'url' => null,

            ],


            [

                'id' => 6,

                'title' => 'Custom Website',

                'slug' => 'custom-website',

                'short_description' => 'Website custom dengan desain unik dan fitur fleksibel.',

                'description' => 'Website ini dikembangkan sesuai kebutuhan klien dengan UI custom dan fitur yang dapat dikembangkan.',

                'thumbnail' => 'assets/custom.jpg',

                'images' => [

                    'assets/custom-2.jpg',

                ],

                'tech_stack' => [

                    'Custom UI',

                    'JavaScript',

                ],

                'features' => [

                    'Custom Design',

                    'Flexible Feature',

                    'Scalable',

                ],

                'client' => 'Private Client',

                'year' => 2024,

                'category' => 'Custom Website',

                'url' => null,

            ],

        ];

    }
}
