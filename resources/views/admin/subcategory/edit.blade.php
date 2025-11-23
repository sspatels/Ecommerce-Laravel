@extends('admin.layouts.app')

@section('contents')
  <!-- Content Header (Page header) -->
  <section class="content-header">					
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Edit Sub Category</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{route('subcategories.category')}}" class="btn btn-primary">Back</a>
            </div>
        </div>
    </div>
    <!-- /.container-fluid -->
</section>
<!-- Main content -->
<section class="content">
    <!-- Default box -->
    <div class="container-fluid">
       <form action="" id="subcategoryForm" enctype="multipart/form-data">
            <div class="card">
                <div class="card-body">								
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name">Category</label>
                                <select name="category" id="category" class="form-control">
                                    <option value="0">--Select Category--</option>
                                    @if (!empty($category))
                                        @foreach ($category as $categories)
                                        <option {{$categories->id==$subcategory->category_id ? 'selected' : ''}}  value="{{$categories->id}}">{{$categories->name}}</option> 
                                        @endforeach
                                    @endif
                                </select>
                                <p></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name">Name</label>
                                <input type="text" name="name" id="name" class="form-control" placeholder="Name" value="{{$subcategory->name}}">
                                <p></p>	
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="slug">Slug</label>
                                <input type="text" name="slug" id="slug" class="form-control" placeholder="Slug" value="{{$subcategory->slug}}" readonly>
                                <p></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status">Status</label>
                                <select class="form-control" id="status" name="status">
                                    <option {{ $subcategory->status==1 ? 'selected' : '' }} value="1">Active</option>
                                    <option {{ $subcategory->status==0 ? 'selected' : '' }} value="0">Inactive</option>
                                </select>
                            </div>
                        </div>		
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status">Show on Home</label>
                                <select class="form-control" id="status" name="showHome">
                                    <option {{ $subcategory->showHome=='Yes' ? 'selected' : '' }} value="Yes">Yes</option>
                                    <option {{ $subcategory->showHome=='No' ? 'selected' : '' }} value="No">No</option>
                                  </select>
                            </div>
                        </div>						
                    </div>
            </div>							
            </div>
            <div class="pb-5 pt-3">
                <button class="btn btn-primary">Update</button>
                <a href="subcategory.html" class="btn btn-outline-dark ml-3">Cancel</a>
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
    $('#subcategoryForm').submit(function(e) {
        e.preventDefault();
        var element = $(this);
        $("button[type=submit]").prop('disabled',true);
        $.ajax({
            url:'{{route('subcategories.update',$subcategory->id)}}',
            type:'put',
            data:element.serializeArray(),
            dataType: 'json',
            success:function(response){
             $("button[type=submit]").prop('disabled',false);

            if(response['status']){
              
                window.location.href='{{route('subcategories.category')}}';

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
				
		
		