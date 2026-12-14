<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * تحويل الخدمات الفرعية المشتركة (التي أضافها الأدمن) إلى خدمات خاصة بكل مركز.
 *
 * - سجلات manage_subservices التي لم يستخدمها المركز (ربط تلقائي فارغ) تُحذف.
 * - لكل سجل مستخدم تُنشأ خدمة فرعية خاصة بالمركز ويُوجَّه السجل إليها،
 *   فتبقى الحجوزات والعروض والصور سليمة لأنها مربوطة على manage_subservices.id.
 * - صورة manage_subservices.image تُنقل إلى معرض الصور.
 * - الخدمات الفرعية المشتركة القديمة تُحذف.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::transaction(function () {
            $now = now();

            $usedIds = DB::table('manage_subservices as ms')
                ->where(function ($q) {
                    $q->where('ms.is_active', true)
                        ->orWhereNotNull('ms.price')
                        ->orWhereNotNull('ms.description')
                        ->orWhereNotNull('ms.image')
                        ->orWhereExists(function ($q) {
                            $q->select(DB::raw(1))->from('reservation_manage_subservice')
                                ->whereColumn('reservation_manage_subservice.manage_subservice_id', 'ms.id');
                        })
                        ->orWhereExists(function ($q) {
                            $q->select(DB::raw(1))->from('manage_subservice_offer')
                                ->whereColumn('manage_subservice_offer.manage_subservice_id', 'ms.id');
                        })
                        ->orWhereExists(function ($q) {
                            $q->select(DB::raw(1))->from('manage_subservice_images')
                                ->whereColumn('manage_subservice_images.manage_subservice_id', 'ms.id');
                        });
                })
                ->pluck('ms.id');

            DB::table('manage_subservices')->whereNotIn('id', $usedIds)->delete();

            $rows = DB::table('manage_subservices as ms')
                ->join('subservices as s', 's.id', '=', 'ms.subservice_id')
                ->whereNull('s.center_id')
                ->select('ms.id', 'ms.center_id', 'ms.image', 's.name', 's.service_id')
                ->get();

            foreach ($rows as $row) {
                $subserviceId = DB::table('subservices')->insertGetId([
                    'name' => $row->name,
                    'image' => null,
                    'service_id' => $row->service_id,
                    'center_id' => $row->center_id,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                DB::table('manage_subservices')->where('id', $row->id)->update([
                    'subservice_id' => $subserviceId,
                    'image' => null,
                ]);

                if ($row->image) {
                    DB::table('manage_subservice_images')->insert([
                        'manage_subservice_id' => $row->id,
                        'image' => $row->image,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }

            DB::table('subservices')->whereNull('center_id')->delete();
        });
    }

    public function down(): void
    {
        // تحويل بيانات لا يمكن عكسه
    }
};
