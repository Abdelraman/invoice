<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TenantRequest;
use App\Models\Tenant;
use App\Models\TenantTranslation;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Yajra\DataTables\DataTables;

class TenantController extends Controller implements HasMiddleware
{
    public static function middleware()
    {
        return [
            new Middleware('permission:read_tenants', only: ['index']),
            new Middleware('permission:create_tenants', only: ['create', 'store']),
            new Middleware('permission:update_tenants', only: ['edit', 'update']),
            new Middleware('permission:delete_tenants', only: ['destroy', 'bulkDelete']),
        ];

    }// end of middleware

    public function index()
    {
        return view('admin.tenants.index');

    }// end of index

    public function data()
    {
        $tenants = Tenant::query()
            ->with(['translations'])
            ->addSelect([
                'name' => TenantTranslation::query()
                    ->select('name')
                    ->whereColumn('tenant_id', 'tenants.id')
                    ->where('locale', app()->getLocale())
                    ->take(1)
            ]);

        return DataTables::of($tenants)
            ->addColumn('record_select', 'admin.tenants.data_table.record_select')
            ->editColumn('created_at', function (Tenant $tenant) {
                return $tenant->created_at->format('Y-m-d');
            })
            ->addColumn('actions', 'admin.tenants.data_table.actions')
            ->rawColumns(['record_select', 'actions'])
            ->toJson();

    }// end of data

    public function create()
    {
        return view('admin.tenants.create');

    }// end of create

    public function store(TenantRequest $request)
    {
        Tenant::create($request->validated());

        session()->flash('success', __('site.added_successfully'));

        return response()->json([
            'redirect_to' => route('admin.tenants.index')
        ]);

    }// end of store

    public function edit(Tenant $tenant)
    {
        return view('admin.tenants.edit', compact('tenant'));

    }// end of edit

    public function update(TenantRequest $request, Tenant $tenant)
    {
        $tenant->update($request->validated());

        session()->flash('success', __('site.updated_successfully'));

        return response()->json([
            'redirect_to' => route('admin.tenants.index')
        ]);

    }// end of update

    public function destroy(Tenant $tenant)
    {
        $this->delete($tenant);

        return response()->json([
            'success_message' => __('site.deleted_successfully'),
        ]);

    }// end of destroy

    public function bulkDelete()
    {
        foreach (json_decode(request()->record_ids) as $recordId) {

            $tenant = Tenant::FindOrFail($recordId);

            $this->delete($tenant);

        }//end of for each

        session()->flash('success', __('site.deleted_successfully'));

        return redirect()->route('admin.tenants.index');

    }// end of bulkDelete

    private function delete(Tenant $tenant)
    {
        $tenant->delete();

    }// end of delete

}//end of controller
