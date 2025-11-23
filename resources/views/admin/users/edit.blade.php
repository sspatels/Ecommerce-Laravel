@extends('admin.layouts.app')

@section('contents')
   <!-- Content Header (Page header) -->
   <section class="content-header">					
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Create User</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{route('user.index')}}" class="btn btn-primary">Back</a>
            </div>
        </div>
    </div>
    <!-- /.container-fluid -->
</section>
<!-- Main content -->
<section class="content">
    <!-- Default box -->
    <div class="container-fluid">
        <form  id="userForm" enctype="multipart/form-data">
        <div class="card">
            {{-- <p id='message'></p> --}}
            <div class="card-body">								
                <div class="row">
                    <div class="col-md-6">
                        {{-- @csrf --}}
                        
                        <div class="mb-3">
                            <label for="name">Name</label>
                            <input type="text" name="name" id="name" value="{{$user->name}}" class="form-control" placeholder="Name">	
                            <p></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="email">Email</label>
                            <input type="text" name="email" id="email" value="{{$user->email}}" class="form-control" placeholder="Email">
                            <p></p>	
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="password">Password</label>
                            <input type="text" name="password" id="password" value="{{$user->password}}" class="form-control" placeholder="Password">
                            <p></p>	
                        </div>
                    </div>	
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="phone">Phone</label>
                            <input type="text" name="phone" id="phone" value="{{$user->phone}}" class="form-control" placeholder="Phone">
                            <p></p>	
                        </div>
                    </div>										
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="status">Status</label>
                            <select class="form-control" id="status" name="status">
                                <option {{($user->status==1) ? 'selected' : ''}} value="1">Active</option>
                                <option {{($user->status==0) ? 'selected' : ''}} value="0">Inactive</option>
                            </select>
                        </div>
                    </div>								
            </div>
        </div>							
        </div>
        <div class="pb-5 pt-3">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="#" class="btn btn-outline-dark ml-3">Cancel</a>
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
    $('#userForm').submit(function(e) {
        e.preventDefault();
        var element = $(this);
        $("button[type=submit]").prop('disabled',true);
        $.ajax({
            url:'{{route('user.update',$user->id)}}',
            type:'post',
            data:element.serializeArray(),
            dataType: 'json',
            success:function(response){
             $("button[type=submit]").prop('disabled',false);

            if(response['status']==true){
              
                window.location.href='{{route('user.index')}}';

                $('#name').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
                $('#email').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
                $('#phone').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
                $('#status').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
                $('#password').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
                // $('#message').html(response['message']);
            }else{
            var errors = response['errors'];
            if(errors['name']){
                $('#name').addClass('is-invalid').siblings('p').addClass('invalid-feedback').html(errors['name']);
            }else{
                $('#name').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
            }
            if(errors['email']){
                $('#email').addClass('is-invalid').siblings('p').addClass('invalid-feedback').html(errors['email']);
            }else{
                $('#email').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
            }
            if(errors['password']){
                $('#password').addClass('is-invalid').siblings('p').addClass('invalid-feedback').html(errors['password']);
            }else{
                $('#password').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
            }
            if(errors['phone']){
                $('#phone').addClass('is-invalid').siblings('p').addClass('invalid-feedback').html(errors['phone']);
            }else{
                $('#phone').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
            }
            if(errors['status']){
                $('#status').addClass('is-invalid').siblings('p').addClass('invalid-feedback').html(errors['status']);
            }else{
                $('#status').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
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

// dropzone script
Dropzone.autoDiscover = false;    
const dropzone = $("#image").dropzone({ 
    init: function() {
        this.on('addedfile', function(file) {
            if (this.files.length > 1) {
                this.removeFile(this.files[0]);
            }
        });
    },
    url:  "{{ route('temp-images.create') }}",
    maxFiles: 1,
    paramName: 'image',
    addRemoveLinks: true,
    acceptedFiles: "image/jpeg,image/png,image/gif",
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }, success: function(file, response){
        $("#image_id").val(response.image_id);
        //console.log(response)
    }
});
</script>

@endsection
				
		
		