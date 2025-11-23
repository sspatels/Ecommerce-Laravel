@extends('front.layouts.app')

@section('contents')
<section class=" section-11 ">
    <div class="container  mt-5">
        <div class="row">
            <div class="col-md-12">
                @include('front.account.common.message')
            </div>
            <div class="col-md-3">
                @include('front.account.common.sidebar')
            </div>
            <div class="col-md-9">
                <div class="card">
                    <div class="card-header">
                        <h2 class="h5 mb-0 pt-2 pb-2">Change Password</h2>
                    </div>
                    <form action="" method="post" id="changePasswordForm" name="changePasswordForm">
                        <div class="card-body p-4">
                            <div class="row">
                                <div class="mb-3">               
                                    <label for="name">Old Password</label>
                                    <input type="password" name="old_password" id="old_password" placeholder="Old Password" class="form-control">
                                    <p></p>
                                </div>
                                <div class="mb-3">               
                                    <label for="name">New Password</label>
                                    <input type="password" name="new_password" id="new_password" placeholder="New Password" class="form-control">
                                    <p></p>
                                </div>
                                <div class="mb-3">               
                                    <label for="name">Confirm Password</label>
                                    <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm Password" class="form-control">
                                    <p></p>
                                </div>
                                <div class="d-flex">
                                    <button type="submit" name="submit" id="submit" class="btn btn-dark">Save</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section> 
@endsection

@section('customJs')
    <script>
        $('#changePasswordForm').submit(function(e) {
            e.preventDefault();
            $('submit').prop('disabled',true);
            $.ajax({
                url:'{{route('account.changePassword')}}',
                type:'post',
                data:$(this).serializeArray(),
                dataType:'json',
                success:function(response) {
                $('submit').prop('disabled',false);
                if(response.status == true){
                    $('#old_password').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
                    $('#new_password').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
                    $('#confirm_password').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');

                    window.location.href='{{route('account.showChangePassword')}}';

                }else{
                    let error = response.error;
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
                },
                error:function(){
                    
                }
            })
        })
    </script>
@endsection