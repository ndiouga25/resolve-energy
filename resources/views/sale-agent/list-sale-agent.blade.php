@extends('admin-template')
@section('body-content')
    <div class="page-content-wrapper">

        <div class="container-fluid">

            <div class="row">
                <div class="col-12">
                    <div class="card m-b-20">
                        <div class="card-body">
                            <h4 class="mt-0 header-title">Sale Agent List</h4>
                            <div class="table-rep-plugin">
                                <div class="table-responsive b-0" data-pattern="priority-columns">
                                    <table id="tech-companies-1" class="table  table-striped">
                                <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Sales target (£)</th>
                                    <th>Current sales (£)</th>
                                    <th>% of target achieved</th>
                                    <th>Status indicator</th>
                                    <th>Action</th>
                                </tr>
                                </thead>

                                <tbody>
                                @foreach ($saleAgents as $saleAgent)
                                    <tr>
                                        <td>{{$saleAgent['name']}}</td>
                                        <td>{{number_format($saleAgent['current_target'],2)}}</td>
                                        <td>{{number_format($saleAgent['current_sale'],2)}}</td>
                                        <td>{{number_format($saleAgent['targetAchieved'],2)}}</td>
                                        <td>
                                            @if($saleAgent['targetAchieved'] > 100)
                                                <span class="text-neutral-50">Exceeded</span>
                                            @elseif($saleAgent['targetAchieved'] == 100)
                                                    <span class="text-neutral-50">Met</span>
                                            @else
                                                <span class="text-neutral-50">Not Met</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{route('addTarget',$saleAgent['agentId'])}}"><button type="button" class="btn btn-secondary btn-sm waves-effect me-3 mb-3">Add Target</button></a>
                                            <a href="{{route('editTarget',$saleAgent['agentId'])}}"><button type="button" class="btn btn-dark btn-sm waves-effect waves-light  mb-3">Edit Target</button></a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                                <tr>
                                    <td>Total Combined </td>
                                    <td>{{number_format($totalTarget)}}</td>
                                    <td>{{number_format($totalSale,2)}}</td>
                                    <td>{{number_format($totalTargetAchieved,2)}}</td>
                                    <td></td>
                                    <td></td>
                                </tr>
                            </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
