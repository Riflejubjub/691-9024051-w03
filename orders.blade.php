@extends('layouts.app')


@section('title')

Orders

@endsection






@section('content')



<h2>จัดการ Order</h2>





<div class="card">



<h3>เพิ่ม Order</h3>





<form method="POST" action="/orders/add">


@csrf





<label>User</label>


<select name="user_id">


@foreach($users as $user)


<option value="{{ $user->id }}">


{{ $user->name }}


</option>


@endforeach


</select>






<br><br>






<label>Product</label>



<select name="product_id" id="product" onchange="calculatePrice()">



@foreach($products as $product)



<option 
value="{{ $product->id }}"
data-price="{{ $product->price }}">



{{ $product->name }}

-

{{ $product->price }} บาท



</option>



@endforeach



</select>







<br><br>






<label>จำนวนสินค้า</label>



<input 
type="number"
name="quantity"
id="quantity"
value="1"
min="1"
oninput="calculatePrice()">





<br><br>





<label>ราคารวม</label>




<input 
type="number"
name="total_price"
id="total_price"
readonly>







<br><br>






<input 
type="text"
name="status"
value="Success">





<br><br>




<label>วันที่สั่งซื้อ</label>



<input 
type="date"
name="order_date"
required>






<br><br>




<button type="submit">


เพิ่ม Order


</button>




</form>




</div>








<div class="card">



<h3>รายการสั่งซื้อ</h3>





<table border="1" width="100%">



<tr>


<th>ID</th>

<th>User</th>

<th>Product</th>

<th>Quantity</th>

<th>Total Price</th>

<th>Status</th>

<th>Date</th>


</tr>







@foreach($orders as $order)





<tr>




<td>

{{ $order->id }}

</td>





<td>

{{ $order->user->name }}

</td>






<td>

{{ $order->product->name }}

</td>






<td>

{{ $order->quantity }}

</td>






<td>

{{ $order->total_price }}

บาท

</td>






<td>

{{ $order->status }}

</td>






<td>

{{ $order->order_date }}

</td>






</tr>






@endforeach





</table>




</div>








<script>



function calculatePrice(){



    let product = document.getElementById("product");



    let price = product
    .options[product.selectedIndex]
    .getAttribute("data-price");



    let quantity = document
    .getElementById("quantity")
    .value;



    let total = price * quantity;



    document
    .getElementById("total_price")
    .value = total;



}





window.onload = calculatePrice;



</script>





@endsection