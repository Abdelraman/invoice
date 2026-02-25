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
                                <li class="breadcrumb-item active">@lang('contracts.contracts')</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- end of content header -->

        <div class="content-body">

            <div class="row">

                <div class="col-md-12">

                    <div class="card">

                        <div class="card-body">

                            <div class="row mb-1">

                                <div class="col-md-12">

                                    @if (auth()->user()->hasPermission('create_contracts'))
                                        <a href="{{ route('admin.contracts.create') }}" wire:navigate class="btn btn-primary"><i data-feather="plus"></i> @lang('site.create')</a>
                                    @endif

                                    @if (auth()->user()->hasPermission('delete_contracts'))
                                        <form method="post" action="{{ route('admin.contracts.bulk_delete') }}" style="display: inline-block;">
                                            @csrf
                                            @method('delete')
                                            <input type="hidden" name="record_ids" class="record-ids">
                                            <button type="submit" class="btn btn-danger" id="bulk-delete" disabled="true"><i data-feather="trash-2"></i> @lang('site.bulk_delete')</button>
                                        </form><!-- end of form -->
                                    @endif

                                </div>

                            </div><!-- end of row -->

                            <div class="row">

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <input type="text" id="data-table-search" class="form-control" autofocus placeholder="@lang('site.search')">
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <select id="tenant-id" class="form-control select2">
                                            <option value="">@lang('site.all') @lang('tenants.tenants')</option>
                                            @foreach ($tenants as $tenant)
                                                <option value="{{ $tenant->id }}">{{ $tenant->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <select id="status" class="form-control select2">
                                            <option value="">@lang('site.all') @lang('contracts.status')</option>
                                            <option value="draft">@lang('contracts.draft')</option>
                                            <option value="active">@lang('contracts.active')</option>
                                            <option value="expired">@lang('contracts.expired')</option>
                                            <option value="terminated">@lang('contracts.terminated')</option>
                                        </select>
                                    </div>
                                </div>

                            </div><!-- end of row -->

                            <div class="row">

                                <div class="col-md-12">

                                    <div class="table-responsive">

                                        <table class="table datatable" id="contracts-table" style="width: 100%;">
                                            <thead>
                                            <tr>
                                                <th>@lang('contracts.tenant')</th>
                                                <th>@lang('contracts.unit_name')</th>
                                                <th>@lang('contracts.customer_name')</th>
                                                <th>@lang('contracts.rent_amount')</th>
                                                <th>@lang('contracts.start_date')</th>
                                                <th>@lang('contracts.end_date')</th>
                                                <th>@lang('contracts.status')</th>
                                                <th>@lang('site.created_at')</th>
                                                <th style="width: 15%;">@lang('site.action')</th>
                                            </tr>
                                            </thead>
                                        </table>

                                    </div><!-- end of table responsive -->

                                </div><!-- end of col -->

                            </div><!-- end of row -->

                        </div><!-- end of card body -->

                    </div><!-- end of card -->

                </div><!-- end of col -->

            </div><!-- end of row -->

        </div><!-- end of content body -->

    </div><!-- end of content wrapper -->

@endsection

@push('scripts')

    <script>

        $(function () {

            let tenantId;
            let status;

            let contractsTable = $('#contracts-table').DataTable({
                dom: "tiplr",
                buttons: [
                    {
                        extend: 'excelHtml5',
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6, 7]
                        }
                    },
                    {
                        extend: 'pdfHtml5',
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6, 7]
                        }
                    },
                ],
                serverSide: true,
                processing: true,
                language: {
                    "url": "{{ asset('admin_assets/datatable-lang/' . app()->getLocale() . '.json') }}"
                },
                ajax: {
                    url: '{{ route('admin.contracts.data') }}',
                    data: function (d) {
                        d.tenant_id = tenantId;
                        d.status = status;
                    }
                },
                columns: [
                    {data: 'tenant', name: 'tenant', sortable: false},
                    {data: 'unit_name', name: 'unit_name'},
                    {data: 'customer_name', name: 'customer_name'},
                    {data: 'rent_amount', name: 'rent_amount', searchable: false},
                    {data: 'start_date', name: 'start_date', searchable: false},
                    {data: 'end_date', name: 'end_date', searchable: false},
                    {data: 'status', name: 'status', searchable: false, sortable: false},
                    {data: 'created_at', name: 'created_at', searchable: false},
                    {data: 'actions', name: 'actions', searchable: false, sortable: false},
                ],
                order: [[7, 'desc']],
                drawCallback: function (settings) {
                    $('.record__select').prop('checked', false);
                    $('#record__select-all').prop('checked', false);
                    $('#record-ids').val();
                    $('#bulk-delete').attr('disabled', true);
                }
            });

            $('#tenant-id').on('change', function () {
                tenantId = this.value;
                contractsTable.ajax.reload();
            })

            $('#status').on('change', function () {
                status = this.value;
                contractsTable.ajax.reload();
            })

            $('#data-table-search').keyup(function () {
                contractsTable.search(this.value).draw();
            })

        });//end of document ready
    </script>

@endpush
