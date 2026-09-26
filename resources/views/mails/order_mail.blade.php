<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <div style="">
        <div>
            <div>
                <h4>To</h4>
                <p>{{$data['order']?->name}}</p>
                <p>{{$data['order']?->phone}}</p>
                <p>{{$data['order']?->address}}</p>
                <p>{{$data['order']?->city}}</p>
                <p>{{$data['order']?->state}}</p>
                <p>{{$data['order']?->zip}}</p>
                <p>{{$data['order']?->country}}</p>
            </div>
            @if ($data['order']->is_shipping_different)
                <div>
                    <h4>Ship To</h4>
                    <p>{{$data['difrentShip']?->name}}</p>
                    <p>{{$data['difrentShip']?->phone}}</p>
                    <p>{{$data['difrentShip']?->address}}</p>
                    <p>{{$data['difrentShip']?->city}}</p>
                    <p>{{$data['difrentShip']?->state}}</p>
                    <p>{{$data['difrentShip']?->zip}}</p>
                    <p>{{$data['difrentShip']?->country}}</p>
                </div>
            @endif
        </div>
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
                        {{$item->product?->name}}
                    </td>
                    <td>
                        <img src="{{route('img',$item->product?->img)}}" alt="{{$item->product?->name}}">                        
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
                <td>Mode</td>
                <td>{{$data['mode']}}</td>
            </tr>
            <tr>
                <td>Subtotal Total</td>
                <td>{{$data['order']?->subtotal}}</td>
            </tr>
            <tr>
                <td>Shipping Cost</td>
                <td>{{$data['order']?->shipping_cost}}</td>
            </tr>
            <tr>
                <td>Discount</td>
                <td>{{$data['order']?->discount}}</td>
            </tr>
            <tr>
                <td>Tax</td>
                <td>{{$data['order']?->tax}}</td>
            </tr>
            <tr>
                <td>Total</td>
                <td>{{$data['order']?->total}}</td>
            </tr>
                @if ($data['mode'] == 'cod')
                <tr>
                    <td>Paid 000</td>
                </tr>
                <tr>
                    <td>Duo {{$data['order']?->total}}</td>
                </tr>
                    
                @elseif($data['mode'] == 'ssl')
                    <tr>
                        <td>Paid {{$data['order']?->total}}</td>
                    </tr>
                    <tr>
                        <td>Duo 000</td>
                    </tr>
                @elseif($data['mode'] == 'cod_pd')
                    <tr>
                        <td>Paid {{$data['order']?->shipping_cost}}</td>
                    </tr>
                    <tr>
                        <td>Duo {{$data['order']?->total - $data['order']?->shipping_cost}}</td>
                    </tr>
                @endif
        </table>
    </div>
</body>
</html>