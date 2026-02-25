<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ContractSummaryResource;
use App\Models\Contract;
use App\Models\Invoice;
use App\Services\Invoice\InvoiceService;
use Illuminate\Support\Facades\Gate;

class ContractController extends Controller
{
    public function summary(Contract $contract, InvoiceService $service)
    {
        Gate::authorize('create', [Invoice::class, $contract]);

        $summary = $service->getContractSummary($contract);

        return response()->api(new ContractSummaryResource($summary));
    }//end of summary
    
}//end of controller
