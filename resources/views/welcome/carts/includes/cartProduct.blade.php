<table class="table tableInfo">
    <thead>
        <tr>
            <th style="text-align:left;">Window</th>
            <th style="width: 130px;min-width: 130px;">Height (Inch.)</th>
            <th style="width: 130px;min-width: 130px;">Width (Inch.)</th>
            <th style="width: 120px;min-width: 120px;">Sq Ft</th>
        </tr>
    </thead>
    <tbody class="tableBody">
        @if($product->addCarts()->count() > 0)
        @foreach($product->addCarts as $i=>$icart)
        <tr>
            <td>Window {{$i+1}}</td>
            <td>{{$icart->color}}</td>
            <td>{{$icart->size}}</td>
            <td>
                {{$icart->quantity}}
                <span class="remove btn btn-danger btn-sm ml-2" data-url="{{route('changeToCart',[$icart->id,'delete'])}}"  >
                    <i class="fa fa-times"></i>
                </span>
            </td>
        </tr>
        @endforeach
        @else
        <tr>
            <td colspan="4" style="text-align:center;">No Window Add</td>
        </tr>
        @endif
    </tbody>
    <tr>
        <th colspan="3" style="text-align:left;">Total</th>
        <th class="totalSqft">{{priceFormat($product->addCarts()->sum('quantity'))}} Sq Ft</th>
    </tr>
</table>
<div style="text-align:center;">
    <a href="{{route('carts')}}" class="btn btn-outline-primary btn-lg">Buy Now</a>
</div>