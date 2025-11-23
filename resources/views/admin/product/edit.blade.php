@extends('admin.layouts.app')

@section('contents')
    <!-- Content Header (Page header) -->
    <section class="content-header">					
        <div class="container-fluid my-2">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Create Product</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="{{route('product.products')}}" class="btn btn-primary">Back</a>
                </div>
            </div>
        </div>
        <!-- /.container-fluid -->
    </section>
    <!-- Main content -->
    <section class="content">
        <!-- Default box -->
       <form action="" method="post" name="productForm" id="productForm" enctype="multipart/form-data">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-8">
                    <div class="card mb-3">
                        <div class="card-body">								
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="title">Title</label>
                                        <input type="text" name="title" id="title" class="form-control" placeholder="Title" value="{{$product->title}}">
                                        <p class="error"></p>	
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="slug">Slug</label>
                                        <input type="text" name="slug" id="slug" class="form-control" placeholder="slug" value="{{$product->slug}}" readonly>
                                        <p class="error"></p>	
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="short_description">Short Description</label>
                                        <textarea name="short_description" id="short_description" cols="30" rows="10" class="summernote" placeholder="">{{$product->short_description}}</textarea>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="description">Description</label>
                                        <textarea name="description" id="description" cols="30" rows="10" class="summernote" placeholder="Description">{{$product->description}}</textarea>
                                    </div>
                                </div>  
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="shipping_returns">Shipping and Returns</label>
                                        <textarea name="shipping_returns" id="shipping_returns" cols="30" rows="10" class="summernote" placeholder="">{{$product->shipping_returns}}</textarea>
                                    </div>
                                </div>                                            
                            </div>
                        </div>	                                                                      
                    </div>
                    <div class="card mb-3">
                        <div class="card-body">
                            <h2 class="h4 mb-3">Media</h2>								
                            <div id="image" class="dropzone dz-clickable">
                                <div class="dz-message needsclick">    
                                    <br>Drop files here or click to upload.<br><br>                                            
                                </div>
                            </div>
                        </div>	                                                                      
                    </div>
                    <div class="row" id="product-gallery">
                        @if ($ProductImage->isNotEmpty())
                           @foreach ($ProductImage as $image)
                           <div class="card" id="image-row-{{$image->id}}" style="width: 16rem;">
                            <input type="hidden" name="image_array[]" value="{{$image->id}}">
                            <img src="{{asset('uploads/Products/'.$image->image)}}" class="card-img-top img-fluid" alt="...">
                            <div class="card-body">
                                <a href="javascript:void(0)" onclick="deleteImage({{$image->id}})" class="btn btn-danger">Remove</a>
                            </div>
                        </div>  
                           @endforeach 
                        @endif
                    </div>
                    <div class="card mb-3">
                        <div class="card-body">
                            <h2 class="h4 mb-3">Pricing</h2>								
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="price">Price</label>
                                        <input type="text" name="price" id="price" class="form-control" placeholder="Price" value="{{$product->price}}">
                                        <p class="error"></p>	
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="compare_price">Compare at Price</label>
                                        <input type="text" name="compare_price" id="compare_price" class="form-control" placeholder="Compare Price" value="{{$product->compare_price}}">
                                        <p class="text-muted mt-3">
                                            To show a reduced price, move the product’s original price into Compare at price. Enter a lower value into Price.
                                        </p>	
                                    </div>
                                </div>                                            
                            </div>
                        </div>	                                                                      
                    </div>
                    <div class="card mb-3">
                        <div class="card-body">	
                            <h2 class="h4 mb-3">Realted products</h2>
                            <div class="mb-3">
                                <select multiple class="related_products w-100" name="related_products[]" id="related_products">
                                     @if(!empty($relatedProducts))
                                     @foreach ($relatedProducts as $relProduct)
                                        @php
                                            $id = is_object($relProduct) ? $relProduct->id : $relProduct;
                                            $title = is_object($relProduct) ? $relProduct->title : 'Product #' . $relProduct;
                                        @endphp
                                        <option selected value="{{ $id }}">{{ $title }}</option>
                                    @endforeach

                                     @endif
                                </select>
                                <p class="error"></p>	
                            </div>
                        </div>
                    </div>
                    <div class="card mb-3">
                        <div class="card-body">
                            <h2 class="h4 mb-3">Inventory</h2>								
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="sku">SKU (Stock Keeping Unit)</label>
                                        <input type="text" name="sku" id="sku" class="form-control" placeholder="sku" value="{{$product->sku}}">
                                        <p class="error"></p>	
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="barcode">Barcode</label>
                                        <input type="text" name="barcode" id="barcode" class="form-control" placeholder="Barcode" value="{{$product->barcode}}">	
                                    </div>
                                </div>   
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <div class="custom-control custom-checkbox">
                                            <input type="hidden" name="track_qty" value="No">
                                            <input class="custom-control-input" type="checkbox" id="track_qty" name="track_qty" value="Yes" checked>
                                            <label for="track_qty" class="custom-control-label">Track Quantity</label>
                                            <p class="error"></p>	
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <input type="number" min="0" name="qty" id="qty" class="form-control" placeholder="Qty" value="{{$product->qty}}">
                                        <p class="error"></p>	
                                    </div>
                                </div>                                         
                            </div>
                        </div>	                                                                      
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card mb-3">
                        <div class="card-body">	
                            <h2 class="h4 mb-3">Product status</h2>
                            <div class="mb-3">
                                <select name="status" id="status" class="form-control">
                                    <option {{$product->status==1 ? 'selected' : ''}} value="1">Active</option>
                                    <option {{$product->status==0 ? 'selected' : ''}}value="0">Inactive</option>
                                </select>
                            </div>
                        </div>
                    </div> 
                    <div class="card">
                        <div class="card-body">	
                            <h2 class="h4  mb-3">Product category</h2>
                            <div class="mb-3">
                                <label for="category">Category</label>
                                <select name="category" id="category" class="form-control">
                                    <option value="0">--Select Category--</option> 
                                    @if ($categories->isNotEmpty())

                                    @foreach ($categories as $category)
                                    <option {{$product->category_id==$category->id ? 'selected' : ''}} value="{{$category->id}}">{{$category->name}}</option> 
                                    @endforeach

                                    @endif
                                </select>
                                <p class="error"></p>	
                            </div>
                            <div class="mb-3">
                                <label for="category">Sub category</label>
                                <select name="sub_category" id="sub_category" class="form-control">
                                    <option value="0">--Select Sub Category--</option>
                                    @if ($subcategories->isNotEmpty())
                                        @foreach ($subcategories as $subcategory)
                                        <option {{$product->subcategory_id==$subcategory->id ? 'selected' : ''}} value="{{$subcategory->id}}">
                                        {{$subcategory->name}}
                                        </option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>
                    </div> 
                    <div class="card mb-3">
                        <div class="card-body">	
                            <h2 class="h4 mb-3">Product brand</h2>
                            <div class="mb-3">
                                <select name="brand" id="brand" class="form-control">
                                    <option value="0">--Select Brand--</option>    
                                    @if ($brands->isNotEmpty())
                                        @foreach ($brands as $brand)
                                        <option {{$product->brand_id==$brand->id ? 'selected' : ''}} value="{{$brand->id}}">{{$brand->name}}</option>    
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>
                    </div> 
                    <div class="card mb-3">
                        <div class="card-body">	
                            <h2 class="h4 mb-3">Featured product</h2>
                            <div class="mb-3">
                                <select name="is_featured" id="is_featured" class="form-control">
                                    <option {{$product->is_featured=='No'  ? 'selected' : ''}} value="No">No</option>
                                    <option {{$product->is_featured=='Yes' ? 'selected' : ''}} value="Yes">Yes</option>                                                
                                </select>
                                <p class="error"></p>	
                            </div>
                        </div>
                    </div>                                    
                </div>
            </div>
            
            <div class="pb-5 pt-3">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="products.html" class="btn btn-outline-dark ml-3">Cancel</a>
            </div>
        </div>
       </form>
        <!-- /.card -->
    </section>
    <!-- /.content -->
