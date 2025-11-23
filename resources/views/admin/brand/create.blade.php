@extends('admin.layouts.app')

@section('contents')
<!-- Content Header (Page header) -->
<section class="content-header">					
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Create Brand</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{route('brand.brands')}}" class="btn btn-primary">Back</a>
            </div>
        </div>
    </div>
    <!-- /.container-fluid -->
</section>
<!-- Main content -->
<section class="content">
    <!-- Default box -->
    <div class="container-fluid">
        <form id="brandForm" enctype="multipart/form-data">
        <div class="card">
            <div class="card-body">								
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="name">Name</label>
                            <input type="text" name="name" id="name" class="form-control" placeholder="Name">	
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="slug">Slug</label>
                            <input type="text" name="slug" id="slug" class="form-control" placeholder="Slug" readonly>	
                        </div>
                    </div>	
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="status">Status</label>
                            <select class="form-control" id="status" name="status">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                              </select>
                        </div>
                    </div>									
                </div>
            </div>							
        </div>
        <div class="pb-5 pt-3">
            <button class="btn btn-primary">Create</button>
            <a href="brands.html" class="btn btn-outline-dark ml-3">Cancel</a>
        </div>
    </form>
    </div>
    <!-- /.card -->
</section>
<!-- /.content -->
@endsection

@section('customJs')

<script>
    $(document).ready(function(e){
    $('#brandForm').submit(function(e) {
        e.preventDefault();
        var element = $(this);
        $("button[type=submit]").prop('disabled',true);
        $.ajax({
            url:'{{route('brand.store')}}',
            type:'post',
            data:element.serializeArray(),
            dataType: 'json',
            success:function(response){
             $("button[type=submit]").prop('disabled',false);

            if(response['status']==true){
              
                window.location.href='{{route('brand.brands')}}';

                $('#name').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
                $('#slug').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
                // $('#message').html(response['message']);
            }else{
            var errors = response['errors'];
            if(errors['category']){
                $('#category').addClass('is-invalid').siblings('p').addClass('invalid-feedback').html(errors['category']);
            }else{
                $('#category').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
            }
            if(errors['name']){
                $('#name').addClass('is-invalid').siblings('p').addClass('invalid-feedback').html(errors['name']);
            }else{
                $('#name').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
            }

            if(errors['slug']){
                $('#slug').addClass('is-invalid').siblings('p').addClass('invalid-feedback').html(errors['slug']);
            }else{
                $('#slug').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
            }
            }
            

            }, error:function(jqXHR, exception){
                console.log("Something went Wrong!!");
            }
        })
    })
})

    $('#name').change(function() {
    var element = $(this).val();
    $("button[type=submit]").prop('disabled',true);
    $.ajax({
        url:'{{route('getSlug')}}',
        type:'get',
        data:{title:element},
        dataType:'json',
        success: function(response){
        $("button[type=submit]").prop('disabled',false);
        if(response['status'] == true) {
            $('#slug').val(response['slug']);
        }
         
        }
    })
});
</script>

@endsection
				
		
		