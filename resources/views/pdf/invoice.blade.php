<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title></title>
</head>
<body>
    <h1>NanDhonik</h1>
    <p>invoice</p>

    <h5>Buyer Name = {{$data->name}}</h5>
    <h5>Phone = {{$data->phone}}</h5>
    <h5>mail = {{$data->email}}</h5>
    <h5>date = {{$data->created_at}}</h5>

    <div class=" card mt-2">
    
        <div class=" card-header">
            <span>Order Items</span>
        </div>
    
        <div class=" card-body">
            <table class=" table">
                <thead>
                    <tr>
                        <td>#</td>
                        <td>Product Name</td>
                        <td>Product Image</td>
                        <td>Product Sku</td>
                        <td>Price</td>
                        <td>Qty</td>
                        <td>action</td>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data->orderItems as $item)
                    <tr wire:key="{{$item->id}}">
                        <td>{{$loop->index+1}}</td>
                        <td>{{$item->product->name}}</td>
                        <td>

                            @php
                            $path = public_path('/img/404.png');
                            $type = pathinfo($path, PATHINFO_EXTENSION);
                            $data_img = file_get_contents($path);
                            $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data_img);
                            @endphp
                            <div>
                                <img src="{{ $base64 }}" alt="Logo" style="width: 150px;">
                            </div>

                            
                        </td>
                        <td>{{$item->sku->SKU}}</td>
                        <td>{{$item->price}}</td>
                        <td>{{$item->qty}}</td>
                        {{-- <td>
                            @if ($data->status == 'delivered')
                            <a href="{{route('product.review',[$item->product_id,$item->id])}}">Review</a>
                            @endif
                        </td> --}}
                    </tr>
                    @endforeach
                </tbody>
            </table>
    
        </div>
        <div class=" card-footer">
            <div>
                <b>Order Summery</b>
                <div>
                    <strong>Subtotal : </strong> <span>{{$data->subtotal}}</span><br>
                    <strong>Discount : </strong> <span>{{$data?->discount}}</span><br>
                    <strong>Tax : </strong> <span>{{$data?->tax}}</span><br>
                    <strong>Shipping cost : </strong> <span>{{$data?->shipping_cost}}</span><br>
                    <strong>Totla : </strong> <span>{{$data?->total}}</span><br>
                </div>
            </div>
        </div>
    </div>
</body>
</html>