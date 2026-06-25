@extends('layouts.app')


@section('title')

Users

@endsection



@section('content')


<h2>จัดการผู้ใช้งาน</h2>



<div class="card">


<h3>เพิ่ม User</h3>



<form method="POST" action="/users/add">

@csrf


<input type="text" name="name" placeholder="ชื่อ" required>


<input type="email" name="email" placeholder="Email" required>


<input type="password" name="password" placeholder="Password" required>


<input type="text" name="phone" placeholder="Phone">


<input type="text" name="address" placeholder="Address">


<button type="submit">

เพิ่มข้อมูล

</button>


</form>


</div>





<div class="card">


<h3>ข้อมูล Users</h3>



<table border="1">


<tr>

<th>ID</th>

<th>Name</th>

<th>Email</th>

<th>Phone</th>

<th>Address</th>


</tr>



@foreach($users as $user)


<tr>


<td>

{{ $user->id }}

</td>


<td>

{{ $user->name }}

</td>


<td>

{{ $user->email }}

</td>


<td>

{{ $user->phone }}

</td>


<td>

{{ $user->address }}

</td>


</tr>



@endforeach



</table>


</div>




@endsection