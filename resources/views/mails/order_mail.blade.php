<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <div>
        <table>
            <tr>
                <td>name</td>
                <td>image</td>
                <td>quantity</td>
                <td>price</td>
                <td>total</td>
            </tr>
            @foreach ($data['item'] as $item)                
                {{-- <tr>{{$item->options->product_id}}</tr> --}}
                <tr>
                    <td>
                        {{$item->product->name}}
                    </td>
                    <td>
                        <img src="{{route('img',$item->product?->img)}}" alt="{{$item->name}}">                        
                    </td>
                    <td>
                        {{$item->qty}}
                    </td>
                    <td>
                        {{$item->price}}
                    </td>
                    <td>
                        {{((float)$item->price * (float)$item->qty)}}
                    </td>
                </tr>
                
            @endforeach
        </table>
        <table>
            <tr>
                <td>Name</td>
                <td>{{$data['name']}}</td>
            </tr>
            <tr>
                <td>Subtotal Total</td>
                <td>{{$data['subtotal']}}</td>
            </tr>
            <tr>
                <td>Discount</td>
                <td>{{$data['discount']}}</td>
            </tr>
            <tr>
                <td>Tax</td>
                <td>{{$data['tax']}}</td>
            </tr>
            <tr>
                <td>Total</td>
                <td>{{$data['total']}}</td>
            </tr>
        </table>
    </div>
</body>
</html>