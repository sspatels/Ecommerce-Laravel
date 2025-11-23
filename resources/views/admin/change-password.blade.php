@extends('admin.layouts.app')

@section('contents')
   <!-- Content Header (Page header) -->
   <section class="content-header">					
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Change Password</h1>
            </div>
        </div>
    </div>
    <!-- /.container-fluid -->
</section>
<!-- Main content -->
<section class="content">
    <!-- Default box -->
    <div class="container-fluid">
        @include('admin.message')
        <form  id="changePassword" name="changePassword" enctype="multipart/form-data">
        <div class="card">
            {{-- <p id='message'></p> --}}
            <div class="card-body">						
                <div class="row">
                    <div class="col-md-12">
                        <div class="mb-3">               
                            <label for="name">Old Password</label>
                            <input type="password" name="old_password" id="old_password" placeholder="Old Password" class="form-control">
                            <p></p>
                        </div>
                    </div>
                   <div class="col-md-12">
                        <div class="mb-3">               
                            <label for="name">New Password</label>
                            <input type="password" name="new_password" id="new_password" placeholder="New Password" class="form-control">
                            <p></p>
                        </div>
                   </div>
                    <div class="col-md-12">
                        <div class="mb-3">               
                            <label for="name">Confirm Password</label>
                            <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm Password" class="form-control">
                            <p></p>
                        </div>
                    </div>
                </div>								
            </div>
        </div>							
        </div>
        <div class="pb-5 pt-3">
            <button type="submit" name="submit" id="submit" class="btn btn-primary">Update</button>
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
    $('#changePassword').submit(function(e) {
        e.preventDefault();
        var element = $(this);
        $("button[type=submit]").prop('disabled',true);
        $.ajax({
            url:'{{route('admin.changePassword')}}',
            type:'post',
            data:element.serializeArray(),
            dataType: 'json',
            success:function(response){
             $("button[type=submit]").prop('disabled',false);

            if(response['status']==true){
              
                window.location.href='{{route('admin.showChangePasswordForm')}}';

                $('#old_password').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
                $('#new_password').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
                $('#confirm_password').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
            }else{
            var error = response['error'];
            if(error['old_password']){
                $('#old_password').addClass('is-invalid').siblings('p').addClass('invalid-feedback').html(error['old_password']);
            }else{
                $('#old_password').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
            }
            if(error['new_password']){
                $('#new_password').addClass('is-invalid').siblings('p').addClass('invalid-feedback').html(error['new_password']);
            }else{
                $('#new_password').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
            }
            if(error['confirm_password']){
                $('#confirm_password').addClass('is-invalid').siblings('p').addClass('invalid-feedback').html(error['confirm_password']);
            }else{
                $('#confirm_password').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
            }
            }
            

            }, error:function(jqXHR, exception){
                console.log("Something went Wrong!!");
            }
        })
    })
})


</script>

@endsection
				
		
		