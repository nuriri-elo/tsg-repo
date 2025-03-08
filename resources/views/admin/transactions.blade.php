@extends('layouts.dashboard')

@section('title', 'Donations | '.$_ENV['APP_NAME'])

@section('content')

    <!-- Start Breadcrumbbar -->
    <div class="breadcrumbbar">
        <div class="row align-items-center">
            <div class="col-md-8 col-lg-8">
                <div class="breadcrumb-list">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{route('admin.home')}}">Admin</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Donations</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumbbar -->
    <!-- Start Contentbar -->
    <div class="contentbar">
        <!-- Start row -->
        <div class="row">
            <!-- Start col -->
            <div class="col-lg-12">
                <div class="card m-b-30">
                    <div class="card-header">
                        <div class="row align-items-center">
                            <div class="col-9">
                                <h5 class="card-title mb-0">Recent Donations</h5>
                            </div>
                            <div class="col-3">
                                <button type="button" class="btn btn-outline-light text-muted btn-sm float-right font-12">View</button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                           <table class="table table-borderless">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Transaction ID</th>
                                        <th scope="col">Client</th>
                                        <th scope="col">Country</th>
                                        <th scope="col">Amount</th>
                                        <th scope="col">Date</th>
                                        <th scope="col">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($transactions)
                                        @foreach($transactions as $key => $transaction)
                                        <tr>
                                            <th scope="row">{{($key + 1)}}</th>
                                            <td>{{$transaction->transaction_id}}</td>
                                            <td>{{$transaction->user ? ($transaction->user->fname." ".$transaction->user->lname ) : 'Anonymous'}}</td>
                                            <td>{{$transaction->user ? $transaction->user->country : 'nil'}}</td>
                                            <td>#{{number_format($transaction->amount,2)}}</td>
                                            <td>{{$transaction->created_at}}</td>
                                            <td>
                                                @if($transaction->status == "pending")
                                                <span class="badge badge-primary">Pending</span>
                                                @elseif($transaction->status == "successful")
                                                <span class="badge badge-success">Successful</span>
                                                @else
                                                <span class="badge badge-danger">Failed</span>
                                                @endif
                                            </td>
                                        </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                           </table>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End col -->
        </div>
        <!-- End row -->
    </div>

@endsection
