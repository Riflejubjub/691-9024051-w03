@extends('layouts.app')


@section('title')

Products

@endsection




@section('content')


<h2>จัดการสินค้า</h2>




<div class="card">


<h3>เพิ่มสินค้า</h3>



<form method="POST" action="/products/add">


@csrf


<input name="name" placeholder="ชื่อสินค้า" required>


<input name="description" placeholder="รายละเอียด">


<input name="price" placeholder="ราคา">


<input name="category" placeholder="ประเภท">


<input name="image" placeholder="รูป">


<input name="stock" placeholder="จำนวน">


<button>

เพิ่มสินค้า

</button>



</form>



</div>







<div class="card">



<h3>รายการสินค้า</h3>



<table border="1">


<tr>


<th>ID</th>

<th>Name</th>

<th>Description</th>

<th>Price</th>

<th>Category</th>

<th>Stock</th>


</tr>





@foreach($products as $product)



<tr>


<td>

{{ $product->id }}

</td>



<td>

{{ $product->name }}

</td>



<td>

{{ $product->description }}

</td>



<td>

{{ $product->price }}

</td>



<td>

{{ $product->category }}

</td>



<td>

{{ $product->stock }}

</td>



</tr>



@endforeach



</table>



</div>




@endsection