@endsection

@section('customJs')
<script>

   $(document).ready(function(){
    $('.related_products').select2({
        ajax: {
            url:'{{route('product.get-products')}}',
            dataType: 'json',
            tags: true,
            multiple: true,
            minimumInputLength: 3,
            processResults: function (data) {
                return {
                    
                    results: data.tags
                };
            }
        }
    }); 
   });
    

    $('#title').change(function() {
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


$(document).on('submit', '#productForm', function(e) {
    e.preventDefault();
    var productForm = $(this).serializeArray();
    // $("button[type='submit']").prop('disabled',true);
    $.ajax({
        url:'{{route('product.update',$product->id)}}',
        type:'put',
        data:productForm,
        dataType:'json',
        success:function(response){
    $("button[type='submit']").prop('disabled',false);


         if(response['status'] == true){

            window.location.href='{{route('product.products')}}';

         } else {
            var errors = response['errors'];
            
            $(".error").removeClass('invalid-feedback').html();
            $("input[type='text'], select").removeClass('is-invalid');

            $.each(errors, function(key,value) {
                $('#'+key).addClass('is-invalid').siblings('p').addClass('invalid-feedback').html(value);
            })
         }
        },
        error:function(){
            console.log("Something Went Wrong");
        }
    })
})

$(document).on('change', '#category', function() {

    var category_id = $(this).val();

    $.ajax({
        url:'{{route('product-subcategories')}}',
        type:'post',
        data:{category_id},
        success:function(response){
        $('#sub_category').find("option").not(":first").remove();
        $.each(response["subcategories"], function(key,value){
            $('#sub_category').append('<option value='+value.id+'>'+value.name+'</option>');
        });
        }
    });

});

// dropzone script
Dropzone.autoDiscover = false;    
const dropzone = $("#image").dropzone({ 
    // init: function() {
    //     this.on('addedfile', function(file) {
    //         if (this.files.length > 1) {
    //             this.removeFile(this.files[0]);
    //         }
    //     });
    // },
    url:  "{{ route('product.image.update') }}",
    maxFiles: 10,
    paramName: 'image',
    params: {'product_id': '{{$product->id}}'},
    addRemoveLinks: true,
    acceptedFiles: "image/jpeg,image/png,image/gif",
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }, success: function(file, response){
        // $("#image_id").val(response.image_id);
        // console.log(response);

        var html = `<div class="card" id="image-row-${response.image_id}" style="width: 16rem;">
                        <input type="hidden" name="image_array[]" value="${response.image_id}">
                        <img src="${response.ImagePath}" class="card-img-top img-fluid" alt="...">
                        <div class="card-body">
                            <a href="javascript:void(0)" onclick="deleteImage(${response.image_id})" class="btn btn-danger">Remove</a>
                        </div>
                    </div>`;

                    $('#product-gallery').append(html);

    }, complete: function(file){
       this.removeFile(file)
    }
});

// Creating Function for Delete Image

function deleteImage(id){

    if(confirm('Are you sure want to delete this image ?')){
        $("#image-row-"+id).remove();
        $.ajax({
        url:'{{route('product.image.delete')}}',
        type:'post',
        data:{id:id},
        success: function(response){
           if(response.status== true){
            alert(response.message);
           }else{
            alert(response.message);
           }
        }
    })   
    }
}


</script>
@endsection