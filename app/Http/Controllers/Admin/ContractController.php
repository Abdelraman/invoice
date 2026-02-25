<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ContractStatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ContractRequest;
use App\Models\Contract;
use App\Models\Tenant;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Yajra\DataTables\DataTables;

class ContractController extends Controller implements HasMiddleware
{
    public static function middleware()
    {
        return [
            new Middleware('permission:read_contracts', only: ['index']),
            new Middleware('permission:create_contracts', only: ['create', 'store']),
            new Middleware('permission:update_contracts', only: ['edit', 'update']),
            new Middleware('permission:delete_contracts', only: ['destroy', 'bulkDelete']),
        ];

    }// end of middleware

    public function index()
    {
        $tenants = Tenant::query()
            ->with(['translations'])
            ->get();

        return view('admin.contracts.index', compact('tenants'));

    }// end of index

    public function data()
    {
        $contracts = Contract::query()
            ->with(['tenant.translations'])
            ->whenTenantId(request()->tenant_id)
            ->whenStatus(request()->status);

        return DataTables::of($contracts)
            ->addColumn('record_select', 'admin.contracts.data_table.record_select')
            ->addColumn('tenant', function (Contract $contract) {
                return $contract->tenant->name ?? '-';
            })
            ->editColumn('rent_amount', function (Contract $contract) {
                return number_format($contract->rent_amount, 2);
            })
            ->editColumn('start_date', function (Contract $contract) {
                return $contract->start_date->format('Y-m-d');
            })
            ->editColumn('end_date', function (Contract $contract) {
                return $contract->end_date->format('Y-m-d');
            })
            ->addColumn('status', function (Contract $contract) {
                return view('admin.contracts.data_table.status', compact('contract'));
            })
            ->editColumn('created_at', function (Contract $contract) {
                return $contract->created_at->format('Y-m-d');
            })
            ->addColumn('actions', 'admin.contracts.data_table.actions')
            ->rawColumns(['record_select', 'status', 'actions'])
            ->toJson();

    }// end of data

    public function create()
    {
        $tenants = Tenant::query()
            ->with(['translations'])
            ->get();

        return view('admin.contracts.create', compact('tenants'));

    }// end of create

    public function store(ContractRequest $request)
    {
        Contract::create($request->validated());

        session()->flash('success', __('site.added_successfully'));

        return response()->json([
            'redirect_to' => route('admin.contracts.index')
        ]);

    }// end of store

    public function edit(Contract $contract)
    {
        $tenants = Tenant::query()
            ->with(['translations'])
            ->get();

        return view('admin.contracts.edit', compact('contract', 'tenants'));

    }// end of edit

    public function update(ContractRequest $request, Contract $contract)
    {
        $contract->update($request->validated());

        session()->flash('success', __('site.updated_successfully'));

        return response()->json([
            'redirect_to' => route('admin.contracts.index')
        ]);

    }// end of update

    public function destroy(Contract $contract)
    {
        $this->delete($contract);

        return response()->json([
            'success_message' => __('site.deleted_successfully'),
        ]);

    }// end of destroy

    public function bulkDelete()
    {
        foreach (json_decode(request()->record_ids) as $recordId) {

            $contract = Contract::FindOrFail($recordId);

            $this->delete($contract);

        }//end of for each

        session()->flash('success', __('site.deleted_successfully'));

        return redirect()->route('admin.contracts.index');

    }// end of bulkDelete

    private function delete(Contract $contract)
    {
        $contract->delete();

    }// end of delete

}//end of controller
