<?php

namespace App\Http\Controllers;

use App\Models\ManageSubservice;
use App\Models\Subservice;
use App\Services\SubserviceService;
use Illuminate\Http\Request;

class SubserviceController extends Controller
{
    protected $subserviceService;

    public function __construct(SubserviceService $subserviceService)
    {
        $this->subserviceService = $subserviceService;
    }

    public function index()
    {
        $subservices = $this->subserviceService->getAllSubservices();
        return $this->success($subservices, 'تم الحصول على جميع الخدمات الفرعية بنجاح');
    }

    /**
     * Subservices grouped by their main service
     */
    public function groupedByService()
    {
        $grouped = $this->subserviceService->getSubservicesGroupedByService();
        return $this->success($grouped, 'تم جلب الخدمات الفرعية مجمعة حسب الخدمة الرئيسية');
    }

    public function show(Subservice $subservice)
    {
        return $this->success($subservice->load('service:id,name', 'center:id,name'), 'تم جلب الخدمة الفرعية بنجاح');
    }

    public function getSubservicesByServiceForUser($serviceId)
    {
        $subservices = $this->subserviceService->getSubservicesByServiceForUser($serviceId);
        return $this->success($subservices, 'تم جلب الخدمات الفرعية بنجاح');
    }

    public function getsubservicesByIdForUser(ManageSubservice $subservice)
    {
        if (!$subservice->is_active || is_null($subservice->price) || !$subservice->center?->is_active) {
            return $this->notFoundResponse('الخدمة الفرعية غير متاحة حالياً');
        }

        $subservice = $this->subserviceService->getSubservicesByIdForUser($subservice);
        return $this->success($subservice, 'تم جلب الخدمة الفرعية بنجاح');
    }
}
