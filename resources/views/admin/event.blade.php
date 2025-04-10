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
                        <li class="breadcrumb-item active" aria-current="page">Events</li>
                    </ol>
                </div>
            </div>
            <div class="col-md-4 col-lg-4">
                <div class="widgetbar">
                    <button class="btn btn-primary" data-toggle="modal" data-target=".event-modal"><i class="ri-add-line align-middle mr-2"></i>ADD</button>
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
                        <h5 class="card-title">Events</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="datatable-buttons" class="table table-striped table-bordered">
                                <thead>
                                <tr>
                                    <th data-breakpoints="xs">#</th>
                                    <th>Name</th>
                                    <th>Description</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th data-breakpoints="xs sm">Added On</th>
                                    <th data-type="html" data-breakpoints="xs sm md">Info</th>
                                </tr>
                                </thead>
                                <tbody>
                                    @if($events)
                                        @foreach ($events as $key => $e)
                                        <tr>
                                            <td>{{($key + 1)}}</td>
                                            <td>{{$e['name']}}</td>
                                            <td>{{$e['description']}}</td>
                                            <td>{{$e['start']}}</td>
                                            <td>{{$e['end']}}</td>
                                            <td>{{$e['created_at']}}</td>
                                            <td><div class="btn-group" role="group" aria-label="action buttons">
                                                <button type="button" class="btn btn-success" data-toggle="modal" data-target=".edit-event-modal" onclick="editEvent({{$e['id']}})"><i class="fa fa-pencil"></i></button>
                                                <button type="button" class="btn btn-danger"  onclick="deleteEvent({{$e['id']}})"><i class="fa fa-trash"></i></button>
                                              </div></td>
                                        </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th data-breakpoints="xs">#</th>
                                        <th>Name</th>
                                        <th>Description</th>
                                        <th>Start Date</th>
                                        <th>End Date</th>
                                        <th data-breakpoints="xs sm">Added On</th>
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
    <div class="modal fade event-modal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleLargeModalLabel">Add Event</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form method="post" action="{{route('admin.addEvent')}}">
                        @csrf
                        <div class="form-group mb-2">
                            <label>Name</label>
                            <input type="text" name="name" class="form-control" required="required">
                        </div>
                        <div class="form-group mb-2">
                            <label>Description</label>
                            <textarea name="description" class="form-control" required="required"></textarea>
                        </div>
                        <div class="form-group mb-2">
                            <label>Start Date</label>
                            <input type="datetime-local" name="start" class="form-control" required="required">
                        </div>
                        <div class="form-group mb-2">
                            <label>End Date</label>
                            <input type="datetime-local" name="end" class="form-control" required="required">
                        </div>
                        <div class="form-group mb-2">
                            <label>Status</label>
                            <select name="status" class="form-control" required="required">
                                <option value="0">Not Started</option>
                                <option value="1">Has Ended</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade edit-event-modal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalTitle">Edit Event</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form method="post" id="edit-category-form" action="{{route('admin.updateEvent')}}" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group mb-2">
                            <label>Name</label>
                            <input type="text" name="name" id="event-name" class="form-control" required="required">
                        </div>
                        <input type="hidden" name="id" id="event-id">
                        <div class="form-group mb-2">
                            <label>Description</label>
                            <textarea name="description" id="event-description" class="form-control" required="required"></textarea>
                        </div>
                        <div class="form-group mb-2">
                            <label>Start Date</label>
                            <input type="datetime-local" name="event-start" class="form-control" required="required">
                        </div>
                        <div class="form-group mb-2">
                            <label>End Date</label>
                            <input type="datetime-local" name="event-end" class="form-control" required="required">
                        </div>
                        <div class="form-group mb-2">
                            <label>Status</label>
                            <select name="event-status" class="form-control" required="required">
                                <option value="0">Not Started</option>
                                <option value="1">Has Ended</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function editEvent(id){
            var url = '/dashboard/get-event/' + id;
            $.get(url, function(response, status){
                if(response.status == 'success'){
                    $("#event-title").val(response.data.name);
                    $("#event-description").val(response.data.description);
                    $("#event-id").val(response.data.id);
                    $("#event-start").val(response.data.start);
                    $("#event-end").val(response.data.end);
                    document.getElementById('event-status').innerHTML += '<option selected value="'+ response.data.status +'">'+ response.data.status +'</option>';
                }else{
                    Swal.fire("error", "Something went wrong.");
                }
            });
        }
        function deleteEvent(id){
            Swal.fire({
                title: "Do you want to delete this item?",
                showCancelButton: true,
                confirmButtonText: "Yes"
            }).then((result) => {
                if (result.isConfirmed) {
                    var url = '/dashboard/delete-event/' + id;
                    $.ajax({
                        url: url,
                        type: 'GET',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (response) {
                            response = JSON.parse(response);
                            if (response.status == 'success') {
                                Swal.fire("info", "Event deleted", "success");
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
