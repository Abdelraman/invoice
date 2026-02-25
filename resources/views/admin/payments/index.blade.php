@extends('layouts.admin.app')

@section('content')

    <div class="content-wrapper">

        <div class="content-header row">

            <div class="content-header-left col-md-9 col-12 mb-2">
                <div class="row breadcrumbs-top">
                    <div class="col-12">
                        <h2 class="content-header-title float-left mb-0">@lang('payments.payments')</h2>
                        <div class="breadcrumb-wrapper">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('admin.home') }}" wire:navigate>@lang('site.home')</a></li>
                                <li class="breadcrumb-item active">@lang('payments.payments')</li>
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
                                        <select id="invoice-id" class="form-control select2">
                                            <option value="">@lang('site.all') @lang('invoices.invoices')</option>
                                            @foreach ($invoices as $invoice)
                                                <option value="{{ $invoice->id }}">{{ $invoice->invoice_number }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <select id="payment-method" class="form-control select2">
                                            <option value="">@lang('site.all') @lang('payments.payment_method')</option>
                                            <option value="cash">@lang('payments.cash')</option>
                                            <option value="bank_transfer">@lang('payments.bank_transfer')</option>
                                            <option value="credit_card">@lang('payments.credit_card')</option>
                                        </select>
                                    </div>
                                </div>

                            </div><!-- end of row -->

                            <div class="row">

                                <div class="col-md-12">

                                    <div class="table-responsive">

                                        <table class="table datatable" id="payments-table" style="width: 100%;">
                                            <thead>
                                            <tr>
                                                <th>@lang('payments.invoice')</th>
                                                <th>@lang('payments.amount')</th>
                                                <th>@lang('payments.payment_method')</th>
                                                <th>@lang('payments.reference_number')</th>
                                                <th>@lang('payments.paid_at')</th>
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

            let invoiceId;
            let paymentMethod;

            let paymentsTable = $('#payments-table').DataTable({
                dom: "tiplr",
                buttons: [
                    {
                        extend: 'excelHtml5',
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5]
                        }
                    },
                    {
                        extend: 'pdfHtml5',
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5]
                        }
                    },
                ],
                serverSide: true,
                processing: true,
                processing: true,
                language: {
                    "url": "{{ asset('admin_assets/datatable-lang/' . app()->getLocale() . '.json') }}"
                },
                ajax: {
                    url: '{{ route('admin.payments.data') }}',
                    data: function (d) {
                        d.invoice_id = invoiceId;
                        d.payment_method = paymentMethod;
                    }
                },
                columns: [
                    {data: 'invoice', name: 'invoice', sortable: false},
                    {data: 'amount', name: 'amount', searchable: false},
                    {data: 'payment_method', name: 'payment_method', searchable: false, sortable: false},
                    {data: 'reference_number', name: 'reference_number'},
                    {data: 'paid_at', name: 'paid_at', searchable: false},
                    {data: 'created_at', name: 'created_at', searchable: false},
                ],
                order: [[5, 'desc']],
            });

            $('#invoice-id').on('change', function () {
                invoiceId = this.value;
                paymentsTable.ajax.reload();
            })

            $('#payment-method').on('change', function () {
                paymentMethod = this.value;
                paymentsTable.ajax.reload();
            })

            $('#data-table-search').keyup(function () {
                paymentsTable.search(this.value).draw();
            })

        });//end of document ready
    </script>

@endpush
