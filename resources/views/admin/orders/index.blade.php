@extends('admin.layout.app')

@section('content')
<h1>Orders Index</h1>

<table class="table">
    <thead>
        <tr>
            <th scope="col">Id</th>
            <th scope="col">name</th>
            <th scope="col">phone</th>
            <th scope="col">total</th>
            <th scope="col">status</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($orders as $order)
        <tr>
            <th scope="row">{{ $loop->iteration }}</th>
            <td>{{ $order->customer_name }}</td>
            <td>{{ $order->customer_phone }}</td>
            <td>{{ $order->total }}</td>
            <td>
                <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST">
                    @csrf
                    <div class="form-check form-switch">
                    <select name="status" onchange="this.form.submit()">
                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>pending</option>
                        <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>completed</option>
                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>cancelled</option>
                    </select>
                    </div>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="text-center">No orders found</td>
        </tr>
        @endforelse
    </tbody>
</table>

{{ $orders->links() }}
@endsection