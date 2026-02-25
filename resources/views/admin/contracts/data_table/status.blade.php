@php
    use App\Enums\ContractStatusEnum;
@endphp

@if($contract->status == ContractStatusEnum::DRAFT)
    <span class="badge badge-warning">@lang('contracts.draft')</span>
@elseif($contract->status == ContractStatusEnum::ACTIVE)
    <span class="badge badge-success">@lang('contracts.active')</span>
@elseif($contract->status == ContractStatusEnum::EXPIRED)
    <span class="badge badge-danger">@lang('contracts.expired')</span>
@elseif($contract->status == ContractStatusEnum::TERMINATED)
    <span class="badge badge-secondary">@lang('contracts.terminated')</span>
@endif
