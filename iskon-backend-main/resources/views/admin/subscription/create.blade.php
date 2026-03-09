@extends('admin.layouts.app')
@section('content')
    <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
        <div class="d-flex flex-column flex-column-fluid">
            <div class="flex flex-col">
                <div class="custom-app-toolbar ">
                    <div class="left">
                        <p>Add Subscription</p>
                        <ul>
                            <li>
                                <a href="{{ route('admin.dashboard') }}">Home</a>
                            </li>
                            <li>
                                <a href="#">Add Subscription</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div id="kt_app_content" class="app-content flex-column-fluid">
                <div id="kt_app_content_container" class="app-container container-xxl">
                    <div class="d-flex flex-column ">


                        <form action="{{ route('admin.subscription.store') }}" method="POST">
                            @csrf
                            @method('POST')

                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="name" class="form-label">Name:*</label>
                                        <input type="text" class="form-control" name="name" required
                                            value="{{ old('name') }}">
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="Email" class="form-label">Sale Price($):*</label>
                                        <input type="text" class="form-control" name="sale_price" required
                                            value="{{ old('sale_price') }}">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="Email" class="form-label">Renewal Price($):*</label>
                                        <input type="text" class="form-control" name="monthly_price" required
                                            value="{{ old('monthly_price') }}">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="role" class="form-label">Status:*</label>
                                        <select name="status" id="status" class="form-control" required>
                                            <option value="" selected>Status</option>
                                            <option value="1">Active</option>
                                            <option value="0">Inactive</option>

                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="is_lifetime" class="form-label">Lifetime Plan?</label>
                                        <select name="is_lifetime" id="is_lifetime" class="form-control" required>
                                            <option value="0">No</option>
                                            <option value="1">Yes (Lifetime)</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-lg-6" id="duration_days_row">
                                    <div class="form-group">
                                        <label for="Email" class="form-label">Duration Days:*</label>
                                        <input type="number" class="form-control" name="duration_days"
                                            value="{{ old('duration_days') }}">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="Email" class="form-label">Allow Membership Users:*</label>
                                        <select class="form-control" name="allow_member">
                                            <option value="1">1</option>
                                            <option value="2">2</option>
                                        </select>

                                    </div>
                                </div>


                                <div class="col-lg-6">
                                    <div class="form-group">
                                    <label for="after_plan">Show After</label>
                                    <select name="after_plan" id="after_plan" class="form-control">
                                        <option value="">-- Show at Top --</option>
                                        @foreach ($allPlans as $plan)
                                            @if (!isset($data) || $data->id != $plan->id)
                                                <option value="{{ $plan->id }}"
                                                    {{ old('after_plan') == $plan->id ? 'selected' : '' }}>
                                                    After {{ $plan->display_order }} - {{ $plan->name }}
                                                </option>
                                            @endif
                                        @endforeach
                                    </select>
                                    <small class="text-muted">Choose after which plan this should appear</small>
                                </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group ">
                                        <table class="table prodcutPriceTbl table-bordered no-footer mb0">
                                            <tr>
                                                <th width="70%">Description</th>
                                                <th width="15%">Status</th>
                                                <th width="15%" class="text-center">Action</th>
                                            </tr>

                                            <tr>
                                                <td>
                                                    <input type="text" class="form-control prddocs" name="description[]"
                                                        style="overflow: hidden;" value="" required />
                                                </td>
                                                <td>
                                                    <select name="statuses[]" id="status" class="form-control" required>
                                                        <option value="0">Status</option>
                                                        <option value="1">Active</option>
                                                        <option value="0">Inactive</option>
                                                    </select>
                                                </td>
                                                <td class="text-center">
                                                    <button type="button" onClick="addRemoveProductTablBox(this, 'add')"
                                                        class="addMoreTbl">&#10133;</button>
                                                </td>
                                            </tr>
                                        </table>
                                        <div class="input-group-prepend"></div>
                                        <button type="submit" class="btn btn-primary btn-md subBtn">Submit</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group ">
                                    <table class="table prodcutPriceTbl table-bordered no-footer mb0">
                                        <tr>
                                            <th>Order</th>
                                            <th>Plan Name</th>
                                        </tr>

                                        @foreach ($allPlans as $plan)
                                            <tr>
                                                <td>{{ $plan->display_order }}</td>
                                                <td>{{ $plan->name }}</td>
                                            </tr>
                                        @endforeach
                                    </table>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <script>
        function productTable() {
            return '<tr>' +

                '<td>' +
                '<input type="text" class="form-control prddocs" name="description[]" required />' +
                '</td>' +
                '<td>' +
                '<select name="statuses[]" id="status" class="form-control" required>' +
                '<option value="" selected>Status</option>' +
                '<option value="1" Active>Active</option>' +
                '<option value="0" Active>Inactive</option>' +
                '</select>' +
                '</td>' +
                '<td class="text-center">' +
                '<button type="button" onClick="addRemoveProductTablBox(this, \'remove\')" class="removeMoreTbl">&#x2796</button>' +
                '</td>' +
                '</tr>';
        }



        function addRemoveProductTablBox(selfObj, type) {
            if (type === 'add') {
                // Append a new row
                $(selfObj).closest('tr').after(productTable());
            } else if (type === 'remove') {
                // Remove the row only if there's more than one
                if (confirm('Are you sure you want to delete this row?')) {
                    if ($('.prodcutPriceTbl tr').length > 2) {
                        $(selfObj).closest('tr').remove();
                    }
                }
            }
        }
    </script>

    <script>
        $(document).ready(function() {
            toggleDuration();

            $('#is_lifetime').change(function() {
                toggleDuration();
            });

            function toggleDuration() {
                let isLifetime = $('#is_lifetime').val();
                if (isLifetime == '1') {
                    $('#duration_days_row').hide();
                    $('#duration_days').val('');
                    $('#duration_days').prop('required', false);
                } else {
                    $('#duration_days_row').show();
                    $('#duration_days').prop('required', true);
                }
            }
        });
    </script>
@endsection
