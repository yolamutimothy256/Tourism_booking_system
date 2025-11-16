<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard | SweetBite Bakery</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

  {{-- Navbar --}}
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand fw-bold" href="{{ url('/') }}">SweetBite Bakery</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a href="{{ url('/home') }}" class="nav-link">Home</a></li>
          <li class="nav-item"><a href="{{ url('/about') }}" class="nav-link">About</a></li>
          <li class="nav-item"><a href="{{ url('/order') }}" class="nav-link">Order</a></li>
          <li class="nav-item"><a href="{{ url('/admin') }}" class="nav-link active">Admin</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container mt-5">
    <h2 class="text-center mb-4">Admin Dashboard</h2>

    @if(isset($orders) && count($orders) > 0)
    <div class="table-responsive">
      <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
          <tr>
            <th>{{$account->id}}</th>
            <th>{{$account->name}}</th>
            <th>{{$account->email}}</th>
            <th>{{$account->phone}}</th>
            <th>{{$account->pickup_date}}</th>
            <th>{{$account->product_type}}</th>
            <th>{{$account->whatsapp}}</th>
            <th>{{$account->event_type}}</th>
            <th>{{$account->location}}</th>
            <th>{{$account->pickup_time}}</th>
            <th>{{$account->order_type}}</th>
            <th>{{$account->flavour}}</th>
            <th>{{$account->size}}</th>
            <th>{{$account->servings}}</th>
            <th>{{$account->budget}}</th>
            <th>{{$account->message}}</th>
            <th>{{$account->details}}</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          @foreach($order as $order)
          <tr>
            <td>#SB-{{ $order->id }}</td>
            <td>{{ $order->customer_name }}</td>
            <td>{{ $order->product_type }}</td>
            <td>{{ $order->pickup_date }}</td>
            <td>{{ number_format($order->budget ?? 0, 0) }}</td>
            <td>
                    <!-- buttons and input are stored inside a form  -->
                     <!-- by default form using POST or GET -->
                    <form action="{{ route('delete', $order->id) }}" method="POST">
                        @csrf 
                        @method('DELETE')
                        <button>DELETE</button>

                        <a href="{{ route('admin', $order->id) }}">ADMIN</a>
                    </form>
                </td>
            <td><button class="btn btn-sm btn-outline-primary">View</button></td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    @else
      <div class="alert alert-info text-center">No orders found.</div>
    @endif
  </div>

  <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script> -->
</body>
</html>
