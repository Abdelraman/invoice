@extends('layouts.admin.app')

@section('content')

    <div class="content-wrapper">

        <div class="content-header row">

            <div class="content-header-left col-md-9 col-12 mb-2">
                <div class="row breadcrumbs-top">
                    <div class="col-12">
                        <h2 class="content-header-title float-left mb-0">@lang('invoices.invoices')</h2>
                        <div class="breadcrumb-wrapper">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('admin.home') }}" wire:navigate>@lang('site.home')</a></li>
                                <li class="breadcrumb-item active">@lang('invoices.invoices')</li>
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

                            <div class="row">

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <input type="text" id="data-table-search" class="form-control" autofocus placeholder="@lang('site.search')">
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <select id="contract-id" class="form-control select2">
                                            <option value="">@lang('site.all') @lang('contracts.contracts')</option>
                                            @foreach ($contracts as $contract)
                                                <option value="{{ $contract->id }}">{{ $contract->tenant->name ?? '-' }} - {{ $contract->unit_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <select id="status" class="form-control select2">
                                            <option value="">@lang('site.all') @lang('invoices.status')</option>
                                            <option value="pending">@lang('invoices.pending')</option>
                                            <option value="paid">@lang('invoices.paid')</option>
                                            <option value="partially_paid">@lang('invoices.partially_paid')</option>
                                            <option value="overdue">@lang('invoices.overdue')</option>
                                            <option value="cancelled">@lang('invoices.cancelled')</option>
                                        </select>
                                    </div>
                                </div>

                            </div><!-- end of row -->

                            <div class="row">

                                <div class="col-md-12">

                                    <div class="table-responsive">

                                        <table class="table datatable" id="invoices-table" style="width: 100%;">
                                            <thead>
                                            <tr>
                                                <th>@lang('invoices.invoice_number')</th>
                                                <th>@lang('invoices.contract')</th>
                                                <th>@lang('invoices.subtotal')</th>
                                                <th>@lang('invoices.tax_amount')</th>
                                                <th>@lang('invoices.total')</th>
                                                <th>@lang('invoices.status')</th>
                                                <th>@lang('invoices.due_date')</th>
                                                <th>@lang('invoices.paid_at')</th>
                                                <th>@lang('site.created_at')</th>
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

            let contractId;
            let status;

            let invoicesTable = $('#invoices-table').DataTable({
                dom: "tiplr",
                buttons: [
                    {
                        extend: 'excelHtml5',
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6, 7, 8]
                        }
                    },
                    {
                        extend: 'pdfHtml5',
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5, 6, 7, 8]
                        }
                    },
                ],
                serverSide: true,
                processing: true,
                language: {
                    "url": "{{ asset('admin_assets/datatable-lang/' . app()->getLocale() . '.json') }}"
                },
                ajax: {
                    url: '{{ route('admin.invoices.data') }}',
                    data: function (d) {
                        d.contract_id = contractId;
                        d.status = status;
                    }
                },
                columns: [
                    {data: 'invoice_number', name: 'invoice_number'},
                    {data: 'contract', name: 'contract', sortable: false},
                    {data: 'subtotal', name: 'subtotal', searchable: false},
                    {data: 'tax_amount', name: 'tax_amount', searchable: false},
                    {data: 'total', name: 'total', searchable: false},
                    {data: 'status', name: 'status', searchable: false, sortable: false},
                    {data: 'due_date', name: 'due_date', searchable: false},
                    {data: 'paid_at', name: 'paid_at', searchable: false},
                    {data: 'created_at', name: 'created_at', searchable: false},
                ],
                order: [[8, 'desc']],
            });

            $('#contract-id').on('change', function () {
                contractId = this.value;
                invoicesTable.ajax.reload();
            })

            $('#status').on('change', function () {
                status = this.value;
                invoicesTable.ajax.reload();
            })

            $('#data-table-search').keyup(function () {
                invoicesTable.search(this.value).draw();
            })

        });//end of document ready
    </script>

@endpush
