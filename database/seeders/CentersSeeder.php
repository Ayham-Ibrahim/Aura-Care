<?php

namespace Database\Seeders;

use App\Models\Center\Center;
use App\Models\ManageSubservice;
use App\Models\Section;
use App\Models\Subservice;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CentersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Center::query()->delete();

        $sections = Section::all();
        if ($sections->isEmpty()) {
            $this->command->error('يجب أن تقوم بتشغيل SectionSeeder أولاً.');
            return;
        }

        $centersData = [
            [
                'section_id' => $sections->random()->id,
                'name' => 'مركز الصحة الأول',
                'logo' => 'centers/center1.jpg',
                'cover_image' => 'centers/cover1.jpg',
                'about_center' => 'مركز رائد في تقديم خدمات صحية متميزة وسريعة في القاهرة.',
                'location_h' => 30.044420,
                'location_v' => 31.235712,
                'phone' => '01020000001',
                'phone_verified_at' => now(),
                'password' => Hash::make('12345678'),
                'owner_name' => 'مالك أول',
                'owner_number' => '01110000001',
                'rating' => 4.5,
            ],
            [
                'section_id' => $sections->random()->id,
                'name' => 'مركز التقنية المتقدمة',
                'logo' => 'centers/center2.png',
                'cover_image' => 'centers/cover2.jpg',
                'about_center' => 'مركز متخصص في تقديم أحدث الحلول التقنية والرعاية الرقمية للعيادات.',
                'location_h' => 29.977296,
                'location_v' => 31.132496,
                'phone' => '01020000002',
                'phone_verified_at' => now(),
                'password' => Hash::make('12345678'),
                'owner_name' => 'مالك ثاني',
                'owner_number' => '01110000002',
                'rating' => 3.8,
            ],
            [
                'section_id' => $sections->random()->id,
                'name' => 'مجمع الخدمات الطبية',
                'logo' => 'centers/center3.jpg',
                'cover_image' => 'centers/cover3.jpg',
                'about_center' => 'مجمع يقدم خدمات طبية شاملة مع فريق طبي محترف ومرافق متطورة.',
                'location_h' => 30.013056,
                'location_v' => 31.208853,
                'phone' => '01020000003',
                'phone_verified_at' => now(),
                'password' => Hash::make('12345678'),
                'owner_name' => 'مالك ثالث',
                'owner_number' => '01110000003',
                'rating' => 4.2,
            ],
        ];

        foreach ($centersData as $data) {
            $center = Center::create($data);

            $services = $center->section->services->random(2)->pluck('id')->toArray();

            $center->services()->attach($services);

            // كل مركز يضيف خدماته الفرعية بنفسه
            foreach ($services as $serviceId) {
                for ($i = 1; $i <= 2; $i++) {
                    $subservice = Subservice::create([
                        'name' => "خدمة فرعية {$i}",
                        'service_id' => $serviceId,
                        'center_id' => $center->id,
                    ]);
                    ManageSubservice::create([
                        'center_id' => $center->id,
                        'subservice_id' => $subservice->id,
                        'price' => rand(10, 100) * 1000,
                        'is_active' => true,
                        'description' => "وصف {$subservice->name}",
                    ]);
                }
            }
        }

        $this->command->info(ManageSubservice::count() . ' manage_subservice.');
    }
}
