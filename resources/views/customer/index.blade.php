<!-- Add Customer Form -->
<form method="POST" action="{{ route('customers.store') }}">
  @csrf
  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label">Full Name</label>
      <input type="text" name="name" class="form-control" required>
    </div>
    <div class="col-md-6">
      <label class="form-label">Phone</label>
      <input type="text" name="phone" class="form-control" required>
    </div>
    <div class="col-md-6">
      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control" required>
    </div>
    <div class="col-md-6">
      <label class="form-label">Address</label>
      <input type="text" name="address" class="form-control" required>
    </div>
  </div>
  <div class="mt-3">
    <button type="submit" class="btn btn-primary">Add Customer</button>
  </div>
</form>

<!-- Customer List -->
<table class="table table-striped mt-4">
  <thead>
    <tr>
      <th>#</th>
      <th>Full Name</th>
      <th>Phone</th>
      <th>Email</th>
      <th>Address</th>
    </tr>
  </thead>
  <tbody>
    @forelse($customers as $index => $customer)
      <tr>
        <td>{{ $index + 1 }}</td>
        <td>{{ $customer->name }}</td>
        <td>{{ $customer->phone }}</td>
        <td>{{ $customer->email }}</td>
        <td>{{ $customer->address }}</td>
      </tr>
    @empty
      <tr>
        <td colspan="5" class="text-center">No customers yet</td>
      </tr>
    @endforelse
  </tbody>
</table>
