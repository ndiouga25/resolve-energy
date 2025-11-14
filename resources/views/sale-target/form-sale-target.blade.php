
@extends('admin-template')
@section('body-content')
    <div class="page-content-wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card m-b-20">
                        <div class="card-body">
                          <form class="form-horizontal m-t-30" action="{{route('saveTarget')}}" method="post">
                             @csrf

                             <h4 class="mt-0 mb-3 header-title">Add Sale Target</h4>
                            <div class="form-group row">
                                <label for="example-text-input" class="col-sm-2 col-form-label">Amount</label>
                                <div class="col-sm-10">
                                    <input class="form-control" name="amount_target" type="number"  min="1" required id="amount_target" autocomplete="off">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="example-datetime-local-input" class="col-sm-2 col-form-label">Start Date</label>
                                <div class="col-sm-10">
                                    <input class="form-control" type="datetime-local" value="2011-08-19T13:45:00" id="start_date"  required name="start_date">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label for="example-datetime-local-input" class="col-sm-2 col-form-label">End Date</label>
                                <div class="col-sm-10">
                                    <input class="form-control" type="datetime-local" value="2011-08-19T13:45:00" id="end_date" required name="end_date">
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-sm-12">
                                    <input type="hidden" name="sale_agent_id" id="sale_agent_id" value="{{$saleAgent->id}}">
                                    <button class="btn btn-primary w-md waves-effect waves-light" type="submit">Save</button>
                                </div>
                            </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
