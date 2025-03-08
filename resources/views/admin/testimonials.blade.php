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
                        <li class="breadcrumb-item active" aria-current="page">Testimonials</li>
                    </ol>
                </div>
            </div>
            <div class="col-md-4 col-lg-4">
                <div class="widgetbar">
                    <button class="btn btn-primary" data-toggle="modal" data-target=".testimonial-modal"><i class="ri-add-line align-middle mr-2"></i>ADD</button>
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
                        <h5 class="card-title">Testimonials</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="datatable-buttons" class="table table-striped table-bordered">
                                <thead>
                                <tr>
                                    <th data-breakpoints="xs">#</th>
                                    <th>Name</th>
                                    <th>Occupation</th>
                                    <th>Added On</th>
                                    <th>Last Updated</th>
                                    <th data-type="html" data-breakpoints="xs sm md">Info</th>
                                </tr>
                                </thead>
                                <tbody>
                                    @if($testimonials)
                                        @foreach ($testimonials as $key => $testimonial)
                                        <tr>
                                            <td>{{($key + 1)}}</td>
                                            <td>{{$testimonial->name}}</td>
                                            <td>{{$testimonial->occupation}}</td>
                                            <td>{{$testimonial['created_at']}}</td>
                                            <td>{{$testimonial['updated_at']}}</td>
                                            <td><div class="btn-group" role="group" aria-label="action buttons">
                                                <button type="button" class="btn btn-success" data-toggle="modal" data-target=".edit-testimonial-modal" onclick="editTestimonial({{$testimonial->id}})"><i class="fa fa-pencil"></i></button>
                                                <button type="button" class="btn btn-danger"  onclick="deleteTestimonial({{$testimonial->id}})"><i class="fa fa-trash"></i></button>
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
                                        <th>Occupation</th>
                                        <th>Added On</th>
                                        <th>Last Updated</th>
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
    <div class="modal fade testimonial-modal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleLargeModalLabel">Add Testimonial Member</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form method="post" action="{{route('admin.addTestimonial')}}">
                        @csrf
                        <div class="form-group mb-2">
                            <label>Name</label>
                            <input type="text" name="name" class="form-control" required="required">
                        </div>
                        <div class="form-group mb-2">
                            <label>Occupation</label>
                            <input type="text" name="occupation" class="form-control">
                        </div>
                        <div class="form-group mb-2">
                            <label>Testimonial</label>
                            <input type="text" name="testimonial" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade edit-testimonial-modal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalTitle">Edit Testimonial</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form method="post" id="edit-testimonial-form" action="{{route('admin.updateTestimonial')}}" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group mb-2">
                            <label>Name</label>
                            <input type="text" name="name" id="testimonial-name" class="form-control" required="required">
                        </div>
                        <input type="hidden" name="id" id="testimonial-id">
                        <div class="form-group mb-2">
                            <label>Occupation</label>
                            <input type="text" name="occupation" id="testimonial-occupation" class="form-control" required="required">
                        </div>
                        <div class="form-group mb-2">
                            <label>Testimonial</label>
                            <input type="text" name="testimonial" id="testimonial-testimonial" class="form-control">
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
        function editTestimonial(id){
            var url = '/dashboard/get-testimonial/' + id;
            $.get(url, function(response, status){
                if(response.status == 'success'){
                    $("#testimonial-name").val(response.data.name);
                    $("#testimonial-occupation").val(response.data.occupation);
                    $("#testimonial-id").val(response.data.id);
                    $("#testimonial-testimonial").val(response.data.testimonial);
                }else{
                    Swal.fire("error", "Something went wrong.");
                }
            });
        }
        function deleteTestimonial(id){
            Swal.fire({
                title: "Do you want to delete this item?",
                showCancelButton: true,
                confirmButtonText: "Yes"
            }).then((result) => {
                if (result.isConfirmed) {
                    var url = '/dashboard/delete-testimonial/' + id;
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
