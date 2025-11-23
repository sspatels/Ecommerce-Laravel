@extends('front.layouts.app')

@section('contents')
<section class="section-5 pt-3 pb-3 mb-3 bg-white">
    <div class="container">
        <div class="light-font">
            <ol class="breadcrumb primary-color mb-0">
                <li class="breadcrumb-item"><a class="white-text" href="#">My Account</a></li>
                <li class="breadcrumb-item">Settings</li>
            </ol>
        </div>
    </div>
</section>

<section class=" section-11 ">
    <p>{{ Auth::User()->name }}</p>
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
                        <h2 class="h5 mb-0 pt-2 pb-2">Personal Information</h2>
                    </div>
                    <form action="" name="profileForm" id="profileForm">
                        <div class="card-body p-4">
                            <div class="row">
                                <div class="mb-3">               
                                    <label for="name">Name</label>
                                    <input type="text" name="name" id="name" placeholder="Enter Your Name" value="{{$user->name}}" class="form-control">
                                    <p></p>
                                </div>
                                <div class="mb-3">            
                                    <label for="email">Email</label>
                                    <input type="text" name="email" id="email" placeholder="Enter Your Email" value="{{$user->email}}" class="form-control">
                                    <p></p>
                                </div>
                                <div class="mb-3">                                    
                                    <label for="phone">Phone</label>
                                    <input type="text" name="phone" id="phone" placeholder="Enter Your Phone" value="{{$user->phone}}" class="form-control">
                                    <p></p>
                                </div>
                                <div class="d-flex">
                                    <button type="submit" class="btn btn-dark">Update</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="card mt-5">
                    <div class="card-header">
                        <h2 class="h5 mb-0 pt-2 pb-2">Address</h2>
                    </div>
                    <form action="" name="addressForm" id="addressForm">
                        <div class="card-body p-4">
                            <div class="row">
                                <div class="col-md-6 mb-3">               
                                    <label for="firstname">First Name</label>
                                    <input type="text" name="first_name" id="first_name" placeholder="Enter Your First Name" value="{{(!empty($address->first_name) ? $address->first_name : '')}}" class="form-control">
                                    <p></p>
                                </div>
                                <div class="col-md-6 mb-3">               
                                    <label for="lastname">Last Name</label>
                                    <input type="text" name="last_name" id="last_name" placeholder="Enter Your Last Name" value="{{(!empty($address->last_name) ? $address->last_name : '')}}" class="form-control">
                                    <p></p>
                                </div>
                                <div class="col-md-6 mb-3">            
                                    <label for="email">Email</label>
                                    <input type="text" name="email_add" id="email_add" placeholder="Enter Your Email" value="{{(!empty($address->email) ? $address->email : '')}}" class="form-control">
                                    <p></p>
                                </div>
                                <div class="col-md-6 mb-3">                                    
                                    <label for="mobile">Mobile</label>
                                    <input type="text" name="mobile" id="mobile" placeholder="Enter Your Phone" value="{{(!empty($address->mobile) ? $address->mobile : '')}}" class="form-control">
                                    <p></p>
                                </div>
                                <div class="mb-3">                                    
                                    <label for="mobile">Country</label>
                                    <select name="country_id" id="country_id" class="form-control">
                                        <option value="">Select a Country</option>
                                        @if ($countries->isNotEmpty())
                                           @foreach ($countries as $country)
                                           <option {{(!empty($address->country_id) && $country->id==$address->country_id) ? 'selected' : ''}} value="{{$country->id}}">{{$country->name}}</option>
                                           @endforeach 
                                        @endif
                                    </select>
                                    <p></p>
                                </div>
                                <div class="mb-3">                                    
                                    <label for="address">Address</label>
                                    <textarea name="address" id="address" cols="30" rows="5" class="form-control">{{(!empty($address->address) ? $address->address : '')}}</textarea>
                                    <p></p>
                                </div>
                                <div class="col-md-6 mb-3">                                    
                                    <label for="apartment">Appartment</label>
                                    <input type="text" name="apartment" id="apartment" placeholder="Apartment" value="{{(!empty($address->apartment) ? $address->apartment : '')}}" class="form-control">
                                    <p></p>
                                </div>
                                <div class="col-md-6 mb-3">                                    
                                    <label for="city">City</label>
                                    <input type="text" name="city" id="city" placeholder="City" value="{{(!empty($address->city) ? $address->city : '')}}" class="form-control">
                                    <p></p>
                                </div>
                                <div class="col-md-6 mb-3">                                    
                                    <label for="state">State</label>
                                    <input type="text" name="state" id="state" placeholder="State" value="{{(!empty($address->state) ? $address->state : '')}}" class="form-control">
                                    <p></p>
                                </div>
                                <div class="col-md-6 mb-3">                                    
                                    <label for="zip">Zip</label>
                                    <input type="text" name="zip" id="zip" placeholder="Zip" value="{{(!empty($address->zip) ? $address->zip : '')}}" class="form-control">
                                    <p></p>
                                </div>
                                <div class="d-flex">
                                    <button type="submit" class="btn btn-dark">Update</button>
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
        $('#profileForm').submit(function (e){
        e.preventDefault();
        $.ajax({
            url:'{{route('account.updateProfile')}}',
            type:'post',
            data:$(this).serializeArray(),
            dataType:'json',
            success:function(response){
              if(response.status == true){
                // reset all condition
                $('#name').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
                $('#email').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
                $('#phone').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');

                window.location.href='{{route('account.profile')}}';

              }else{
                var error = response.error;

                if(error.name){
                   $('#name').addClass('is-invalid').siblings('p').addClass('invalid-feedback').html(error.name);
                }else{
                   $('#name').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');     
                }
                if(error.email){
                    $('#email').addClass('is-invalid').siblings('p').addClass('invalid-feedback').html(error.email);
                }else{
                    $('#email').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
                }
                if(error.phone){
                    $('#phone').addClass('is-invalid').siblings('p').addClass('invalid-feedback').html(error.phone);
                }else{
                    $('#phone').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
                }
            }
            }
        });
        });

        $('#addressForm').submit(function(e) {
            e.preventDefault();
            $.ajax({
                url:'{{route('account.updateAddress')}}',
                type:'post',
                data:$(this).serializeArray(),
                dataType:'json',
                success:function(response){
                  if(response.status == true){

                    $('#first_name').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
                    $('#first_name').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
                    $('#email_add').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
                    $('#country_id').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
                    $('#address').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
                    $('#apartment').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
                    $('#city').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
                    $('#state').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
                    $('#zip').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
                    $('#mobile').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');

                    window.location.href='{{route('account.profile')}}';


                  }else{
                    var error = response.error;
                    if(error.first_name){
                        $('#first_name').addClass('is-invalid').siblings('p').addClass('invalid-feedback').html(error.first_name);
                    }else{
                        $('#first_name').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
                    }
                    if(error.last_name){
                        $('#last_name').addClass('is-invalid').siblings('p').addClass('invalid-feedback').html(error.last_name);
                    }else{
                        $('#last_name').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
                    }
                    if(error.email){
                        $('#email_add').addClass('is-invalid').siblings('p').addClass('invalid-feedback').html(error.email);
                    }else{
                        $('#email_add').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
                    }
                    if(error.country_id){
                        $('#country_id').addClass('is-invalid').siblings('p').addClass('invalid-feedback').html(error.country_id);
                    }else{
                        $('#country_id').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
                    }
                    if(error.address){
                        $('#address').addClass('is-invalid').siblings('p').addClass('invalid-feedback').html(error.address);
                    }else{
                        $('#address').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
                    }
                    if(error.apartment){
                        $('#apartment').addClass('is-invalid').siblings('p').addClass('invalid-feedback').html(error.apartment);
                    }else{
                        $('#apartment').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
                    }
                    if(error.city){
                        $('#city').addClass('is-invalid').siblings('p').addClass('invalid-feedback').html(error.city);
                    }else{
                        $('#city').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
                    }
                    if(error.state){
                        $('#state').addClass('is-invalid').siblings('p').addClass('invalid-feedback').html(error.state);
                    }else{
                        $('#state').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
                    }
                    if(error.zip){
                        $('#zip').addClass('is-invalid').siblings('p').addClass('invalid-feedback').html(error.zip);
                    }else{
                        $('#zip').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
                    }
                    if(error.mobile){
                        $('#mobile').addClass('is-invalid').siblings('p').addClass('invalid-feedback').html(error.mobile);
                    }else{
                        $('#mobile').removeClass('is-invalid').siblings('p').removeClass('invalid-feedback').html('');
                    }
                  }
                }
            })
        })
    </script>
@endsection