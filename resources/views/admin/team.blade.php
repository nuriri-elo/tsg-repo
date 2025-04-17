@extends('layouts.dashboard')

@section('title', 'Admin | '.$_ENV['APP_NAME'])

@section('content')
    <!-- Start Breadcrumbbar -->
    <div class="breadcrumbbar">
        <div class="row align-items-center">
            <div class="col-md-8 col-lg-8">
                <div class="breadcrumb-list">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{route('admin.home')}}">Admin</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Teams</li>
                    </ol>
                </div>
            </div>
            <div class="col-md-4 col-lg-4">
                <div class="widgetbar">
                    <button class="btn btn-primary" data-toggle="modal" data-target=".team-modal"><i class="ri-add-line align-middle mr-2"></i>ADD</button>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumbbar -->
    @include('includables.notifications')
    <!-- Start Contentbar -->
    <div class="contentbar">
        <!-- Start row -->
        <div class="row">
            <!-- Start col -->
            <div class="col-lg-12">
                <div class="card m-b-30">
                    <div class="card-header">
                        <h5 class="card-title">Teams</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="datatable-buttons" class="table table-striped table-bordered">
                                <thead>
                                <tr>
                                    <th data-breakpoints="xs">#</th>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th>Position</th>
                                    <th data-breakpoints="xs sm">Added On</th>
                                    <th data-breakpoints="xs sm md">Last Updated</th>
                                    <th data-type="html" data-breakpoints="xs sm md">Info</th>
                                </tr>
                                </thead>
                                <tbody>
                                    @if($teams)
                                        @foreach ($teams as $key => $team)
                                        <tr>
                                            <td>{{($key + 1)}}</td>
                                            <td>{{$team['name']}}</td>
                                            <td>{{$team['phone']}}</td>
                                            <td>{{$team['email']}}</td>
                                            <td>{{$team['role']}}</td>
                                            <td>{{$team['created_at']}}</td>
                                            <td>{{$team['updated_at']}}</td>
                                            <td><div class="btn-group" role="group" aria-label="action buttons">
                                                <a href="{{route('admin.editTeam', ['team_id'=>$team->id])}}"><button type="button" class="btn btn-success"><i class="fa fa-pencil"></i></button></a>
                                                <button type="button" class="btn btn-danger"  onclick="deleteTeam({{$team['id']}})"><i class="fa fa-trash"></i></button>
                                              </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th data-breakpoints="xs">#</th>
                                        <th>Name</th>
                                        <th>Phone</th>
                                        <th>Email</th>
                                        <th>Position</th>
                                        <th data-breakpoints="xs sm">Added On</th>
                                        <th data-breakpoints="xs sm md">Last Updated</th>
                                        <th data-type="html" data-breakpoints="xs sm md">Info</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End col -->
        </div>
        <!--End row -->
    </div>
    <!-- End Contentbar -->
    <div class="modal fade team-modal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleLargeModalLabel">Add Team Member</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form method="post" action="{{route('admin.addTeam')}}" enctype="multipart/form-data">
                        @csrf
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="org-name" class="form-label">Name of Organization</label>
                                <input type="text" class="form-control" value="{{auth()->user()->profile->organization}}" id="org-name" name="orgName" required>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="org-hqtr" class="form-label">Organization HDQTR</label>
                                <input type="text" class="form-control" value="{{auth()->user()->profile->headquarter}}" id="org-hqtr" name="orgHeadquarter" required>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="org-address" class="form-label">Address of Organization</label>
                                <input type="text" class="form-control" value="{{auth()->user()->profile->org_address}}" id="org-address" name="orgAddress" required>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label>Name</label>
                                <input type="text" name="name" class="form-control" required="required">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label>Phone</label>
                                <input type="tel" name="tel" class="form-control" required="required">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control" required="required">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="voter_card" class="form-label">Voter's Card(Image only)</label>
                                <input type="file" class="form-control" id="voter_card" name="voter_card" required>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label">State</label>
                                <select name="state" class="form-control" id="state">
                                    <option value="{{auth()->user()->profile->state}}">{{auth()->user()->profile->state}}</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="zone" class="form-label">Geo Political Zone</label>
                                <select name="zone" class="form-control" id="zone">
                                    <option value="{{auth()->user()->profile->zone}}">{{auth()->user()->profile->zone}}</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="lga" class="form-label">LGA</label>
                                <input type="text" class="form-control" id="lga" value="{{auth()->user()->profile->lga}}" name="lga" required>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="ward" class="form-label">Ward</label>
                                <input type="text" class="form-control" value="{{auth()->user()->profile->ward}}" id="ward" name="ward" required>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="mb-3">
                                <label>Position</label>
                                <select name="position" class="form-control" required="required">
                                    <option value="member">Member</option>
                                    <option value="secretary">SECRETARY</option>
                                    <option value="zonal exco">ZONAL EXCO</option>
                                    <option value="state exco">STATE EXCO</option>
                                    <option value="lga exco">LGA EXCO</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="mb-3">
                                <button type="submit" class="btn btn-primary">Save</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function deleteTeam(id){
            Swal.fire({
                title: "Do you want to delete this item?",
                showCancelButton: true,
                confirmButtonText: "Yes"
            }).then((result) => {
                if (result.isConfirmed) {
                    var url = '/dashboard/delete-team/' + id;
                    $.ajax({
                        url: url,
                        type: 'GET',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (response) {
                            response = JSON.parse(response);
                            if (response.status == 'success') {
                                Swal.fire("info", "Faq deleted", "success");
                                location.reload();
                            } else {
                                Swal.fire("Oooops!", "The server was unable to handle your request at the moment!", "error");
                            }
                        },
                        error: function (xhr) {
                            console.error('Error:', xhr.responseText);
                            Swal.fire("Oooops!", "The server encountered an error while processing your request!", "error");
                        }
                    });

                }
            });
        }
    </script>
@endsection
