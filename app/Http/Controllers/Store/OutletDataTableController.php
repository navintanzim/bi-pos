<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Services\Business\ActiveBusinessService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class OutletDataTableController extends Controller
{
    public function __invoke(
        Request $request,
        ActiveBusinessService $activeBusinessService
    ): JsonResponse {
        $business = $activeBusinessService->getActiveBusiness(
            $request->user()
        );

        abort_if(! $business, 403, 'No active business selected.');

        $query = $business->outlets()
            ->select([
                'outlets.id',
                'outlets.name',
                'outlets.code',
                'outlets.phone',
                'outlets.is_active',
                'outlets.is_default',
            ]);

        return DataTables::eloquent($query)
    ->addColumn('actions', function ($outlet) {
        return '
            <div class="flex items-center gap-2">
                <button type="button"
                    data-action="edit"
                    data-id="' . $outlet->id . '"
                    class="rounded-lg border border-indigo-200 bg-indigo-50 px-3 py-2 text-xs font-semibold text-indigo-700 hover:bg-indigo-100">
                    Edit
                </button>

                <button type="button"
                    data-action="delete"
                    data-id="' . $outlet->id . '"
                    class="rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs font-semibold text-red-700 hover:bg-red-100">
                    Delete
                </button>
            </div>
        ';
    })
    ->rawColumns(['actions'])
    ->toJson();
    }
}