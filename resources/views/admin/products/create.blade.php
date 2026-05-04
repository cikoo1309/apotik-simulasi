@extends('admin.layouts.app')

@push('page-css')
    
@endpush    

@push('page-header')
<div class="col-sm-12">
	<h3 class="page-title">Add Product</h3>
	<ul class="breadcrumb">
		<li class="breadcrumb-item"><a href="{{route('dashboard')}}">Dashboard</a></li>
		<li class="breadcrumb-item active">Add Product</li>
	</ul>
</div>
@endpush


@section('content')
<div class="row">
	<div class="col-sm-12">
		<div class="card">
			<div class="card-body custom-edit-service">
<!-- Add Product -->
                <form method="post" enctype="multipart/form-data" id="update_service" action="{{route('products.store')}}">
                    @csrf
<div class="service-fields mb-3">
                        <div class="row">
                            
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label>Pilih Opsi <span class="text-danger">*</span></label>
                                    <select class="select2 form-select form-control" name="productOption" id="productOption" onchange="toggleProductInput()"> 
                                        <option value="existing">Pilih dari Purchase yang Ada</option>
                                        <option value="new">Tambah Produk Baru</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Dropdown untuk produk yang sudah ada -->
                    <div class="service-fields mb-3" id="existingProductSection">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label>Product (Pilih dari Purchase) <span class="text-danger">*</span></label>
                                    <select class="select2 form-select form-control" name="product"> 
                                        @forelse ($purchases as $purchase)
                                            <option value="{{$purchase->id}}">{{$purchase->product}}</option>
                                        @empty
                                            <option value="">Belum ada produk. Silakan tambah produk baru.</option>
                                        @endforelse
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Input untuk produk baru -->
                    <div class="service-fields mb-3" id="newProductSection" style="display: none;">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label>Nama Produk Baru <span class="text-danger">*</span></label>
                                    <input class="form-control" type="text" name="new_product" placeholder="Masukkan nama produk baru">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="service-fields mb-3">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label>Selling Price<span class="text-danger">*</span></label>
                                    <input class="form-control" type="text" name="price" value="{{old('price')}}">
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label>Discount (%)<span class="text-danger">*</span></label>
                                    <input class="form-control" type="text" name="discount" value="0">
                                </div>
                            </div>
                            
                        </div>
                    </div>

                                    
                    
                    <div class="service-fields mb-3">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label>Descriptions <span class="text-danger">*</span></label>
                                    <textarea class="form-control service-desc" name="description">{{old('description')}}</textarea>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                    
                    
                    <div class="submit-section">
                        <button class="btn btn-primary submit-btn" type="submit" name="form_submit" value="submit">Submit</button>
                    </div>
                </form>
                <!-- /Add Product -->
			</div>
		</div>
	</div>			
</div>
@endsection

@push('page-js')
<script>
    function toggleProductInput() {
        var option = document.getElementById('productOption').value;
        var existingSection = document.getElementById('existingProductSection');
        var newSection = document.getElementById('newProductSection');
        
        if (option === 'new') {
            existingSection.style.display = 'none';
            newSection.style.display = 'block';
        } else {
            existingSection.style.display = 'block';
            newSection.style.display = 'none';
        }
    }
</script>
@endpush
