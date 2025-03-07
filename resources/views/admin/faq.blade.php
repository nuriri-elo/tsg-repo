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
                        <li class="breadcrumb-item active" aria-current="page">FAQs</li>
                    </ol>
                </div>
            </div>
            <div class="col-md-4 col-lg-4">
                <div class="widgetbar">
                    <button class="btn btn-primary" data-toggle="modal" data-target=".faq-modal"><i class="ri-add-line align-middle mr-2"></i>ADD</button>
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
                        <h5 class="card-title">FAQs</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="datatable-buttons" class="table table-striped table-bordered">
                                <thead>
                                <tr>
                                    <th data-breakpoints="xs">#</th>
                                    <th>Question</th>
                                    <th>Answer</th>
                                    <th data-breakpoints="xs sm">Added On</th>
                                    <th data-breakpoints="xs sm md">Last Updated</th>
                                    <th data-type="html" data-breakpoints="xs sm md">Info</th>
                                </tr>
                                </thead>
                                <tbody>
                                    @if($faqs)
                                        @foreach ($faqs as $key => $faq)
                                        <tr>
                                            <td>{{($key + 1)}}</td>
                                            <td>{{$faq['question']}}</td>
                                            <td>{{$faq['answer']}}</td>
                                            <td>{{$faq['created_at']}}</td>
                                            <td>{{$faq['updated_at']}}</td>
                                            <td><div class="btn-group" role="group" aria-label="action buttons">
                                                <button type="button" class="btn btn-success" data-toggle="modal" data-target=".edit-faq-modal" onclick="editFaq({{$faq['id']}})"><i class="fa fa-pencil"></i></button>
                                                <button type="button" class="btn btn-danger"  onclick="deleteFaq({{$faq['id']}})"><i class="fa fa-trash"></i></button>
                                              </div></td>
                                        </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th data-breakpoints="xs">#</th>
                                        <th>Question</th>
                                        <th>Answer</th>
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
    <div class="modal fade faq-modal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleLargeModalLabel">Add Faq</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form method="post" action="{{route('admin.addFaq')}}">
                        @csrf
                        <div class="form-group mb-2">
                            <label>Question</label>
                            <input type="text" name="question" class="form-control" required="required">
                        </div>
                        <div class="form-group mb-2">
                            <label>Answer</label>
                            <textarea name="answer" class="form-control" required="required"></textarea>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade edit-faq-modal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalTitle">Edit Faq</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form method="post" id="edit-faq-form" action="{{route('admin.updateFaq')}}" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group mb-2">
                            <label>Question</label>
                            <input type="text" name="question" id="faq-question" class="form-control" required="required">
                        </div>
                        <input type="hidden" name="id" id="faq-id">
                        <div class="form-group mb-2">
                            <label>Answer</label>
                            <textarea name="answer" id="faq-answer" class="form-control" required="required"></textarea>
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
        function editFaq(id){
            var url = '/dashboard/get-faq/' + id;
            $.get(url, function(response, status){
                if(response.status == 'success'){
                    $("#faq-question").val(response.data.question);
                    $("#faq-answer").val(response.data.answer);
                    $("#faq-id").val(response.data.id);
                }else{
                    Swal.fire("error", "Something went wrong.");
                }
            });
        }
        function deleteFaq(id){
            Swal.fire({
                title: "Do you want to delete this item?",
                showCancelButton: true,
                confirmButtonText: "Yes"
            }).then((result) => {
                if (result.isConfirmed) {
                    var url = '/dashboard/delete-faq/' + id;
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
