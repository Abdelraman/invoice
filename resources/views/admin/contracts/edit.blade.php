@extends('layouts.admin.app')

@section('content')

    <div class="content-wrapper">

        <div class="content-header row">

            <div class="content-header-left col-md-9 col-12 mb-2">

                <div class="row breadcrumbs-top">

                    <div class="col-12">

                        <h2 class="content-header-title float-left mb-0">@lang('contracts.contracts')</h2>

                        <div class="breadcrumb-wrapper">

                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('admin.home') }}" wire:navigate>@lang('site.home')</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('admin.contracts.index') }}" wire:navigate>@lang('contracts.contracts')</a></li>
                                <li class="breadcrumb-item active">@lang('site.edit')</li>
                            </ol>

                        </div><!-- end of breadcrumb -->
                    </div>
                </div><!-- end of row -->

            </div><!-- end of content header -->

        </div><!-- end of content header -->

        <div class="content-body">

            <div class="row">

                <div class="col-md-12">

                    <div class="card">

                        <div class="card-body">

                            <form method="post" action="{{ route('admin.contracts.update', $contract->id) }}" class="ajax-form">
                                @csrf
                                @method('put')

                                {{--tenant_id--}}
                                <div class="form-group">
                                    <label>@lang('contracts.tenant') <span class="text-danger">*</span></label>
                                    <select name="tenant_id" class="form-control select2" required>
                                        <option value="">@lang('site.choose') @lang('contracts.tenant')</option>
                                        @foreach ($tenants as $tenant)
                                            <option value="{{ $tenant->id }}" {{ $tenant->id == $contract->tenant_id ? 'selected' : '' }}>{{ $tenant->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                {{--unit_name--}}
                                <div class="form-group">
                                    <label>@lang('contracts.unit_name') <span class="text-danger">*</span></label>
                                    <input type="text" name="unit_name" class="form-control" value="{{ old('unit_name', $contract->unit_name) }}" required autofocus>
                                </div>

                                {{--customer_name--}}
                                <div class="form-group">
                                    <label>@lang('contracts.customer_name') <span class="text-danger">*</span></label>
                                    <input type="text" name="customer_name" class="form-control" value="{{ old('customer_name', $contract->customer_name) }}" required>
                                </div>

                                {{--rent_amount--}}
                                <div class="form-group">
                                    <label>@lang('contracts.rent_amount') <span class="text-danger">*</span></label>
                                    <input type="number" name="rent_amount" step="0.01" min="0" class="form-control" value="{{ old('rent_amount', $contract->rent_amount) }}" required>
                                </div>

                                {{--start_date--}}
                                <div class="form-group">
                                    <label>@lang('contracts.start_date') <span class="text-danger">*</span></label>
                                    <input type="date" name="start_date" class="form-control" value="{{ old('start_date', $contract->start_date->format('Y-m-d')) }}" required>
                                </div>

                                {{--end_date--}}
                                <div class="form-group">
                                    <label>@lang('contracts.end_date') <span class="text-danger">*</span></label>
                                    <input type="date" name="end_date" class="form-control" value="{{ old('end_date', $contract->end_date->format('Y-m-d')) }}" required>
                                </div>

                                {{--status--}}
                                <div class="form-group">
                                    <label>@lang('contracts.status') <span class="text-danger">*</span></label>
                                    <select name="status" class="form-control select2" required>
                                        <option value="draft" {{ old('status', $contract->status) == 'draft' ? 'selected' : '' }}>@lang('contracts.draft')</option>
                                        <option value="active" {{ old('status', $contract->status) == 'active' ? 'selected' : '' }}>@lang('contracts.active')</option>
                                        <option value="expired" {{ old('status', $contract->status) == 'expired' ? 'selected' : '' }}>@lang('contracts.expired')</option>
                                        <option value="terminated" {{ old('status', $contract->status) == 'terminated' ? 'selected' : '' }}>@lang('contracts.terminated')</option>
                                    </select>
                                </div>

                                {{--submit--}}
                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary"><i data-feather="edit"></i> @lang('site.edit')</button>
                                </div>

                            </form><!-- end of form -->

                        </div><!-- end of card body -->

                    </div><!-- end of card -->

                </div><!-- end of col -->

            </div><!-- end of row -->

        </div><!-- end of content body -->

    </div><!-- end of content wrapper -->

@endsection
