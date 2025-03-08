@extends('layouts.dashboard')

@section('title', 'Member | C-LuxHomes')

@section('content')

    <!-- Start Breadcrumbbar -->
    <div class="breadcrumbbar">
        <div class="row align-items-center">
            <div class="col-md-8 col-lg-8">
                <h4 class="page-title">Welcome, {{auth()->user()->fname}}</h4>
                <div class="breadcrumb-list">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{route('user.home')}}">{{ucfirst(auth()->user()->role)}}</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Home</li>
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
                            <div class="col-12">
                                <h5 class="card-title mb-0">Recent Transactions</h5>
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
                                        <th scope="col">Amount(NGN)</th>
                                        <th scope="col">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($transactions)
                                        @foreach($transactions as $key => $transaction)
                                        <tr>
                                            <td>{{($key+1)}}</td>
                                            <td>{{$transaction->transaction_id}}</td>
                                            <td>{{$transaction->user->fname}} {{$transaction->user->lname}}</td>
                                            <td>{{$transaction->country}}</td>
                                            <td>{{number_format($transaction->amount,2)}}</td>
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

                        <div class="row">
                            <div class="card border-0">
                                <div class="card-body ecommerce-pagination">
                                    <div class="row align-items-center">
                                        <div class="col-lg-12 col-xl-6">
                                            {{$transactions->links('pagination::bootstrap-5')}}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <!-- End col -->
        </div>
        <!-- End row -->

    </div>
    <!-- End Contentbar -->

@endsection
